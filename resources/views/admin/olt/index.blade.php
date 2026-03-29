@extends('layouts.enterprise.admin')

@section('title', 'Network Backbone: OLT Matrix')
@section('page-title-prefix', 'Network')
@section('page-title-suffix', 'Backbone')

@section('topbar-stats')
    <div class="flex items-center gap-6">
        <div class="flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-indigo shadow-sm"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Units:</span>
            <span class="text-[11px] font-mono font-bold text-saas-text-heading leading-none">{{ $stats['total_olts'] }}</span>
        </div>
        <div class="h-4 w-px bg-slate-200"></div>
        <div class="flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-success-emerald"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Online:</span>
            <span class="text-[11px] font-mono font-bold text-saas-text-heading leading-none">{{ $stats['online_onus'] }}</span>
        </div>
    </div>
@endsection

@section('topbar-actions')
    <div class="flex items-center gap-3">
        <x-enterprise.button :route="route('admin.olt.onu.index')" variant="secondary" size="md" class="shadow-sm font-black italic text-[9px]">
            <i data-lucide="layout-grid" class="w-3.5 h-3.5 mr-2"></i> ONU INVENTORY
        </x-enterprise.button>
        <x-enterprise.button :route="route('admin.olt.create')" variant="brand" size="md" class="shadow-glow-indigo font-black italic text-[9px] px-6">
            <i data-lucide="plus-circle" class="w-3.5 h-3.5 mr-2"></i> DEPLOY NEW OLT
        </x-enterprise.button>
    </div>
@endsection

@section('content')
<div class="space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">

    <!-- Infrastructure Vital Signs (Telemetry Pulse) -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
        <x-enterprise.premium-card class="group py-6 border-slate-200/60 shadow-sm">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:text-brand-indigo group-hover:bg-brand-indigo/5 transition-all">
                    <i data-lucide="server" class="w-5 h-5" style="stroke-width: 1.5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic">Total Units</p>
                    <p class="text-3xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums">{{ $stats['total_olts'] }}</p>
                </div>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="group py-6 border-success-emerald/20 shadow-sm/soft">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-success-emerald/5 border border-success-emerald/10 rounded-xl flex items-center justify-center text-success-emerald">
                    <i data-lucide="check-circle-2" class="w-5 h-5" style="stroke-width: 1.5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic">Online ONU</p>
                    <div class="flex items-baseline justify-center gap-1">
                        <p class="text-3xl font-geist font-black text-success-emerald italic tracking-tighter tabular-nums">{{ $stats['online_onus'] }}</p>
                        <span class="text-[10px] font-geist font-bold text-slate-400 tabular-nums">{{ $stats['online_percentage'] }}%</span>
                    </div>
                </div>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="group py-6 border-warning-amber/20 shadow-sm/soft">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-warning-amber/5 border border-warning-amber/10 rounded-xl flex items-center justify-center text-warning-amber">
                    <i data-lucide="zap-off" class="w-5 h-5" style="stroke-width: 1.5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic">Dying Gasp</p>
                    <p class="text-3xl font-geist font-black text-warning-amber italic tracking-tighter tabular-nums">{{ $stats['dyinggasp_onus'] }}</p>
                </div>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="group py-6 border-danger-rose/20 shadow-sm/soft">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-danger-rose/5 border border-danger-rose/10 rounded-xl flex items-center justify-center text-danger-rose">
                    <i data-lucide="alert-triangle" class="w-5 h-5" style="stroke-width: 1.5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic">LOS Signal</p>
                    <div class="flex items-baseline justify-center gap-1">
                        <p class="text-3xl font-geist font-black text-danger-rose italic tracking-tighter tabular-nums">{{ $stats['los_onus'] }}</p>
                        <span class="text-[10px] font-geist font-bold text-slate-400 tabular-nums">{{ $stats['los_percentage'] }}%</span>
                    </div>
                </div>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="group py-6 border-slate-200/60 shadow-sm">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-300">
                    <i data-lucide="power" class="w-5 h-5" style="stroke-width: 1.5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-300 uppercase tracking-widest mb-1 italic">Offline</p>
                    <p class="text-3xl font-geist font-black text-slate-300 italic tracking-tighter tabular-nums">{{ $stats['offline_onus'] }}</p>
                </div>
            </div>
        </x-enterprise.premium-card>
    </div>

    <!-- OLT Unit Matrix -->
    <div class="space-y-8">
        @forelse($olts as $olt)
            <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden relative group hover:border-brand-indigo/30 transition-all duration-500">
                <!-- Unit Highlight -->
                <div class="absolute inset-y-0 left-0 w-1.5 {{ $olt->status === 'online' ? 'bg-success-emerald' : 'bg-danger-rose' }} opacity-80"></div>
                
                <div class="flex flex-col lg:flex-row gap-12 p-4">
                    <!-- Unit Meta -->
                    <div class="lg:w-1/3 flex flex-col justify-between space-y-8">
                        <div class="flex items-center gap-6">
                            <div class="w-16 h-16 bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-2xl flex items-center justify-center text-brand-indigo shadow-inner group-hover:scale-110 transition-transform duration-500">
                                <i data-lucide="cpu" class="w-8 h-8" style="stroke-width: 1.2"></i>
                            </div>
                            <div class="space-y-1">
                                <div class="flex items-center gap-3">
                                    <h3 class="text-xl md:text-2xl font-outfit font-extrabold text-saas-text-heading italic uppercase tracking-tight leading-none">{{ $olt->name }}</h3>
                                    <div class="w-2 h-2 rounded-full {{ $olt->status === 'online' ? 'bg-success-emerald animate-pulse shadow-sm shadow-success-emerald/50' : 'bg-danger-rose shadow-sm shadow-danger-rose/50' }}"></div>
                                </div>
                                <p class="text-[10px] font-outfit font-bold text-slate-400 uppercase tracking-[0.2em] italic leading-none">
                                    {{ $olt->brand }} <span class="mx-1 text-slate-200">|</span> {{ $olt->model }}
                                </p>
                            </div>
                        </div>

                        <div class="p-5 bg-slate-50 border border-slate-100 rounded-3xl flex items-center justify-between shadow-sm/soft">
                            <div class="space-y-1">
                                <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest leading-none italic">System Uptime</p>
                                <p class="text-[12px] font-geist font-black text-brand-indigo tabular-nums leading-none italic">{{ $olt->uptime ?? '00:00:00' }}</p>
                            </div>
                            <div class="text-right space-y-1">
                                <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest leading-none italic">Thermal State</p>
                                <p class="text-lg font-geist font-black {{ $olt->temperature > 50 ? 'text-danger-rose' : 'text-success-emerald' }} tabular-nums leading-none italic">{{ $olt->temperature ?? '0' }}°C</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <x-enterprise.button :route="route('admin.olt.show', $olt)" variant="brand" size="md" class="px-8 py-3 italic shadow-sm">
                                DRILL DOWN <i data-lucide="maximize-2" class="w-3.5 h-3.5 ml-2"></i>
                            </x-enterprise.button>
                            <a href="{{ route('admin.olt.edit', $olt) }}" class="flex-1 flex items-center justify-center gap-2 py-3 bg-white border border-slate-200 hover:border-brand-indigo/30 hover:text-brand-indigo rounded-xl text-[10px] font-outfit font-extrabold uppercase tracking-widest transition-all italic text-slate-400">
                                <i data-lucide="settings" class="w-3.5 h-3.5"></i> CONFIG
                            </a>
                        </div>
                    </div>

                    <!-- Distribution Intelligence -->
                    <div class="flex-1 flex flex-col justify-between space-y-8">
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                            <div class="p-5 bg-white border border-slate-100 rounded-2xl flex flex-col items-center gap-2 shadow-sm/soft group/stat hover:bg-slate-50 transition-colors">
                                <p class="text-[8px] font-outfit font-bold text-slate-400 uppercase tracking-widest leading-none italic">PON PORTS</p>
                                <p class="text-xl font-geist font-black text-saas-text-heading tabular-nums italic">{{ $olt->total_pon_ports }}</p>
                            </div>
                            <div class="p-5 bg-white border border-slate-100 rounded-2xl flex flex-col items-center gap-2 shadow-sm/soft group/stat hover:bg-slate-50 transition-colors">
                                <p class="text-[8px] font-outfit font-bold text-slate-400 uppercase tracking-widest leading-none italic">TOT ONU</p>
                                <p class="text-xl font-geist font-black text-saas-text-heading tabular-nums italic">{{ $olt->total_onus }}</p>
                            </div>
                            <div class="p-5 bg-success-emerald/[0.03] border border-success-emerald/10 rounded-2xl flex flex-col items-center gap-2 shadow-sm/soft group/stat hover:bg-success-emerald/[0.06] transition-colors">
                                <p class="text-[8px] font-outfit font-bold text-success-emerald uppercase tracking-widest leading-none italic">ONLINE</p>
                                <p class="text-xl font-geist font-black text-success-emerald tabular-nums italic">{{ $olt->online_onus }}</p>
                            </div>
                            <div class="p-5 bg-danger-rose/[0.03] border border-danger-rose/10 rounded-2xl flex flex-col items-center gap-2 shadow-sm/soft group/stat hover:bg-danger-rose/[0.06] transition-colors">
                                <p class="text-[8px] font-outfit font-bold text-danger-rose uppercase tracking-widest leading-none italic">LOS</p>
                                <p class="text-xl font-geist font-black text-danger-rose tabular-nums italic">{{ $olt->los_onus }}</p>
                            </div>
                            <div class="p-5 bg-warning-amber/[0.03] border border-warning-amber/10 rounded-2xl flex flex-col items-center gap-2 shadow-sm/soft group/stat hover:bg-warning-amber/[0.06] transition-colors">
                                <p class="text-[8px] font-outfit font-bold text-warning-amber uppercase tracking-widest leading-none italic">DYING</p>
                                <p class="text-xl font-geist font-black text-warning-amber tabular-nums italic">{{ $olt->dyinggasp_onus }}</p>
                            </div>
                            <div class="p-5 bg-slate-50 border border-slate-100 rounded-2xl flex flex-col items-center gap-2 shadow-sm/soft group/stat">
                                <p class="text-[8px] font-outfit font-bold text-slate-300 uppercase tracking-widest leading-none italic">OFFLINE</p>
                                <p class="text-xl font-geist font-black text-slate-300 tabular-nums italic">{{ $olt->offline_onus }}</p>
                            </div>
                        </div>

                        <!-- Technical Cooling (Fans) -->
                        <div class="flex flex-wrap gap-4 pt-4 border-t border-slate-100">
                             @forelse($olt->fans as $fan)
                                <div class="flex items-center gap-4 px-5 py-3 bg-slate-50 border border-slate-200 rounded-2xl group/fan hover:border-brand-indigo/20 transition-all shadow-sm/soft">
                                    <div class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center {{ $fan->status == 'online' ? 'text-success-emerald' : 'text-danger-rose' }} transition-colors">
                                        <i data-lucide="fan" class="w-4 h-4 {{ $fan->status == 'online' ? 'animate-spin-slow' : '' }}" style="stroke-width: 1.5"></i>
                                    </div>
                                    <div class="space-y-0.5">
                                        <p class="text-[8px] font-outfit font-bold text-slate-400 uppercase tracking-widest leading-none italic">{{ $fan->fan_name }}</p>
                                        <div class="flex items-center gap-2">
                                            <p class="text-[11px] font-geist font-black text-saas-text-heading tabular-nums leading-none">{{ number_format($fan->speed_rpm) }}</p>
                                            <span class="text-[8px] font-outfit font-bold text-slate-300 uppercase italic">RPM</span>
                                        </div>
                                    </div>
                                    <div class="px-2 py-0.5 rounded-md text-[7px] font-outfit font-black uppercase tracking-widest {{ $fan->status == 'online' ? 'bg-success-emerald/10 text-success-emerald' : 'bg-danger-rose/10 text-danger-rose' }} italic">
                                        {{ $fan->status }}
                                    </div>
                                </div>
                            @empty
                                <div class="flex items-center gap-3 px-6 py-3 bg-slate-100 rounded-2xl border border-dashed border-slate-300 opacity-60">
                                    <i data-lucide="info" class="w-4 h-4 text-slate-400"></i>
                                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic">Fans telemetry restricted or disabled for this unit</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </x-enterprise.premium-card>
        @empty
            <div class="py-32 bg-white border-2 border-dashed border-slate-200 rounded-[3rem] flex flex-col items-center justify-center gap-8 shadow-sm">
                <div class="w-24 h-24 bg-slate-50 rounded-[2.5rem] flex items-center justify-center text-slate-200 border border-slate-100">
                    <i data-lucide="server-off" class="w-12 h-12" style="stroke-width: 1.2"></i>
                </div>
                <div class="text-center space-y-3">
                    <h5 class="text-xl font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic leading-none">Vaccum Detected</h5>
                    <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.2em] italic opacity-60 leading-none">Backbone registry is currently devoid of OLT assets.</p>
                </div>
                <x-enterprise.button :route="route('admin.olt.create')" variant="brand" size="lg" class="px-12 py-6 italic shadow-layered-indigo">
                    PROVISION FIRST OLT <i data-lucide="arrow-right" class="w-4 h-4 ml-3"></i>
                </x-enterprise.button>
            </div>
        @endforelse
    </div>
</div>

<style>
    @keyframes spin-slow {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .animate-spin-slow {
        animation: spin-slow 2s linear infinite;
    }
</style>
@endsection
