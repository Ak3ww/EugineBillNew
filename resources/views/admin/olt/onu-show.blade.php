@extends('layouts.enterprise.admin')

@section('page-title-prefix', 'Edge Intelligence')
@section('page-title-suffix', 'ONU Asset Diagnostics')
@section('title', 'Node Intelligence: ' . $onu->serial_number)

@section('topbar-stats')
    <div class="flex items-center gap-4">
        <x-enterprise.back-button :route="route('admin.olt.onu.index')" />
        <div class="h-4 w-px bg-slate-200"></div>
        <div class="flex flex-col">
            <h1 class="text-[12px] font-headings font-black text-saas-text-heading uppercase tracking-widest leading-none">{{ $onu->serial_number }}</h1>
            <p class="text-[8px] font-headings font-bold text-slate-400 uppercase tracking-widest mt-1">Parent: {{ $onu->olt->name }} <span class="mx-1 text-slate-300">|</span> Port: {{ $onu->pon_location }}</p>
        </div>
    </div>
@endsection

@section('topbar-actions')
    <div class="flex items-center gap-3">
        <x-enterprise.button type="button" variant="primary" size="sm" class="h-9 px-6 bg-orange-500 border-orange-600 hover:bg-orange-600 shadow-glow-orange font-black uppercase tracking-widest text-[9px]" onclick="rebootOnu()">
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5 mr-2"></i> REBOOT_NODE
        </x-enterprise.button>
        <div class="h-4 w-px bg-slate-200 mx-1"></div>
        <x-enterprise.button type="button" variant="secondary" size="sm" class="h-9 px-4 font-black uppercase tracking-widest text-[9px] text-danger-rose hover:bg-danger-rose/[0.03] border-slate-200" @click="$dispatch('open-confirm', { 
                                title: 'Terminate Node Association?', 
                                message: 'Apakah Anda yakin ingin menghapus aset ONU ini dari infrastruktur? Tindakan ini bersifat permanen.',
                                variant: 'danger',
                                confirmText: 'Confirm Decommission',
                                onConfirm: () => {
                                    const form = document.createElement('form');
                                    form.method = 'POST';
                                    form.action = '{{ route('admin.olt.onu.destroy', $onu) }}';
                                    form.innerHTML = '@csrf @method('DELETE')';
                                    document.body.appendChild(form);
                                    form.submit();
                                }
                            })">
            <i data-lucide="trash-2" class="w-4 h-4"></i>
        </x-enterprise.button>
    </div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-1000 pb-24">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Telemetry Intelligence (Left) -->
        <div class="lg:col-span-8 space-y-8">
            <!-- Optical Signal Telemetry -->
            <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered">
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic mb-10 flex items-center gap-2">
                    <i data-lucide="zap" class="w-4 h-4 text-warning-amber"></i> Optical Signal Telemetry
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <!-- RX Power Gauge -->
                    <div class="p-8 bg-slate-50 border border-slate-200 rounded-[2.5rem] group hover:border-brand-indigo/30 transition-all shadow-sm/soft">
                        <div class="flex justify-between items-start mb-6">
                            <span class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">RX POWER (SENSITIVITY)</span>
                            <div class="px-3 py-1 {{ $onu->rx_power >= -25 ? 'bg-success-emerald/10 text-success-emerald' : 'bg-danger-rose/10 text-danger-rose' }} rounded-lg text-[9px] font-outfit font-black uppercase italic tracking-widest">
                                {{ $onu->rx_power >= -25 ? 'OPTIMAL_DBM' : 'CRITICAL_ATTENUATION' }}
                            </div>
                        </div>
                        <div class="flex items-baseline gap-2 mb-6">
                            <span class="text-6xl font-geist font-black text-saas-text-heading tracking-widest italic tabular-nums">{{ $onu->rx_power ?? '0.00' }}</span>
                            <span class="text-xl font-outfit font-black text-slate-300 uppercase italic">dBm</span>
                        </div>
                        <div class="w-full bg-slate-200/50 rounded-full h-2.5 overflow-hidden border border-slate-200/50">
                            @php
                                $rxPercent = $onu->rx_power ? min(100, max(5, (($onu->rx_power + 35) / 25) * 100)) : 0;
                                $rxColorClass = $onu->rx_power >= -25 ? 'bg-success-emerald' : ($onu->rx_power >= -28 ? 'bg-warning-amber' : 'bg-danger-rose');
                            @endphp
                            <div class="h-full {{ $rxColorClass }} transition-all duration-1000 origin-left" style="width: {{ $rxPercent }}%"></div>
                        </div>
                        <p class="text-[8px] font-outfit font-bold text-slate-300 uppercase tracking-[0.2em] mt-5 italic text-center">STANDARD OPERATING RANGE: -8dBm TO -25dBm</p>
                    </div>

                    <!-- Digital Pulse Hub -->
                    <div class="grid grid-rows-2 gap-8">
                        <div class="p-7 bg-slate-50 border border-slate-200 rounded-3xl flex items-center justify-between shadow-sm/soft hover:border-brand-indigo/20 transition-all">
                            <div class="space-y-1">
                                <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">TX POWER</p>
                                <p class="text-3xl font-geist font-black text-saas-text-heading tracking-tighter tabular-nums italic">{{ $onu->tx_power ?? '0.00' }} <span class="text-sm font-outfit font-bold text-slate-300 ml-1">dBm</span></p>
                            </div>
                            <div class="w-14 h-14 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm">
                                <i data-lucide="send" class="w-7 h-7" style="stroke-width: 1.5"></i>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-8">
                            <div class="p-7 bg-slate-50 border border-slate-200 rounded-3xl flex flex-col items-center justify-center text-center shadow-sm/soft hover:border-brand-indigo/20 transition-all">
                                <p class="text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest mb-2 italic">THERMAL</p>
                                <p class="text-3xl font-geist font-black text-saas-text-heading tracking-tighter tabular-nums italic">{{ $onu->temperature ?? '0' }}°C</p>
                            </div>
                            <div class="p-7 bg-slate-50 border border-slate-200 rounded-3xl flex flex-col items-center justify-center text-center shadow-sm/soft hover:border-brand-indigo/20 transition-all">
                                <p class="text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest mb-2">VOLTAGE</p>
                                <p class="text-3xl font-geist font-black text-saas-text-heading tracking-tighter tabular-nums italic">{{ $onu->voltage ?? '0' }}<span class="text-lg text-slate-300 ml-0.5">V</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </x-enterprise.premium-card>

            <!-- Traffic Aggregation Aggregator -->
            <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered">
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic mb-10 flex items-center gap-2">
                    <i data-lucide="bar-chart-3" class="w-4 h-4 text-brand-indigo"></i> Traffic Dynamic Metrics
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="relative p-10 bg-slate-50 border border-slate-200 rounded-[3rem] overflow-hidden group shadow-sm/soft hover:border-success-emerald/30 transition-all">
                        <div class="absolute -right-4 -top-4 w-32 h-32 bg-success-emerald/5 blur-3xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="relative flex items-center gap-8">
                            <div class="w-20 h-20 bg-success-emerald/[0.03] border border-success-emerald/10 rounded-[2rem] flex items-center justify-center text-success-emerald shadow-inner group-hover:scale-110 transition-transform">
                                <i data-lucide="download" class="w-10 h-10" style="stroke-width: 1.2"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-[0.2em] mb-2 italic">AGGREGATED RX</p>
                                <p class="text-4xl font-geist font-black text-saas-text-heading tracking-widest tabular-nums italic">{{ number_format($onu->rx_bytes / 1024 / 1024 / 1024, 2) }} <span class="text-xl font-outfit font-black text-slate-300 italic">GB</span></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="relative p-10 bg-slate-50 border border-slate-200 rounded-[3rem] overflow-hidden group shadow-sm/soft hover:border-brand-indigo/30 transition-all">
                        <div class="absolute -right-4 -top-4 w-32 h-32 bg-brand-indigo/5 blur-3xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="relative flex items-center gap-8">
                            <div class="w-20 h-20 bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-[2rem] flex items-center justify-center text-brand-indigo shadow-inner group-hover:scale-110 transition-transform">
                                <i data-lucide="upload" class="w-10 h-10" style="stroke-width: 1.2"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-[0.2em] mb-2 italic">AGGREGATED TX</p>
                                <p class="text-4xl font-geist font-black text-saas-text-heading tracking-widest tabular-nums italic">{{ number_format($onu->tx_bytes / 1024 / 1024 / 1024, 2) }} <span class="text-xl font-outfit font-black text-slate-300 italic">GB</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </x-enterprise.premium-card>
        </div>

        <!-- Registry & Governance (Right) -->
        <div class="lg:col-span-4 space-y-8">
            <!-- Asset Profile Calibration -->
            <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered">
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic mb-8 flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-4 h-4 text-brand-indigo"></i> Asset Calibration
                </h3>
                
                <form action="{{ route('admin.olt.onu.update', $onu) }}" method="POST" class="space-y-6" id="calibForm">
                    @csrf
                    @method('PUT')
                    
                    <x-enterprise.form-group label="Asset Display Name" name="name">
                        <x-enterprise.input name="name" :value="$onu->name" placeholder="ONU_LABEL_01" class="font-bold uppercase italic tracking-tight" />
                    </x-enterprise.form-group>

                    <x-enterprise.form-group label="Hardware Model SKU" name="model">
                        <x-enterprise.input name="model" :value="$onu->model" placeholder="F660, HG8245H, etc." class="font-bold uppercase tracking-widest" />
                    </x-enterprise.form-group>

                    <x-enterprise.form-group label="Assigned Entity" name="customer_id">
                        <div class="relative">
                            <select name="customer_id" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none appearance-none transition-all shadow-sm/soft italic">
                                <option value="">-- UNASSIGNED / STOCK --</option>
                                @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ $onu->customer_id == $customer->id ? 'selected' : '' }}>
                                    {{ strtoupper($customer->name) }}
                                </option>
                                @endforeach
                            </select>
                            <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                        </div>
                    </x-enterprise.form-group>

                    <button type="submit" class="w-full py-5 bg-brand-indigo text-white rounded-[2rem] text-[10px] font-outfit font-black uppercase tracking-widest hover:shadow-layered-indigo transition-all active:scale-95 italic flex items-center justify-center gap-2" onclick="submitCalib(this)">
                         COMMIT CHANGES <i data-lucide="save" class="w-4 h-4" style="stroke-width: 2.5"></i>
                    </button>
                </form>

                <div class="mt-8 pt-8 border-t border-slate-100 space-y-4">
                    <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-100 rounded-2xl shadow-sm/soft">
                        <span class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-[0.2em] italic">MAC ADDR</span>
                        <span class="text-[12px] font-geist font-black text-saas-text-heading tabular-nums uppercase">{{ $onu->mac_address ?? 'NONE' }}</span>
                    </div>
                    <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-100 rounded-2xl shadow-sm/soft">
                        <span class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-[0.2em] italic">FIRMWARE</span>
                        <span class="text-[12px] font-geist font-bold text-slate-500 tabular-nums">{{ $onu->firmware_version ?? '0.0.0' }}</span>
                    </div>
                </div>
            </x-enterprise.premium-card>

            <!-- Operational Status Archive -->
            <x-enterprise.premium-card class="bg-slate-50 border-slate-200 shadow-sm overflow-hidden p-0">
                <div class="p-8 pb-4 flex items-center justify-between">
                     <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic flex items-center gap-2">
                        <i data-lucide="history" class="w-4 h-4 text-slate-400"></i> Operational Pulse
                    </h3>
                    <div class="px-2.5 py-0.5 bg-white border border-slate-200 rounded-md text-[8px] font-outfit font-black text-slate-400 uppercase tracking-widest italic leading-none">
                        LIVE LOGS
                    </div>
                </div>
                
                <div class="p-8 pt-4 space-y-6 max-h-[350px] overflow-y-auto custom-scrollbar">
                    @forelse($onu->statusLogs as $log)
                        <div class="relative pl-8 pb-6 border-l-2 border-slate-200 last:pb-0 last:border-l-transparent">
                            @php
                                $lColor = $log->new_status == 'online' ? 'bg-success-emerald' : ($log->new_status == 'los' ? 'bg-danger-rose' : 'bg-slate-400');
                                $lShadow = $log->new_status == 'online' ? 'shadow-success-emerald/50' : ($log->new_status == 'los' ? 'shadow-danger-rose/50' : '');
                            @endphp
                            <div class="absolute top-0 left-[-6px] w-3 h-3 rounded-full {{ $lColor }} shadow-sm {{ $lShadow }}"></div>
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest leading-none mb-1.5 italic">{{ strtoupper($log->new_status) }}</p>
                                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic tabular-nums opacity-60">{{ $log->created_at->format('d M | H:i:s') }}</p>
                                </div>
                                <span class="text-[8px] font-geist font-extrabold text-slate-300 uppercase tracking-tighter">{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="py-16 text-center group">
                            <i data-lucide="archive-x" class="w-12 h-12 mx-auto mb-4 text-slate-200 group-hover:rotate-12 transition-transform"></i>
                            <p class="text-[10px] font-outfit font-bold text-slate-300 uppercase tracking-[0.2em] italic leading-relaxed px-10">No operational history pulse archived for this node</p>
                        </div>
                    @endforelse
                </div>

                <!-- Status Force Protocol -->
                <div class="p-8 border-t border-slate-200 bg-white">
                    <p class="text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-[0.2em] mb-4 italic text-center leading-none">Protocol Status Override</p>
                    <form action="{{ route('admin.olt.onu.status', $onu) }}" method="POST" class="flex gap-2">
                        @csrf
                        <div class="relative flex-1">
                            <select name="status" class="w-full appearance-none pl-5 pr-10 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-[10px] font-outfit font-black text-saas-text-heading uppercase tracking-widest focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all cursor-pointer italic">
                                <option value="online">ALIVE_ONLINE</option>
                                <option value="offline">INACTIVE_OFFLINE</option>
                                <option value="los">LOS_FAILURE</option>
                                <option value="dyinggasp">DYING_GASP</option>
                            </select>
                            <i data-lucide="chevron-up" class="absolute right-4 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-300 pointer-events-none"></i>
                        </div>
                        <button type="submit" class="px-6 py-3.5 bg-white border border-slate-200 text-saas-text-muted rounded-xl text-[9px] font-outfit font-black uppercase tracking-widest hover:text-brand-indigo hover:border-brand-indigo/30 transition-all shadow-sm italic">
                            FORCE
                        </button>
                    </form>
                </div>
            </x-enterprise.premium-card>
        </div>
    </div>
</div>

@push('scripts')
<script>
function rebootOnu() {
    @dispatch('open-confirm', { 
        title: 'Initiate Hardware Reboot?', 
        message: 'Apakah Anda yakin ingin melakukan reboot pada ONU {{ $onu->serial_number }}? Koneksi subscriber akan terputus sementara.',
        variant: 'warning',
        confirmText: 'Execute Reboot',
        onConfirm: () => {
             fetch('{{ route("admin.olt.onu.reboot", $onu) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(r => r.json())
            .then(data => {
                alert(data.message);
                window.location.reload();
            });
        }
    })
}

function submitCalib(btn) {
    btn.disabled = true;
    btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin mr-2"></div> SYNCING...';
    btn.classList.add('opacity-80', 'cursor-wait');
    document.getElementById('calibForm').submit();
}
</script>
@endpush

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 3px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #cbd5e1;
    }
</style>
@endsection
