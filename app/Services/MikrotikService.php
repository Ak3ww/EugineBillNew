<?php

namespace App\Services;

use RouterOS\Client;
use RouterOS\Query;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Models\IntegrationSetting;

class MikrotikService
{
    protected $client;
    protected $connected = false;

    protected $currentRouter;

    public function __construct(?array $config = null)
    {
        if ($config) {
            $this->connectWithConfig($config);
        } else {
            // Default to the first active Router if available
            try {
                $defaultRouter = \App\Models\Router::where('is_active', true)->first();
                if ($defaultRouter) {
                    $this->setRouter($defaultRouter);
                }
            } catch (\Exception $e) {
                // Ignore if migration hasn't run yet
                $this->connected = false;
            }
        }
    }

    public function setRouter(\App\Models\Router $router, int $timeout = 3)
    {
        $this->currentRouter = $router;
        
        if (!$router->is_active) {
            $this->connected = false;
            return $this;
        }

        $targetHost = $this->getTargetHost($router);

        return $this->connectWithConfig([
            'host' => $targetHost,
            'username' => $router->username,
            'password' => $router->password,
            'port' => $router->port,
        ], $timeout);
    }

    /**
     * CENTRALIZED IP RESOLVER (v24.144)
     * Prioritizes VPN/Tunnel IP if physical IP is likely unreachable.
     */
    public function getTargetHost(?\App\Models\Router $router = null): string
    {
        $router = $router ?? $this->currentRouter;
        if (!$router) return '127.0.0.1';

        // ✨ UPGRADE: VPN-Aware Routing
        if ($router->vpn_ip && in_array($router->vpn_status, ['connected', 'linked', 'pending'])) {
            return $router->vpn_ip;
        }

        return $router->host;
    }

    public $lastError = null;

    protected function connectWithConfig(array $config, int $timeout = 10)
    {
        try {
            if ($this->client) {
                $this->client = null;
            }

            $this->client = new Client([
                'host' => $config['host'],
                'user' => $config['username'],
                'pass' => $config['password'],
                'port' => (int) ($config['port'] ?? 8728),
                'timeout' => $timeout,
                'socket_timeout' => $timeout,
            ]);
            $this->connected = true;
            $this->lastError = null;
        } catch (\Exception $e) {
            Log::error('Mikrotik connection failed: ' . $e->getMessage());
            $this->lastError = $e->getMessage();
            $this->connected = false;
        }

        return $this;
    }

    public function getCurrentRouter()
    {
        return $this->currentRouter;
    }
    
    public function getClient()
    {
        return $this->client;
    }
    
    public function connect()
    {
        return $this->connected;
    }
    
    public function getSystemIdentity()
    {
        if (!$this->connected) {
            return null;
        }

        try {
            $query = new Query('/system/identity/print');
            $result = $this->client->query($query)->read();
            return $result[0]['name'] ?? null;
        } catch (\Exception $e) {
            Log::error('Failed to get system identity: ' . $e->getMessage());
            return null;
        }
    }

    public function isConnected()
    {
        return $this->connected;
    }

    /**
     * DETECT HARDWARE & VERSION
     * Returns normalized version info for logic routing.
     */
    public function detectHardware()
    {
        if (!$this->connected) return null;

        try {
            $resource = $this->getSystemResource();
            if (!$resource) return null;

            $versionStr = $resource['version'] ?? '6.0';
            $isV7 = (int) substr($versionStr, 0, 1) >= 7;

            return [
                'version' => $versionStr,
                'is_v7' => $isV7,
                'architecture' => $resource['architecture-name'] ?? 'unknown',
                'board' => $resource['board-name'] ?? 'unknown',
            ];
        } catch (\Exception $e) {
            Log::error('Hardware detection failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * PROVISION WIREGUARD (For ROS v7)
     * Auto-creates interface, sets IP, and adds Peer.
     */
    public function setupWireGuard(string $vpsPublicIp, string $vpsPublicKey, string $tunnelIp)
    {
        if (!$this->connected) return false;

        try {
            // 1. Create WireGuard Interface
            $addIfQuery = new Query('/interface/wireguard/add');
            $addIfQuery->equal('name', 'wg-euginebill');
            $addIfQuery->equal('listen-port', '13231');
            $addIfQuery->equal('comment', 'Managed by EugineBill Central');
            $this->client->query($addIfQuery)->read();

            // 2. Get Public Key from Mikrotik
            $getIfQuery = new Query('/interface/wireguard/print');
            $getIfQuery->where('name', 'wg-euginebill');
            $res = $this->client->query($getIfQuery)->read();
            $mikrotikPublicKey = $res[0]['public-key'] ?? null;

            if (!$mikrotikPublicKey) throw new \Exception("Failed to retrieve WireGuard Public Key from Mikrotik");

            // 3. Add IP Address to Interface
            $addIpQuery = new Query('/ip/address/add');
            $addIpQuery->equal('address', $tunnelIp . '/30');
            $addIpQuery->equal('interface', 'wg-euginebill');
            $addIpQuery->equal('comment', 'VPN Tunnel to EugineBill VPS');
            $this->client->query($addIpQuery)->read();

            // 4. Add VPS as Peer
            $addPeerQuery = new Query('/interface/wireguard/peers/add');
            $addPeerQuery->equal('interface', 'wg-euginebill');
            $addPeerQuery->equal('public-key', $vpsPublicKey);
            $addPeerQuery->equal('endpoint-address', $vpsPublicIp);
            $addPeerQuery->equal('endpoint-port', '51820');
            $addPeerQuery->equal('allowed-address', '0.0.0.0/0');
            $addPeerQuery->equal('persistent-keepalive', '25s');
            $addPeerQuery->equal('comment', 'EugineBill VPS Gateway');
            $this->client->query($addPeerQuery)->read();

            return ['public_key' => $mikrotikPublicKey];
        } catch (\Exception $e) {
            Log::error('WireGuard Provisioning Failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * PROVISION L2TP (For ROS v6/Legacy)
     */
    public function setupL2TP(string $vpsPublicIp, string $vpnUser, string $vpnPass)
    {
        if (!$this->connected) return false;

        try {
            // 1. Create L2TP Client
            $query = new Query('/interface/l2tp-client/add');
            $query->equal('name', 'l2tp-euginebill');
            $query->equal('connect-to', $vpsPublicIp);
            $query->equal('user', $vpnUser);
            $query->equal('password', $vpnPass);
            $query->equal('profile', 'default-encryption');
            $query->equal('add-default-route', 'no');
            $query->equal('comment', 'Managed by EugineBill Central');
            $this->client->query($query)->read();

            return true;
        } catch (\Exception $e) {
            Log::error('L2TP Provisioning Failed: ' . $e->getMessage());
            return false;
        }
    }

    // setupSSTP has been removed as part of the move to L2TP.

    /**
     * PING TARGET (For Signal Heartbeat)
     */
    public function ping(string $host, int $count = 1)
    {
        if (!$this->connected) return false;

        try {
            $query = new Query('/ping');
            $query->equal('address', $host);
            $query->equal('count', (string)$count);
            $res = $this->client->query($query)->read();

            if (!empty($res) && isset($res[0]['received']) && $res[0]['received'] > 0) {
                return (int) ($res[0]['avg-rr'] ?? 1);
            }
            return false;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function configureRadius(string $radiusIp, string $radiusSecret = 'testing123', int $radiusPort = 1812): bool
    {
        if (!$this->connected) return false;

        try {
            // 1. Cek apakah RADIUS dengan IP ini sudah ada
            $checkQuery = new Query('/radius/print');
            $checkQuery->where('address', $radiusIp);
            $existing = $this->client->query($checkQuery)->read();

            if (!empty($existing)) {
                // Sudah ada - pastikan dia aktif dan secret-nya benar
                $radiusId = $existing[0]['.id'];
                $setQuery = new Query('/radius/set');
                $setQuery->equal('.id', $radiusId);
                $setQuery->equal('secret', $radiusSecret);
                $setQuery->equal('service', 'ppp');
                $setQuery->equal('timeout', '5s');
                $setQuery->equal('disabled', 'no');
                $this->client->query($setQuery)->read();
                Log::info("RADIUS updated on Mikrotik: {$radiusIp}");
            } else {
                // Belum ada - tambahkan baru
                $addQuery = new Query('/radius/add');
                $addQuery->equal('address', $radiusIp);
                $addQuery->equal('secret', $radiusSecret);
                $addQuery->equal('service', 'ppp');
                $addQuery->equal('authentication-port', (string)$radiusPort);
                $addQuery->equal('accounting-port', '1813');
                $addQuery->equal('timeout', '5000'); // 5 detik timeout
                $addQuery->equal('comment', 'EugineBill RADIUS Server');
                $this->client->query($addQuery)->read();
                Log::info("RADIUS added to Mikrotik: {$radiusIp}");
            }

            // 2. Aktifkan RADIUS untuk service PPP (PPPoE) di /ppp/aaa + Stabilisasi interim
            try {
                $aaaQuery = new Query('/ppp/aaa/set');
                $aaaQuery->equal('use-radius', 'yes');
                $aaaQuery->equal('interim-update', '2m'); // PENTING: Mencegah RADIUS putus-putus
                $this->client->query($aaaQuery)->read();
                Log::info("PPP AAA RADIUS enabled on Mikrotik with interim-update 2m.");
            } catch (\Exception $e) {
                // Non-fatal - RouterOS v7 auto-enable saat RADIUS ada
                Log::warning("Could not set /ppp/aaa use-radius (non-fatal): " . $e->getMessage());
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to configure RADIUS on Mikrotik: ' . $e->getMessage());
            return false;
        }
    }

    // ==================== PPPoE Management ====================

    public function createPPPoESecret($data)
    {
        if (!$this->connected) {
            return false;
        }

        try {
            $query = new Query('/ppp/secret/add');
            $query->equal('name', $data['username']);
            $query->equal('password', $data['password']);
            $query->equal('service', 'pppoe');
            $query->equal('profile', $data['profile'] ?? 'default');
            
            if (isset($data['local_address'])) {
                $query->equal('local-address', $data['local_address']);
            }
            
            if (isset($data['remote_address'])) {
                $query->equal('remote-address', $data['remote_address']);
            }
            
            $query->equal('comment', $data['comment'] ?? '');

            $response = $this->client->query($query)->read();
            
            Log::info('PPPoE Secret created', ['username' => $data['username']]);
            return $response;
        } catch (\Exception $e) {
            Log::error('Failed to create PPPoE secret: ' . $e->getMessage());
            return false;
        }
    }

    public function updatePPPoESecret($username, $data)
    {
        if (!$this->connected) {
            return false;
        }

        try {
            // Find secret ID
            $query = new Query('/ppp/secret/print');
            $query->where('name', $username);
            $secrets = $this->client->query($query)->read();

            if (empty($secrets)) {
                return false;
            }

            $secretId = $secrets[0]['.id'];

            // Update secret
            $query = new Query('/ppp/secret/set');
            $query->equal('.id', $secretId);
            
            if (isset($data['password'])) {
                $query->equal('password', $data['password']);
            }
            
            if (isset($data['profile'])) {
                $query->equal('profile', $data['profile']);
            }
            
            if (isset($data['comment'])) {
                $query->equal('comment', $data['comment']);
            }
            
            if (isset($data['disabled'])) {
                $query->equal('disabled', $data['disabled'] ? 'yes' : 'no');
            }

            $this->client->query($query)->read();
            
            Log::info('PPPoE Secret updated', ['username' => $username]);
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to update PPPoE secret: ' . $e->getMessage());
            return false;
        }
    }

    public function getSinglePPPoESecret($username)
    {
        if (!$this->connected) {
            return null;
        }

        try {
            $query = new Query('/ppp/secret/print');
            $query->where('name', $username);
            // Limit to 1, and fetch full properties because it's only 1 row! No lag.
            $query->equal('.proplist', '.id,name,password,service,profile,local-address,remote-address,comment,disabled,caller-id');
            $secrets = $this->client->query($query)->read();

            if (empty($secrets)) {
                return null;
            }

            return $secrets[0];
        } catch (\Exception $e) {
            Log::error('Failed to get single PPPoE secret: ' . $e->getMessage());
            return null;
        }
    }

    public function deletePPPoESecret($username)
    {
        if (!$this->connected) {
            return false;
        }

        try {
            $query = new Query('/ppp/secret/print');
            $query->where('name', $username);
            $secrets = $this->client->query($query)->read();

            if (empty($secrets)) {
                return false;
            }

            $secretId = $secrets[0]['.id'];

            $query = new Query('/ppp/secret/remove');
            $query->equal('.id', $secretId);
            $this->client->query($query)->read();
            
            Log::info('PPPoE Secret deleted', ['username' => $username]);
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to delete PPPoE secret: ' . $e->getMessage());
            return false;
        }
    }

    public function getPPPoEActive()
    {
        if (!$this->connected) {
            return [];
        }

        try {
            $query = new Query('/ppp/active/print');
            // Bypass PHP Parser loop bug over IPsec VPN with strict proplist
            $query->equal('.proplist', '.id,name,address,uptime,caller-id,service');
            $active = $this->client->query($query)->read();
            
            return collect($active)->map(function ($session) {
                return [
                    'id' => $session['.id'] ?? null,
                    'name' => $session['name'] ?? null,
                    'address' => $session['address'] ?? null,
                    'uptime' => $session['uptime'] ?? null,
                    'caller_id' => $session['caller-id'] ?? null,
                    'service' => $session['service'] ?? null,
                ];
            })->toArray();
        } catch (\Exception $e) {
            $this->client = null;
            $this->connected = false;
            Log::error('Failed to get PPPoE active: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * SHADOW_CACHE (v24.143) - Reduces load for 200+ users
     */
    public function getPPPoEActiveCached()
    {
        if (!$this->currentRouter) return [];
        $key = "mikrotik_active_pppoe_{$this->currentRouter->id}";
        return Cache::remember($key, 60, function() {
            return $this->getPPPoEActive();
        });
    }

    public function disconnectPPPoE($username)
    {
        if (!$this->connected) {
            return false;
        }

        try {
            $query = new Query('/ppp/active/print');
            $query->where('name', $username);
            $active = $this->client->query($query)->read();

            if (empty($active)) {
                return false;
            }

            $sessionId = $active[0]['.id'];

            $query = new Query('/ppp/active/remove');
            $query->equal('.id', $sessionId);
            $this->client->query($query)->read();
            
            Log::info('PPPoE disconnected', ['username' => $username]);
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to disconnect PPPoE: ' . $e->getMessage());
            return false;
        }
    }

    // ==================== Profile Management ====================

    public function createPPPoEProfile($data)
    {
        if (!$this->connected) {
            return false;
        }

        try {
            $query = new Query('/ppp/profile/add');
            $query->equal('name', $data['name']);
            $query->equal('local-address', $data['local_address'] ?? 'pool-pppoe');
            $query->equal('remote-address', $data['remote_address'] ?? 'pool-pppoe');
            
            if (isset($data['rate_limit'])) {
                $query->equal('rate-limit', $data['rate_limit']);
            }

            $this->client->query($query)->read();
            
            Log::info('PPPoE Profile created', ['name' => $data['name']]);
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to create PPPoE profile: ' . $e->getMessage());
            return false;
        }
    }

    // ==================== Hotspot Management ====================

    public function createHotspotUser($data)
    {
        if (!$this->connected) {
            return false;
        }

        try {
            $query = new Query('/ip/hotspot/user/add');
            $query->equal('name', $data['username']);
            $query->equal('password', $data['password']);
            $query->equal('profile', $data['profile']);
            
            if (isset($data['limit_uptime'])) {
                $query->equal('limit-uptime', $data['limit_uptime']);
            }
            
            if (isset($data['limit_bytes_total'])) {
                $query->equal('limit-bytes-total', $data['limit_bytes_total']);
            }
            
            if (isset($data['comment'])) {
                $query->equal('comment', $data['comment']);
            }

            $response = $this->client->query($query)->read();
            return $response;
        } catch (\Exception $e) {
            Log::error('Failed to create Hotspot user: ' . $e->getMessage());
            return false;
        }
    }

    public function updateHotspotUser($username, $data)
    {
        if (!$this->connected) return false;

        try {
            $query = new Query('/ip/hotspot/user/print');
            $query->where('name', $username);
            $users = $this->client->query($query)->read();

            if (empty($users)) return false;

            $userId = $users[0]['.id'];
            $query = new Query('/ip/hotspot/user/set');
            $query->equal('.id', $userId);
            
            if (isset($data['comment'])) {
                $query->equal('comment', $data['comment']);
            }
            if (isset($data['disabled'])) {
                $query->equal('disabled', $data['disabled'] ? 'yes' : 'no');
            }

            $this->client->query($query)->read();
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to update Hotspot user: ' . $e->getMessage());
            return false;
        }
    }

    public function getSingleHotspotUser($username)
    {
        if (!$this->connected) return null;

        try {
            $query = new Query('/ip/hotspot/user/print');
            $query->where('name', $username);
            $query->equal('.proplist', '.id,name,password,profile,limit-uptime,limit-bytes-total,comment,disabled');
            $users = $this->client->query($query)->read();

            return !empty($users) ? $users[0] : null;
        } catch (\Exception $e) {
            Log::error('Failed to get single Hotspot user: ' . $e->getMessage());
            return null;
        }
    }

    public function getHotspotActive()
    {
        if (!$this->connected) {
            return [];
        }

        try {
            $query = new Query('/ip/hotspot/active/print');
            $active = $this->client->query($query)->read();
            
            return collect($active)->map(function ($session) {
                return [
                    'id' => $session['.id'] ?? null,
                    'user' => $session['user'] ?? null,
                    'address' => $session['address'] ?? null,
                    'mac_address' => $session['mac-address'] ?? null,
                    'uptime' => $session['uptime'] ?? null,
                    'bytes_in' => $session['bytes-in'] ?? 0,
                    'bytes_out' => $session['bytes-out'] ?? 0,
                ];
            })->toArray();
        } catch (\Exception $e) {
            $this->client = null;
            $this->connected = false;
            Log::error('Failed to get hotspot active: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * SHADOW_CACHE (v24.143) - Reduces load for 200+ users
     */
    public function getHotspotActiveCached()
    {
        if (!$this->currentRouter) return [];
        $key = "mikrotik_active_hotspot_{$this->currentRouter->id}";
        return Cache::remember($key, 60, function() {
            return $this->getHotspotActive();
        });
    }

    // ==================== Monitoring ====================

    public function getSystemResource()
    {
        if (!$this->connected) {
            return null;
        }

        try {
            $query = new Query('/system/resource/print');
            $resource = $this->client->query($query)->read();
            
            return $resource[0] ?? null;
        } catch (\Exception $e) {
            Log::error('Failed to get system resource: ' . $e->getMessage());
            return null;
        }
    }

    public function getInterfaces()
    {
        if (!$this->connected) {
            return [];
        }

        try {
            $query = new Query('/interface/print');
            return $this->client->query($query)->read();
        } catch (\Exception $e) {
            Log::error('Failed to get interfaces: ' . $e->getMessage());
            return [];
        }
    }

    public function getTrafficStats($interface = 'ether1')
    {
        if (!$this->connected) {
            return null;
        }

        try {
            $query = new Query('/interface/print');
            $query->where('name', $interface);
            $result = $this->client->query($query)->read();
            
            if (empty($result)) {
                return null;
            }

            return [
                'rx_bytes' => $result[0]['rx-byte'] ?? 0,
                'tx_bytes' => $result[0]['tx-byte'] ?? 0,
                'rx_packets' => $result[0]['rx-packet'] ?? 0,
                'tx_packets' => $result[0]['tx-packet'] ?? 0,
            ];
        } catch (\Exception $e) {
            Log::error('Failed to get traffic stats: ' . $e->getMessage());
            return null;
        }
    }

    // ==================== Sync Methods ====================

    // ===================== COUNT METHODS (Ultra Lightweight) =====================

    /**
     * Count PPPoE Secrets - fresh connection, no data fetch
     */
    public function countPPPoESecrets(): int
    {
        return $this->countEndpoint('/ppp/secret/print', 'PPPoE secrets');
    }

    /**
     * Count PPPoE Profiles - fresh connection, no data fetch
     */
    public function countPPPoEProfiles(): int
    {
        return $this->countEndpoint('/ppp/profile/print', 'PPPoE profiles');
    }

    /**
     * Count Hotspot Users - fresh connection, no data fetch
     */
    public function countHotspotUsers(): int
    {
        return $this->countEndpoint('/ip/hotspot/user/print', 'Hotspot users');
    }

    /**
     * Count Hotspot Profiles - fresh connection, no data fetch
     */
    public function countHotspotProfiles(): int
    {
        return $this->countEndpoint('/ip/hotspot/user/profile/print', 'Hotspot profiles');
    }

    /**
     * Generic count-only method using a fresh Client instance
     * This avoids socket stream collisions when calling multiple endpoints
     */
    protected function countEndpoint(string $path, string $label): int
    {
        if (!$this->currentRouter) return 0;

        $key = "mikrotik_count_" . md5($path . $this->currentRouter->id);
        $force = request()->has('force');

        if ($force) {
            \Illuminate\Support\Facades\Cache::forget($key);
        }

        // Increased TTL to 600s (10 minutes) for dashboard snappiness
        return \Illuminate\Support\Facades\Cache::remember($key, 600, function() use ($path, $label) {
            try {
                $targetHost = $this->getTargetHost();
                
                $freshClient = new Client([
                    'host'           => $targetHost,
                    'user'           => $this->currentRouter->username,
                    'pass'           => $this->currentRouter->password,
                    'port'           => (int) $this->currentRouter->port,
                    'timeout'        => 5, // Tighter timeout for stats
                    'socket_timeout' => 5,
                ]);

                $query = new Query($path);
                // .proplist with only .id = minimal data transfer, just enough to count
                $query->equal('.proplist', '.id');
                $result = $freshClient->query($query)->read();
                $freshClient = null; // release connection immediately
                return is_array($result) ? count($result) : 0;
            } catch (\Exception $e) {
                Log::warning("Count $label failed (non-critical): " . $e->getMessage());
                return 0;
            }
        });
    }

    /**
     * Get all PPPoE Secrets from Mikrotik
     * NOTE: Called only during Import Preview, NOT dashboard (dashboard uses countPPPoESecrets)
     */
    public function getPPPoESecrets()
    {
        if (!$this->connected || !$this->client) {
            return [];
        }

        try {
            $query = new Query('/ppp/secret/print');
            // Include 'comment' for Full Name detection - safe here because only called in Preview, not Dashboard
            $query->equal('.proplist', '.id,name,password,service,profile,disabled,comment');
            $secrets = $this->client->query($query)->read();
            
            return collect($secrets)->map(function ($secret) {
                return [
                    'id'             => $secret['.id'] ?? null,
                    'name'           => $secret['name'] ?? null,
                    'password'       => $secret['password'] ?? null,
                    'service'        => $secret['service'] ?? 'pppoe',
                    'profile'        => $secret['profile'] ?? 'default',
                    'local_address'  => $secret['local-address'] ?? null,
                    'remote_address' => $secret['remote-address'] ?? null,
                    'comment'        => $secret['comment'] ?? '',  // Raw Mikrotik comment for Full Name parsing
                    'disabled'       => ($secret['disabled'] ?? 'false') === 'true',
                ];
            })->toArray();
        } catch (\Exception $e) {
            $this->client = null;
            $this->connected = false;
            Log::error('Failed to get PPPoE secrets: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get all PPPoE Profiles from Mikrotik
     */
    public function getPPPoEProfiles()
    {
        if (!$this->connected || !$this->client) {
            return [];
        }

        try {
            $query = new Query('/ppp/profile/print');
            // Safe properties, do not request address-list, parent-queue or others that may timeout
            $query->equal('.proplist', '.id,name,rate-limit,only-one,default');
            $profiles = $this->client->query($query)->read();
            
            return collect($profiles)->map(function ($profile) {
                return [
                    'id' => $profile['.id'] ?? null,
                    'name' => $profile['name'] ?? null,
                    'local_address' => $profile['local-address'] ?? null,
                    'remote_address' => $profile['remote-address'] ?? null,
                    'rate_limit' => $profile['rate-limit'] ?? null,
                    'only_one' => $profile['only-one'] ?? 'default',
                ];
            })->toArray();
        } catch (\Exception $e) {
            $this->client = null;
            $this->connected = false;
            Log::error('Failed to get PPPoE profiles: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get all Hotspot Users from Mikrotik
     */
    public function getHotspotUsers()
    {
        if (!$this->connected || !$this->client) {
            return [];
        }

        try {
            $query = new Query('/ip/hotspot/user/print');
            $query->equal('.proplist', '.id,name,password,profile,limit-uptime,limit-bytes-total,disabled');
            $users = $this->client->query($query)->read();
            
            return collect($users)->map(function ($user) {
                return [
                    'id' => $user['.id'] ?? null,
                    'name' => $user['name'] ?? null,
                    'password' => $user['password'] ?? null,
                    'profile' => $user['profile'] ?? 'default',
                    'limit_uptime' => $user['limit-uptime'] ?? null,
                    'limit_bytes_total' => $user['limit-bytes-total'] ?? null,
                    'disabled' => ($user['disabled'] ?? 'false') === 'true',
                    'comment' => $this->clone_username_fallback($user),
                ];
            })->toArray();
        } catch (\Exception $e) {
            $this->client = null;
            $this->connected = false;
            Log::error('Failed to get Hotspot users: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get all Hotspot Profiles from Mikrotik
     */
    public function getHotspotProfiles()
    {
        if (!$this->connected) {
            return [];
        }

        try {
            $query = new Query('/ip/hotspot/user/profile/print');
            $query->equal('.proplist', '.id,name,rate-limit,shared-users');
            $profiles = $this->client->query($query)->read();
            
            return collect($profiles)->map(function ($profile) {
                return [
                    'id' => $profile['.id'] ?? null,
                    'name' => $profile['name'] ?? null,
                    'rate_limit' => $profile['rate-limit'] ?? null,
                    'shared_users' => $profile['shared-users'] ?? 1,
                ];
            })->toArray();
        } catch (\Exception $e) {
            $this->client = null;
            $this->connected = false;
            Log::error('Failed to get Hotspot profiles: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Fallback to parse username when comment is stripped
     */
    protected function clone_username_fallback($data)
    {
        if (isset($data['comment']) && !empty($data['comment'])) return $data['comment'];
        return isset($data['name']) ? $data['name'] : '';
    }

    public function getIPPools()
    {
        if (!$this->connected || !$this->client) return [];
        try {
            $query = new Query('/ip/pool/print');
            $query->equal('.proplist', '.id,name,ranges');
            return $this->client->query($query)->read();
        } catch (\Exception $e) {
            Log::error('Failed to get IP pools: ' . $e->getMessage());
            return [];
        }
    }

    public function getIPAddresses()
    {
        if (!$this->connected || !$this->client) return [];
        try {
            $query = new Query('/ip/address/print');
            $query->equal('.proplist', '.id,address,interface,comment');
            return $this->client->query($query)->read();
        } catch (\Exception $e) {
            Log::error('Failed to get IP addresses: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Parse rate limit string to get speed in Mbps
     * Format: "10M/10M" or "10M" or "10240k/10240k"
     */
    public function parseRateLimit($rateLimit)
    {
        if (empty($rateLimit)) {
            return ['upload' => 0, 'download' => 0];
        }

        $parts = explode('/', $rateLimit);
        $upload = $this->parseSpeed($parts[0] ?? '0');
        $download = $this->parseSpeed($parts[1] ?? $parts[0] ?? '0');

        return ['upload' => $upload, 'download' => $download];
    }

    /**
     * Parse speed string to Mbps
     */
    private function parseSpeed($speed)
    {
        $speed = strtolower(trim($speed));
        
        if (strpos($speed, 'g') !== false) {
            return (float) str_replace(['g', 'G'], '', $speed) * 1000;
        } elseif (strpos($speed, 'm') !== false) {
            return (float) str_replace(['m', 'M'], '', $speed);
        } elseif (strpos($speed, 'k') !== false) {
            return (float) str_replace(['k', 'K'], '', $speed) / 1024;
        }
        
        return (float) $speed / 1048576; // bytes to Mbps
    }

    /**
     * DEPLOY NETWATCH FALLBACK
     * Monitors Radius IP and toggles PPP AAA 'use-radius' automatically.
     */
    public function deployNetwatchFallback(string $radiusIp): bool
    {
        if (!$this->connected) return false;

        try {
            // 1. Remove existing Netwatch if any
            $query = new Query('/tool/netwatch/print');
            $query->where('comment', 'EugineBill-Radius-Watchdog');
            $existing = $this->client->query($query)->read();

            if (!empty($existing)) {
                $remQuery = new Query('/tool/netwatch/remove');
                $remQuery->equal('.id', $existing[0]['.id']);
                $this->client->query($remQuery)->read();
            }

            // 2. Add fresh Netwatch with Up/Down scripts
            $addQuery = new Query('/tool/netwatch/add');
            $addQuery->equal('host', $radiusIp);
            $addQuery->equal('interval', '30s');
            $addQuery->equal('timeout', '2s');
            $addQuery->equal('comment', 'EugineBill-Radius-Watchdog');

            // ON DOWN: Switch to Local Auth (use-radius=no)
            $downScript = "/log warning \"RADIUS_NODE_DOWN: Switching to LOCAL-AUTH Fallback\"; /ppp aaa set use-radius=no";
            $addQuery->equal('down-script', $downScript);

            // ON UP: Switch back to Radius Auth (use-radius=yes)
            $upScript = "/log info \"RADIUS_NODE_UP: Restoring REMOTE-AUTH Protocol\"; /ppp aaa set use-radius=yes";
            $addQuery->equal('up-script', $upScript);

            $this->client->query($addQuery)->read();
            
            Log::info("Netwatch Fallback deployed to Mikrotik for IP: {$radiusIp}");
            return true;
        } catch (\Exception $e) {
            Log::error('Netwatch Deployment Failed: ' . $e->getMessage());
            return false;
        }
    }
}
