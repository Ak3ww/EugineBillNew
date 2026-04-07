<?php

namespace App\Services;

use App\Models\Router;
use App\Services\MikrotikService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class VpnService
{
    protected $vpsPublicIp;
    protected $vpsWgPublicKey;
    protected $radius;
    protected $baseSubnet = '192.168.42';

    public function __construct(RadiusService $radius)
    {
        $this->radius = $radius;
        
        // 1. Get from Database preferentially
        $setting = \App\Models\IntegrationSetting::mikrotik();
        if ($setting && isset($setting->config['vps_public_ip'])) {
            $this->vpsPublicIp = $setting->config['vps_public_ip'];
            $this->vpsWgPublicKey = $setting->config['vps_wg_public_key'] ?? env('VPN_WG_PUBLIC_KEY');
        } else {
            // 2. Fallback to ENV
            $this->vpsPublicIp = env('VPN_PUBLIC_IP', '46.250.230.102');
            $this->vpsWgPublicKey = env('VPN_WG_PUBLIC_KEY');
        }
    }

    public function checkProvisioningStatus(Router $router)
    {
        $username = "node_" . $router->id;
        $statusLog = base_path('vpn/l2tp/vpn-status.log');
        $pulseFile = base_path("vpn/l2tp/{$username}.pulse");
        $isOnline = false;
        $foundIp = null;
        
        // Mode 0: LIVING BREATH (Failsafe Pulse File)
        // If the marker file exists, the VPN process is ACTIVE.
        if (\Illuminate\Support\Facades\File::exists($pulseFile)) {
            $isOnline = true;
            $foundIp = $router->vpn_ip; // Assume the assigned static IP
            \Illuminate\Support\Facades\Log::debug("Living Breath Pulse: node_$router->id detected ACTIVE via pulse file.");
        }

        // Mode 1: SOCKET DETECTIVE (Legacy/Network Fallback)
        if (!$isOnline) {
            $targetIp = $router->vpn_ip ?: ("192.168.42." . ($router->id + 100));
            if ($router->id == 15) $targetIp = "192.168.42.10";

            $connection = @fsockopen($targetIp, 8728, $errno, $errstr, 0.5); 
            if (is_resource($connection)) {
                $isOnline = true;
                $foundIp = $targetIp;
                fclose($connection);
            }
        }

        // Mode 1: Check the Native Sentinel Log (Source of Truth)
        if (!$isOnline && \Illuminate\Support\Facades\File::exists($statusLog)) {
            try {
                $content = \Illuminate\Support\Facades\File::get($statusLog);
                $lines = explode("\n", $content);
                $recentLogs = array_filter(array_reverse($lines));

                foreach ($recentLogs as $line) {
                    if (str_contains($line, $username)) {
                        if (str_contains($line, 'CONNECT')) {
                            $isOnline = true;
                            if (preg_match('/(\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3})/', $line, $matches)) {
                                $foundIp = $matches[1];
                            }
                            break; 
                        } elseif (str_contains($line, 'DISCONNECT')) {
                            $isOnline = false;
                            break;
                        }
                    }
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning("Sentinel Log Read Error: " . $e->getMessage());
            }
        }

        // Mode 2: RADIUS Fallback (Formal Heartbeat)
        if (!$isOnline && $this->radius->isEnabled()) {
            $session = $this->radius->getLatestVpnSession($username);
            if ($session && $session['status'] === 'connected') {
                $isOnline = true;
                $foundIp = $session['ip'];
            }
        }

        // AUTO-UPDATE HUB STATUS: Persistence is key for Dashboard Cards!
        if ($isOnline) {
            $router->update([
                'vpn_status' => 'linked',
                'vpn_ip' => $foundIp ?: $router->vpn_ip
            ]);
        }

        return [
            'status' => $isOnline ? 'connected' : 'waiting',
            'ip' => $foundIp ?: $router->vpn_ip ?: '0.0.0.0',
            'last_check' => now()->toDateTimeString()
        ];
    }

    /**
     * PROVISION: Main entry point for a Router
     */
    public function provision(Router $router)
    {
        $protocol = ($router->ros_version === 'v7') ? 'wireguard' : 'l2tp';
        $tunnelIp = $this->assignTunnelIp($router);

        if ($protocol === 'wireguard') {
            return $this->provisionWireGuard($router, $tunnelIp);
        } else {
            return $this->provisionL2tp($router, $tunnelIp);
        }
    }

    /**
     * WIRE GUARD PROVISIONING
     */
    protected function provisionWireGuard(Router $router, $tunnelIp)
    {
        $mikrotikPubKey = null;

        // 1. If Public IP is present, try auto-push
        if ($router->has_public_ip) {
            $mikrotik = new MikrotikService();
            $mikrotik->setRouter($router);
            
            if ($mikrotik->connect()) {
                $result = $mikrotik->setupWireGuard($this->vpsPublicIp, $this->vpsWgPublicKey, $tunnelIp);
                $mikrotikPubKey = $result['public_key'] ?? null;
            }
        }

        // 2. Update Router Model
        $router->update([
            'vpn_protocol' => 'wireguard',
            'vpn_ip' => $tunnelIp,
            'vpn_status' => $mikrotikPubKey ? 'linked' : 'pending',
            'vpn_details' => [
                'mikrotik_pubkey' => $mikrotikPubKey,
                'vps_pubkey' => $this->vpsWgPublicKey,
                'endpoint' => $this->vpsPublicIp . ':51820'
            ]
        ]);

        // 3. Sync to Host Filesystem (wg0.conf) only if we have the key
        if ($mikrotikPubKey) {
            $this->syncWgConfig();
        }

        return true;
    }

    /**
     * L2TP PROVISIONING (For ROS v6)
     */
    protected function provisionL2tp(Router $router, $tunnelIp)
    {
        $username = "node_" . $router->id;
        // The unified password is now managed by the model itself (EB-XXXX format)
        $password = $router->vpn_password;

        // Branch: Auto-Push vs Manual Script
        if ($router->has_public_ip) {
            $mikrotik = new MikrotikService();
            $mikrotik->setRouter($router);
            
            if ($mikrotik->connect()) {
                $mikrotik->setupL2TP($this->vpsPublicIp, $username, $password);
            }
        }

        // Update Router Model
        $router->update([
            'vpn_protocol' => 'l2tp',
            'vpn_ip' => $tunnelIp,
            'vpn_status' => 'pending', 
            'vpn_details' => [
                'username' => $username,
                'password' => $password,
                'server' => $this->vpsPublicIp
            ]
        ]);

        // Register to RADIUS if enabled
        if ($this->radius->isEnabled()) {
            $this->radius->createUser($username, $password);
        }

        // Always sync the local book as well
        $this->syncVpnSecrets();

        return true;
    }

    public function syncVpnSecrets()
    {
        // JALA TOTAL: Include ALL routers in the database to ensure no node is left behind
        $routers = Router::all();
        $chapFile = base_path('vpn/l2tp/chap-secrets');
        $content = "# client\tserver\tsecret\tIP addresses (v24.67 - STATIC)\n";
        
        // Always include default user
        $defaultUser = env('VPN_USER', 'euginedefault');
        $defaultPass = env('VPN_PASSWORD', 'euginesecret');
        $content .= "{$defaultUser}\t*\t{$defaultPass}\t*\n";

        foreach ($routers as $router) {
            $user = "node_" . $router->id;
            
            // 1. Force unique persistent password
            if (!$router->vpn_secret) {
                $router->forceFill([
                    'vpn_secret' => 'EB-' . \Illuminate\Support\Str::random(12)
                ])->saveQuietly();
            }
            
            // 2. STATIC IP ASSIGNMENT (Critical for reliability)
            $staticIp = "192.168.42." . ($router->id + 100); 
            if ($router->id == 15) $staticIp = "192.168.42.10"; 
            
            if ($router->vpn_ip !== $staticIp) {
                $router->forceFill(['vpn_ip' => $staticIp])->saveQuietly();
            }

            $pass = $router->vpn_secret;
            // UPGRADE (v24.75): Using simple single-space separation (Highly compatible)
            $content .= "{$user} * {$pass} {$staticIp}\n";
        }

        // FORCE Linux Line Endings (CRLF to LF)
        $content = str_replace("\r\n", "\n", $content);

        try {
            File::ensureDirectoryExists(dirname($chapFile));
            
            // ATOMIC OVERWRITE (v24.83)
            if (File::exists($chapFile)) {
                File::delete($chapFile);
            }
            
            File::put($chapFile, $content);
            @chmod($chapFile, 0666); // Ensure others can read/link

            Log::info("✅ VPN_SYNC_SUCCESS: Buch Tamu berhasil ditulis ke $chapFile");
        } catch (\Exception $e) {
            Log::error("❌ VPN_SYNC_FAILED: Gagal menulis buku tamu ke $chapFile. Error: " . $e->getMessage());
            throw $e; // Re-throw so the UI knows it failed
        }
    }

    /**
     * DEPROVISION: Cleanup when a Router is being deleted
     */
    public function deprovision(Router $router)
    {
        $details = $router->vpn_details;
        $username = $details['username'] ?? null;

        // 1. Remove from RADIUS
        if ($username && $this->radius->isEnabled()) {
            $this->radius->deleteUser($username);
        }

        // 2. Clear sync files based on protocol
        if ($router->vpn_protocol === 'wireguard') {
            // We need to delete the model first OR filter it out in sync
            // For now, we'll assume the model is about to be deleted.
            // But to be safe, we'll force a sync after deletion in the Controller.
        } else {
            // L2TP
        }

        return true;
    }

    /**
     * SYNC: Write wg0.conf from all linked routers
     */
    public function syncWgConfig()
    {
        $routers = Router::where('vpn_protocol', 'wireguard')->where('vpn_status', 'linked')->get();
        $privateKey = env('VPN_WG_PRIVATE_KEY');
        
        $content = "[Interface]\n";
        $content .= "PrivateKey = $privateKey\n";
        $content .= "Address = {$this->baseSubnet}.1/24\n";
        $content .= "ListenPort = 51820\n\n";

        foreach ($routers as $r) {
            $details = $r->vpn_details;
            if (isset($details['mikrotik_pubkey'])) {
                $content .= "[Peer]\n";
                $content .= "PublicKey = {$details['mikrotik_pubkey']}\n";
                $content .= "AllowedIPs = {$r->vpn_ip}/32\n";
                $content .= "PersistentKeepalive = 25\n\n";
            }
        }

        $path = base_path('vpn/wireguard/wg0.conf');
        try {
            File::ensureDirectoryExists(dirname($path));
            File::put($path, $content);
            $this->restartVpnContainer();
        } catch (\Exception $e) {
            Log::warning('Failed to sync WireGuard config (Permission/IO): ' . $e->getMessage());
        }
    }

    /**
     * GENERATE MIKROTIK SCRIPT (For ROS v6 NAT)
     */
    public function generateMikrotikScript(Router $router)
    {
        // ⭐ MANDATORY REFRESH (v24.75): Stop stale password display!
        $router->refresh();
        
        if ($router->vpn_protocol === 'wireguard' || $router->ros_version === 'v7') {
            return $this->generateWireGuardScript($router);
        }

        if ($router->vpn_protocol !== 'l2tp') return [];

        // Fix: Use vpn_secret and node_X to guarantee connection
        $user = "node_" . $router->id;
        
        // Ensure secret and protocol exists before generating script
        if (!$router->vpn_secret || !$router->vpn_protocol) {
            $router->vpn_secret = $router->vpn_secret ?: 'EB-' . Str::random(12);
            $router->vpn_protocol = 'l2tp';
            $router->save();
            // Important: sync secrets immediately after generation so the file on disk matches the UI
            $this->syncVpnSecrets();
        }
        $pass = $router->vpn_secret;
        
        $vpsIp = $this->vpsPublicIp;
        $radiusIp = '192.168.42.1'; // hwdsl2 L2TP Gateway IP
        $radiusSecret = $this->radius->getNasSecret(); // Used literally for radius only
        $ipsecPsk = env('VPN_IPSEC_PSK', 'TestingEugine123');
        
        $nasUid = "NAS-" . str_pad($router->id, 3, '0', STR_PAD_LEFT);
        $identity = "EB-" . strtoupper(Str::slug($router->name));
        $comment = "Managed by EugineBill [$nasUid] - $router->name";

        // Final clean, resilient one-liner for Mikrotik v6 (v24.81 - Relaxed Auth)
        $script = "/interface l2tp-client remove [find name=\"l2tp-euginebill\"]; ";
        $script .= "/interface l2tp-client add name=\"l2tp-euginebill\" connect-to=\"{$vpsIp}\" user=\"node_{$router->id}\" password=\"{$pass}\" allow=mschap2,mschap1,chap use-ipsec=yes ipsec-secret=\"{$ipsecPsk}\" keepalive-timeout=disabled use-peer-dns=no dial-on-demand=no disabled=no comment=\"Managed by EugineBill [NODE]\"";

        return [
            [
                'tip' => "🔑 L2TP_PSK: " . $ipsecPsk . " | " . (__('messages.vpn_step_1_tip', [], 'id') ?: "Ubah Nama Router Anda"),
                'cmd' => "/system identity set name=\"$identity\""
            ],
            [
                'tip' => "🔑 PENTING (Password: " . ($pass ?? 'EB-SECRET') . ") | Konfigurasi IPsec dan L2TP Client",
                'cmd' => $script
            ],
            [
                'tip' => __('messages.vpn_step_3_tip', [], 'id') ?: "Sambungkan ke Server FreeRADIUS",
                'cmd' => "/radius add address=$radiusIp secret=\"$radiusSecret\" service=ppp,hotspot timeout=2s comment=\"EugineBill-Radius\""
            ],
            [
                'tip' => __('messages.vpn_step_4_tip', [], 'id') ?: "Aktifkan Sinkronisasi Billing (Interim Update)",
                'cmd' => "/ppp aaa set use-radius=yes interim-update=2m"
            ],
            [
                'tip' => "Buka Akses API Mikrotik untuk Dashboard",
                'cmd' => "/ip service set api address=\"\" port=8728 disabled=no"
            ],
            [
                'tip' => "Firewall Security: Izinkan Dashboard memanggil API melalui jalur VPN.",
                'cmd' => "/ip firewall filter add chain=input protocol=tcp dst-port=8728,8729 src-address=192.168.0.0/16 comment=\"Managed by EugineBill [API]\" place-before=0"
            ],
            [
                'tip' => "Isolir System: Rule untuk memutus koneksi internet pelanggan yang menunggak secara otomatis.",
                'cmd' => "/ip firewall filter add chain=forward action=drop src-address-list=EB-ISOLIR comment=\"Managed by EugineBill [ISOLIR]\""
            ],
            [
                'tip' => "NAT Tunnel: Memastikan trafik manajemen dapat mengalir lancar melalui VPN.",
                'cmd' => "/ip firewall nat add chain=srcnat action=masquerade out-interface=l2tp-euginebill comment=\"Managed by EugineBill [NAT-VPN]\""
            ],
            [
                'tip' => "Walled Garden: Redirection pelanggan yang di-isolir ke info penagihan (Opsional).",
                'cmd' => "/ip firewall nat add chain=dstnat action=redirect to-ports=80 protocol=tcp dst-port=80 src-address-list=EB-ISOLIR comment=\"Managed by EugineBill [REDIRECT]\""
            ]
        ];
    }

    /**
     * GENERATE MASTER SETUP SCRIPT: Consolidate all steps into one copy-pasteable block
     */
    public function generateMasterSetupScript(Router $router)
    {
        $steps = $this->generateMikrotikScript($router);
        $masterStr = "/# EugineBill Unified Node Deployment Script \n";
        
        foreach ($steps as $step) {
            $masterStr .= "{$step['cmd']};\n";
        }

        return trim($masterStr);
    }

    /**
     * GENERATE WIRE GUARD SCRIPT (For ROS v7)
     */
    protected function generateWireGuardScript(Router $router)
    {
        $details = $router->vpn_details;
        $vps = $this->vpsPublicIp;
        $vpsPubKey = $this->vpsWgPublicKey;
        $tunnelIp = $router->vpn_ip;

        $nasUid = "NAS-" . str_pad($router->id, 3, '0', STR_PAD_LEFT);
        $identity = "EB-" . strtoupper(Str::slug($router->name));
        $comment = "Managed by EugineBill [$nasUid] - $router->name";

        return [
            [
                'tip' => __('messages.vpn_step_1_tip'),
                'cmd' => "/system identity set name=\"$identity\""
            ],
            [
                'tip' => "Buat interface WireGuard lokal.",
                'cmd' => "/interface wireguard add name=wg-euginebill listen-port=13231 comment=\"$comment\""
            ],
            [
                'tip' => "Pasang IP Address pada tunnel.",
                'cmd' => "/ip address add address=$tunnelIp/30 interface=wg-euginebill comment=\"Tunnel IP\""
            ],
            [
                'tip' => "Tambahkan VPS sebagai Peer (Gerbang Utama).",
                'cmd' => "/interface wireguard peers add interface=wg-euginebill public-key=\"$vpsPubKey\" endpoint-address=$vps endpoint-port=51820 allowed-address=0.0.0.0/0 persistent-keepalive=25s comment=\"EugineBill VPS\""
            ],
            [
                'tip' => "Ambil Public Key MikroTik Anda untuk dimasukkan ke Dashboard (PENTING!).",
                'cmd' => "/interface wireguard print"
            ],
            [
                'tip' => "Firewall Security for ROS v7 API.",
                'cmd' => "/ip firewall filter add chain=input protocol=tcp dst-port=8728,8729 src-address=192.168.0.0/16 comment=\"Managed by EugineBill [API-V7]\" place-before=0"
            ],
            [
                'tip' => "Isolir Layer: Blokir trafik pelanggan menunggak di ROS v7.",
                'cmd' => "/ip firewall filter add chain=forward action=drop src-address-list=EB-ISOLIR comment=\"Managed by EugineBill [ISOLIR-V7]\" place-before=0"
            ],
            [
                'tip' => "NAT Masquerade for WireGuard tunnel.",
                'cmd' => "/ip firewall nat add chain=srcnat action=masquerade out-interface=wg-euginebill comment=\"Managed by EugineBill [NAT-V7]\""
            ]
        ];
    }

    /**
     * Restart Docker Container (Physical trigger)
     */
    protected function restartVpnContainer()
    {
        if (app()->environment('production')) {
            shell_exec('docker restart euginebill-vpn 2>&1');
        }
    }

    /**
     * Physical check via ICMP (Third-layer fallback)
     */
    protected function ping($ip)
    {
        if (!$ip) return false;
        $cmd = PHP_OS_FAMILY === 'Windows' ? "ping -n 1 -w 500 $ip" : "ping -c 1 -W 1 $ip";
        exec($cmd, $output, $result);
        return $result === 0;
    }

    /**
     * Log failure (Internal error tracking)
     */
    protected function logFailure($router, $message, $exception = null)
    {
        \Illuminate\Support\Facades\Log::error("VPN Service Error [$router->id]: $message", [
            'exception' => $exception ? $exception->getMessage() : null
        ]);
    }

    /**
     * Assign a unique tunnel IP (192.168.100.x)
     */
    protected function assignTunnelIp(Router $router)
    {
        if ($router->vpn_ip) return $router->vpn_ip;

        $lastIp = Router::whereNotNull('vpn_ip')->where('vpn_ip', 'LIKE', $this->baseSubnet . '.%')
            ->get()
            ->map(fn($r) => (int) str_replace($this->baseSubnet . '.', '', $r->vpn_ip))
            ->max() ?: 1;

        return $this->baseSubnet . '.' . ($lastIp + 1);
    }
}
