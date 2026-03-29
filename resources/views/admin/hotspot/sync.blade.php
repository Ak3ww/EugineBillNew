@extends('layouts.enterprise.admin')

@section('title', 'Orchestration Hub: Hotspot Synchronization')
@section('page-title', 'Network Convergence Control')

@section('content')
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Data Synchronization Layer</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Converge<br><span class="text-brand-indigo">Edge Protocols</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                2-Way Orchestration between RADIUS & MikroTik NAS
            </p>
        </div>
        <div class="flex items-center gap-3">
             <x-enterprise.button :route="route('admin.hotspot.index')" variant="secondary" size="lg" class="shadow-sm">
                <i data-lucide="chevron-left" class="w-4 h-4 mr-2" style="stroke-width: 2"></i> BACK TO DASHBOARD
            </x-enterprise.button>
        </div>
    </div>

    <!-- Inventory Matrix (High-Density Metrics) -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <x-enterprise.premium-card class="bg-white border-slate-200/60 p-6 flex flex-col items-center justify-center text-center group hover:border-brand-indigo/20 transition-all">
            <span class="text-3xl font-geist font-black text-saas-text-heading group-hover:text-brand-indigo transition-colors tabular-nums">{{ $profiles }}</span>
            <span class="text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest mt-1 italic">DB_PROFILES</span>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="bg-white border-slate-200/60 p-6 flex flex-col items-center justify-center text-center group hover:border-success-emerald/20 transition-all">
            <span class="text-3xl font-geist font-black text-saas-text-heading group-hover:text-success-emerald transition-colors tabular-nums">{{ $vouchers }}</span>
            <span class="text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest mt-1 italic">DB_TOKENS</span>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="bg-white border-slate-200/60 p-6 flex flex-col items-center justify-center text-center group hover:border-warning-amber/20 transition-all">
            <span class="text-3xl font-geist font-black text-warning-amber tabular-nums">{{ $unsyncedProfiles }}</span>
            <span class="text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest mt-1 italic">DRIFT_PROFILES</span>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="bg-white border-slate-200/60 p-6 flex flex-col items-center justify-center text-center group hover:border-warning-amber/20 transition-all">
            <span class="text-3xl font-geist font-black text-warning-amber tabular-nums">{{ $unsyncedVouchers }}</span>
            <span class="text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest mt-1 italic">DRIFT_TOKENS</span>
        </x-enterprise.premium-card>
    </div>

    <!-- Command Architecture -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden p-8">
        <div class="flex items-center gap-4 mb-10">
            <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                <i data-lucide="terminal" class="w-5 h-5" style="stroke-width: 1.5"></i>
            </div>
            <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Convergence Configuration</h3>
        </div>

        <form action="{{ route('admin.hotspot.sync.do') }}" method="POST" id="syncForm" class="space-y-12">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Sync Vector -->
                <div class="space-y-6">
                    <label class="text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic block px-2">Flow Vector</label>
                    <div class="grid grid-cols-1 gap-4">
                        <label class="group relative flex items-center p-6 border border-slate-100 rounded-3xl cursor-pointer hover:border-brand-indigo/20 transition-all bg-slate-50/30">
                            <input type="radio" name="direction" value="pull" checked class="w-5 h-5 border-slate-300 text-brand-indigo focus:ring-brand-indigo/20">
                            <div class="ml-6 flex flex-col">
                                <span class="text-[11px] font-outfit font-black text-saas-text-heading uppercase italic tracking-wider">PULL_ORCHESTRATION</span>
                                <span class="text-[9px] font-geist font-bold text-slate-400 uppercase">Edge Asset => Local Database Buffer</span>
                            </div>
                            <div class="ml-auto opacity-20 group-hover:opacity-100 group-hover:scale-110 transition-all">
                                <i data-lucide="download" class="w-6 h-6 text-brand-indigo"></i>
                            </div>
                        </label>
                        
                        <label class="group relative flex items-center p-6 border border-slate-100 rounded-3xl cursor-pointer hover:border-brand-indigo/20 transition-all bg-slate-50/30">
                            <input type="radio" name="direction" value="push" class="w-5 h-5 border-slate-300 text-brand-indigo focus:ring-brand-indigo/20">
                            <div class="ml-6 flex flex-col">
                                <span class="text-[11px] font-outfit font-black text-saas-text-heading uppercase italic tracking-wider">PUSH_PROVISIONING</span>
                                <span class="text-[9px] font-geist font-bold text-slate-400 uppercase">Local Database Buffer => Edge Asset</span>
                            </div>
                            <div class="ml-auto opacity-20 group-hover:opacity-100 group-hover:scale-110 transition-all">
                                <i data-lucide="upload" class="w-6 h-6 text-brand-indigo"></i>
                            </div>
                        </label>
                        
                        <label class="group relative flex items-center p-6 border border-slate-100 rounded-3xl cursor-pointer hover:border-brand-indigo/20 transition-all bg-slate-50/30">
                            <input type="radio" name="direction" value="full" class="w-5 h-5 border-slate-300 text-brand-indigo focus:ring-brand-indigo/20">
                            <div class="ml-6 flex flex-col">
                                <span class="text-[11px] font-outfit font-black text-saas-text-heading uppercase italic tracking-wider">FULL_HANDSHAKE</span>
                                <span class="text-[9px] font-geist font-bold text-slate-400 uppercase">Bidirectional Convergence & Drift Correction</span>
                            </div>
                            <div class="ml-auto opacity-20 group-hover:opacity-100 group-hover:scale-110 transition-all">
                                <i data-lucide="refresh-cw" class="w-6 h-6 text-brand-indigo"></i>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Asset Type -->
                <div class="space-y-6">
                    <label class="text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic block px-2">Data Packet Profile</label>
                    <div class="grid grid-cols-1 gap-4">
                        <label class="group relative flex items-center p-6 border border-slate-100 rounded-3xl cursor-pointer hover:border-brand-indigo/20 transition-all">
                            <input type="radio" name="type" value="all" checked class="w-5 h-5 border-slate-300 text-brand-indigo focus:ring-brand-indigo/20">
                            <div class="ml-6 flex flex-col">
                                <span class="text-[11px] font-outfit font-black text-saas-text-heading uppercase italic tracking-wider">TOTAL_PAYLOAD</span>
                                <span class="text-[9px] font-geist font-bold text-slate-400 uppercase">Synchronize Profiles & Auth Tokens</span>
                            </div>
                        </label>

                        <label class="group relative flex items-center p-6 border border-slate-100 rounded-3xl cursor-pointer hover:border-brand-indigo/20 transition-all">
                            <input type="radio" name="type" value="profile" class="w-5 h-5 border-slate-300 text-brand-indigo focus:ring-brand-indigo/20">
                            <div class="ml-6 flex flex-col">
                                <span class="text-[11px] font-outfit font-black text-saas-text-heading uppercase italic tracking-wider">SCHEMA_ONLY</span>
                                <span class="text-[9px] font-geist font-bold text-slate-400 uppercase">Only Synchronize Logical Service Tiers</span>
                            </div>
                        </label>

                        <label class="group relative flex items-center p-6 border border-slate-100 rounded-3xl cursor-pointer hover:border-brand-indigo/20 transition-all">
                            <input type="radio" name="type" value="voucher" class="w-5 h-5 border-slate-300 text-brand-indigo focus:ring-brand-indigo/20">
                            <div class="ml-6 flex flex-col">
                                <span class="text-[11px] font-outfit font-black text-saas-text-heading uppercase italic tracking-wider">TOKEN_ONLY</span>
                                <span class="text-[9px] font-geist font-bold text-slate-400 uppercase">Only Synchronize Security Credentials</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Execution Trigger -->
            <div class="pt-8 border-t border-slate-50 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="flex items-center gap-4 bg-brand-indigo/[0.03] px-6 py-4 rounded-3xl border border-brand-indigo/10">
                    <div class="w-10 h-10 bg-white border border-brand-indigo/10 rounded-xl flex items-center justify-center text-brand-indigo shadow-sm relative">
                        <i data-lucide="link" class="w-5 h-5" style="stroke-width: 1.5"></i>
                        @if($mikrotikConnected)
                             <span class="absolute -top-1 -right-1 w-3 h-3 bg-success-emerald border-2 border-white rounded-full animate-pulse"></span>
                        @endif
                    </div>
                    <p class="text-[10px] font-outfit font-bold text-brand-indigo uppercase tracking-widest leading-relaxed italic max-w-sm">
                        @if($mikrotikConnected)
                            Edge Status: <strong>ESTABLISHED</strong>. NAS link is active and ready for packet orchestration.
                        @else
                            Edge Status: <strong>VOID</strong>. Please establish a NAS connection before convergence.
                        @endif
                    </p>
                </div>

                <x-enterprise.button type="button" variant="brand" size="lg" class="w-full md:w-auto px-16 py-6 shadow-layered-indigo italic" :disabled="!$mikrotikConnected" onclick="initiateSync(this)">
                    INITIATE CONVERGENCE <i data-lucide="zap" class="w-4 h-4 ml-3 fill-current"></i>
                </x-enterprise.button>
            </div>
        </form>
    </x-enterprise.premium-card>

    <!-- Recent History Matrix -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-9 h-9 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-slate-400">
                    <i data-lucide="clock" class="w-4.5 h-4.5" style="stroke-width: 1.5"></i>
                </div>
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Orchestration History</h3>
            </div>
            <a href="{{ route('admin.hotspot.logs') }}" class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-widest italic hover:translate-x-1 transition-transform inline-flex items-center gap-2">
                FULL_LOG <i data-lucide="chevron-right" class="w-3 h-3"></i>
            </a>
        </div>

        <x-enterprise.data-table>
            <thead class="bg-slate-50/50 border-b border-slate-100">
                <tr>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Chronos</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Payload</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Vector</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Status</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic text-right">Delta (C/U)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($recentLogs as $log)
                <tr class="hover:bg-slate-50/30 transition-all">
                    <td class="px-8 py-5">
                        <span class="text-[11px] font-geist font-black text-saas-text-heading tabular-nums italic uppercase tracking-wider">{{ $log->created_at->format('d M H:i') }}</span>
                    </td>
                    <td class="px-8 py-5">
                        <span class="text-[10px] font-outfit font-extrabold text-saas-text-heading uppercase italic tracking-widest">{{ $log->type }}</span>
                    </td>
                    <td class="px-8 py-5">
                        <span class="text-[10px] font-outfit font-black text-slate-400 uppercase italic">{!! strip_tags($log->direction_label) !!}</span>
                    </td>
                    <td class="px-8 py-5 text-[9px]">
                        {!! $log->status_badge !!}
                    </td>
                    <td class="px-8 py-5 text-right tabular-nums font-geist font-bold text-[11px]">
                        <span class="text-success-emerald">+{{ $log->created }}</span> <span class="mx-2 text-slate-200">/</span> <span class="text-brand-indigo">~{{ $log->updated }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-16 text-center text-slate-300 italic uppercase text-[10px] tracking-widest font-outfit font-bold">No synchronization events recorded</td>
                </tr>
                @endforelse
            </tbody>
        </x-enterprise.data-table>
    </x-enterprise.premium-card>
</div>

@push('scripts')
<script>
    function initiateSync(btn) {
        btn.disabled = true;
        btn.innerHTML = '<div class="w-5 h-5 border-3 border-white/30 border-t-white rounded-full animate-spin mr-3"></div> ORCHESTRATING CONVERGENCE...';
        btn.classList.add('opacity-80', 'cursor-wait');
        document.getElementById('syncForm').submit();
    }
</script>
@endpush
@endsection
