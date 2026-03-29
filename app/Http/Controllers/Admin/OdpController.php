<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OdpController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Odp::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $odps = $query->latest()->paginate(20);

        $stats = [
            'total' => \App\Models\Odp::count(),
            'active' => \App\Models\Odp::where('status', 'active')->count(),
            'full' => \App\Models\Odp::where('status', 'full')->count(),
            'maintenance' => \App\Models\Odp::where('status', 'maintenance')->count(),
        ];

        return view('admin.network.odps.index', compact('odps', 'stats'));
    }

    public function create()
    {
        return view('admin.network.odps.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:odps,code',
            'address' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:active,maintenance,full',
            'installation_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $validated['used_ports'] = 0;

        \App\Models\Odp::create($validated);

        return redirect()->route('admin.network.odps.index')
            ->with('success', 'ODP created successfully!');
    }

    public function show(\App\Models\Odp $odp)
    {
        $odp->load('cableRoutes.customer');
        return view('admin.network.odps.show', compact('odp'));
    }

    public function edit(\App\Models\Odp $odp)
    {
        return view('admin.network.odps.edit', compact('odp'));
    }

    public function update(Request $request, \App\Models\Odp $odp)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:odps,code,' . $odp->id,
            'address' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:active,maintenance,full',
            'installation_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $odp->update($validated);

        return redirect()->route('admin.network.odps.show', $odp)
            ->with('success', 'ODP updated successfully!');
    }

    public function destroy(\App\Models\Odp $odp)
    {
        $odp->delete();

        return redirect()->route('admin.network.odps.index')
            ->with('success', 'ODP deleted successfully!');
    }

    public function map()
    {
        $odps = \App\Models\Odp::with('cableRoutes.customer')->get();
        return view('admin.network.map', compact('odps'));
    }

    public function cables(\App\Models\Odp $odp)
    {
        $cables = $odp->cableRoutes()->with('customer')->latest()->get();
        return view('admin.network.odps.cables', compact('odp', 'cables'));
    }

    public function createCable(\App\Models\Odp $odp)
    {
        $unassignedCustomers = \App\Models\Customer::whereDoesntHave('cableRoutes')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();
            
        return view('admin.network.odps.create-cable', compact('odp', 'unassignedCustomers'));
    }

    public function storeCable(Request $request, \App\Models\Odp $odp)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'cable_length' => 'required|numeric|min:1',
            'cable_type' => 'nullable|string',
            'port_number' => 'required|integer|min:1|max:'.$odp->capacity,
        ]);

        $validated['odp_id'] = $odp->id;
        $validated['status'] = 'active';
        $validated['installation_date'] = now();

        \App\Models\CableRoute::create($validated);
        
        $odp->increment('used_ports');
        if ($odp->used_ports >= $odp->capacity) {
            $odp->update(['status' => 'full']);
        }

        return redirect()->route('admin.network.odps.cables', $odp)
            ->with('success', 'Rute Kabel Jaringan berhasil ditarik dan disimpan otomatis!');
    }
}
