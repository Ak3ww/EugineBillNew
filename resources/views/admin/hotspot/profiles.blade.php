@extends('layouts.enterprise.admin')

@section('title', 'Service Tiers: Hotspot Profiles')
@section('page-title', 'Network Infrastructure Control')

@section('content')
<div class="space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Service Architecture Hub</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Service<br><span class="text-brand-indigo">Profiles</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] italic leading-none">
                Monitoring {{ $profiles->count() }} Logical High-Speed Data Tiers
            </p>
        </div>
        <div class="flex items-center gap-3">
            <form action="{{ route('admin.hotspot.sync.do') }}" method="POST" id="syncForm">
                @csrf
                <input type="hidden" name="direction" value="pull">
                <input type="hidden" name="type" value="profile">
                <x-enterprise.button type="button" variant="secondary" size="lg" class="px-8 shadow-sm" onclick="this.disabled=true; document.getElementById('syncForm').submit();">
                    <i data-lucide="refresh-cw" class="w-4 h-4 mr-2" style="stroke-width: 2"></i> SYNC FROM EDGE
                </x-enterprise.button>
            </form>
            <x-enterprise.button :route="route('admin.hotspot.profiles.create')" variant="brand" size="lg" class="px-10 py-5 shadow-layered-indigo">
                <i data-lucide="plus-circle" class="w-5 h-5 mr-3 transition-transform group-hover:rotate-90" style="stroke-width: 2"></i>
                NEW SERVICE TIER
            </x-enterprise.button>
        </div>
    </div>

    <!-- Asset Registry Table -->
    <x-enterprise.data-table>
        <thead class="bg-slate-50/80 border-b border-slate-200/60 sticky top-0 z-10 backdrop-blur-md">
            <tr>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Profile Identity</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Throughput (Speed)</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Fiscal Valuation</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Active Tokens</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Edge State</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">Operations</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($profiles as $profile)
            <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                <td class="px-8 py-6">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 group-hover:text-brand-indigo group-hover:border-brand-indigo/30 transition-all shadow-sm">
                            <i data-lucide="layers" class="w-5 h-5" style="stroke-width: 1.5"></i>
                        </div>
                        <div class="space-y-1">
                            <span class="text-[13px] font-outfit font-extrabold text-saas-text-heading group-hover:text-brand-indigo transition-colors uppercase italic tracking-tight leading-none">{{ $profile->name }}</span>
                            <p class="text-[8px] font-outfit font-black text-slate-400 uppercase tracking-[0.1em] italic leading-none">ENTITY_ID_{{ $profile->id }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-8 py-6">
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-slate-100 border border-slate-200 rounded-xl w-fit group-hover:bg-brand-indigo/5 transition-colors">
                        <i data-lucide="zap" class="w-3.5 h-3.5 text-brand-indigo opacity-40"></i>
                        <span class="text-[11px] font-geist font-black text-saas-text-heading italic tabular-nums uppercase">{{ $profile->rate_limit ?: 'UNLIMITED_LINK' }}</span>
                    </div>
                </td>
                <td class="px-8 py-6">
                    <span class="text-[14px] font-geist font-bold text-saas-text-heading tabular-nums italic">{{ $profile->formatted_price }}</span>
                </td>
                <td class="px-8 py-6">
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-xl font-geist font-black text-saas-text-heading tracking-tighter tabular-nums leading-none">{{ $profile->vouchers_count }}</span>
                        <span class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic opacity-60">Tokens</span>
                    </div>
                </td>
                <td class="px-8 py-6">
                    @if($profile->synced)
                    <x-enterprise.badge variant="success" size="sm" class="italic flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse shadow-glow-white"></span>
                        EDGE_NOMINAL
                    </x-enterprise.badge>
                    @else
                    <x-enterprise.badge variant="warning" size="sm" class="italic flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-white rounded-full"></span>
                        LOCAL_ONLY
                    </x-enterprise.badge>
                    @endif
                </td>
                <td class="px-8 py-6">
                    <div class="flex items-center justify-end gap-2.5">
                        <a href="{{ route('admin.hotspot.profiles.edit', $profile) }}" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-warning-amber hover:border-warning-amber/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Modify Parameters">
                            <i data-lucide="settings-2" class="w-4 h-4" style="stroke-width: 1.5"></i>
                        </a>
                        <form action="{{ route('admin.hotspot.profiles.delete', $profile) }}" method="POST" class="inline" id="delete-profile-{{ $profile->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" @click="$dispatch('open-confirm', { 
                                    title: 'Strip Service Tier?', 
                                    message: 'Apakah Anda yakin ingin menghapus profil {{ $profile->name }}? Token yang terkait dengan profil ini mungkin kehilangan parameter QoS.',
                                    variant: 'danger',
                                    confirmText: 'Decommission Tier',
                                    onConfirm: () => document.getElementById('delete-profile-{{ $profile->id }}').submit() 
                                })" 
                                    class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-danger-rose hover:border-danger-rose/30 rounded-xl flex items-center justify-center transition-all shadow-sm">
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
                        <i data-lucide="layers-2" class="w-10 h-10 text-slate-400"></i>
                    </div>
                    <h5 class="text-lg font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic leading-none">Catalog Empty</h5>
                    <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.2em] mt-3 italic opacity-60 leading-none">No hotspot service profiles detected in active catalog.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </x-enterprise.data-table>

    <!-- Pagination Hub -->
    @if($profiles->count() > 0 && method_exists($profiles, 'hasPages') && $profiles->hasPages())
    <div class="px-4">
        {{ $profiles->links() }}
    </div>
    @endif
</div>
@endsection

