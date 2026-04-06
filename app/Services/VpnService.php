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
    protected $baseSubnet = '192.168.100';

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
        $details = $router->vpn_details;
        $username = $details['username'] ?? null;
        
        if (!$username) return ['status' => 'waiting', 'ip' => null];

        $session = $this->radius->getLatestVpnSession($username);
        
        if ($session) {
            return $session; // Already contains status, ip, and started_at
        }

        return ['status' => 'waiting', 'ip' => null];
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
        $existingDetails = $router->vpn_details;
        $password = $existingDetails['password'] ?? Str::random(16);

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
            'vpn_status' => 'pending', // Always start as pending until first phone-home
            'vpn_details' => [
                'username' => $username,
                'password' => $password,
                'server' => $this->vpsPublicIp
            ]
        ]);

        // Register to RADIUS (The most important part!)
        if ($this->radius->isEnabled()) {
            $this->radius->createUser($username, $password);
        }

        // Sync local secrets as fallback
        $this->syncVpnSecrets();

        return true;
    }

    /**
     * SYNC: Write chap-secrets from all linked routers
     */
    public function syncVpnSecrets()
    {
        // Now including pending and active routers so they can establish the first connection
        $routers = Router::where('vpn_protocol', 'l2tp')->whereIn('vpn_status', ['linked', 'pending', 'active'])->get();
        $chapFile = base_path('vpn/l2tp/chap-secrets');
        $content = "client  server  secret  IP addresses\n";
        
        // Always include default user
        $defaultUser = env('VPN_USER', 'euginedefault');
        $defaultPass = env('VPN_PASSWORD', 'euginesecret');
        $content .= "{$defaultUser}  *  \"{$defaultPass}\"  *\n";

        foreach ($routers as $router) {
            $user = "node_" . $router->id;
            
            // PERMANENT FIX: Save the vpn secret if missing, so it never changes again
            if (!$router->vpn_secret) {
                $router->vpn_secret = 'EB-' . Str::random(12);
                $router->save();
            }
            
            $pass = $router->vpn_secret;
            $content .= "{$user}  *  \"{$pass}\"  *\n";
        }

        try {
            File::ensureDirectoryExists(dirname($chapFile));
            File::put($chapFile, $content);
            // DO NOT RESTART THE CONTAINER! 
            // hwdsl2's run.sh overwrites chap-secrets on boot. pppd reads this file dynamically.
        } catch (\Exception $e) {
            Log::warning('Failed to sync VPN secrets (Permission/IO): ' . $e->getMessage());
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
        if ($router->vpn_protocol === 'wireguard') {
            return $this->generateWireGuardScript($router);
        }

        if ($router->vpn_protocol !== 'l2tp') return [];

        // Fix: Use vpn_secret and node_X to guarantee connection
        $user = "node_" . $router->id;
        
        // Ensure secret exists before generating script
        if (!$router->vpn_secret) {
            $router->vpn_secret = 'EB-' . Str::random(12);
            $router->save();
        }
        $pass = $router->vpn_secret;
        
        $vpsIp = $this->vpsPublicIp;
        $radiusIp = '192.168.42.1'; // hwdsl2 L2TP Gateway IP
        $radiusSecret = $this->radius->getNasSecret(); // Used literally for radius only
        $ipsecPsk = env('VPN_IPSEC_PSK', 'TestingEugine123');
        
        $nasUid = "NAS-" . str_pad($router->id, 3, '0', STR_PAD_LEFT);
        $identity = "EB-" . strtoupper(Str::slug($router->name));
        $comment = "Managed by EugineBill [$nasUid] - $router->name";

        // Remove any old managed connections first
        $script = "/interface l2tp-client remove [find name=\"l2tp-euginebill\"];\n";
        $script .= "/ip ipsec identity remove [find comment=\"Managed by EugineBill\"];\n";
        $script .= "/ip ipsec peer remove [find comment=\"Managed by EugineBill\"];\n";
        $script .= "/ip ipsec proposal remove [find comment=\"Managed by EugineBill\"];\n";
        $script .= "/ip ipsec profile remove [find comment=\"Managed by EugineBill\"];\n";
        
        // Setup explicit IPsec Profile & Proposal matching hwdsl2 Libreswan defaults
        $script .= "/ip ipsec profile add name=\"eb-profile\" dh-group=modp1024 enc-algorithm=aes-256,aes-128,3des hash-algorithm=sha1 comment=\"Managed by EugineBill\";\n";
        $script .= "/ip ipsec proposal add name=\"eb-proposal\" auth-algorithms=sha1 enc-algorithms=aes-256-cbc,aes-128-cbc,3des pfs-group=modp1024 comment=\"Managed by EugineBill\";\n";
        
        // Setup explicit IPsec Peer and Identity
        $script .= "/ip ipsec peer add name=\"eb-peer\" address=\"{$vpsIp}/32\" profile=\"eb-profile\" exchange-mode=main comment=\"Managed by EugineBill\";\n";
        $script .= "/ip ipsec identity add peer=\"eb-peer\" secret=\"{$ipsecPsk}\" generate-policy=port-strict comment=\"Managed by EugineBill\";\n";

        // Setup the L2TP connection manually (without use-ipsec=yes so it hooks into the explicit policy)
        $script .= "/interface l2tp-client add name=\"l2tp-euginebill\" connect-to=\"{$vpsIp}\" user=\"node_{$router->id}\" password=\"{$pass}\" allow=mschap2 keepalive-timeout=disabled use-peer-dns=no dial-on-demand=no disabled=no comment=\"Managed by EugineBill [NODE]\"";

        return [
            [
                'tip' => __('messages.vpn_step_1_tip', [], 'id') ?: "Ubah Nama Router Anda",
                'cmd' => "/system identity set name=\"$identity\""
            ],
            [
                'tip' => __('messages.vpn_step_2_tip', [], 'id') ?: "Konfigurasi IPsec dan L2TP Client",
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
                'tip' => __('messages.vpn_step_5_tip', [], 'id') ?: "Buka Akses API Mikrotik untuk Dashboard",
                'cmd' => "/ip service set api address=192.168.42.1 port=8728 disabled=no"
            ],
            [
                'tip' => "Firewall Security: Izinkan Dashboard memanggil API melalui jalur VPN.",
                'cmd' => "/ip firewall filter add chain=input protocol=tcp dst-port=8728,8729 src-address=192.168.0.0/16 comment=\"Managed by EugineBill [API]\""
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
