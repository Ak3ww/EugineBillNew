@extends('layouts.enterprise.admin')

@section('title', 'Incident Ledger: Network Alerts')
@section('page-title', 'Surveillance Triage')

@section('admin-content')
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Network Surveillance Layer</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Incident<br><span class="text-brand-indigo">Ledger Hub</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Historical Triage & Global Network Anomaly Archive
            </p>
        </div>
        <div class="flex items-center gap-4">
            <form action="{{ route('admin.ip-monitor.alerts.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="px-8 py-4 bg-brand-indigo text-white rounded-2xl text-[9px] font-outfit font-black uppercase tracking-widest shadow-layered-indigo hover:scale-105 transition-all flex items-center gap-2 italic">
                    <i data-lucide="check-check" class="w-4 h-4 text-white/80"></i> ACKNOWLEDGE_ALL
                </button>
            </form>
            <a href="{{ route('admin.ip-monitor.index') }}" class="px-8 py-4 bg-white border border-slate-200 text-slate-400 rounded-2xl text-[9px] font-outfit font-black uppercase tracking-widest hover:text-brand-indigo hover:border-brand-indigo/30 transition-all flex items-center gap-2 italic shadow-sm/soft">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> BACK_TO_SURVEILLANCE
            </a>
        </div>
    </div>

    <!-- Filter Control Layer -->
    <div class="bg-white border border-slate-200/60 p-10 rounded-[3.5rem] shadow-layered-indigo/5">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-8 items-end">
            <div>
                <x-enterprise.form-group label="EVENT_TYPE" icon="layers">
                    <select name="type" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-3.5 px-5 outline-none focus:border-brand-indigo/50 transition-all font-outfit font-black text-[10px] uppercase tracking-widest italic">
                        <option value="">ALL_CHANNELS</option>
                        <option value="down" {{ request('type') == 'down' ? 'selected' : '' }}>NODE_DOWN_events</option>
                        <option value="recovery" {{ request('type') == 'recovery' ? 'selected' : '' }}>RECOVERY_pings</option>
                        <option value="warning" {{ request('type') == 'warning' ? 'selected' : '' }}>WARNING_thresholds</option>
                    </select>
                </x-enterprise.form-group>
            </div>
            <div class="flex items-center pt-8">
                <label class="flex items-center gap-4 cursor-pointer group">
                    <div class="relative">
                        <input type="checkbox" name="unread" value="1" {{ request('unread') ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-indigo"></div>
                    </div>
                    <span class="text-[10px] font-outfit font-black text-saas-text-muted uppercase tracking-widest italic group-hover:text-saas-text-heading transition-colors">UNREAD_ONLY_TRIAGE</span>
                </label>
            </div>
            <div class="md:col-span-2 flex justify-end">
                <button type="submit" class="px-12 py-3.5 bg-brand-indigo text-white font-outfit font-black text-[9px] uppercase tracking-widest rounded-xl shadow-layered-indigo hover:scale-105 transition-all italic">EXEC_FILTER</button>
            </div>
        </form>
    </div>

    <!-- Incident Matrix (Stacked Records) -->
    <div class="space-y-6">
        @forelse($alerts as $alert)
        <div class="p-10 bg-white border border-slate-200/60 rounded-[3.5rem] group hover:bg-slate-50/50 hover:border-brand-indigo/20 transition-all relative overflow-hidden shadow-sm/soft {{ !$alert->is_read ? 'ring-2 ring-brand-indigo/10 bg-brand-indigo/[0.01]' : '' }}">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-10 relative z-10">
                <div class="flex items-start gap-8">
                    @php
                        $isHighAlert = $alert->type_color === 'red' || $alert->type === 'down';
                        $iconClass = $isHighAlert ? 'bg-danger-rose/5 text-danger-rose border-danger-rose/10' : 'bg-warning-amber/5 text-warning-amber border-warning-amber/10';
                    @endphp
                    <div class="w-16 h-16 {{ $iconClass }} border rounded-2xl flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform duration-500">
                        <i data-lucide="{{ $alert->type_icon === 'fa-signal' ? 'wifi' : ($alert->type_icon === 'fa-times-circle' ? 'x-circle' : 'zap') }}" class="w-8 h-8"></i>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center gap-4">
                            <h4 class="text-xl font-outfit font-black text-saas-text-heading tracking-tight uppercase italic">{{ $alert->title }}</h4>
                            @if(!$alert->is_read)
                                <x-enterprise.badge variant="brand" size="sm" class="animate-pulse">NEW_packet</x-enterprise.badge>
                            @endif
                        </div>
                        <p class="text-[12px] font-outfit font-bold text-saas-text-muted max-w-3xl leading-relaxed italic">{{ $alert->message }}</p>
                        <div class="flex flex-wrap items-center gap-8 pt-4">
                            <div class="flex items-center gap-2">
                                <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-300"></i>
                                <span class="text-[10px] font-geist font-black text-slate-400 uppercase italic tracking-widest tabular-nums">{{ $alert->created_at->format('Y_m_d • H:i:s') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i data-lucide="activity" class="w-3.5 h-3.5 text-brand-indigo/50"></i>
                                <span class="text-[10px] font-outfit font-black text-brand-indigo uppercase italic tracking-widest">{{ $alert->created_at->diffForHumans() }}</span>
                            </div>
                            @if($alert->resolved_at)
                            <div class="flex items-center gap-2 px-3 py-1 bg-success-emerald/5 border border-success-emerald/10 text-success-emerald rounded-lg text-[9px] font-outfit font-black uppercase tracking-widest italic">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> RESOLVED {{ $alert->resolved_at->diffForHumans() }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    @if(!$alert->is_read)
                    <form action="{{ route('admin.ip-monitor.alert.read', $alert) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-8 py-3.5 bg-brand-indigo text-white font-outfit font-black text-[9px] uppercase tracking-widest rounded-xl shadow-layered-indigo hover:scale-105 transition-all italic">ACKNOWLEDGE_INCIDENT</button>
                    </form>
                    @endif
                    <button class="w-11 h-11 bg-white border border-slate-200 text-slate-300 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-2xl flex items-center justify-center transition-all shadow-sm">
                        <i data-lucide="more-horizontal" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>
            <i data-lucide="alert-octagon" class="absolute -right-12 -bottom-12 w-56 h-56 text-danger-rose opacity-[0.02] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
        </div>
        @empty
        <div class="py-32 text-center bg-slate-50 border-2 border-dashed border-slate-200 rounded-[5rem] overflow-hidden relative group">
            <div class="w-24 h-24 bg-white border border-slate-100 rounded-[3rem] flex items-center justify-center mx-auto mb-8 shadow-inner/soft group-hover:scale-110 transition-transform duration-700">
                <i data-lucide="shield-check" class="w-12 h-12 text-slate-200"></i>
            </div>
            <h3 class="text-xl font-outfit font-black text-saas-text-heading uppercase tracking-widest italic">LEDGER_STABLE_STATE</h3>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.2em] mt-3 italic">Zero unacknowledged anomalies detected in the surveillance matrix.</p>
            <i data-lucide="check-circle" class="absolute -right-20 -bottom-20 w-80 h-80 text-success-emerald opacity-[0.03] pointer-events-none"></i>
        </div>
        @endforelse
    </div>

    @if($alerts->hasPages())
    <div class="mt-12">
        {{ $alerts->links() }}
    </div>
    @endif
</div>
@endsection
