@extends('layouts.enterprise.admin')

@section('title', 'Reconfiguration: Surveillance Node')
@section('page-title', 'Asset Calibration')

@section('content')
<div class="max-w-4xl mx-auto space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Navigation Strategy -->
    <div class="flex items-center gap-6 mb-12 px-2">
        <x-enterprise.button :route="route('admin.ip-monitor.show', $ipMonitor)" variant="secondary" size="lg" class="w-14 h-14 p-0 flex items-center justify-center rounded-2xl shadow-sm">
            <i data-lucide="arrow-left" class="w-6 h-6"></i>
        </x-enterprise.button>
        <div>
            <h1 class="text-3xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Node<br><span class="text-brand-indigo">Recalibration</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">Adjusting parameters for: {{ $ipMonitor->ip_address }}</p>
        </div>
    </div>

    <!-- The Calibration Interface -->
    <form action="{{ route('admin.ip-monitor.update', $ipMonitor) }}" method="POST" class="space-y-8">
        @csrf
        @method('PUT')
        
        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-10 relative overflow-hidden group">
            <div class="flex items-center gap-4 mb-10 relative z-10">
                <div class="w-11 h-11 rounded-2xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                    <i data-lucide="settings-2" class="w-5 h-5" style="stroke-width: 1.5"></i>
                </div>
                <div class="space-y-0.5">
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Service Geometry</h3>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">PRIMARY_NODE_PARAMS</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative z-10">
                <x-enterprise.form-group label="Target IPv4 Address" name="ip_address">
                    <x-enterprise.input name="ip_address" :value="old('ip_address', $ipMonitor->ip_address)" required placeholder="e.g. 10.20.30.40" class="font-geist font-black italic tabular-nums" />
                </x-enterprise.form-group>

                <x-enterprise.form-group label="Node Mnemonic (Alias)" name="name">
                    <x-enterprise.input name="name" :value="old('name', $ipMonitor->name)" placeholder="e.g. CORE_ROUTER_01" class="italic" />
                </x-enterprise.form-group>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8 relative z-10">
                <x-enterprise.form-group label="Associated Subscriber" name="customer_id">
                    <select name="customer_id" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-[1.5rem] py-5 px-6 outline-none focus:border-brand-indigo/50 transition-all font-outfit font-black text-[11px] uppercase tracking-widest italic shadow-sm/soft">
                        <option value="">-- DIRECT_MONITOR_ONLY --</option>
                        @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id', $ipMonitor->customer_id) == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }} ({{ $customer->pppoe_username }})
                        </option>
                        @endforeach
                    </select>
                </x-enterprise.form-group>

                <x-enterprise.form-group label="Upstream Relay Device" name="network_device_id">
                    <select name="network_device_id" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-[1.5rem] py-5 px-6 outline-none focus:border-brand-indigo/50 transition-all font-outfit font-black text-[11px] uppercase tracking-widest italic shadow-sm/soft">
                        <option value="">-- SYSTEM_DEFAULT_GATEWAY --</option>
                        @foreach($devices as $device)
                        <option value="{{ $device->id }}" {{ old('network_device_id', $ipMonitor->network_device_id) == $device->id ? 'selected' : '' }}>
                            {{ $device->name }} ({{ $device->host }})
                        </option>
                        @endforeach
                    </select>
                </x-enterprise.form-group>
            </div>
            
            <i data-lucide="shield-check" class="absolute -right-8 -top-8 w-48 h-48 text-brand-indigo opacity-[0.02] pointer-events-none rotate-12"></i>
        </x-enterprise.premium-card>

        <!-- Dynamic Control Logic -->
        <x-enterprise.premium-card class="bg-slate-50 border-slate-200/60 shadow-inner/soft p-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="space-y-8">
                    <x-enterprise.form-group label="Heartbeat Pace (Seconds)" name="check_interval">
                        <x-enterprise.input type="number" name="check_interval" :value="old('check_interval', $ipMonitor->check_interval)" required min="60" max="3600" class="font-geist font-black italic tabular-nums" />
                    </x-enterprise.form-group>
                    
                    <x-enterprise.form-group label="Consecutive Failure Threshold" name="alert_threshold">
                        <x-enterprise.input type="number" name="alert_threshold" :value="old('alert_threshold', $ipMonitor->alert_threshold)" required min="1" max="10" class="font-geist font-black italic tabular-nums" />
                    </x-enterprise.form-group>
                </div>

                <div class="space-y-6">
                    <p class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.3em] italic leading-none mb-4">Notification Protocols</p>
                    
                    <label class="relative flex items-center gap-4 cursor-pointer p-5 bg-white border border-slate-200 rounded-[2rem] hover:shadow-layered transition-all active:scale-95 group">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $ipMonitor->is_active) ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-12 h-6 bg-slate-100 rounded-full peer peer-checked:bg-success-emerald transition-all after:content-[''] after:absolute after:top-1.5 after:left-1.5 after:bg-white after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:after:translate-x-6 shadow-inner"></div>
                        <div class="flex-1">
                            <span class="text-[11px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none group-hover:text-brand-indigo transition-colors">Surveillance_Pulse_ON</span>
                        </div>
                    </label>

                    <label class="relative flex items-center gap-4 cursor-pointer p-5 bg-white border border-slate-200 rounded-[2rem] hover:shadow-layered transition-all active:scale-95 group">
                        <input type="checkbox" name="alert_enabled" value="1" {{ old('alert_enabled', $ipMonitor->alert_enabled) ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-12 h-6 bg-slate-100 rounded-full peer peer-checked:bg-brand-indigo transition-all after:content-[''] after:absolute after:top-1.5 after:left-1.5 after:bg-white after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:after:translate-x-6 shadow-inner"></div>
                        <div class="flex-1">
                            <span class="text-[11px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none group-hover:text-brand-indigo transition-colors">WhatsApp_Alarm_Stream</span>
                        </div>
                    </label>
                </div>
            </div>
        </x-enterprise.premium-card>

        <!-- Final Commitment Layer -->
        <div class="flex flex-col md:flex-row items-center justify-between gap-8 pt-6">
            <div class="flex items-center gap-4 bg-white/50 px-6 py-4 rounded-2xl border border-slate-100">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-warning-amber"></i>
                <p class="text-[10px] font-outfit font-bold text-saas-text-muted italic max-w-sm">Re-calibrating critical node parameters may cause temporary pulse deviations during the next synchronization cycle.</p>
            </div>
            
            <button type="submit" class="w-full md:w-auto px-20 py-8 bg-brand-indigo text-white font-outfit font-black text-[12px] uppercase tracking-[0.3em] rounded-[2.5rem] shadow-layered-indigo hover:scale-[1.02] active:scale-95 transition-all italic flex items-center justify-center gap-4">
                <i data-lucide="refresh-cw" class="w-6 h-6"></i> COMMIT_RECALIBRATION
            </button>
        </div>
    </form>
</div>
@endsection
