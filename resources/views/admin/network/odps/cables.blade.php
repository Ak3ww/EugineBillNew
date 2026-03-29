@extends('layouts.enterprise.admin')

@section('title', "Cable Architecture: {$odp->name}")
@section('page-title', 'Physical Layer Topology')

@section('content')
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Passive Link Infrastructure</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Cable Architecture<br><span class="text-brand-indigo">{{ $odp->name }}</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Granular Mapping of Optical Port Assignments and Physical Deployment Metrics
            </p>
        </div>
        <div class="flex items-center gap-3">
            <x-enterprise.button :route="route('admin.network.odps.index')" variant="secondary" size="lg" class="px-8 py-5 shadow-sm/soft italic">
                <i data-lucide="arrow-left" class="w-5 h-5 mr-3"></i> BACK_TO_MATRIX
            </x-enterprise.button>
            <x-enterprise.button :route="route('admin.network.odps.cables.create', $odp)" variant="brand" size="lg" class="px-10 py-5 shadow-layered-indigo italic">
                <i data-lucide="plus-circle" class="w-5 h-5 mr-3 transition-transform group-hover:rotate-90"></i>
                DEPLOY_NEW_LINK
            </x-enterprise.button>
        </div>
    </div>

    <!-- Infrastructure Pulse -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <x-enterprise.premium-card class="p-8 group h-glow-indigo">
            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-3 italic leading-none">Port Occupancy</p>
            <div class="flex items-center justify-between">
                <h3 class="text-3xl font-geist font-black text-saas-text-heading italic tabular-nums leading-none">{{ $odp->used_ports }} / {{ $odp->capacity }}</h3>
                <div class="w-10 h-10 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-300">
                    <i data-lucide="layers" class="w-5 h-5"></i>
                </div>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="p-8 group">
            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-3 italic leading-none">Available Nodes</p>
            <div class="flex items-center justify-between">
                <h3 class="text-3xl font-geist font-black text-success-emerald italic tabular-nums leading-none">{{ $odp->capacity - $odp->used_ports }}</h3>
                <div class="w-10 h-10 bg-success-emerald/5 border border-success-emerald/10 rounded-xl flex items-center justify-center text-success-emerald">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="p-8 group">
            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-3 italic leading-none">Saturation %</p>
            <div class="flex items-center justify-between">
                @php $saturation = ($odp->capacity > 0) ? ($odp->used_ports / $odp->capacity) * 100 : 0; @endphp
                <h3 class="text-3xl font-geist font-black text-{{ $saturation > 85 ? 'danger-rose' : 'saas-text-heading' }} italic tabular-nums leading-none">{{ number_format($saturation, 1) }}%</h3>
                <div class="w-10 h-10 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-300">
                    <i data-lucide="bar-chart" class="w-5 h-5"></i>
                </div>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="p-8 group">
            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-3 italic leading-none">Physical State</p>
            <div class="flex items-center justify-between">
                <h3 class="text-[12px] font-outfit font-black text-saas-text-heading uppercase italic tracking-widest leading-none">OPERATIONAL</h3>
                <div class="w-3 h-3 rounded-full bg-success-emerald animate-pulse"></div>
            </div>
        </x-enterprise.premium-card>
    </div>

    <!-- Link Architecture Ledger -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden p-0">
        <div class="px-10 py-7 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo">
                    <i data-lucide="link-2" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Active Link Architecture</h3>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none opacity-60">AUDIT_SNAPSHOT_OF_PHYSICAL_CABLE_DEPLOYMENT</p>
                </div>
            </div>
        </div>

        <x-enterprise.data-table>
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">PORT_ID</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">SUBSCRIBER_NODE</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">PHYSICAL_LENGTH</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">CABLE_TYPE</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">DEPLOYMENT_TIMESTAMP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($cables as $cable)
                <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                    <td class="px-10 py-6">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-[11px] font-geist font-black text-brand-indigo italic tabular-nums">
                                {{ $cable->port_number }}
                            </div>
                            <span class="text-[10px] font-outfit font-black text-saas-text-heading uppercase italic tracking-widest">PORT_NODE</span>
                        </div>
                    </td>
                    <td class="px-10 py-6">
                        <div class="flex flex-col gap-1">
                            <span class="text-[13px] font-geist font-black text-saas-text-heading italic uppercase tracking-tighter leading-none group-hover:text-brand-indigo transition-colors">{{ $cable->customer ? $cable->customer->name : 'UNASSIGNED_NULL' }}</span>
                            <span class="text-[9px] font-geist font-bold text-slate-300 uppercase italic opacity-60 tracking-widest">{{ $cable->customer ? $cable->customer->phone : 'NO_AUTH_IDENTITY' }}</span>
                        </div>
                    </td>
                    <td class="px-10 py-6">
                        <div class="flex items-center gap-2 text-saas-text-muted">
                            <i data-lucide="ruler" class="w-3.5 h-3.5 opacity-40"></i>
                            <span class="text-[12px] font-geist font-black text-saas-text-heading italic tabular-nums">{{ $cable->cable_length }} METER</span>
                        </div>
                    </td>
                    <td class="px-10 py-6">
                        <x-enterprise.badge variant="neutral" size="sm" class="italic font-black px-4 uppercase tracking-[0.1em]">
                            {{ strtoupper($cable->cable_type ?? 'GENERIC_DROP') }}
                        </x-enterprise.badge>
                    </td>
                    <td class="px-10 py-6 text-right">
                        <span class="text-[11px] font-geist font-black text-slate-400 tracking-widest uppercase italic tabular-nums leading-none">{{ $cable->installation_date ? $cable->installation_date->format('d/m • Y') : 'EPOCH_NULL' }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-10 py-24 text-center grayscale opacity-40">
                         <div class="w-20 h-20 bg-slate-50 border border-slate-100 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 shadow-inner/soft">
                            <i data-lucide="unlink-2" class="w-10 h-10 text-slate-200"></i>
                        </div>
                        <h5 class="text-[13px] font-outfit font-black uppercase tracking-widest italic leading-none">ARCHITECTURAL_VOID</h3>
                        <p class="text-[10px] font-outfit font-bold text-saas-text-muted mt-2 italic">Zero physical link deployments localized in this ODP node.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </x-enterprise.data-table>
    </x-enterprise.premium-card>
</div>
@endsection
