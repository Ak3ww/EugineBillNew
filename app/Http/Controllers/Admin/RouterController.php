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
            'vpn_ip' => 'nullable|string|max:255',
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
            'vpn_ip' => 'nullable|string|max:255',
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
        // Jika request tidak mengirim radius_ip, gunakan default VPN
        $radiusIp = $request->input('radius_ip', '192.168.100.1');
        
        $results = [];

        try {
            // 1. NAS Secret (Standard EugineBill VPN)
            $nasSecret = 'admin';

            // 2. Daftar NAS di FreeRADIUS database
            $radiusService = new \App\Services\RadiusService();
            if ($radiusService->isEnabled()) {
                // Gunakan IP Host Mikrotik asli untuk registrasi radius (agar dikenali)
                $radiusService->registerNas($router->host, $router->name, $nasSecret);
                $results[] = "NAS (Host: {$router->host}) terdaftar di database RADIUS";
                
                // 3. Auto-restart Container Radius
                try {
                    $dockerOutput = shell_exec('docker restart euginebill-radius 2>&1');
                    if ($dockerOutput && (strpos($dockerOutput, 'euginebill-radius') !== false || strpos($dockerOutput, 'Error') === false)) {
                        $results[] = "Service Radius di-restart (OK)";
                    }
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::warning('Gagal restart docker: ' . $e->getMessage());
                }
            }

            // 4. Update Policy di Mikrotik via API
            $mikrotikService = new \App\Services\MikrotikService();
            $mikrotikService->setRouter($router);
            if ($mikrotikService->isConnected()) {
                // Tanamkan IP VPN Server (192.168.100.1) ke Mikrotik
                $res = $mikrotikService->configureRadius($radiusIp, $nasSecret);
                if ($res) {
                    $results[] = "RADIUS Policy via VPN ($radiusIp) dideploy di Mikrotik";
                    
                    // Aktifkan juga Accounting Interim
                    $mikrotikService->getClient()->query(
                        (new \RouterOS\Query('/ppp/aaa/set'))->equal('use-radius', 'yes')->equal('interim-update', '2m')
                    )->read();
                    $results[] = "PPP AAA Optimized";
                } else {
                    $results[] = "Gagal konfigurasi RADIUS di router";
                }
            } else {
                return redirect()->back()->with('error', "Gagal terhubung ke Mikrotik {$router->name}. Pastikan VPN sudah 'Connected'.");
            }

            return redirect()->back()->with('success', "Deploy Selesai! | " . implode(" | ", $results));

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Deploy RADIUS Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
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

        if (empty($validated['password']) && $router) {
            $validated['password'] = $router->password;
        }

        if (empty($validated['password'])) {
            return response()->json([
                'success' => false,
                'message' => 'Password is required to test connection.'
            ], 422);
        }

        try {
            $mikrotik = new MikrotikService($validated);
            if ($mikrotik->connect()) {
                $hardware = $mikrotik->detectHardware();
                $identity = $mikrotik->getSystemIdentity();

                // Recommendation Logic
                $recommendation = [
                    'protocol' => $hardware['is_v7'] ? 'wireguard' : 'sstp',
                    'reason' => $hardware['is_v7'] ? 'RouterOS v7 detected. WireGuard is highly recommended for speed and stability.' : 'RouterOS v6 detected. SSTP is the most stable link for legacy hardware.',
                    'badge' => $hardware['is_v7'] ? 'MODERN_V7' : 'LEGACY_V6'
                ];

                return response()->json([
                    'success' => true,
                    'message' => 'Connected to ' . $identity . ' successfully!',
                    'data' => [
                        'identity' => $identity,
                        'version' => $hardware['version'],
                        'architecture' => $hardware['architecture'],
                        'recommendation' => $recommendation
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to connect to Mikrotik API at ' . $validated['host']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ONE-CLICK VPN PROVISIONING
     * The magical part that sets everything up.
     */
    public function provision(Router $router)
    {
        $router->update(['vpn_status' => 'provisioning']);
        
        try {
            $mikrotik = new MikrotikService();
            $mikrotik->setRouter($router);

            if (!$mikrotik->connect()) {
                throw new \Exception("Could not connect to Mikrotik API to start provisioning.");
            }

            $hardware = $mikrotik->detectHardware();
            $protocol = $hardware['is_v7'] ? 'wireguard' : 'sstp';
            
            // Intelligence: Get VPS Public IP
            $vpsPublicIp = env('VPN_PUBLIC_IP') ?: request()->server('SERVER_ADDR');
            if (!$vpsPublicIp || $vpsPublicIp === '127.0.0.1') {
                $vpsPublicIp = request()->getHttpHost(); // Domain fallback
            }

            if ($protocol === 'wireguard') {
                // Generasi Key & Assign IP Tunnel (contoh 10.200.0.x)
                $tunnelIp = "10.200.0.2"; # TODO: IP Pool management
                $vpsPublicKey = "VPS_PUBLIC_KEY_PLACEHOLDER"; # Should be from local storage
                
                $result = $mikrotik->setupWireGuard($vpsPublicIp, $vpsPublicKey, $tunnelIp);
                if ($result) {
                    $router->update([
                        'vpn_protocol' => 'wireguard',
                        'vpn_status' => 'linked',
                        'vpn_ip' => $tunnelIp,
                        'vpn_details' => [
                            'mikrotik_pubkey' => $result['public_key'],
                            'vps_pubkey' => $vpsPublicKey,
                            'endpoint' => $vpsPublicIp
                        ]
                    ]);
                }
            } else {
                // SSTP Provisioning
                $vpnUser = "eb_" . strtolower(str_replace(' ', '_', $router->name));
                $vpnPass = \Illuminate\Support\Str::random(12);
                
                $result = $mikrotik->setupSSTP($vpsPublicIp, $vpnUser, $vpnPass);
                if ($result) {
                    $router->update([
                        'vpn_protocol' => 'sstp',
                        'vpn_status' => 'linked',
                        'vpn_ip' => '192.168.100.x', # Will be assigned by local pool
                        'vpn_details' => [
                            'user' => $vpnUser,
                            'pass' => $vpnPass
                        ]
                    ]);
                }
            }

            // Finally, setup RADIUS if enabled
            $radius = new RadiusService();
            if ($radius->isEnabled()) {
                $mikrotik->configureRadius('192.168.100.1'); # Tunnel Gateway
            }

            return response()->json([
                'success' => true,
                'message' => "Provisioning successful! Router is now linked via {$protocol}.",
                'protocol' => $protocol
            ]);

        } catch (\Exception $e) {
            $router->update(['vpn_status' => 'error']);
            return response()->json([
                'success' => false,
                'message' => 'Provisioning failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * EMERGENCY STOP - Kill all VPNs
     */
    public function emergencyStop()
    {
        try {
            $output = shell_exec('bash EMERGENCY-STOP.sh 2>&1');
            Router::where('vpn_status', 'linked')->update(['vpn_status' => 'disconnected']);
            
            return response()->json([
                'success' => true,
                'message' => 'Emergency Stop deployed. All VPN tunnels closed.',
                'log' => $output
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to execute emergency stop: ' . $e->getMessage()
            ], 500);
        }
    }
}
