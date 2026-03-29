@extends('layouts.enterprise.admin')

@section('title', 'Distribution Node Enlistment')
@section('page-title', 'Strategic Market Expansion')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Enlistment Protocol Beta</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-black text-saas-text-heading tracking-tight italic uppercase leading-none">Distribution<br><span class="text-brand-indigo">Node Enlistment</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Registering a new sales distribution node into the growth matrix
            </p>
        </div>
        <div class="flex items-center gap-3">
            <x-enterprise.button :route="route('admin.agents.index')" variant="secondary" size="lg" class="shadow-sm font-bold italic">
                <i data-lucide="chevron-left" class="w-4 h-4 mr-2" style="stroke-width: 2"></i> CANCEL_ABORT
            </x-enterprise.button>
        </div>
    </div>

    <!-- Enlistment Architecture -->
    <form action="{{ route('admin.agents.store') }}" method="POST" id="enlistForm">
        @csrf
        <div class="space-y-8">
            <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden relative">
                <!-- Highlight Gradient -->
                <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-brand-indigo via-brand-indigo/30 to-transparent"></div>
                
                <div class="space-y-12 p-2">
                    <!-- Agent Identity -->
                    <div class="space-y-8">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                                <i data-lucide="user-tie" class="w-5 h-5" style="stroke-width: 1.5"></i>
                            </div>
                            <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Agent Identity</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="md:col-span-2">
                                <x-enterprise.form-group label="Full Legal Identity / Business Name" name="name">
                                    <x-enterprise.input name="name" required placeholder="Enter agent or business entity name..." :value="old('name')" class="font-bold uppercase italic tracking-tight" />
                                </x-enterprise.form-group>
                            </div>

                            <x-enterprise.form-group label="Authentication Secret (Password)" name="password">
                                <x-enterprise.input type="password" name="password" placeholder="••••••••" class="font-bold" />
                                <p class="mt-3 text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic opacity-60">Leave empty to auto-generate secure credentials.</p>
                            </x-enterprise.form-group>
                        </div>
                    </div>

                    <!-- Communication Hub -->
                    <div class="space-y-8 pt-10 border-t border-slate-100">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-success-emerald/5 flex items-center justify-center border border-success-emerald/10 text-success-emerald">
                                <i data-lucide="radio" class="w-5 h-5" style="stroke-width: 1.5"></i>
                            </div>
                            <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Communication Hub</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <x-enterprise.form-group label="Primary Contact Frequency" name="phone">
                                <x-enterprise.input name="phone" placeholder="+62 XX-XXXX-XXXX" :value="old('phone')" class="font-bold italic tabular-nums" />
                            </x-enterprise.form-group>

                            <x-enterprise.form-group label="Operational Email" name="email">
                                <x-enterprise.input type="email" name="email" placeholder="agent@euginebill.io" :value="old('email')" class="font-bold italic" />
                            </x-enterprise.form-group>
                        </div>
                    </div>

                    <!-- Logistics & Physical Node -->
                    <div class="space-y-8 pt-10 border-t border-slate-100">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-warning-amber/5 flex items-center justify-center border border-warning-amber/10 text-warning-amber">
                                <i data-lucide="map-pin" class="w-5 h-5" style="stroke-width: 1.5"></i>
                            </div>
                            <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Physical Node Assets</h3>
                        </div>

                        <x-enterprise.form-group label="Distribution Address / Site" name="address">
                            <textarea name="address" id="address" rows="4"
                                class="w-full px-8 py-6 bg-slate-50 border border-slate-200 rounded-[2.5rem] text-[13px] font-outfit font-bold text-saas-text-heading placeholder:text-slate-400 focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all shadow-inner italic"
                                placeholder="Enter detailed physical address for hardware dispatch or verification...">{{ old('address') }}</textarea>
                        </x-enterprise.form-group>
                    </div>
                </div>
            </x-enterprise.premium-card>

            <!-- Final Submission Logic -->
            <div class="flex flex-col items-center gap-6 pt-6">
                <button type="submit" class="w-full md:w-auto px-24 py-6 bg-brand-indigo text-white rounded-[2rem] text-[11px] font-black uppercase tracking-[0.4em] shadow-layered-indigo hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-3 italic" onclick="submitEnlist(this)">
                    ENLIST AGENT NODE <i data-lucide="shield-plus" class="w-5 h-5"></i>
                </button>
                
                <div class="bg-brand-indigo/[0.03] px-8 py-4 rounded-3xl border border-brand-indigo/10">
                    <p class="text-[9px] font-outfit font-bold text-brand-indigo uppercase tracking-widest leading-relaxed italic text-center max-w-lg">
                        Node Activation: Account status defaults to ACTIVE. Provisioning takes effect immediately upon registration.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Interaction Protocol -->
<script>
    function submitEnlist(btn) {
        const form = document.getElementById('enlistForm');
        if(form.checkValidity()) {
            btn.disabled = true;
            btn.innerHTML = '<div class="w-5 h-5 border-3 border-white/30 border-t-white rounded-full animate-spin mr-3"></div> INITIALIZING PROTOCOL...';
            btn.classList.add('opacity-80', 'cursor-wait');
            form.submit();
        }
    }
</script>
@endsection
