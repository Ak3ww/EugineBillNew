@extends('layouts.enterprise.admin')

@section('page-title-prefix', 'Network')
@section('page-title-suffix', 'Edge Aggregator Matrix')
@section('title', 'Router Management')

@section('topbar-actions')
    <div class="flex items-center gap-3">
        <x-enterprise.button :route="route('admin.settings.mikrotik.routers.create')" variant="primary" size="sm" class="h-9 px-6 shadow-glow-indigo font-black uppercase tracking-widest text-[9px]">
            <i data-lucide="plus-circle" class="w-3.5 h-3.5 mr-2"></i> PROVISION_ROUTER
        </x-enterprise.button>
    </div>
@endsection

@section('content')
<div class="space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-1000 pb-24">

    <!-- Telemetry Pulse (Intelligence Matrix) -->
    @php
        $totalTenants = $routers->sum(fn($r) => $r->customers()->count());
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-enterprise.premium-card class="group hover:border-brand-indigo/20 transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-brand-indigo/5 rounded-xl flex items-center justify-center text-brand-indigo border border-brand-indigo/10">
                    <i data-lucide="server" class="w-6 h-6" style="stroke-width: 1.5"></i>
                </div>
                <span class="text-[8px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Total Routers</span>
            </div>
            <div class="space-y-1">
                <p class="text-3xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums">{{ $routers->count() }}</p>
                <span class="text-[9px] font-outfit font-bold text-saas-text-muted uppercase tracking-widest">Total Routers</span>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="group hover:border-success-emerald/20 transition-all shadow-layered">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-success-emerald/5 rounded-xl flex items-center justify-center text-success-emerald border border-success-emerald/10">
                    <i data-lucide="users" class="w-6 h-6" style="stroke-width: 1.5"></i>
                </div>
                <span class="text-[8px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Capacity</span>
            </div>
            <div class="space-y-1">
                <p class="text-3xl font-geist font-black text-success-emerald italic tracking-tighter tabular-nums">{{ $totalTenants }}</p>
                <span class="text-[9px] font-outfit font-bold text-saas-text-muted uppercase tracking-widest">Active Customers</span>
            </div>
        </x-enterprise.premium-card>
        
        <!-- Placeholder for symmetry -->
        <div class="lg:col-span-2 hidden lg:block"></div>
    </div>

    <!-- Fleet Registry Table -->
    <x-enterprise.data-table>
        <thead class="bg-slate-50/80 border-b border-slate-200/60 sticky top-0 z-10 backdrop-blur-md">
            <tr>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Identity</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Link Matrix (WAN/VPN)</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Auth System</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Capacity</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">{{ __('messages.actions') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($routers as $router)
            <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                <!-- Identity -->
                <td class="px-8 py-6">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 group-hover:text-brand-indigo group-hover:border-brand-indigo/30 transition-all shadow-sm">
                            <i data-lucide="router" class="w-5 h-5" style="stroke-width: 1.5"></i>
                        </div>
                        <div class="space-y-1">
                            <span class="text-[13px] font-outfit font-extrabold text-saas-text-heading group-hover:text-brand-indigo transition-colors uppercase italic tracking-tight leading-none">{{ $router->name }}</span>
                            <div class="flex items-center gap-1.5">
                                <span class="w-1 h-1 rounded-full {{ $router->is_active ? 'bg-success-emerald' : 'bg-danger-rose' }}"></span>
                                <p class="text-[8px] font-outfit font-black {{ $router->is_active ? 'text-success-emerald' : 'text-danger-rose' }} uppercase tracking-[0.1em] italic leading-none">
                                    {{ $router->is_active ? 'Public Online' : 'Public Offline' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </td>

                <!-- Link Matrix -->
                <td class="px-8 py-6">
                    <div class="flex flex-col gap-2">
                        <!-- WAN -->
                        <div class="flex items-center gap-2 px-3 py-1 bg-slate-100 border border-slate-200 rounded-lg w-fit">
                            <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest leading-none">WAN</span>
                            <span class="text-[10px] font-geist font-black text-slate-900 font-mono tracking-tighter">{{ $router->host }}</span>
                        </div>
                        <!-- VPN -->
                        <div class="flex items-center gap-2 px-3 py-1 bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-lg w-fit group/vpn">
                            <span class="text-[8px] font-black text-brand-indigo uppercase tracking-widest leading-none">VPN</span>
                            <span class="text-[10px] font-geist font-black text-brand-indigo font-mono tracking-tighter opacity-70 group-hover/vpn:opacity-100 transition-opacity">{{ $router->vpn_ip ?: 'NOT_LINKED' }}</span>
                            @if($router->vpn_ip)
                                <div class="w-1.5 h-1.5 rounded-full bg-success-emerald shadow-glow-emerald"></div>
                            @endif
                        </div>
                    </div>
                </td>

                <!-- Auth System -->
                <td class="px-8 py-6">
                    <form action="{{ route('admin.mikrotik.sync_radius', $router) }}" method="POST">
                        @csrf
                        <button type="submit" class="flex flex-col items-start gap-1 p-2 rounded-xl border border-slate-100 bg-white hover:border-brand-indigo/30 hover:bg-brand-indigo/[0.02] transition-all group/btn shadow-sm">
                            <div class="flex items-center gap-2">
                                <i data-lucide="shield-check" class="w-3 h-3 text-brand-indigo"></i>
                                <span class="text-[9px] font-headings font-black text-slate-900 uppercase tracking-widest">DEPLOY_POLICY</span>
                            </div>
                            <span class="text-[8px] font-geist font-medium text-slate-400 uppercase tracking-tighter italic">Optimized for Tunnel 192.168.100.1</span>
                        </button>
                    </form>
                </td>

                <!-- Capacity -->
                <td class="px-8 py-6">
                    <div class="flex items-baseline gap-1">
                        <span class="text-xl font-geist font-black text-saas-text-heading tracking-tighter tabular-nums leading-none">{{ $router->customers()->count() }}</span>
                        <span class="text-[10px] font-outfit font-bold text-slate-400 uppercase italic tracking-widest opacity-60">Customers</span>
                    </div>
                </td>

                <!-- Actions -->
                <td class="px-8 py-6">
                    <div class="flex items-center justify-end gap-2.5">
                        <a href="{{ route('admin.settings.mikrotik.routers.edit', $router) }}" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-warning-amber hover:border-warning-amber/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Edit Router">
                            <i data-lucide="settings-2" class="w-4 h-4" style="stroke-width: 1.5"></i>
                        </a>
                        <form action="{{ route('admin.settings.mikrotik.routers.destroy', $router) }}" method="POST" class="inline" id="delete-router-{{ $router->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" @click="$dispatch('open-confirm', { 
                                    title: 'Delete Router?', 
                                    message: 'Are you sure you want to delete router {{ $router->name }}? This action is permanent.',
                                    variant: 'danger',
                                    confirmText: '{{ __('messages.delete') }}',
                                    onConfirm: () => document.getElementById('delete-router-{{ $router->id }}').submit() 
                               Status: UNEXPECTED_VALUE, toolAction: Memperbarui desain UI daftar router dengan Link Matrix (WAN & VPN) dan tombol Deploy Policy., toolSummary: Desain UI Router Table. })" 
                                    class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-danger-rose hover:border-danger-rose/30 rounded-xl flex items-center justify-center transition-all shadow-sm" {{ $router->customers()->count() > 0 ? 'disabled style="opacity:0.2; cursor:not-allowed"' : '' }}>
                                <i data-lucide="trash-2" class="w-4 h-4" style="stroke-width: 1.5"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-8 py-32 text-center">
                    <div class="w-20 h-20 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 border border-slate-100 grayscale opacity-40">
                        <i data-lucide="cloud-off" class="w-10 h-10 text-slate-400"></i>
                    </div>
                    <h5 class="text-lg font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic leading-none">No Routers Found</h5>
                    <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.2em] mt-3 italic opacity-60 leading-none">No routers found in the registry.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </x-enterprise.data-table>
</div>
@endsection
