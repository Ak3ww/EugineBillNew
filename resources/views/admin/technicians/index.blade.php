@extends('layouts.enterprise.admin')

@section('title', 'Technician Management')
@section('page-title', 'Fleet Management')

@section('admin-content')
<div class="space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Field Operations Command</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Technician<br><span class="text-brand-indigo">Management</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Deployment and governance of field technicians and optical engineers
            </p>
        </div>
        <div class="flex items-center gap-3">
            <x-enterprise.button :route="route('admin.technicians.create')" variant="brand" size="lg" class="px-10 py-5 shadow-layered-indigo italic">
                <i data-lucide="plus-circle" class="w-5 h-5 mr-3 transition-transform group-hover:rotate-90" style="stroke-width: 2"></i>
                Add Technician
            </x-enterprise.button>
        </div>
    </div>

    <!-- Intelligence Pulse Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-8 group">
            <div class="flex justify-between items-start">
                <div class="space-y-1">
                    <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Active Units</p>
                    <h3 class="text-4xl font-geist font-black text-saas-text-heading italic tabular-nums">{{ $technicians->where('is_active', true)->count() }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-success-emerald/5 border border-success-emerald/10 flex items-center justify-center text-success-emerald group-hover:scale-110 transition-transform">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2">
                <span class="text-[9px] font-outfit font-bold text-success-emerald uppercase italic leading-none">Operational Readiness: 100%</span>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-8 group">
            <div class="flex justify-between items-start">
                <div class="space-y-1">
                    <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Fleet Load</p>
                    <h3 class="text-4xl font-geist font-black text-saas-text-heading italic tabular-nums">0.85</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo group-hover:scale-110 transition-transform">
                    <i data-lucide="zap" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2">
                <span class="text-[9px] font-outfit font-bold text-brand-indigo uppercase italic leading-none">Deployment Density Index</span>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-8 group">
            <div class="flex justify-between items-start">
                <div class="space-y-1">
                    <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Coverage Area</p>
                    <h3 class="text-4xl font-geist font-black text-saas-text-heading italic tabular-nums">GLOBAL</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-warning-amber/5 border border-warning-amber/10 flex items-center justify-center text-warning-amber group-hover:scale-110 transition-transform">
                    <i data-lucide="map-pin" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2">
                <span class="text-[9px] font-outfit font-bold text-warning-amber uppercase italic leading-none">End-to-End Asset Visibility</span>
            </div>
        </x-enterprise.premium-card>
    </div>

    <!-- Inventory Search and Filtering Area -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-2">
        <form method="GET" action="{{ route('admin.technicians.index') }}" class="flex flex-col lg:flex-row gap-6">
            <div class="flex-1 relative group">
                <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-indigo transition-colors">
                    <i data-lucide="search" class="w-5 h-5" style="stroke-width: 2"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="w-full pl-16 pr-8 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[13px] font-geist font-bold text-saas-text-heading placeholder:text-slate-400 focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all shadow-sm/soft"
                    placeholder="Search by Name, Contact, or Engineering ID...">
            </div>
            
            <div class="flex flex-wrap items-center gap-4">
                <div class="relative">
                    <select name="is_active" class="appearance-none pl-6 pr-12 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all cursor-pointer shadow-sm/soft italic">
                        <option value="">ALL STATUS</option>
                        <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                </div>

                <button type="submit" class="px-10 py-5 bg-brand-indigo text-white rounded-[2rem] text-[10px] font-outfit font-black uppercase tracking-widest hover:shadow-layered-indigo transition-all active:scale-95 italic">
                    Filter
                </button>
            </div>
        </form>
    </x-enterprise.premium-card>

    <!-- Fleet Table (The Matrix) -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden p-0">
        <x-enterprise.data-table>
            <thead class="bg-slate-50/50 border-y border-slate-200/60 text-left">
                <tr>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Technician</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Role</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Contact</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Area</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Status</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($technicians as $technician)
                <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-[1.25rem] bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo text-lg font-black italic shadow-inner group-hover:bg-brand-indigo group-hover:text-white transition-all duration-500">
                                {{ strtoupper(substr($technician->name, 0, 1)) }}
                            </div>
                            <div class="space-y-0.5">
                                <p class="text-[13px] font-outfit font-black text-saas-text-heading uppercase tracking-tight italic leading-none group-hover:text-brand-indigo transition-colors">{{ $technician->name }}</p>
                                <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic tracking-widest leading-none opacity-60">Joined {{ $technician->join_date ? $technician->join_date->format('M Y') : 'Unknown Epoch' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <x-enterprise.badge variant="neutral" size="sm" class="italic font-extrabold uppercase leading-none px-4 py-1.5 border-slate-200 text-slate-500 bg-slate-50">
                             {{ strtoupper($technician->role ?? 'FIELD_ENGINEER') }}
                        </x-enterprise.badge>
                    </td>
                    <td class="px-8 py-6">
                        <div class="space-y-1">
                            <p class="text-[11px] font-geist font-bold text-saas-text-heading tabular-nums italic leading-none">{{ $technician->phone ?? '- SILENCED -' }}</p>
                            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic tracking-tight leading-none opacity-60">{{ $technician->email ?? 'NO_COMM_CHANNEL' }}</p>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-2">
                            <i data-lucide="map-pin" class="w-3 h-3 text-slate-300"></i>
                            <span class="text-[11px] font-outfit font-extrabold text-saas-text-muted uppercase italic tracking-tight">{{ $technician->area_coverage ?? '-- GLOBAL --' }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <x-enterprise.badge 
                            :variant="$technician->is_active ? 'success' : 'danger'"
                            size="sm"
                            class="italic font-extrabold leading-none px-4">
                            {{ $technician->is_active ? 'Active' : 'Inactive' }}
                        </x-enterprise.badge>
                    </td>
                    <td class="px-8 py-6 text-right">
                        <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-all translate-x-4 group-hover:translate-x-0">
                            <a href="{{ route('admin.technicians.show', $technician) }}" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Unit Intelligence">
                                <i data-lucide="eye" class="w-4 h-4" style="stroke-width: 1.5"></i>
                            </a>
                            <a href="{{ route('admin.technicians.edit', $technician) }}" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-warning-amber hover:border-warning-amber/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Calibrate Profile">
                                <i data-lucide="edit-3" class="w-4 h-4" style="stroke-width: 1.5"></i>
                            </a>
                            <button @click="$dispatch('open-confirm', { 
                                title: 'Decommission Engineering Unit?', 
                                message: 'Are you sure you want to remove unit {{ $technician->name }}? Access will be terminated immediately.',
                                variant: 'danger',
                                confirmText: 'Terminate Access',
                                onConfirm: () => {
                                    document.getElementById('delete-technician-{{ $technician->id }}').submit();
                                }
                            })" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-danger-rose hover:border-danger-rose/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Terminate Unit">
                                <i data-lucide="trash-2" class="w-4 h-4" style="stroke-width: 1.5"></i>
                            </button>
                            <form id="delete-technician-{{ $technician->id }}" action="{{ route('admin.technicians.destroy', $technician) }}" method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-8 py-32 text-center">
                        <div class="w-20 h-20 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 border border-slate-100 grayscale opacity-40">
                            <i data-lucide="users-2" class="w-10 h-10 text-slate-400"></i>
                        </div>
                        <h5 class="text-lg font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic leading-none">Fleet Undetected</h5>
                        <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.2em] mt-3 italic opacity-60 leading-none">No engineering units localized in the registry.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </x-enterprise.data-table>

        @if($technicians->hasPages())
        <div class="p-8 border-t border-slate-100">
            {{ $technicians->withQueryString()->links('vendor.pagination.enterprise') }}
        </div>
        @endif
    </x-enterprise.premium-card>
</div>
@endsection
