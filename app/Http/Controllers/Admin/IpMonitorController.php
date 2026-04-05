<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IpMonitor;
use App\Models\IpMonitorLog;
use App\Models\NetworkAlert;
use App\Models\Customer;
use App\Models\NetworkDevice;
use App\Services\IpMonitorService;
use Illuminate\Http\Request;

class IpMonitorController extends Controller
{
    protected $monitorService;

    public function __construct(IpMonitorService $monitorService)
    {
        $this->monitorService = $monitorService;
    }

    public function index(Request $request)
    {
        $sort = $request->input('sort', 'username');
        $direction = $request->input('direction', 'asc');
        $perPage = $request->input('per_page', 20);
        $search = $request->input('search');

        $radiusService = app(\App\Services\RadiusService::class);
        $radiusEnabled = $radiusService->isEnabled();
        
        $mikrotikService = app(\App\Services\MikrotikService::class);
        $routers = \App\Models\Router::where('is_active', true)->get();

        $activeSessionsCollection = \Illuminate\Support\Facades\Cache::remember('radius_active_sessions_v1', 30, function() use ($routers, $mikrotikService, $radiusService, $radiusEnabled) {
            $collection = collect();
            
            // PRIORITY: If Radius is enabled, get sessions from Database (Fast!)
            if ($radiusEnabled) {
                $onlineUsers = $radiusService->getOnlineUsers();
                foreach ($onlineUsers as $s) {
                    $collection->push([
                        'username' => $s->username,
                        'ip_address' => $s->framedipaddress,
                        'uptime' => $s->uptime_human,
                        'acctstarttime' => \Carbon\Carbon::parse($s->acctstarttime)->format('d M H:i'),
                        'nasipaddress' => $s->nasipaddress,
                        'service' => 'L2TP/Radius',
                        'download_mb' => $s->download_mb,
                        'upload_mb' => $s->upload_mb,
                        'source' => 'radius',
                    ]);
                }
            }

            // FALLBACK / SUPPLEMENT: Get sessions from Mikrotik routers for non-Radius accounts
            if ($collection->isEmpty()) {
                foreach ($routers as $router) {
                    if (!$router->is_active) continue;
                    $mikrotikService->setRouter($router, 2);
                    if ($mikrotikService->isConnected()) {
                        $pppActive = collect($mikrotikService->getPPPoEActive())->map(function($s) use ($router) {
                            return [
                                'username' => $s['name'] ?? 'Unknown',
                                'ip_address' => $s['address'] ?? '',
                                'uptime' => $s['uptime'] ?? '0s',
                                'acctstarttime' => 'Uptime: ' . ($s['uptime'] ?? '0s'),
                                'nasipaddress' => $router->host,
                                'service' => $s['service'] ?? 'PPP',
                                'download_mb' => 0,
                                'upload_mb' => 0,
                                'source' => 'mikrotik',
                            ];
                        });
                        $collection = $collection->merge($pppActive);
                    }
                }
            }
            return $collection;
        });

        // Filter valid IPs
        $activeSessionsCollection = $activeSessionsCollection->filter(function($s) {
            return !empty($s['ip_address']);
        });

        // Search
        if ($search) {
            $activeSessionsCollection = $activeSessionsCollection->filter(function($s) use ($search) {
                return false !== stripos($s['username'], $search) || false !== stripos($s['ip_address'], $search);
            });
        }

        // Sort collection
        if ($direction === 'desc') {
            $activeSessionsCollection = $activeSessionsCollection->sortByDesc($sort)->values();
        } else {
            $activeSessionsCollection = $activeSessionsCollection->sortBy($sort)->values();
        }

        // Manual Pagination
        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage() ?: 1;
        $activeSessions = new \Illuminate\Pagination\LengthAwarePaginator(
            $activeSessionsCollection->forPage($page, $perPage),
            $activeSessionsCollection->count(),
            $perPage,
            $page,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        // Attach local customer info
        $usernames = $activeSessions->pluck('username')->toArray();
        $customers = Customer::whereIn('pppoe_username', $usernames)->get()->keyBy('pppoe_username');

        $monitors = $activeSessions->map(function ($s) use ($customers) {
            $customer = $customers[$s['username']] ?? null;
            return (object) [
                'id' => md5($s['username'] . $s['ip_address']),
                'ip_address' => $s['ip_address'],
                'name' => $customer ? $customer->name : $s['username'],
                'customer' => $customer,
                'uptime' => $s['uptime'],
                'acctstarttime' => $s['acctstarttime'],
                'nasipaddress' => $s['nasipaddress'],
                'service' => $s['service'],
                'download_mb' => $s['download_mb'] ?? 0,
                'upload_mb' => $s['upload_mb'] ?? 0,
                'source' => $s['source'] ?? 'unknown',
            ];
        });

        $stats = [
            'total' => $activeSessionsCollection->count(),
            'active' => $activeSessionsCollection->count(),
            'up' => 'Pinging...',
            'down' => 'Pinging...',
        ];
        
        $recentAlerts = collect();
        $paginator = current(compact('activeSessions'));

        return view('admin.ip-monitor.index', compact('monitors', 'stats', 'recentAlerts', 'paginator', 'perPage'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $devices = NetworkDevice::active()->orderBy('name')->get();
        return view('admin.ip-monitor.create', compact('customers', 'devices'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ip_address' => 'required|ip',
            'name' => 'nullable|string|max:100',
            'customer_id' => 'nullable|exists:customers,id',
            'network_device_id' => 'nullable|exists:network_devices,id',
            'check_interval' => 'required|integer|min:60|max:3600',
            'alert_threshold' => 'required|integer|min:1|max:10',
        ]);

        // Check if IP already exists
        if (IpMonitor::where('ip_address', $request->ip_address)->exists()) {
            return back()->with('error', 'IP address sudah terdaftar')->withInput();
        }

        IpMonitor::create([
            'ip_address' => $request->ip_address,
            'name' => $request->name,
            'customer_id' => $request->customer_id,
            'network_device_id' => $request->network_device_id,
            'check_interval' => $request->check_interval,
            'alert_threshold' => $request->alert_threshold,
            'is_active' => $request->has('is_active'),
            'alert_enabled' => $request->has('alert_enabled'),
        ]);

        return redirect()->route('admin.ip-monitor.index')->with('success', 'IP Monitor berhasil ditambahkan');
    }


    public function show(IpMonitor $ipMonitor)
    {
        $ipMonitor->load(['customer', 'networkDevice', 'alerts' => function ($q) {
            $q->orderBy('created_at', 'desc')->limit(20);
        }]);

        // Get uptime stats
        $uptimeStats = $this->monitorService->getUptimeStats($ipMonitor, 30);
        $dailyData = $this->monitorService->getDailyUptimeData($ipMonitor, 7);

        // Recent logs
        $recentLogs = IpMonitorLog::where('ip_monitor_id', $ipMonitor->id)
            ->orderBy('checked_at', 'desc')
            ->limit(50)
            ->get();

        return view('admin.ip-monitor.show', compact('ipMonitor', 'uptimeStats', 'dailyData', 'recentLogs'));
    }

    public function edit(IpMonitor $ipMonitor)
    {
        $customers = Customer::orderBy('name')->get();
        $devices = NetworkDevice::active()->orderBy('name')->get();
        return view('admin.ip-monitor.edit', compact('ipMonitor', 'customers', 'devices'));
    }

    public function update(Request $request, IpMonitor $ipMonitor)
    {
        $request->validate([
            'ip_address' => 'required|ip',
            'name' => 'nullable|string|max:100',
            'customer_id' => 'nullable|exists:customers,id',
            'network_device_id' => 'nullable|exists:network_devices,id',
            'check_interval' => 'required|integer|min:60|max:3600',
            'alert_threshold' => 'required|integer|min:1|max:10',
        ]);

        // Check if IP already exists (exclude current)
        if (IpMonitor::where('ip_address', $request->ip_address)->where('id', '!=', $ipMonitor->id)->exists()) {
            return back()->with('error', 'IP address sudah terdaftar')->withInput();
        }

        $ipMonitor->update([
            'ip_address' => $request->ip_address,
            'name' => $request->name,
            'customer_id' => $request->customer_id,
            'network_device_id' => $request->network_device_id,
            'check_interval' => $request->check_interval,
            'alert_threshold' => $request->alert_threshold,
            'is_active' => $request->has('is_active'),
            'alert_enabled' => $request->has('alert_enabled'),
        ]);

        return redirect()->route('admin.ip-monitor.show', $ipMonitor)->with('success', 'IP Monitor berhasil diupdate');
    }

    public function destroy(IpMonitor $ipMonitor)
    {
        $ipMonitor->delete();
        return redirect()->route('admin.ip-monitor.index')->with('success', 'IP Monitor berhasil dihapus');
    }

    public function ping(Request $request)
    {
        $ip = $request->input('ip');
        if (!$ip) return response()->json(['success' => false, 'message' => 'No IP provided']);
        
        $result = $this->monitorService->ping($ip, 1, 1); // Ping exactly 1 time with 1s timeout
        
        return response()->json([
            'success' => true,
            'result' => $result,
        ]);
    }

    public function pingAll()
    {
        $results = $this->monitorService->checkAllMonitors();
        return response()->json([
            'success' => true,
            'checked' => count($results),
            'results' => $results,
        ]);
    }

    public function importCustomers()
    {
        $imported = $this->monitorService->importFromCustomers();
        return back()->with('success', "Berhasil import {$imported} IP dari data customer");
    }

    public function toggleActive(IpMonitor $ipMonitor)
    {
        $ipMonitor->update(['is_active' => !$ipMonitor->is_active]);
        $status = $ipMonitor->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Monitor {$ipMonitor->ip_address} berhasil {$status}");
    }

    public function alerts(Request $request)
    {
        $query = NetworkAlert::where('alertable_type', IpMonitor::class)
            ->orderBy('created_at', 'desc');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('unread')) {
            $query->unread();
        }

        $alerts = $query->paginate(30);

        return view('admin.ip-monitor.alerts', compact('alerts'));
    }

    public function markAlertRead(NetworkAlert $alert)
    {
        $alert->update(['is_read' => true]);
        return back()->with('success', 'Alert ditandai sudah dibaca');
    }

    public function markAllAlertsRead()
    {
        NetworkAlert::where('alertable_type', IpMonitor::class)
            ->unread()
            ->update(['is_read' => true]);
        return back()->with('success', 'Semua alert ditandai sudah dibaca');
    }

    public function dashboard()
    {
        $stats = [
            'total' => IpMonitor::count(),
            'active' => IpMonitor::active()->count(),
            'up' => IpMonitor::active()->up()->count(),
            'down' => IpMonitor::active()->down()->count(),
            'unread_alerts' => NetworkAlert::where('alertable_type', IpMonitor::class)->unread()->count(),
        ];

        $downMonitors = IpMonitor::active()->down()->with('customer')->get();
        $recentAlerts = NetworkAlert::where('alertable_type', IpMonitor::class)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.ip-monitor.dashboard', compact('stats', 'downMonitors', 'recentAlerts'));
    }
}
