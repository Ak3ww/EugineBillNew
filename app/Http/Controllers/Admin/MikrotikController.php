<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\MikrotikService;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class MikrotikController extends Controller
{
    protected $mikrotik;

    public function __construct(MikrotikService $mikrotik)
    {
        $this->mikrotik = $mikrotik;
    }

    public function index(Request $request)
    {
        $routers = \App\Models\Router::where('is_active', true)->get();
        $selectedRouterId = $request->input('router_id');

        if (!$selectedRouterId && $routers->isNotEmpty()) {
            $selectedRouterId = $routers->first()->id;
        }

        if ($selectedRouterId) {
            $routerModel = \App\Models\Router::find($selectedRouterId);
            if ($routerModel) {
                $this->mikrotik->setRouter($routerModel);
            }
        }

        $connected = $this->mikrotik->isConnected();
        
        if (!$connected) {
            return view('admin.mikrotik.index', [
                'routers' => $routers,
                'selectedRouterId' => $selectedRouterId,
                'routerName' => $this->mikrotik->getCurrentRouter()?->name ?? 'Default NAS',
                'connected' => false,
                'error' => 'API Error: ' . ($this->mikrotik->lastError ?? 'Connection Timeout atau kredensial salah.'),
                'pppoeActive' => [],
                'hotspotActive' => [],
                'systemResource' => null,
                'interfaces' => [],
                'stats' => [
                    'pppoe_online' => 0,
                    'hotspot_online' => 0,
                    'total_online' => 0,
                    'cpu_load' => 0,
                    'memory_usage' => 0,
                    'uptime' => 'N/A',
                ],
            ]);
        }

        // Fetch Data using SHADOW_CACHE (optimized for 200+ users)
        $pppoeRaw = $this->mikrotik->getPPPoEActiveCached();
        $hotspotRaw = $this->mikrotik->getHotspotActiveCached();
        $systemResource = $this->mikrotik->getSystemResource() ?? [];
        $interfaces = $this->mikrotik->getInterfaces() ?? [];

        // Data Harmonization: Map Mikrotik users to real Customer names
        $customers = Customer::all()->keyBy('pppoe_username');
        $hotspotCustomers = Customer::whereNotNull('hotspot_username')->get()->keyBy('hotspot_username');

        $pppoeActive = collect($pppoeRaw)->map(function($session) use ($customers) {
            $customer = $customers->get($session['name']);
            return array_merge($session, [
                'customer_name' => $customer ? $customer->name : 'Unidentified',
                'package_name' => $customer ? $customer->package->name : 'N/A',
            ]);
        })->toArray();

        $hotspotActive = collect($hotspotRaw)->map(function($session) use ($hotspotCustomers) {
            $customer = $hotspotCustomers->get($session['user']);
            return array_merge($session, [
                'customer_name' => $customer ? $customer->name : 'Guest User',
                'package_name' => 'Hotspot',
            ]);
        })->toArray();

        // Freshness Indicator
        $lastSyncTime = Cache::get("mikrotik_last_sync_time_{$selectedRouterId}");
        if (!$lastSyncTime && ($pppoeActive || $hotspotActive)) {
            $lastSyncTime = now();
            Cache::put("mikrotik_last_sync_time_{$selectedRouterId}", $lastSyncTime, 60);
        }

        $stats = [
            'pppoe_online' => count($pppoeActive),
            'hotspot_online' => count($hotspotActive),
            'total_online' => count($pppoeActive) + count($hotspotActive),
            'cpu_load' => $systemResource['cpu-load'] ?? 0,
            'memory_usage' => isset($systemResource['free-memory'], $systemResource['total-memory']) 
                ? round((($systemResource['total-memory'] - $systemResource['free-memory']) / $systemResource['total-memory']) * 100, 2)
                : 0,
            'uptime' => $systemResource['uptime'] ?? 'N/A',
            'last_sync' => $lastSyncTime ? $lastSyncTime->diffForHumans() : 'Just now',
        ];

        $routerName = $this->mikrotik->getCurrentRouter()?->name ?? 'Default NAS';

        return view('admin.mikrotik.index', compact(
            'routers',
            'selectedRouterId',
            'routerName',
            'connected',
            'pppoeActive',
            'hotspotActive',
            'systemResource',
            'interfaces',
            'stats'
        ));
    }

    /**
     * PULSE TEST (v24.144)
     * Performs a real-time ping to the active session IP.
     */
    public function ping(Request $request)
    {
        $username = $request->input('username');
        $routerId = $request->input('router_id');

        if ($routerId) {
            $router = \App\Models\Router::find($routerId);
            if ($router) $this->mikrotik->setRouter($router);
        }

        if (!$this->mikrotik->isConnected()) {
            return response()->json(['success' => false, 'latency' => 'TIMEOUT']);
        }

        // Search active session to get IP
        $active = collect($this->mikrotik->getPPPoEActiveCached())->where('name', $username)->first();
        if (!$active) {
            $active = collect($this->mikrotik->getHotspotActiveCached())->where('user', $username)->first();
        }

        if (!$active || !isset($active['address'])) {
            return response()->json(['success' => false, 'latency' => 'NO_IP']);
        }

        $latency = $this->mikrotik->ping($active['address']);
        
        return response()->json([
            'success' => true,
            'latency' => $latency ? "{$latency}ms" : "RTO",
        ]);
    }

    public function pppoeActive()
    {
        $active = $this->mikrotik->getPPPoEActive();
        return response()->json($active);
    }

    public function hotspotActive()
    {
        $active = $this->mikrotik->getHotspotActive();
        return response()->json($active);
    }

    public function disconnect(Request $request)
    {
        $username = $request->input('username');
        $type = $request->input('type', 'pppoe');

        if ($type === 'pppoe') {
            $result = $this->mikrotik->disconnectPPPoE($username);
        } else {
            // Implement hotspot disconnect if needed
            $result = false;
        }

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => 'User disconnected successfully'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to disconnect user'
        ], 500);
    }

    public function systemResource()
    {
        $resource = $this->mikrotik->getSystemResource();
        return response()->json($resource);
    }

    public function trafficStats(Request $request)
    {
        $interface = $request->input('interface', 'ether1');
        $stats = $this->mikrotik->getTrafficStats($interface);
        return response()->json($stats);
    }

    public function testConnection()
    {
        $connected = $this->mikrotik->isConnected();
        
        if ($connected) {
            $resource = $this->mikrotik->getSystemResource();
            return response()->json([
                'success' => true,
                'message' => 'Connected to Mikrotik successfully',
                'data' => $resource
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to connect to Mikrotik'
        ], 500);
    }
}
