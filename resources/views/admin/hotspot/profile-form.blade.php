@extends('layouts.enterprise.admin')

@section('title', (isset($profile) ? 'Protocol Modification' : 'Tier Provisioning') . ': Hotspot Profile')
@section('page-title', 'Network Control Point')

@section('content')
<div class="max-w-5xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Logical Service Layer</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">
                {{ isset($profile) ? 'Modify' : 'Provision' }}<br><span class="text-brand-indigo">Service Tier</span>
            </h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Configuring logical authentication and QoS parameters
            </p>
        </div>
        <div class="flex items-center gap-3">
            <x-enterprise.button :route="route('admin.hotspot.profiles')" variant="secondary" size="lg" class="shadow-sm">
                <i data-lucide="chevron-left" class="w-4 h-4 mr-2" style="stroke-width: 2"></i> BACK TO CATALOG
            </x-enterprise.button>
        </div>
    </div>

    <!-- Configuration Architecture -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden relative">
        <!-- Highlight Gradient -->
        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-indigo via-brand-indigo/50 to-transparent"></div>
        
        <form action="{{ isset($profile) ? route('admin.hotspot.profiles.update', $profile) : route('admin.hotspot.profiles.store') }}" method="POST" id="profileForm" class="p-2">
            @csrf
            @if(isset($profile)) @method('PUT') @endif
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Identity & Performance -->
                <div class="space-y-8">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                            <i data-lucide="shield-check" class="w-5 h-5" style="stroke-width: 1.5"></i>
                        </div>
                        <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Core Protocol Metadata</h3>
                    </div>

                    <x-enterprise.form-group label="Profile Identification Name" name="name">
                        <x-enterprise.input name="name" :value="old('name', $profile->name ?? '')" required placeholder="ULTRA_FAST_1H..." class="uppercase font-black tracking-tight" />
                    </x-enterprise.form-group>

                    <div class="grid grid-cols-2 gap-8">
                        <x-enterprise.form-group label="Link Throughput (QoS)" name="rate_limit">
                            <x-enterprise.input name="rate_limit" :value="old('rate_limit', $profile->rate_limit ?? '')" placeholder="e.g. 10M/10M" class="font-mono tabular-nums text-brand-indigo" />
                        </x-enterprise.form-group>
                        
                        <x-enterprise.form-group label="Session Longevity" name="session_timeout">
                            <x-enterprise.input name="session_timeout" :value="old('session_timeout', $profile->session_timeout ?? '')" placeholder="e.g. 1h" class="font-mono tabular-nums" />
                        </x-enterprise.form-group>
                    </div>

                    <div class="grid grid-cols-2 gap-8">
                        <x-enterprise.form-group label="Concurrency Limit" name="shared_users">
                            <x-enterprise.input type="number" name="shared_users" :value="old('shared_users', $profile->shared_users ?? 1)" min="1" class="font-black tabular-nums" />
                        </x-enterprise.form-group>
                        
                        <x-enterprise.form-group label="Temporal Validity" name="validity">
                            <x-enterprise.input name="validity" :value="old('validity', $profile->validity ?? '')" placeholder="e.g. 1d" class="font-mono tabular-nums" />
                        </x-enterprise.form-group>
                    </div>
                </div>

                <!-- Fiscal & Operational Protocols -->
                <div class="space-y-8">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-success-emerald/5 flex items-center justify-center border border-success-emerald/10 text-success-emerald">
                            <i data-lucide="banknote" class="w-5 h-5" style="stroke-width: 1.5"></i>
                        </div>
                        <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Fiscal & Sync Protocols</h3>
                    </div>

                    <div class="grid grid-cols-2 gap-8">
                        <x-enterprise.form-group label="Nominal Public Price" name="price">
                            <x-enterprise.input type="number" name="price" :value="old('price', $profile->price ?? 0)" min="0" class="font-black tabular-nums" />
                        </x-enterprise.form-group>
                        
                        <x-enterprise.form-group label="Agent Redistribution cost" name="agent_price">
                            <x-enterprise.input type="number" name="agent_price" :value="old('agent_price', $profile->agent_price ?? 0)" min="0" class="font-black tabular-nums" />
                        </x-enterprise.form-group>
                    </div>

                    <div class="grid grid-cols-1 gap-4 pt-4">
                        <label class="group flex items-center gap-4 cursor-pointer p-4 rounded-2xl border border-slate-100 hover:border-brand-indigo/20 transition-all">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $profile->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-brand-indigo focus:ring-brand-indigo/20">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic group-hover:text-brand-indigo">Operational Status</span>
                                <span class="text-[8px] font-outfit font-bold text-slate-400 uppercase">Enable/Disable logical access to this tier</span>
                            </div>
                        </label>
                        
                        <label class="group flex items-center gap-4 cursor-pointer p-4 rounded-2xl border border-slate-100 hover:border-brand-indigo/20 transition-all">
                            <input type="checkbox" name="sync_to_mikrotik" value="1" checked class="w-4 h-4 rounded border-slate-300 text-brand-indigo focus:ring-brand-indigo/20">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic group-hover:text-brand-indigo">Synchronize to Edge</span>
                                <span class="text-[8px] font-outfit font-bold text-slate-400 uppercase">Immediate Mikrotik Profile export</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Execution Control Hub -->
            <div class="mt-16 pt-12 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="flex items-center gap-4 bg-brand-indigo/[0.03] px-6 py-4 rounded-3xl border border-brand-indigo/10">
                    <div class="w-10 h-10 bg-white border border-brand-indigo/10 rounded-xl flex items-center justify-center text-brand-indigo shadow-sm">
                        <i data-lucide="layers" class="w-5 h-5 fill-current" style="stroke-width: 1.5"></i>
                    </div>
                    <p class="text-[10px] font-outfit font-bold text-brand-indigo uppercase tracking-widest leading-relaxed italic max-w-sm">
                        QoS parameters must strictly adhere to MikroTik's syntax protocol (e.g. 5M/5M). Incorrect syntax may cause synchronization faults.
                    </p>
                </div>
                
                <x-enterprise.button type="button" variant="brand" size="lg" class="w-full md:w-auto px-16 py-6 shadow-layered-indigo italic" onclick="submitProfile(this)">
                    {{ isset($profile) ? 'COMMIT MODIFICATION' : 'VALIDATE & PROVISION' }} <i data-lucide="check-circle" class="w-4 h-4 ml-3"></i>
                </x-enterprise.button>
            </div>
        </form>
    </x-enterprise.premium-card>
</div>

@push('scripts')
<script>
    function submitProfile(btn) {
        btn.disabled = true;
        btn.innerHTML = '<div class="w-5 h-5 border-3 border-white/30 border-t-white rounded-full animate-spin mr-3"></div> SYNCHRONIZING PROTOCOLS...';
        btn.classList.add('opacity-80', 'cursor-wait');
        document.getElementById('profileForm').submit();
    }
</script>
@endpush
@endsection

