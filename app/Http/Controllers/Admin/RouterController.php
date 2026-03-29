<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Router;
use Illuminate\Http\Request;
use App\Services\MikrotikService;
use App\Services\RadiusService;

class RouterController extends Controller
{
    public function index()
    {
        $routers = Router::all();
        return view('admin.routers.index', compact('routers'));
    }

    public function create()
    {
        return view('admin.routers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'host' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'password' => 'required|string|max:255',
            'port' => 'required|numeric',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Router::create($validated);

        // 🔑 Auto-register NAS ke RADIUS database (tabel `nas`)
        // Sehingga FreeRADIUS mengenali Mikrotik ini tanpa edit clients.conf manual!
        try {
            $radius = new RadiusService();
            if ($radius->isEnabled()) {
                $radiusSetting = \App\Models\IntegrationSetting::where('type', 'radius')->first();
                $nasSecret = $radiusSetting ? ($radiusSetting->getConfig('nas_secret', 'testing123')) : 'testing123';
                if ($radius->isEnabled()) { $radius->registerNas($validated['host'], $validated['name'], $nasSecret); }
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Gagal register NAS ke RADIUS: ' . $e->getMessage());
        }

        return redirect()->route('admin.settings.mikrotik')->with('success', 'Router Mikrotik / NAS berhasil ditambahkan dan didaftarkan ke RADIUS.');
    }

    public function edit(Router $router)
    {
        return view('admin.routers.edit', compact('router'));
    }

    public function update(Request $request, Router $router)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'host' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'password' => 'nullable|string|max:255',
            'port' => 'required|numeric',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $router->update($validated);

        // 🔑 Update NAS di RADIUS database
        try {
            $radius = new RadiusService();
            if ($radius->isEnabled()) {
                $radiusSetting = \App\Models\IntegrationSetting::where('type', 'radius')->first();
                $nasSecret = $radiusSetting ? ($radiusSetting->getConfig('nas_secret', 'testing123')) : 'testing123';
                $radius->registerNas($router->host, $router->name, $nasSecret);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Gagal update NAS di RADIUS: ' . $e->getMessage());
        }

        return redirect()->route('admin.settings.mikrotik')->with('success', 'Router NAS berhasil diperbarui.');
    }

    public function destroy(Router $router)
    {
        // Don't allow if active customers map to it?
        if($router->customers()->count() > 0) {
            return redirect()->route('admin.settings.mikrotik')->with('error', 'Gagal hapus: Router ini masih mengikat ' . $router->customers()->count() . ' Customer!');
        }
        // 🔑 Hapus NAS dari RADIUS database
        try {
            $radius = new RadiusService();
            if ($radius->isEnabled()) {
                $radius->removeNas($router->host);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Gagal hapus NAS dari RADIUS: ' . $e->getMessage());
        }

        $router->delete();
        return redirect()->route('admin.settings.mikrotik')->with('success', 'Router NAS berhasil dihapus.');
    }

    public function syncRadius(Request $request, Router $router)
    {
        $validated = $request->validate([
            'radius_ip' => 'required|string|ip'
        ]);

        $radiusIp = $validated['radius_ip'];
        $results = [];

        try {
            // 1. Dapatkan Secret Global (Perbaikan: Paksa 'admin' karena FreeRADIUS di-Docker-kan)
            // Karena Docker NAT mengubah IP Mikrotik mnjd 172.x.x.x, FreeRADIUS selalu membaca dari clients.conf
            $nasSecret = 'admin';

            // 2. Daftar NAS di FreeRADIUS config (tabel `nas`)
            $radiusService = new RadiusService();
            if ($radiusService->isEnabled()) {
                $radiusService->registerNas($router->host, $router->name, $nasSecret);
                $results[] = "NAS terdaftar di database FreeRADIUS";
                
                // 3. Menambahkan auto-restart via Docker Daemon
                try {
                    $dockerOutput = shell_exec('docker restart euginebill-radius 2>&1');
                    if (strpos($dockerOutput, 'euginebill-radius') !== false) {
                        $results[] = "Service Radius otomatis di-restart (OK)";
                    } else {
                        // Tidak ada container radius yang berjalan
                        $results[] = "Radius Cache diterapkan (Tanpa Container Lokal)";
                    }
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::warning('Gagal restart docker: ' . $e->getMessage());
                }
            } else {
                $results[] = "Peringatan: Setingan Integrasi RADIUS belum Enable";
            }

            // 4. Update Setingan di Winbox Mikrotik
            $mikrotikService = new MikrotikService();
            $mikrotikService->setRouter($router);
            if ($mikrotikService->isConnected()) {
                $res = $mikrotikService->configureRadius($radiusIp, $nasSecret);
                if ($res) {
                    $results[] = "IP Radius ($radiusIp) ditanam di Mikrotik";
                } else {
                    $results[] = "Gagal mengkonfigurasi Mikrotik $router->name";
                }
            } else {
                $results[] = "Peringatan: Mikrotik $router->name Offline";
            }

            $successMsg = "Sinkronisasi selesai! Status: " . implode(" | ", $results);
            return redirect()->back()->with('success', $successMsg);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Sync RADIUS Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function testConnection(Request $request, Router $router = null)
    {
        $validated = $request->validate([
            'host' => 'required|string',
            'port' => 'required|numeric',
            'username' => 'required|string',
            'password' => 'nullable|string',
        ]);

        // If password is empty and we have a router context, use the saved password
        if (empty($validated['password']) && $router) {
            $validated['password'] = $router->password;
        }

        if (empty($validated['password'])) {
            return response()->json([
                'success' => false,
                'message' => 'Password is required to test connection (or use existing saved password).'
            ], 422);
        }

        try {
            $mikrotik = new MikrotikService($validated);
            if ($mikrotik->connect()) {
                $identity = $mikrotik->getSystemIdentity();
                $resource = $mikrotik->getSystemResource();

                return response()->json([
                    'success' => true,
                    'message' => 'Connected to ' . $identity . ' successfully!',
                    'data' => [
                        'identity' => $identity,
                        'uptime' => $resource['uptime'] ?? '-',
                        'version' => $resource['version'] ?? '-',
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to connect to Mikrotik at ' . $validated['host']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}
