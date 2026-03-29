@extends('layouts.enterprise.admin')

@section('title', 'Provisioning Hub: Generate Vouchers')
@section('page-title', 'Network Infrastructure Expansion')

@section('content')
<div class="max-w-5xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">High-Density Provisioning</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Generate<br><span class="text-brand-indigo">Access Tokens</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Batch manufacturing authenticated network identities
            </p>
        </div>
        <div class="flex items-center gap-3">
            <x-enterprise.button :route="route('admin.hotspot.vouchers')" variant="secondary" size="lg" class="shadow-sm">
                <i data-lucide="chevron-left" class="w-4 h-4 mr-2" style="stroke-width: 2"></i> BACK TO VAULT
            </x-enterprise.button>
        </div>
    </div>

    <!-- Provisioning Architecture -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden relative">
        <!-- Highlight Gradient -->
        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-indigo via-brand-indigo/50 to-transparent"></div>
        
        <form action="{{ route('admin.hotspot.vouchers.store') }}" method="POST" id="generateForm" class="p-2">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Batch Parameters -->
                <div class="space-y-8">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                            <i data-lucide="package-plus" class="w-5 h-5" style="stroke-width: 1.5"></i>
                        </div>
                        <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Batch Generation Metadata</h3>
                    </div>

                    <div class="grid grid-cols-2 gap-8">
                        <x-enterprise.form-group label="Token Quantity" name="quantity">
                            <x-enterprise.input type="number" name="quantity" :value="old('quantity', 10)" required min="1" max="1000" class="font-black tabular-nums" />
                        </x-enterprise.form-group>
                        
                        <x-enterprise.form-group label="Service Profile" name="profile_id">
                            <div class="relative">
                                <select name="profile_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-6 py-4 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-2 focus:ring-brand-indigo/20 outline-none appearance-none transition-all cursor-pointer">
                                    <option value="">SELECT_PROFILE</option>
                                    @foreach($profiles as $profile)
                                        <option value="{{ $profile->id }}">{{ strtoupper($profile->name) }} — {{ $profile->formatted_price }}</option>
                                    @endforeach
                                </select>
                                <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                            </div>
                        </x-enterprise.form-group>
                    </div>

                    <div class="grid grid-cols-2 gap-8">
                        <x-enterprise.form-group label="Identifier Prefix" name="prefix">
                            <x-enterprise.input name="prefix" :value="old('prefix', 'VC')" maxlength="10" placeholder="VC" class="font-mono tabular-nums text-brand-indigo uppercase" />
                        </x-enterprise.form-group>
                        
                        <x-enterprise.form-group label="Entropy Length" name="length">
                            <x-enterprise.input type="number" name="length" :value="old('length', 6)" min="4" max="12" class="font-mono tabular-nums" />
                        </x-enterprise.form-group>
                    </div>
                </div>

                <!-- Operational Constraint Protocols -->
                <div class="space-y-8">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-success-emerald/5 flex items-center justify-center border border-success-emerald/10 text-success-emerald">
                            <i data-lucide="timer" class="w-5 h-5" style="stroke-width: 1.5"></i>
                        </div>
                        <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Constraint Protocols</h3>
                    </div>

                    <x-enterprise.form-group label="Uptime Lifecycle Limit" name="limit_uptime">
                        <x-enterprise.input name="limit_uptime" :value="old('limit_uptime')" placeholder="e.g. 1h, 1d, 7d" class="font-mono tabular-nums" />
                    </x-enterprise.form-group>

                    <x-enterprise.form-group label="Operational Narrative / Comment" name="comment">
                        <x-enterprise.input name="comment" :value="old('comment', 'Generated by Autonomous Protocol')" placeholder="ENTER_CONTEXT..." />
                    </x-enterprise.form-group>

                    <div class="grid grid-cols-1 gap-4 pt-4">
                        <label class="group flex items-center gap-4 cursor-pointer p-4 rounded-2xl border border-slate-100 hover:border-brand-indigo/20 transition-all">
                            <input type="checkbox" name="sync_to_mikrotik" value="1" checked class="w-4 h-4 rounded border-slate-300 text-brand-indigo focus:ring-brand-indigo/20">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic group-hover:text-brand-indigo">Synchronize to Edge</span>
                                <span class="text-[8px] font-outfit font-bold text-slate-400 uppercase">Immediate Mikrotik RADIUS export</span>
                            </div>
                        </label>
                        
                        <label class="group flex items-center gap-4 cursor-pointer p-4 rounded-2xl border border-slate-100 hover:border-brand-indigo/20 transition-all">
                            <input type="checkbox" name="print_vouchers" value="1" class="w-4 h-4 rounded border-slate-300 text-brand-indigo focus:ring-brand-indigo/20">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic group-hover:text-brand-indigo">Trigger Print Manifest</span>
                                <span class="text-[8px] font-outfit font-bold text-slate-400 uppercase">Redirect to physical printer after commit</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Execution Control Hub -->
            <div class="mt-16 pt-12 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="flex items-center gap-4 bg-brand-indigo/[0.03] px-6 py-4 rounded-3xl border border-brand-indigo/10">
                    <div class="w-10 h-10 bg-white border border-brand-indigo/10 rounded-xl flex items-center justify-center text-brand-indigo shadow-sm">
                        <i data-lucide="zap" class="w-5 h-5 fill-current" style="stroke-width: 1.5"></i>
                    </div>
                    <p class="text-[10px] font-outfit font-bold text-brand-indigo uppercase tracking-widest leading-relaxed italic max-w-sm">
                        Token generation follows cryptographic entropy protocols. Large batches (500+) may require extended processing cycles.
                    </p>
                </div>
                
                <x-enterprise.button type="button" variant="brand" size="lg" class="w-full md:w-auto px-16 py-6 shadow-layered-indigo italic" onclick="submitGenerate(this)">
                    START GENERATION <i data-lucide="cog" class="w-4 h-4 ml-3 animate-spin-slow"></i>
                </x-enterprise.button>
            </div>
        </form>
    </x-enterprise.premium-card>
</div>

@push('scripts')
<script>
    function submitGenerate(btn) {
        btn.disabled = true;
        btn.innerHTML = '<div class="w-5 h-5 border-3 border-white/30 border-t-white rounded-full animate-spin mr-3"></div> MANUFACTURING TOKENS...';
        btn.classList.add('opacity-80', 'cursor-wait');
        document.getElementById('generateForm').submit();
    }
</script>
@endpush
@endsection

