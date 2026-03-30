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
    protected $baseSubnet = '192.168.100';

    public function __construct()
    {
        $this->vpsPublicIp = env('VPN_PUBLIC_IP', '46.250.230.102');
        $this->vpsWgPublicKey = env('VPN_WG_PUBLIC_KEY');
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
        // 1. Connect to Mikrotik to get its Public Key
        $mikrotik = new MikrotikService();
        $mikrotik->setRouter($router);
        
        if (!$mikrotik->connect()) {
            throw new \Exception("Could not connect to Mikrotik API to provision WireGuard.");
        }

        // 2. Push WG Config to Mikrotik
        $result = $mikrotik->setupWireGuard($this->vpsPublicIp, $this->vpsWgPublicKey, $tunnelIp);
        
        if (!$result || !isset($result['public_key'])) {
            throw new \Exception("Failed to setup WireGuard on Mikrotik.");
        }

        // 3. Update Router Model
        $router->update([
            'vpn_protocol' => 'wireguard',
            'vpn_ip' => $tunnelIp,
            'vpn_status' => 'linked',
            'vpn_details' => [
                'mikrotik_pubkey' => $result['public_key'],
                'vps_pubkey' => $this->vpsWgPublicKey,
                'endpoint' => $this->vpsPublicIp . ':51820'
            ]
        ]);

        // 4. Sync to Host Filesystem (wg0.conf)
        $this->syncWgConfig();

        return true;
    }

    /**
     * L2TP PROVISIONING (For ROS v6)
     */
    protected function provisionL2tp(Router $router, $tunnelIp)
    {
        $username = "node_" . $router->id;
        $password = Str::random(16);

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
            'vpn_status' => $router->has_public_ip ? 'linked' : 'pending',
            'vpn_details' => [
                'username' => $username,
                'password' => $password,
                'server' => $this->vpsPublicIp
            ]
        ]);

        // Sync to Host Filesystem (chap-secrets)
        $this->syncVpnSecrets();

        return true;
    }

    /**
     * @deprecated Use provisionL2tp
     */
    protected function provisionSstp(Router $router, $tunnelIp)
    {
        return $this->provisionL2tp($router, $tunnelIp);
    }

    /**
     * SYNC: Write chap-secrets from all linked routers
     */
    public function syncVpnSecrets()
    {
        $routers = Router::whereIn('vpn_protocol', ['sstp', 'l2tp'])->where('vpn_status', 'linked')->get();
        $content = "# Managed by EugineBill Central\n";
        
        // Add default admin from .env
        $adminUser = env('VPN_USER', 'admin');
        $adminPass = env('VPN_PASS', 'admin123');
        $content .= "\"$adminUser\" * \"$adminPass\" *\n";

        foreach ($routers as $r) {
            $details = $r->vpn_details;
            if (isset($details['username']) && isset($details['password'])) {
                $content .= "\"{$details['username']}\" * \"{$details['password']}\" {$r->vpn_ip}\n";
            }
        }

        $path = base_path('vpn/sstp/chap-secrets');
        File::ensureDirectoryExists(dirname($path));
        File::put($path, $content);
        
        $this->restartVpnContainer();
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
        File::ensureDirectoryExists(dirname($path));
        File::put($path, $content);

        $this->restartVpnContainer();
    }

    /**
     * GENERATE MIKROTIK SCRIPT (For ROS v6 NAT)
     */
    public function generateMikrotikScript(Router $router)
    {
        if ($router->vpn_protocol !== 'l2tp' && $router->vpn_protocol !== 'sstp') return [];

        $details = $router->vpn_details;
        $user = $details['username'] ?? 'temp';
        $pass = $details['password'] ?? 'temp';
        $vps = $this->vpsPublicIp;
        $radiusIp = $this->baseSubnet . '.1'; // The VPN Gateway / Radius IP
        $radiusSecret = env('RADIUS_NAS_SECRET', 'testing123');
        
        $nasUid = "NAS-" . str_pad($router->id, 3, '0', STR_PAD_LEFT);
        $identity = "EB-" . strtoupper(Str::slug($router->name));
        $comment = "Managed by EugineBill [$nasUid] - $router->name";

        return [
            [
                'tip' => __('messages.vpn_step_1_tip'),
                'cmd' => "/system identity set name=\"$identity\""
            ],
            [
                'tip' => __('messages.vpn_step_2_tip'),
                'cmd' => "/interface l2tp-client add name=l2tp-euginebill connect-to=$vps user=$user password=$pass profile=default-encryption add-default-route=no comment=\"$comment\""
            ],
            [
                'tip' => __('messages.vpn_step_3_tip'),
                'cmd' => "/radius add address=$radiusIp secret=\"$radiusSecret\" service=ppp,hotspot timeout=2s comment=\"EugineBill-Radius\""
            ],
            [
                'tip' => __('messages.vpn_step_4_tip'),
                'cmd' => "/ppp aaa set use-radius=yes interim-update=2m"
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
