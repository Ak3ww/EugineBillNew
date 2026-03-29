<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RadiusService;
use Illuminate\Http\Request;

class RadiusController extends Controller
{
    protected $radius;

    public function __construct(RadiusService $radius)
    {
        $this->radius = $radius;
    }

    public function index(Request $request)
    {
        $enabled = $this->radius->isEnabled();
        
        $onlineUsers = [];
        $users = null;
        $groups = [];

        if ($enabled) {
            try {
                $onlineUsers = $this->radius->getOnlineUsers();
                
                $users = \Illuminate\Support\Facades\DB::connection('radius')->table('radcheck')
                    ->where('attribute', 'Cleartext-Password')
                    ->select('username', 'value as password')
                    ->paginate(20);
                    
                $groups = \Illuminate\Support\Facades\DB::connection('radius')->table('radgroupreply')
                    ->select('groupname', 'attribute', 'value')
                    ->get()
                    ->groupBy('groupname');
            } catch (\Exception $e) {
                // If the DB connection fails during load, gracefully degrade
                \Illuminate\Support\Facades\Log::warning("Radius Index failed: " . $e->getMessage());
                $enabled = false;
            }
        }
        
        $activeTab = $request->get('tab', 'overview');
        $packages = \App\Models\Package::all();
        
        return view('admin.radius.index', compact('enabled', 'onlineUsers', 'users', 'groups', 'activeTab', 'packages'));
    }

    public function users()
    {
        return redirect()->route('admin.radius.index', ['tab' => 'users']);
    }

    public function groups()
    {
        return redirect()->route('admin.radius.index', ['tab' => 'groups']);
    }


    public function storeUser(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:64',
            'password' => 'required|string|min:6',
            'groupname' => 'nullable|string|max:64',
        ]);

        $result = $this->radius->createUser($request->username, $request->password);
        
        if ($result && $request->groupname) {
            $this->radius->assignGroup($request->username, $request->groupname);
        }

        return $result
            ? back()->with('success', 'User RADIUS berhasil dibuat')
            : back()->with('error', 'Gagal membuat user RADIUS');
    }

    public function storeGroup(Request $request)
    {
        $request->validate([
            'groupname' => 'required|string|max:64',
            'download_limit' => 'required|string',
            'upload_limit' => 'required|string',
        ]);

        $result = $this->radius->createGroup(
            $request->groupname,
            $request->download_limit,
            $request->upload_limit
        );

        return $result
            ? back()->with('success', 'Group RADIUS berhasil dibuat')
            : back()->with('error', 'Gagal membuat group RADIUS');
    }

    public function disconnect(Request $request)
    {
        $request->validate(['username' => 'required|string']);
        
        $result = $this->radius->disconnectUser($request->username);

        return $result
            ? back()->with('success', 'User berhasil di-disconnect')
            : back()->with('error', 'Gagal disconnect user');
    }

    public function suspend(Request $request)
    {
        $request->validate(['username' => 'required|string']);
        
        $result = $this->radius->suspendUser($request->username);

        return $result
            ? back()->with('success', 'User berhasil di-suspend')
            : back()->with('error', 'Gagal suspend user');
    }

    public function unsuspend(Request $request)
    {
        $request->validate(['username' => 'required|string']);
        
        $result = $this->radius->unsuspendUser($request->username);

        return $result
            ? back()->with('success', 'User berhasil di-unsuspend')
            : back()->with('error', 'Gagal unsuspend user');
    }

    public function syncPackageGroup(Request $request)
    {
        if (!$this->radius->isEnabled()) {
            return redirect()->back()->with('error', 'Radius is not enabled.');
        }

        $validated = $request->validate([
            'package_id' => 'required|exists:packages,id',
        ]);

        $package = \App\Models\Package::find($validated['package_id']);
        $groupName = $package->mikrotik_profile;

        try {
            // Delete existing reply attributes to replace them cleanly
            \Illuminate\Support\Facades\DB::connection('radius')->table('radgroupreply')
                ->where('groupname', $groupName)
                ->whereIn('attribute', [
                    'Framed-Pool', 
                    'Mikrotik-Rate-Limit', 
                    'MS-Primary-DNS-Server', 
                    'MS-Secondary-DNS-Server',
                ])
                ->delete();

            // Menugaskan Mikrotik untuk memakai Profil lokal sesuai nama group (misal: POOL-PPPOE)
            // Ini akan menyelesaikan masalah "could not determine remote IP address" otomatis!
            \Illuminate\Support\Facades\DB::connection('radius')->table('radgroupreply')->insert([
                'groupname' => $groupName,
                'attribute' => 'Mikrotik-Group',
                'op' => ':=',
                'value' => $groupName,
            ]);

            if (!empty($package->speed)) {
                \Illuminate\Support\Facades\DB::connection('radius')->table('radgroupreply')->insert([
                    'groupname' => $groupName,
                    'attribute' => 'Mikrotik-Rate-Limit',
                    'op' => ':=',
                    'value' => $package->speed,
                ]);
            }

            // Tambahkan DNS dan Netmask untuk memastikan Internet Berjalan (Crucial Fix)
            \Illuminate\Support\Facades\DB::connection('radius')->table('radgroupreply')->insert([
                [
                    'groupname' => $groupName,
                    'attribute' => 'MS-Primary-DNS-Server',
                    'op' => ':=',
                    'value' => '8.8.8.8',
                ],
                [
                    'groupname' => $groupName,
                    'attribute' => 'MS-Secondary-DNS-Server',
                    'op' => ':=',
                    'value' => '1.1.1.1',
                ],
            ]);

            // Tambahkan Penugasan Pool Otomatis - SaaS Ready (Default: POOL-PPPOE)
            \Illuminate\Support\Facades\DB::connection('radius')->table('radgroupreply')->insert([
                'groupname' => $groupName,
                'attribute' => 'Framed-Pool',
                'op' => ':=',
                'value' => 'POOL-PPPOE',
            ]);

            return redirect()->route('admin.radius.index', ['tab' => 'groups'])->with('success', "Sukses sinkronisasi paket '{$package->name}'! Profil PPPoE '{$groupName}' kini memiliki Limit Speed: {$package->speed}");
        } catch (\Exception $e) {
            return redirect()->route('admin.radius.index', ['tab' => 'groups'])->with('error', "Gagal sinkronisasi: " . $e->getMessage());
        }
    }

    public function history($username)
    {
        $history = $this->radius->getUserHistory($username);
        return view('admin.radius.history', compact('username', 'history'));
    }

    public function deleteUser(Request $request)
    {
        $request->validate(['username' => 'required|string']);
        
        $result = $this->radius->deleteUser($request->username);

        return $result
            ? back()->with('success', 'User RADIUS berhasil dihapus')
            : back()->with('error', 'Gagal menghapus user RADIUS');
    }
}
