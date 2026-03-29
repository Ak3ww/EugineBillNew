@extends('layouts.enterprise.admin')

@section('title', 'Unit Enlistment Protocol')
@section('page-title', 'Technical Force Expansion')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Enlistment Protocol Alpha</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-black text-saas-text-heading tracking-tight italic uppercase leading-none">Engineering<br><span class="text-brand-indigo">Unit Enlistment</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Onboarding a new field technician or infrastructure engineer
            </p>
        </div>
        <div class="flex items-center gap-3">
            <x-enterprise.button :route="route('admin.technicians.index')" variant="secondary" size="lg" class="shadow-sm font-bold italic">
                <i data-lucide="chevron-left" class="w-4 h-4 mr-2" style="stroke-width: 2"></i> CANCEL_ABORT
            </x-enterprise.button>
        </div>
    </div>

    <!-- Enlistment Architecture -->
    <form action="{{ route('admin.technicians.store') }}" method="POST" id="enlistForm">
        @csrf
        <div class="space-y-8">
            <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden relative">
                <!-- Highlight Gradient -->
                <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-brand-indigo via-brand-indigo/30 to-transparent"></div>
                
                <div class="space-y-12 p-2">
                    <!-- Unit Identity -->
                    <div class="space-y-8">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                                <i data-lucide="fingerprint" class="w-5 h-5" style="stroke-width: 1.5"></i>
                            </div>
                            <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Engineering Identity</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="md:col-span-2">
                                <x-enterprise.form-group label="Full Legal Identity" name="name">
                                    <x-enterprise.input name="name" required placeholder="Enter full name of the engineering unit..." :value="old('name')" class="font-bold uppercase italic tracking-tight" />
                                </x-enterprise.form-group>
                            </div>

                            <x-enterprise.form-group label="Operational Role" name="role">
                                <div class="relative">
                                    <select name="role" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-black text-saas-text-heading uppercase tracking-widest focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none appearance-none transition-all shadow-sm/soft italic">
                                        <option value="technician" {{ old('role') == 'technician' ? 'selected' : '' }}>FIELD_TECHNICIAN</option>
                                        <option value="installer" {{ old('role') == 'installer' ? 'selected' : '' }}>EDGE_INSTALLER</option>
                                        <option value="supervisor" {{ old('role') == 'supervisor' ? 'selected' : '' }}>FLEET_SUPERVISOR</option>
                                    </select>
                                    <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                                </div>
                            </x-enterprise.form-group>

                            <x-enterprise.form-group label="Area Coverage Jurisdiction" name="area_coverage">
                                <x-enterprise.input name="area_coverage" placeholder="e.g. NORTH_JAKARTA_CLUSTER_A" :value="old('area_coverage')" class="font-bold uppercase italic tracking-tight" />
                            </x-enterprise.form-group>
                        </div>
                    </div>

                    <!-- Communication Dynamics -->
                    <div class="space-y-8 pt-10 border-t border-slate-100">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-success-emerald/5 flex items-center justify-center border border-success-emerald/10 text-success-emerald">
                                <i data-lucide="radio-tower" class="w-5 h-5" style="stroke-width: 1.5"></i>
                            </div>
                            <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Communication Dynamics</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <x-enterprise.form-group label="Primary Phone Frequency" name="phone">
                                <x-enterprise.input name="phone" placeholder="+62 XX-XXXX-XXXX" :value="old('phone')" class="font-bold italic tabular-nums" />
                            </x-enterprise.form-group>

                            <x-enterprise.form-group label="Authentication / Email Address" name="email">
                                <x-enterprise.input type="email" name="email" placeholder="tech@euginebill.io" :value="old('email')" class="font-bold italic" />
                            </x-enterprise.form-group>

                            <div class="md:col-span-2">
                                <x-enterprise.form-group label="WhatsApp Integration (Group ID/Link)" name="whatsapp_group_id">
                                    <x-enterprise.input name="whatsapp_group_id" placeholder="Enter Group identity for automated alerts..." :value="old('whatsapp_group_id')" class="font-bold italic tracking-tight" />
                                    <p class="mt-3 text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic opacity-60">Used for automated dispatch notifications via EugineBot.</p>
                                </x-enterprise.form-group>
                            </div>
                        </div>
                    </div>

                    <!-- Intellectual Logs -->
                    <div class="space-y-8 pt-10 border-t border-slate-100">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center border border-slate-200 text-slate-400">
                                <i data-lucide="sticky-note" class="w-5 h-5" style="stroke-width: 1.5"></i>
                            </div>
                            <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Internal Performance Logs</h3>
                        </div>

                        <x-enterprise.form-group label="Onboarding Notes / Observations" name="notes">
                            <textarea name="notes" id="notes" rows="4"
                                class="w-full px-8 py-6 bg-slate-50 border border-slate-200 rounded-[2.5rem] text-[13px] font-outfit font-bold text-saas-text-heading placeholder:text-slate-400 focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all shadow-inner italic"
                                placeholder="Describe unit background, skillsets, or initial observations...">{{ old('notes') }}</textarea>
                        </x-enterprise.form-group>
                    </div>
                </div>
            </x-enterprise.premium-card>

            <!-- Final Submission Logic -->
            <div class="flex flex-col items-center gap-6 pt-6">
                <button type="submit" class="w-full md:w-auto px-24 py-6 bg-brand-indigo text-white rounded-[2rem] text-[11px] font-black uppercase tracking-[0.4em] shadow-layered-indigo hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-3 italic" onclick="submitEnlist(this)">
                    ENLIST ENGINEERING UNIT <i data-lucide="shield-plus" class="w-5 h-5"></i>
                </button>
                
                <div class="bg-brand-indigo/[0.03] px-8 py-4 rounded-3xl border border-brand-indigo/10">
                    <p class="text-[9px] font-outfit font-bold text-brand-indigo uppercase tracking-widest leading-relaxed italic text-center max-w-lg">
                        Unit Awareness: Upon enlistment, system credentials will be provisioned. Ensure compliance with corporate technical standards.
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
