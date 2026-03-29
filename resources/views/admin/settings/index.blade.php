@extends('layouts.enterprise.admin')

@section('title', 'System Core: Configuration Matrix')
@section('page-title-prefix', 'System')
@section('page-title-suffix', 'Core')

@section('topbar-actions')
    <div class="flex items-center gap-3">
        <button type="button" @click="document.querySelector('form').submit()" class="px-8 h-9 bg-brand-indigo text-white font-montserrat font-black text-[9px] uppercase tracking-widest rounded-xl shadow-glow-indigo hover:scale-105 active:scale-95 transition-all flex items-center gap-2">
            <i data-lucide="save" class="w-3.5 h-3.5"></i> COMMIT_CORE_STATE
        </button>
    </div>
@endsection

@section('content')
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">

    @if(session('success'))
    <div class="p-8 bg-success-emerald/5 border border-success-emerald/10 rounded-[2.5rem] flex items-center gap-6 animate-in zoom-in duration-500">
        <div class="w-14 h-14 bg-white border border-success-emerald/10 rounded-2xl flex items-center justify-center text-success-emerald shadow-sm/soft">
            <i data-lucide="check-circle" class="w-7 h-7"></i>
        </div>
        <div>
            <span class="text-[10px] font-montserrat font-black text-success-emerald uppercase tracking-widest block leading-none mb-1">State Synchronized</span>
            <p class="text-[13px] font-montserrat font-extrabold text-saas-text-heading uppercase tracking-tight">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-12">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <!-- Company Architecture -->
            <x-enterprise.premium-card class="p-10 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase mb-10 flex items-center gap-3">
                    <i data-lucide="building-2" class="w-5 h-5 text-brand-indigo"></i> ENTITY_IDENTITY :: ARCHITECTURE
                </h3>
                <div class="space-y-8 relative z-10">
                    <x-enterprise.form-group label="OFFICIAL_ENTITY_NAME" name="company_name">
                        <x-enterprise.input name="company_name" value="{{ $settings['company_name'] ?? '' }}" placeholder="Enter system name..." />
                    </x-enterprise.form-group>
                    
                    <x-enterprise.form-group label="GEO_LOC_ADDRESS" name="company_address">
                        <textarea name="company_address" rows="3" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-2xl py-4 px-6 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-extrabold text-[12px] placeholder:text-slate-300" placeholder="Operational HQ address...">{{ $settings['company_address'] ?? '' }}</textarea>
                    </x-enterprise.form-group>

                    <div class="grid grid-cols-2 gap-6">
                        <x-enterprise.form-group label="SIGNAL_PHONE" name="company_phone">
                            <x-enterprise.input name="company_phone" value="{{ $settings['company_phone'] ?? '' }}" class="font-plus-jakarta font-black" />
                        </x-enterprise.form-group>
                        <x-enterprise.form-group label="COMMS_EMAIL" name="company_email">
                            <x-enterprise.input type="email" name="company_email" value="{{ $settings['company_email'] ?? '' }}" class="font-plus-jakarta font-black" />
                        </x-enterprise.form-group>
                    </div>
                </div>
                <i data-lucide="building" class="absolute -right-12 -bottom-12 w-48 h-48 text-brand-indigo opacity-[0.02] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
            </x-enterprise.premium-card>

            <!-- White-Label & Branding -->
            <x-enterprise.premium-card class="p-10 border-brand-indigo/20 shadow-layered-indigo/10 relative overflow-hidden group bg-brand-indigo/[0.01]">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase mb-10 flex items-center gap-3">
                    <i data-lucide="palette" class="w-5 h-5 text-warning-amber"></i> BRAND_DNA :: VISUAL_PREFIX
                </h3>
                <div class="space-y-8 relative z-10">
                    <x-enterprise.form-group label="SYSTEM_UID_PREFIX" name="system_prefix">
                        <x-enterprise.input name="system_prefix" value="{{ $settings['system_prefix'] ?? 'EMG' }}" placeholder="ex: EMG, JBR" />
                        <p class="text-[9px] font-montserrat font-bold text-slate-400 uppercase mt-4 tracking-tight leading-none">Used for serial packet generation (e.g. <b class="text-brand-indigo">EMG</b>-INV-001).</p>
                    </x-enterprise.form-group>
                    
                    <div class="grid grid-cols-2 gap-6 p-8 bg-white/50 border border-slate-200/60 rounded-[2.5rem] shadow-inner/soft">
                        <x-enterprise.form-group label="PRIMARY_SIG" name="theme_primary">
                            <div class="flex items-center gap-4">
                                <input type="color" name="theme_primary" value="{{ $settings['theme_primary'] ?? '#4f46e5' }}" class="w-14 h-14 bg-white border border-slate-200 rounded-xl cursor-pointer p-1 shadow-sm">
                                <span class="text-[10px] font-plus-jakarta font-black text-slate-400 uppercase tabular-nums">{{ $settings['theme_primary'] ?? '#4f46e5' }}</span>
                            </div>
                        </x-enterprise.form-group>
                        <x-enterprise.form-group label="ACCENT_SIG" name="theme_azure">
                            <div class="flex items-center gap-4">
                                <input type="color" name="theme_azure" value="{{ $settings['theme_azure'] ?? '#10b981' }}" class="w-14 h-14 bg-white border border-slate-200 rounded-xl cursor-pointer p-1 shadow-sm">
                                <span class="text-[10px] font-plus-jakarta font-black text-slate-400 uppercase tabular-nums">{{ $settings['theme_azure'] ?? '#10b981' }}</span>
                            </div>
                        </x-enterprise.form-group>
                    </div>
                </div>
                <i data-lucide="layers" class="absolute -right-12 -bottom-12 w-48 h-48 text-warning-amber opacity-[0.02] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
            </x-enterprise.premium-card>

            <!-- Economic Configuration -->
            <x-enterprise.premium-card class="p-10 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase mb-10 flex items-center gap-3">
                    <i data-lucide="coins" class="w-5 h-5 text-success-emerald"></i> FISCAL_LOGIC :: YIELD_RULES
                </h3>
                <div class="space-y-8 relative z-10">
                    <div class="grid grid-cols-2 gap-6">
                        <x-enterprise.form-group label="CURRENCY_SIG" name="currency_symbol">
                            <x-enterprise.input name="currency_symbol" value="{{ $settings['currency_symbol'] ?? 'Rp' }}" class="font-black" />
                        </x-enterprise.form-group>
                        <x-enterprise.form-group label="VAT_TAX_RATE (%)" name="tax_rate">
                            <x-enterprise.input type="number" name="tax_rate" value="{{ $settings['tax_rate'] ?? '11' }}" step="0.1" class="font-black tabular-nums" />
                        </x-enterprise.form-group>
                    </div>
                    
                    <x-enterprise.form-group label="INVOICE_TERMINAL_NOTE" name="invoice_footer">
                        <textarea name="invoice_footer" rows="3" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-2xl py-4 px-6 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-extrabold text-[12px] placeholder:text-slate-300">{{ $settings['invoice_footer'] ?? '' }}</textarea>
                    </x-enterprise.form-group>
                </div>
                <i data-lucide="banknote" class="absolute -right-12 -bottom-12 w-48 h-48 text-success-emerald opacity-[0.02] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
            </x-enterprise.premium-card>

            <!-- Global Settlement Gateway -->
            <x-enterprise.premium-card class="p-10 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase mb-10 flex items-center gap-3">
                    <i data-lucide="shield-check" class="w-5 h-5 text-brand-indigo"></i> PRIMARY_SETTLEMENT :: GATEWAY
                </h3>
                <div class="space-y-10 relative z-10">
                    <x-enterprise.form-group label="ORCHESTRATION_CORE" name="default_payment_gateway">
                        <select name="default_payment_gateway" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-2xl py-5 px-6 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-black text-[11px] uppercase tracking-widest">
                            <option value="midtrans" {{ ($settings['default_payment_gateway'] ?? 'midtrans') == 'midtrans' ? 'selected' : '' }}>MIDTRANS_IO</option>
                            <option value="xendit" {{ ($settings['default_payment_gateway'] ?? '') == 'xendit' ? 'selected' : '' }}>XENDIT_FLOW</option>
                            <option value="duitku" {{ ($settings['default_payment_gateway'] ?? '') == 'duitku' ? 'selected' : '' }}>DUITKU_BRIDGE</option>
                        </select>
                        <p class="text-[9px] font-montserrat font-bold text-slate-400 uppercase mt-6 tracking-widest leading-relaxed">This node will be used as the primary settlement hub for all global invoice transactions.</p>
                    </x-enterprise.form-group>
                </div>
                <i data-lucide="lock" class="absolute -right-12 -bottom-12 w-48 h-48 text-brand-indigo opacity-[0.02] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
            </x-enterprise.premium-card>
        </div>
    </form>

    <!-- Technical Info Directive -->
    <div class="p-10 bg-slate-50 border border-slate-200 rounded-[3rem] flex items-start gap-8 relative overflow-hidden group">
        <div class="w-14 h-14 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-slate-300 shadow-sm shrink-0">
            <i data-lucide="info" class="w-7 h-7"></i>
        </div>
        <div class="space-y-4">
            <h4 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight">System Configuration Directive</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-[11px] font-montserrat font-bold text-saas-text-muted leading-relaxed opacity-80">
                <p>Global parameters are persisted in the primary system database cluster. Direct modification of the `.env` packet is not required for established properties.</p>
                <p>Ensure all brand assets and primary identifiers are correctly mapped before executing a 'Full Cache Flush' across the administrative fleet.</p>
            </div>
        </div>
        <i data-lucide="database" class="absolute -right-12 -bottom-12 w-48 h-48 text-slate-300 opacity-[0.03] pointer-events-none"></i>
    </div>
</div>
@endsection
