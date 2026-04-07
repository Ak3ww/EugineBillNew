<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Router;
use Illuminate\Http\Request;
use App\Services\MikrotikService;
use App\Services\RadiusService;
use Illuminate\Support\Facades\Log;

class RouterController extends Controller
{
    public function index()
    {
        $routers = Router::all();
        
        // ✨ Enrich with Live status from Radius
        $vpn = app(\App\Services\VpnService::class);
        foreach ($routers as $router) {
            $status = $vpn->checkProvisioningStatus($router);
            if ($status['status'] === 'connected') {
                $router->vpn_status = 'linked'; // Force UI to show as linked
                $router->vpn_ip = $status['ip']; // Use actual framed IP
            }
        }
        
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
            'ros_version' => 'required|in:v6,v7',
            'has_public_ip' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['has_public_ip'] = (int) $request->input('has_public_ip');

        // 🛡️ PATEN WIREGUARD for v7 (v24.105)
        $validated['vpn_protocol'] = ($validated['ros_version'] === 'v7') ? 'wireguard' : 'l2tp';

        $router = Router::create($validated);

        // 🔑 Auto-register NAS ke RADIUS database (tabel `nas`)
        // Sehingga FreeRADIUS mengenali Mikrotik ini tanpa edit clients.conf manual!
        try {
            $radius = new RadiusService();
            if ($radius->isEnabled()) {
                $radiusSetting = \App\Models\IntegrationSetting::where('type', 'radius')->first();
                $nasSecret = $radiusSetting ? ($radiusSetting->getConfig('nas_secret', 'testing123')) : 'testing123';
                $radius->registerNas($validated['host'], $validated['name'], $nasSecret);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Gagal register NAS ke RADIUS: ' . $e->getMessage());
        }

        // ✨ Trigger instant VPN secret sync so the credential is ready in the container immediately
        try {
            $vpn = app(\App\Services\VpnService::class);
            $vpn->syncVpnSecrets();
            
            // If v7, prepare WireGuard keys immediately (Safe check)
            if ($router->ros_version === 'v7') {
                $vpn->syncWgConfig(); 
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Gagal sinkronisasi VPN secret instan: ' . $e->getMessage());
        }

        $protocolText = strtoupper($router->vpn_protocol);
        return redirect()->route('admin.settings.mikrotik')->with('success', "Node <b>{$router->name}</b> added! Protocol: <b>{$protocolText}</b>. Network registered to RADIUS.");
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
            'ros_version' => 'required|in:v6,v7',
            'has_public_ip' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['has_public_ip'] = (int) $request->input('has_public_ip');

        // 🛡️ PATEN WIREGUARD for v7 (v24.105)
        $validated['vpn_protocol'] = ($validated['ros_version'] === 'v7') ? 'wireguard' : 'l2tp';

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

        return redirect()->route('admin.settings.mikrotik')->with('success', "Node <b>{$router->name}</b> configuration updated. Protocol enforced: <b>" . strtoupper($router->vpn_protocol) . "</b>.");
    }

    public function destroy(Router $router)
    {
        // 1. Validasi: Jangan hapus jika masih ada pelanggan terikat
        if ($router->customers()->count() > 0) {
            return redirect()->route('admin.settings.mikrotik')
                ->with('error', 'Gagal hapus: Router ini masih melayani ' . $router->customers()->count() . ' Pelanggan!');
        }

        /** @var \App\Services\VpnService $vpn */
        $vpn = app(\App\Services\VpnService::class);
        $radius = new RadiusService();

        // 2. Generate Cleanup Script (Sangat Simpel & Universal)
        $cleanupScript = [
            "/interface l2tp-client remove [find comment~\"EugineBill\"]",
            "/radius remove [find comment~\"EugineBill\"]",
            "/ip service set api address=\"\" disabled=yes",
            "/system identity set name=MikroTik"
        ];

        try {
            // 3. Deprovision (Hapus User RADIUS & VPN Secrets)
            $vpn->deprovision($router);
            
            if ($radius->isEnabled()) {
                $radius->removeNas($router->host);
            }

            // 4. Hapus Model
            $router->delete();

            // 5. Sync Ulang (Agar file chap-secrets / wg0.conf benar-benar bersih)
            $vpn->syncVpnSecrets();
            $vpn->syncWgConfig();

            return redirect()->route('admin.settings.mikrotik')->with([
                'success' => 'Router NAS berhasil dilupakan dari sitem & ditendang dari VPN!',
                'cleanup_script' => $cleanupScript,
                'router_name' => $router->name
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Router Deletion Error: ' . $e->getMessage());
            return redirect()->route('admin.settings.mikrotik')->with('error', 'Terjadi kesalahan saat penghapusan: ' . $e->getMessage());
        }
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

    public function testConnection(Request $request, ?Router $router = null)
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

                // Recommendation Logic (Aligned with User Refinement)
                if ($hardware['is_v7']) {
                    $recommendation = [
                        'protocol' => 'wireguard',
                        'reason' => 'RouterOS v7 detected. System will auto-push WireGuard configuration.',
                        'badge' => 'AUTO_V7'
                    ];
                } else {
                    $hasPublic = $request->input('has_public_ip', '1') == '1';
                    $recommendation = [
                        'protocol' => 'l2tp',
                        'reason' => $hasPublic ? 'Public IP detected. System will auto-push L2TP configuration.' : 'Private IP/NAT detected. Manual Script (< 10 lines) will be provided on save.',
                        'badge' => $hasPublic ? 'AUTO_V6' : 'MANUAL_V6'
                    ];
                }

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
     * TEST CONNECTION FOR EXISTING ROUTER
     * Uses encrypted credentials from DB
     */
    public function testExistingConnection(Router $router)
    {
        try {
            /** @var \App\Services\MikrotikService $mikrotik */
            $mikrotik = new \App\Services\MikrotikService();
            $mikrotik->setRouter($router, 10); // Sabar: 10 detik

            if ($mikrotik->connect()) {
                $hardware = $mikrotik->detectHardware();
                $identity = $mikrotik->getSystemIdentity();

                return response()->json([
                    'success' => true,
                    'message' => 'Connected to ' . $identity . ' successfully!',
                    'data' => [
                        'identity' => $identity,
                        'version' => $hardware['version'] ?? 'Unknown',
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to connect to Mikrotik API at ' . ($router->vpn_ip ?: $router->host) . ' [Error: ' . ($mikrotik->lastError ?: 'Timeout') . ']'
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * ONE-CLICK VPN PROVISIONING
     * The magical part that sets everything up.
     */
    public function provision(Router $router)
    {
        try {
            $vpn = app(\App\Services\VpnService::class);
            $vpn->provision($router);

            // Re-fetch to get updated status/details
            $router->refresh();

            $isAutopilot = $router->vpn_status === 'linked';
            $isManual = ($router->ros_version === 'v6' && !$router->has_public_ip);

            $message = "Provisioning successful!";
            if ($isAutopilot) {
                $message = "AUTOPILOT_ACTIVE: Node is now linked via " . strtoupper($router->vpn_protocol) . ". No manual action required.";
            } elseif ($isManual) {
                $message = "Manual Setup Script Generated! Please apply in Mikrotik Terminal.";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'protocol' => $router->vpn_protocol,
                'is_manual' => $isManual,
                'is_autopilot' => $isAutopilot,
                'script' => $isManual ? $vpn->generateMikrotikScript($router) : null
            ]);

        } catch (\Exception $e) {
            $router->update(['vpn_status' => 'error']);
            Log::error('Provisioning Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Provisioning failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the provisioning hub for manual setup.
     */
    public function checkStatus(Router $router)
    {
        /** @var \App\Services\VpnService $vpn */
        $vpn = app(\App\Services\VpnService::class);
        $result = $vpn->checkProvisioningStatus($router);

        // 💾 PERSIST: If we see it's connected, save it so other pages (Index) know!
        if ($result['status'] === 'connected') {
            $router->update([
                'vpn_status' => 'linked',
                'vpn_ip' => $result['ip']
            ]);
        }

        return response()->json($result);
    }

    public function provisioningHub(Router $router)
    {
        /** @var \App\Services\VpnService $vpn */
        $vpn = app(\App\Services\VpnService::class);
        
        // 🚀 FORCE SYNC: Ensure chap-secrets matches the DB BEFORE showing the script
        $vpn->syncVpnSecrets();
        
        $script = $vpn->generateMikrotikScript($router);
        $masterScript = $vpn->generateMasterSetupScript($router);

        return view('admin.routers.provisioning-hub', compact('router', 'script', 'masterScript'));
    }

    /**
     * Emergency Sync for all VPN secrets
     */
    public function syncAllVpn()
    {
        /** @var \App\Services\VpnService $vpn */
        $vpn = app(\App\Services\VpnService::class);
        $vpn->syncVpnSecrets();

        return response()->json(['success' => true, 'message' => 'VPN secrets synchronized successfully!']);
    }

    /**
     * Update Global VPN/Mikrotik Settings (UI Driven)
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'vps_public_ip' => 'required|ip',
            'vps_wg_public_key' => 'nullable|string',
            'vps_ipsec_psk' => 'nullable|string'
        ]);

        $setting = \App\Models\IntegrationSetting::firstOrCreate(['type' => 'mikrotik']);
        $setting->updateConfig('vps_public_ip', $request->vps_public_ip);
        if ($request->vps_wg_public_key) $setting->updateConfig('vps_wg_public_key', $request->vps_wg_public_key);
        if ($request->vps_ipsec_psk) $setting->updateConfig('vps_ipsec_psk', $request->vps_ipsec_psk);

        return back()->with('success', 'Global Tunnel Registry updated! VPS endpoint is now: ' . $request->vps_public_ip);
    }

    /**
     * SIGNAL HEARTBEAT: Ping test
     */
    public function ping(Router $router)
    {
        $targetIp = $router->vpn_ip;
        
        // ✨ UPGRADE: Priority Socket Detective for VPN Tunnel
        if ($targetIp) {
            $connection = @fsockopen($targetIp, 8728, $errno, $errstr, 1);
            if (is_resource($connection)) {
                fclose($connection);
                
                // If it was pending, mark as linked now!
                if ($router->vpn_status !== 'linked') {
                    $router->update(['vpn_status' => 'linked']);
                }

                return response()->json([
                    'status' => 'online',
                    'latency' => 'OK (API)',
                    'vpn_status' => 'linked'
                ]);
            }
        }

        // Fallback: Physical ICMP Ping
        $target = $targetIp ?: $router->host;
        $output = [];
        $result = -1;
        
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            exec("ping -n 1 -w 1000 {$target}", $output, $result);
        } else {
            exec("ping -c 1 -W 1 {$target}", $output, $result);
        }

        if ($result === 0 && $router->vpn_status !== 'linked' && $targetIp) {
            $router->update(['vpn_status' => 'linked']);
        }

        return response()->json([
            'status' => $result === 0 ? 'online' : 'offline',
            'latency' => $result === 0 ? 'OK (ICMP)' : 'TIMEOUT',
            'vpn_status' => $router->fresh()->vpn_status
        ]);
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
