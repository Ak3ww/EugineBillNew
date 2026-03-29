<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Events\CustomerSuspended;
use App\Services\MikrotikService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Builder;

class CustomerController extends Controller
{
    protected $mikrotik;

    public function index(Request $request)
    {
        $query = \App\Models\Customer::with('package');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function(Builder $q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by package
        if ($request->filled('package_id')) {
            $query->where('package_id', $request->package_id);
        }

        // Sorting
        $sort = $request->input('sort', 'created_at');
        $direction = $request->input('direction', 'desc');
        $allowedSorts = ['name', 'username', 'status', 'created_at', 'join_date'];
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $direction);
        } else {
            $query->latest();
        }

        // Pagination
        $perPage = $request->input('per_page', 20);
        $allowedPerPage = [20, 50, 100];
        if (!in_array($perPage, $allowedPerPage)) $perPage = 20;

        $customers = $query->paginate($perPage)->appends($request->query());
        $packages = \App\Models\Package::where('is_active', true)->get();
        
        $stats = [
            'active' => \App\Models\Customer::where('status', 'active')->count(),
            'inactive' => \App\Models\Customer::where('status', 'inactive')->count(),
            'suspended' => \App\Models\Customer::where('status', 'suspended')->count(),
        ];

        return view('admin.customers.index', compact('customers', 'packages', 'stats'));
    }

    public function create()
    {
        $packages = \App\Models\Package::where('is_active', true)->get();
        $routers = \App\Models\Router::where('is_active', true)->get();
        $odps = \App\Models\Odp::whereIn('status', ['active'])->get();
        return view('admin.customers.create', compact('packages', 'routers', 'odps'));
    }

    public function getMikrotikOptions(\App\Models\Router $router)
    {
        $mikrotik = app(MikrotikService::class);
        $mikrotik->setRouter($router);
        
        if (!$mikrotik->isConnected()) {
            $err = $mikrotik->lastError ?? 'Unknown Timeout / Firewall Block';
            \Log::error("[Mikrotik Options] Failed to connect to {$router->host}: {$err}");
            return response()->json([
                'error' => "Gagal konek ke MikroTik ({$router->host})",
                'detail' => $err
            ], 500);
        }

        try {
            $client = $mikrotik->getClient();
            
            // Get Profiles
            $profiles = collect($mikrotik->getPPPoEProfiles())->pluck('name')->filter()->values();

            // Get IP Pools
            $pools = collect($mikrotik->getIPPools())->pluck('name')->filter()->values();
            
            // Bypass fetching all IP addresses as it often triggers technical timeouts on remote NAS nodes
            $addresses = collect([]);

            return response()->json([
                'profiles' => $profiles,
                'pools' => $pools,
                'addresses' => $addresses,
            ]);
        } catch (\Exception $e) {
            \Log::error("[Mikrotik Options] Query failed: " . $e->getMessage());
            return response()->json(['error' => 'Query error: ' . $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'package_id' => 'required|exists:packages,id',
            'router_id' => 'required|exists:routers,id',
            'mikrotik_profile' => 'required|string',
            'local_address' => 'nullable|string',
            'remote_address' => 'nullable|string',
            'status' => 'required|in:active,inactive,suspended',
            'odp_id' => 'nullable|exists:odps,id',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'cable_length' => 'nullable|numeric',
            'port_number' => 'nullable|integer',
        ]);

        $uid = generateCustomerUid();
        $customerData = $validated;
        $customerData['username'] = $uid;
        $customerData['pppoe_username'] = $uid;
        $customerData['pppoe_password'] = \Illuminate\Support\Str::random(6);
        $portalPin = sprintf("%06d", mt_rand(100000, 999999));
        $customerData['portal_pin'] = $portalPin;
        $customerData['password'] = \Illuminate\Support\Facades\Hash::make($portalPin);
        
        $customerData['join_date'] = now();
        $customerData['wan_configured'] = false;

        $customer = \App\Models\Customer::create($customerData);

        if (!empty($validated['odp_id']) && !empty($validated['port_number'])) {
            \App\Models\CableRoute::create([
                'customer_id' => $customer->id,
                'odp_id' => $validated['odp_id'],
                'cable_length' => $validated['cable_length'] ?? 0,
                'port_number' => $validated['port_number'],
                'status' => 'active',
                'installation_date' => now(),
            ]);
            $odp = \App\Models\Odp::find($validated['odp_id']);
            $odp->increment('used_ports');
            if ($odp->used_ports >= $odp->capacity) {
                $odp->update(['status' => 'full']);
            }
        }

        $mikrotikMessage = '';
        if ($validated['status'] === 'active') {
            try {
                $mikrotik = app(MikrotikService::class);
                $router = \App\Models\Router::find($validated['router_id']);
                $mikrotik->setRouter($router);
                if ($mikrotik->isConnected()) {
                    $routerName = $router->name;
                    $c = $mikrotik->getClient();
                    
                    $radiusSetting = \App\Models\IntegrationSetting::radius();
                    $primaryDriver = $radiusSetting ? $radiusSetting->getConfig('primary_driver', 'mikrotik') : 'mikrotik';
                    $isDisabled = ($primaryDriver === 'radius') ? 'yes' : 'no';

                    $qAdd = new \RouterOS\Query('/ppp/secret/add');
                    $qAdd->equal('name', $customer->pppoe_username);
                    $qAdd->equal('password', $customer->pppoe_password);
                    $qAdd->equal('service', 'pppoe');
                    $qAdd->equal('profile', $validated['mikrotik_profile']);
                    if (!empty($validated['local_address'])) $qAdd->equal('local-address', $validated['local_address']);
                    if (!empty($validated['remote_address'])) $qAdd->equal('remote-address', $validated['remote_address']);
                    $qAdd->equal('disabled', $isDisabled);
                    $qAdd->equal('comment', "{$customer->name} [UID: {$customer->username}] [NAS: {$routerName}] [RADIUS-FALLBACK]");
                    
                    $res = $c->query($qAdd)->read();
                    
                    // The RouterOS client DOES NOT throw PHP Exceptions on validation errors/traps!
                    // We must manually check if Mikrotik rejected the payload (e.g. invalid profile/pool).
                    if (isset($res['after']['message'])) {
                        throw new \Exception($res['after']['message']);
                    }
                    if (isset($res[0]['!trap'])) {
                        $trapMsg = $res[0]['!trap'][0]['message'] ?? 'Unknown Mikrotik Error';
                        throw new \Exception($trapMsg);
                    }

                    // Initialize RadiusService to dynamically bind the DB connection
                    $radiusMessage = '';
                    try {
                        $radiusService = app(\App\Services\RadiusService::class);
    
                        if ($radiusService->isEnabled()) {
                            // Delete existing to essentially "upsert" gracefully
                            DB::connection('radius')->table('radcheck')->where('username', $customer->pppoe_username)->delete();
                            DB::connection('radius')->table('radreply')->where('username', $customer->pppoe_username)->delete();
                            DB::connection('radius')->table('radusergroup')->where('username', $customer->pppoe_username)->delete();

                            DB::connection('radius')->table('radcheck')->insert([
                                'username' => $customer->pppoe_username,
                                'attribute' => 'Cleartext-Password',
                                'op' => ':=',
                                'value' => $customer->pppoe_password,
                            ]);

                            DB::connection('radius')->table('radusergroup')->insert([
                                'username' => $customer->pppoe_username,
                                'groupname' => $validated['mikrotik_profile'],
                                'priority' => 1,
                            ]);
        
                            DB::connection('radius')->table('radreply')->insert([
                                'username' => $customer->pppoe_username,
                                'attribute' => 'Mikrotik-Group',
                                'op' => ':=',
                                'value' => $validated['mikrotik_profile'],
                            ]);
                            
                            if (!empty($validated['remote_address'])) {
                                if (filter_var($validated['remote_address'], FILTER_VALIDATE_IP)) {
                                   DB::connection('radius')->table('radreply')->insert([
                                       'username' => $customer->pppoe_username,
                                       'attribute' => 'Framed-IP-Address',
                                       'op' => ':=',
                                       'value' => $validated['remote_address'],
                                   ]);
                                } else {
                                   DB::connection('radius')->table('radreply')->insert([
                                       'username' => $customer->pppoe_username,
                                       'attribute' => 'Framed-Pool',
                                       'op' => ':=',
                                       'value' => $validated['remote_address'],
                                   ]);
                                }
                            }
                            $radiusMessage = ' & RADIUS DB';
                        }
                    } catch (\Exception $e) {
                        \Log::warning('Radius sync failed silently during creation: ' . $e->getMessage());
                        $radiusMessage = ' (Peringatan: Radius Gagal: Timeout/Koneksi Mati)';
                    }
                    
                    $mikrotikMessage = ' Ditulis ke Secret Mikrotik (Aktif)' . $radiusMessage . '.';
                } else {
                    $mikrotikMessage = ' (Peringatan: Gagal terkoneksi ke Router NAS. Profile belum tersinkron!).';
                }
            } catch (\Exception $e) {
                \Log::warning('Mikrotik sync failed: ' . $e->getMessage());
                $mikrotikMessage = ' (Mikrotik error: ' . $e->getMessage() . ')';
            }
        }

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer Onboarding Berhasil!' . $mikrotikMessage)
            ->with('new_customer_id', $customer->id)
            ->with('new_customer_username', $customer->pppoe_username)
            ->with('new_customer_password', $customer->pppoe_password)
            ->with('new_customer_portal_pin', $customer->portal_pin)
            ->with('new_customer_name', $customer->name);
    }

    public function show(\App\Models\Customer $customer)
    {
        $customer->load(['package', 'invoices', 'cableRoutes', 'onuDevices']);
        
        $stats = [
            'total_invoices' => $customer->invoices()->count(),
            'paid_invoices' => $customer->invoices()->where('status', 'paid')->count(),
            'unpaid_invoices' => $customer->invoices()->where('status', 'unpaid')->count(),
            'total_paid' => $customer->invoices()->where('status', 'paid')->sum('amount'),
            'total_unpaid' => $customer->invoices()->where('status', 'unpaid')->sum('amount'),
        ];

        return view('admin.customers.show', compact('customer', 'stats'));
    }

    public function edit(\App\Models\Customer $customer)
    {
        $packages = \App\Models\Package::where('is_active', true)->get();
        $odps = \App\Models\Odp::where('status', '!=', 'full')->orWhereHas('cableRoutes', function($q) use ($customer) {
            $q->where('customer_id', $customer->id);
        })->get();
        $currentRoute = $customer->cableRoutes()->first();
        
        return view('admin.customers.edit', compact('customer', 'packages', 'odps', 'currentRoute'));
    }

    public function update(Request $request, \App\Models\Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'package_id' => 'nullable|exists:packages,id',
            'status' => 'required|in:active,inactive,suspended',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'odp_id' => 'nullable|exists:odps,id',
            'port_number' => 'nullable|integer',
            'cable_length' => 'nullable|numeric',
            'pppoe_username' => 'nullable|string',
            'pppoe_password' => 'nullable|string',
        ]);

        $oldStatus = $customer->status;
        $customer->update($validated);

        // Handle Cable Route mapping
        if (!empty($validated['odp_id'])) {
            $existingRoute = $customer->cableRoutes()->first();
            if ($existingRoute) {
                // Return old port if ODP changed
                if ($existingRoute->odp_id != $validated['odp_id']) {
                    $oldOdp = \App\Models\Odp::find($existingRoute->odp_id);
                    if($oldOdp) $oldOdp->decrement('used_ports');
                    if($oldOdp && $oldOdp->status === 'full') $oldOdp->update(['status' => 'active']);
                    
                    // Claim new port
                    $newOdp = \App\Models\Odp::find($validated['odp_id']);
                    if($newOdp) {
                        $newOdp->increment('used_ports');
                        if($newOdp->used_ports >= $newOdp->capacity) $newOdp->update(['status' => 'full']);
                    }
                }
                
                $existingRoute->update([
                    'odp_id' => $validated['odp_id'],
                    'port_number' => $validated['port_number'],
                    'cable_length' => $validated['cable_length'],
                ]);
            } else {
                \App\Models\CableRoute::create([
                    'customer_id' => $customer->id,
                    'odp_id' => $validated['odp_id'],
                    'cable_length' => $validated['cable_length'] ?? 0,
                    'port_number' => $validated['port_number'],
                    'status' => 'active',
                    'installation_date' => now(),
                ]);
                $odp = \App\Models\Odp::find($validated['odp_id']);
                if($odp) {
                    $odp->increment('used_ports');
                    if ($odp->used_ports >= $odp->capacity) $odp->update(['status' => 'full']);
                }
            }
        } elseif ($request->has('odp_id') && empty($validated['odp_id'])) {
            // User explicitly disconnected ODP
            $existingRoute = $customer->cableRoutes()->first();
            if($existingRoute) {
                $oldOdp = \App\Models\Odp::find($existingRoute->odp_id);
                if($oldOdp) {
                    $oldOdp->decrement('used_ports');
                    if($oldOdp->status === 'full') $oldOdp->update(['status' => 'active']);
                }
                $existingRoute->delete();
            }
        }

        // Fire event if customer is suspended
        if ($oldStatus !== 'suspended' && $validated['status'] === 'suspended') {
            event(new CustomerSuspended($customer));
        }

        // Sync with Mikrotik if PPPoE credentials changed (lazy load)
        if ($customer->pppoe_username && $validated['status'] === 'active') {
            try {
                $mikrotik = app(MikrotikService::class);
                if ($mikrotik->isConnected()) {
                    $routerName = $customer->router ? $customer->router->name : 'Unknown';
                    $commentStr = "{$customer->name} [UID: {$customer->username}] [NAS: {$routerName}] [RADIUS-FALLBACK]";
                    
                    $radiusSetting = \App\Models\IntegrationSetting::radius();
                    $primaryDriver = $radiusSetting ? $radiusSetting->getConfig('primary_driver', 'mikrotik') : 'mikrotik';
                    $isDisabled = ($primaryDriver === 'radius');

                    $existing = $mikrotik->getSinglePPPoESecret($customer->pppoe_username);
                    if ($existing) {
                        $mikrotik->updatePPPoESecret($customer->pppoe_username, [
                            'password' => $customer->pppoe_password,
                            'profile' => $customer->package->mikrotik_profile ?? 'default',
                            'comment' => $commentStr,
                            'disabled' => $isDisabled,
                        ]);
                    } else {
                        // Jika karena alasan tertentu belum ada, buat baru
                        $c = $mikrotik->getClient();
                        $qAdd = new \RouterOS\Query('/ppp/secret/add');
                        $qAdd->equal('name', $customer->pppoe_username);
                        $qAdd->equal('password', $customer->pppoe_password);
                        $qAdd->equal('service', 'pppoe');
                        $qAdd->equal('profile', $customer->package->mikrotik_profile ?? 'default');
                        $qAdd->equal('disabled', $isDisabled ? 'yes' : 'no');
                        $qAdd->equal('comment', $commentStr);
                        $c->query($qAdd)->read();
                    }
                }
            } catch (\Exception $e) {
                // Log error but don't fail the request
                \Log::warning('Mikrotik sync failed: ' . $e->getMessage());
            }

            // UPDATE RADIUS GROUP
            try {
                $radiusService = app(\App\Services\RadiusService::class);
                if ($radiusService->isEnabled()) {
                    $newProfile = $customer->package->mikrotik_profile ?? 'default';

                    \Illuminate\Support\Facades\DB::connection('radius')->table('radusergroup')
                        ->updateOrInsert(
                            ['username' => $customer->pppoe_username],
                            ['groupname' => $newProfile, 'priority' => 1]
                        );

                    \Illuminate\Support\Facades\DB::connection('radius')->table('radreply')
                        ->updateOrInsert(
                            ['username' => $customer->pppoe_username, 'attribute' => 'Mikrotik-Group'],
                            ['op' => ':=', 'value' => $newProfile]
                        );
                }
            } catch (\Exception $e) {
                \Log::warning('Radius sync failed silently during update: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer updated successfully!');
    }

    public function destroy(\App\Models\Customer $customer)
    {
        $sysMessage = '';

        // 1. Return ODP Port to Available Pool
        $existingRoute = $customer->cableRoutes()->first();
        if ($existingRoute) {
            $odp = \App\Models\Odp::find($existingRoute->odp_id);
            if ($odp) {
                $odp->decrement('used_ports');
                if ($odp->status === 'full') {
                    $odp->update(['status' => 'active']);
                }
            }
            $existingRoute->delete();
            $sysMessage .= ' [ODP Port Freed]';
        }

        // 2. Remove PPPoE Secret from Mikrotik NAS
        try {
            $mikrotik = app(\App\Services\MikrotikService::class);
            if ($customer->router) {
                $mikrotik->setRouter($customer->router);
                if ($mikrotik->isConnected()) {
                    $mikrotik->deletePPPoESecret($customer->pppoe_username);
                    $sysMessage .= ' [NAS Secret Removed]';
                }
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Mikrotik deletion failed silently: ' . $e->getMessage());
        }

        // 3. Remove RADIUS Access
        try {
            $radiusService = app(\App\Services\RadiusService::class);
            if ($radiusService->isEnabled()) {
                \Illuminate\Support\Facades\DB::connection('radius')->table('radcheck')
                    ->where('username', $customer->pppoe_username)->delete();
                \Illuminate\Support\Facades\DB::connection('radius')->table('radreply')
                    ->where('username', $customer->pppoe_username)->delete();
                \Illuminate\Support\Facades\DB::connection('radius')->table('radusergroup')
                    ->where('username', $customer->pppoe_username)->delete();
                $sysMessage .= ' [RADIUS Access Revoked]';
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Radius sync failed silently during deletion: ' . $e->getMessage());
        }

        $customer->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer completely wiped: ' . $sysMessage);
    }

    public function invoices(\App\Models\Customer $customer)
    {
        $invoices = $customer->invoices()->with('package')->latest()->paginate(20);
        return view('admin.customers.invoices', compact('customer', 'invoices'));
    }
    
    public function testWanPing(\App\Models\Customer $customer)
    {
        if (!$customer->router_id) {
            return response()->json(['success' => false, 'message' => 'Customer ini belum terikat ke Mikrotik NAS secara terpusat!']);
        }
        
        try {
            $mikrotik = app(MikrotikService::class);
            $mikrotik->setRouter($customer->router);
            
            if (!$mikrotik->isConnected()) {
                return response()->json(['success' => false, 'message' => 'Gagal terhubung ke Mikrotik (API Timeout)!']);
            }
            
            $c = $mikrotik->getClient();
            $qActive = new \RouterOS\Query('/ppp/active/print');
            $qActive->where('name', $customer->pppoe_username);
            $active = $c->query($qActive)->read();
            
            if (empty($active) || !isset($active[0]['address'])) {
                $customer->update(['wan_configured' => false, 'status' => 'inactive']);
                return response()->json(['success' => false, 'message' => 'Customer belum Online! Teknisi belum menghubungkan router rumah pelanggan. Status diubah ke Inactive.']);
            }
            
            $ip = $active[0]['address'];
            $qPing = new \RouterOS\Query('/ping');
            $qPing->equal('address', $ip);
            $qPing->equal('count', '3');
            $ping = $c->query($qPing)->read();
            
            $received = 0;
            $latency = '---';
            foreach($ping as $p) {
                if (isset($p['received'])) $received = (int)$p['received']; 
                if (isset($p['avg-rtt'])) $latency = $p['avg-rtt'];
            }
            
            if ($received > 0) {
                $customer->update(['wan_configured' => true, 'status' => 'active']);
                $statusText = (int)$latency < 50 ? 'Stabil' : ((int)$latency < 150 ? 'Normal' : 'Latensi Tinggi');
                return response()->json([
                    'success' => true, 
                    'message' => "{$statusText} ({$latency}ms)",
                    'latency' => $latency,
                    'status_label' => $statusText
                ]);
            }
            
            $customer->update(['wan_configured' => false, 'status' => 'inactive']);
            return response()->json(['success' => false, 'message' => 'RTO / Request Timeout - Host Tidak Merespon']);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
}
