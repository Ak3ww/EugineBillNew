@extends('layouts.enterprise.admin')

@section('title', 'Register New Asset: ONU')
@section('page-title', 'Edge Inventory Expansion')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Edge Inventory Protocol</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Register<br><span class="text-brand-indigo">ONU Asset</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Provisioning a new subscriber edge node into the distribution mesh
            </p>
        </div>
        <div class="flex items-center gap-3">
            <x-enterprise.button :route="route('admin.olt.onu.index')" variant="secondary" size="lg" class="shadow-sm">
                <i data-lucide="chevron-left" class="w-4 h-4 mr-2" style="stroke-width: 2"></i> BACK TO MATRIX
            </x-enterprise.button>
        </div>
    </div>

    <!-- Registration Architecture -->
    <form action="{{ route('admin.olt.onu.store') }}" method="POST" id="onuForm">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
            <!-- Core Identity & Hardware (Left) -->
            <div class="md:col-span-12 space-y-8">
                <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden relative">
                    <!-- Highlight Gradient -->
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-indigo via-brand-indigo/50 to-transparent"></div>
                    
                    <div class="space-y-10 p-2">
                        <!-- Device Identity -->
                        <div class="space-y-8">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                                    <i data-lucide="cpu" class="w-5 h-5" style="stroke-width: 1.5"></i>
                                </div>
                                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Device Identity</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <x-enterprise.form-group label="Parent OLT Node" name="olt_id">
                                    <div class="relative">
                                        <select name="olt_id" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none appearance-none transition-all shadow-sm/soft">
                                            <option value="">SELECT OLT HUB</option>
                                            @foreach($olts as $olt)
                                            <option value="{{ $olt->id }}" {{ old('olt_id') == $olt->id ? 'selected' : '' }}>
                                                {{ strtoupper($olt->name) }} <span class="text-slate-400">|</span> {{ $olt->ip_address }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                                    </div>
                                </x-enterprise.form-group>

                                <x-enterprise.form-group label="Serial Number (SN)" name="serial_number">
                                    <x-enterprise.input name="serial_number" required placeholder="e.g. ZTEGC1234567" :value="old('serial_number')" class="font-mono tabular-nums uppercase tracking-widest text-brand-indigo" />
                                </x-enterprise.form-group>

                                <x-enterprise.form-group label="Internal Alias (ONU Name)" name="name">
                                    <x-enterprise.input name="name" placeholder="ONU_LABEL_01" :value="old('name')" class="font-bold uppercase italic tracking-tight" />
                                </x-enterprise.form-group>

                                <x-enterprise.form-group label="Hardware Model SKU" name="model">
                                    <x-enterprise.input name="model" placeholder="HG8245H, F660, etc." :value="old('model')" class="font-bold uppercase tracking-widest" />
                                </x-enterprise.form-group>

                                <div class="md:col-span-2">
                                    <x-enterprise.form-group label="Physical MAC Address" name="mac_address">
                                        <x-enterprise.input name="mac_address" placeholder="AA:BB:CC:DD:EE:FF" :value="old('mac_address')" class="font-mono tabular-nums" />
                                    </x-enterprise.form-group>
                                </div>
                            </div>
                        </div>

                        <!-- Entity Assignment -->
                        <div class="space-y-8 pt-8 border-t border-slate-100">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-success-emerald/5 flex items-center justify-center border border-success-emerald/10 text-success-emerald">
                                    <i data-lucide="users" class="w-5 h-5" style="stroke-width: 1.5"></i>
                                </div>
                                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Entity Association</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <x-enterprise.form-group label="Assign to Customer Node" name="customer_id">
                                    <div class="relative">
                                        <select name="customer_id" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none appearance-none transition-all shadow-sm/soft">
                                            <option value="">-- UNASSOCIATED / STOCK --</option>
                                            @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                                {{ strtoupper($customer->name) }} <span class="mx-1 opacity-40">|</span> {{ $customer->phone }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                                    </div>
                                </x-enterprise.form-group>

                                <x-enterprise.form-group label="Initial Deployment Status" name="status">
                                    <div class="relative">
                                        <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none appearance-none transition-all shadow-sm/soft">
                                            <option value="unknown" selected>UNKNOWN_PENDING</option>
                                            <option value="online">ALIVE_ACTIVE</option>
                                            <option value="offline">INACTIVE_STOCK</option>
                                        </select>
                                        <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                                    </div>
                                </x-enterprise.form-group>
                            </div>
                        </div>
                    </div>
                </x-enterprise.premium-card>

                <!-- Action Control Hub -->
                <div class="flex flex-col items-center gap-6 pt-6">
                    <button type="submit" class="w-full md:w-auto px-20 py-6 bg-brand-indigo text-white rounded-[2rem] text-[11px] font-black uppercase tracking-[0.4em] shadow-layered-indigo hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-3 italic" onclick="submitONU(this)">
                        COMMIT ASSET REGISTRATION <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </button>
                    
                    <div class="bg-brand-indigo/[0.03] px-8 py-4 rounded-3xl border border-brand-indigo/10">
                        <p class="text-[9px] font-outfit font-bold text-brand-indigo uppercase tracking-widest leading-relaxed italic text-center max-w-lg">
                            Deployment Protocol: Once registered, this SN will be actively polled by the parent OLT. Ensure physical connection is established.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Scripts -->
<script>
    function submitONU(btn) {
        const form = document.getElementById('onuForm');
        if(form.checkValidity()) {
            btn.disabled = true;
            btn.innerHTML = '<div class="w-5 h-5 border-3 border-white/30 border-t-white rounded-full animate-spin mr-3"></div> INITIALIZING ASSET...';
            btn.classList.add('opacity-80', 'cursor-wait');
            form.submit();
        }
    }
</script>
@endsection
