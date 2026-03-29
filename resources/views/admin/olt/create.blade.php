@extends('layouts.enterprise.admin')

@section('title', 'Provision New OLT Node')
@section('page-title', 'Global Infrastructure Expansion')

@section('content')
<div class="max-w-6xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Active Backbone Registry</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Provision<br><span class="text-brand-indigo">OLT Node</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Registering a new Optical Line Terminal into the global infrastructure mesh
            </p>
        </div>
        <div class="flex items-center gap-3">
            <x-enterprise.button :route="route('admin.olt.index')" variant="secondary" size="lg" class="shadow-sm">
                <i data-lucide="chevron-left" class="w-4 h-4 mr-2" style="stroke-width: 2"></i> BACK TO MATRIX
            </x-enterprise.button>
        </div>
    </div>

    <!-- Provisioning Architecture -->
    <form action="{{ route('admin.olt.store') }}" method="POST" id="oltForm">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Hardware & Network Layer (Main) -->
            <div class="lg:col-span-8 space-y-8">
                <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden relative">
                    <!-- Highlight Gradient -->
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-indigo via-brand-indigo/50 to-transparent"></div>
                    
                    <div class="space-y-10 p-2">
                        <!-- Hardware Architecture -->
                        <div class="space-y-8">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                                    <i data-lucide="cpu" class="w-5 h-5" style="stroke-width: 1.5"></i>
                                </div>
                                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Hardware Architecture</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="md:col-span-2">
                                    <x-enterprise.form-group label="Infrastructure Identity (OLT Name)" name="name">
                                        <x-enterprise.input name="name" required placeholder="e.g. CORE-OLT-WEST-01" :value="old('name')" class="font-black uppercase tracking-tight" />
                                    </x-enterprise.form-group>
                                </div>

                                <x-enterprise.form-group label="Vendor Brand" name="brand">
                                    <div class="relative">
                                        <select name="brand" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none appearance-none transition-all shadow-sm/soft">
                                            <option value="">SELECT VENDOR</option>
                                            <option value="ZTE">ZTE CORPORATION</option>
                                            <option value="Huawei">HUAWEI TECHNOLOGIES</option>
                                            <option value="FiberHome">FIBERHOME</option>
                                            <option value="Nokia">NOKIA NETWORKS</option>
                                            <option value="BDCOM">BDCOM</option>
                                            <option value="V-SOL">V-SOL</option>
                                            <option value="Other">GENERIC / OTHER</option>
                                        </select>
                                        <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                                    </div>
                                </x-enterprise.form-group>

                                <x-enterprise.form-group label="Hardware Model" name="model">
                                    <x-enterprise.input name="model" placeholder="e.g. C300, MA5800" :value="old('model')" class="font-bold uppercase tracking-widest" />
                                </x-enterprise.form-group>
                            </div>
                        </div>

                        <!-- IP & Connectivity -->
                        <div class="space-y-8 pt-8 border-t border-slate-100">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                                    <i data-lucide="network" class="w-5 h-5" style="stroke-width: 1.5"></i>
                                </div>
                                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Network Connectivity</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <x-enterprise.form-group label="Management IP Address" name="ip_address">
                                    <x-enterprise.input name="ip_address" required placeholder="10.XX.XX.XX" :value="old('ip_address')" class="font-mono tabular-nums text-brand-indigo" />
                                </x-enterprise.form-group>

                                <x-enterprise.form-group label="Active PON Capacity" name="total_pon_ports">
                                    <x-enterprise.input type="number" name="total_pon_ports" required :value="old('total_pon_ports', 8)" min="1" max="128" class="font-bold tabular-nums" />
                                </x-enterprise.form-group>
                            </div>
                        </div>
                    </div>
                </x-enterprise.premium-card>

                <!-- SNMP Telemetry -->
                <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-2">
                    <div class="space-y-8">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-success-emerald/5 flex items-center justify-center border border-success-emerald/10 text-success-emerald">
                                <i data-lucide="activity" class="w-5 h-5" style="stroke-width: 1.5"></i>
                            </div>
                            <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">SNMP Telemetry Access</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 px-2 pb-2">
                            <x-enterprise.form-group label="Read-Only Community" name="snmp_community">
                                <x-enterprise.input name="snmp_community" required placeholder="public" :value="old('snmp_community', 'public')" class="font-mono" />
                            </x-enterprise.form-group>

                            <x-enterprise.form-group label="SNMP UDP Port" name="snmp_port">
                                <x-enterprise.input type="number" name="snmp_port" required :value="old('snmp_port', 161)" class="font-mono tabular-nums" />
                            </x-enterprise.form-group>
                        </div>
                    </div>
                </x-enterprise.premium-card>
            </div>

            <!-- Configuration Protocols (Right) -->
            <div class="lg:col-span-4 space-y-8">
                <!-- CLI Protocol -->
                <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered">
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic mb-8 flex items-center gap-2">
                        <i data-lucide="terminal" class="w-4 h-4 text-orange-500"></i> Remote CLI (Telnet)
                    </h3>
                    
                    <div class="space-y-6">
                        <x-enterprise.form-group label="CLI Username" name="telnet_username">
                            <x-enterprise.input name="telnet_username" placeholder="ADMIN" :value="old('telnet_username')" />
                        </x-enterprise.form-group>

                        <x-enterprise.form-group label="CLI Password" name="telnet_password">
                            <x-enterprise.input type="password" name="telnet_password" placeholder="••••••••" />
                        </x-enterprise.form-group>
                    </div>
                </x-enterprise.premium-card>

                <!-- Deployment Context -->
                <x-enterprise.premium-card class="bg-slate-50 border-slate-200/60 shadow-sm">
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic mb-8 flex items-center gap-2">
                        <i data-lucide="info" class="w-4 h-4 text-slate-400"></i> Deployment Intel
                    </h3>
                    
                    <div class="space-y-6">
                        <x-enterprise.form-group label="Physical Location" name="location">
                            <x-enterprise.input name="location" placeholder="e.g. DC-SITE-A" :value="old('location')" class="font-bold uppercase italic tracking-tight" />
                        </x-enterprise.form-group>

                        <x-enterprise.form-group label="Internal Notes" name="description">
                            <textarea name="description" rows="3" class="w-full bg-white border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-medium text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all resize-none shadow-sm/soft" placeholder="Infrastructure specifics...">{{ old('description') }}</textarea>
                        </x-enterprise.form-group>
                    </div>
                </x-enterprise.premium-card>

                <!-- Actions Control -->
                <div class="pt-4 space-y-4">
                    <button type="submit" class="w-full py-6 bg-brand-indigo text-white rounded-[2rem] text-[11px] font-black uppercase tracking-[0.4em] shadow-layered-indigo hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-3 italic" onclick="submitOLT(this)">
                        COMMIT PROVISIONING <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </button>
                    
                    <div class="bg-brand-indigo/[0.03] p-5 rounded-3xl border border-brand-indigo/10">
                        <p class="text-[9px] font-outfit font-bold text-brand-indigo uppercase tracking-widest leading-relaxed italic text-center">
                            Deployment Protocol: Provisioning will register the OLT as a dormant node. SNMP handshakes must be verified post-commit.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Scripts -->
<script>
    function submitOLT(btn) {
        const form = document.getElementById('oltForm');
        if(form.checkValidity()) {
            btn.disabled = true;
            btn.innerHTML = '<div class="w-5 h-5 border-3 border-white/30 border-t-white rounded-full animate-spin mr-3"></div> INITIALIZING NODE...';
            btn.classList.add('opacity-80', 'cursor-wait');
            form.submit();
        }
    }
</script>
@endsection
