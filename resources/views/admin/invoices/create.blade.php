@extends('layouts.enterprise.admin')

@section('title', 'Financial Provisioning: New Node')
@section('page-title', 'Billing Infrastructure')

@section('content')
<div class="max-w-5xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-20">
    
    <!-- Premium Header -->
    <div class="flex items-center gap-6 px-2">
        <a href="{{ route('admin.invoices.index') }}" class="w-11 h-11 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 transition-all shadow-sm group">
            <i data-lucide="chevron-left" class="w-5 h-5 group-hover:-translate-x-0.5 transition-transform" style="stroke-width: 1.5"></i>
        </a>
        <div class="space-y-1">
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Provision<br><span class="text-brand-indigo">Invoice</span></h1>
            <p class="text-[10px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Initialize manual financial transaction protocols
            </p>
        </div>
    </div>

    <form action="{{ route('admin.invoices.store') }}" method="POST" id="provisionForm">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Main Payload Card -->
            <div class="lg:col-span-8">
                <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden relative">
                    <!-- Highlight Gradient -->
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-indigo via-brand-indigo/50 to-transparent"></div>
                    
                    <div class="space-y-10 p-2">
                        <!-- Transaction Parameters -->
                        <div class="space-y-6">
                            <div class="flex items-center gap-4 mb-8">
                                <div class="w-11 h-11 rounded-2xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                                    <i data-lucide="hash" class="w-5 h-5" style="stroke-width: 1.5"></i>
                                </div>
                                <div class="space-y-0.5">
                                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Transaction Parameters</h3>
                                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">CORE_PROTOCOL_DATA</p>
                                </div>
                            </div>
                            
                            <!-- Customer Selection -->
                            <x-enterprise.form-group label="Target Subscriber Identity" name="customer_id">
                                <div class="relative">
                                    <select name="customer_id" required class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-6 py-4 text-[13px] font-geist font-black text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none appearance-none transition-all shadow-sm/soft">
                                        <option value="">-- Select Destination Node --</option>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                                {{ strtoupper($customer->name) }} — {{ $customer->phone ?? 'NO_TEL' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-brand-indigo/40 font-black italic text-[9px] uppercase tracking-widest bg-white pr-2">
                                        REQUIRED_NODE
                                    </div>
                                </div>
                            </x-enterprise.form-group>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-2">
                                <!-- Package -->
                                <x-enterprise.form-group label="Service Tier Assignment" name="package_id">
                                    <div class="relative">
                                        <select name="package_id" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-2 focus:ring-brand-indigo/20 outline-none appearance-none transition-all shadow-sm/soft">
                                            <option value="">AD-HOC PROVISIONING</option>
                                            @foreach($packages as $package)
                                                <option value="{{ $package->id }}" {{ old('package_id') == $package->id ? 'selected' : '' }}>
                                                    {{ strtoupper($package->name) }} — RP {{ number_format($package->price, 0, ',', '.') }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <i data-lucide="layers" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300"></i>
                                    </div>
                                </x-enterprise.form-group>

                                <!-- Type -->
                                <x-enterprise.form-group label="Protocol Classification" name="invoice_type">
                                    <div class="relative">
                                        <select name="invoice_type" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-2 focus:ring-brand-indigo/20 outline-none appearance-none transition-all shadow-sm/soft">
                                            <option value="monthly" {{ old('invoice_type') == 'monthly' ? 'selected' : '' }}>MONTHLY CYCLE</option>
                                            <option value="installation" {{ old('invoice_type') == 'installation' ? 'selected' : '' }}>INFRASTRUCTURE</option>
                                            <option value="voucher" {{ old('invoice_type') == 'voucher' ? 'selected' : '' }}>ACCESS TOKEN</option>
                                            <option value="other" {{ old('invoice_type') == 'other' ? 'selected' : '' }}>MISCELLANEOUS</option>
                                        </select>
                                        <i data-lucide="component" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300"></i>
                                    </div>
                                </x-enterprise.form-group>
                            </div>
                        </div>

                        <!-- Financials -->
                        <div class="space-y-6 pt-10 border-t border-slate-100">
                            <div class="flex items-center gap-4 mb-8">
                                <div class="w-11 h-11 rounded-2xl bg-success-emerald/5 flex items-center justify-center border border-success-emerald/10 text-success-emerald">
                                    <i data-lucide="wallet" class="w-5 h-5" style="stroke-width: 1.5"></i>
                                </div>
                                <div class="space-y-0.5">
                                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Financial Valuation</h3>
                                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">FISCAL_VALUATION_METRICS</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <x-enterprise.form-group label="Gross Base Value (IDR)" name="amount">
                                    <x-enterprise.input type="number" name="amount" :value="old('amount')" required min="0" 
                                                       placeholder="0.00" class="font-black text-lg tabular-nums text-saas-text-heading focus:ring-brand-indigo/20" />
                                </x-enterprise.form-group>
                                <x-enterprise.form-group label="Governmental Surcharge (IDR)" name="tax_amount">
                                    <x-enterprise.input type="number" name="tax_amount" :value="old('tax_amount', 0)" min="0" 
                                                       placeholder="0.00" class="font-bold tabular-nums text-slate-400 focus:text-saas-text-heading focus:ring-brand-indigo/20" />
                                </x-enterprise.form-group>
                            </div>
                        </div>

                        <!-- Description -->
                        <x-enterprise.form-group label="Operational Context / Description" name="description">
                            <textarea name="description" rows="3" 
                                      class="w-full bg-slate-50 border border-slate-200 rounded-[2rem] px-6 py-5 text-[13px] font-geist font-medium text-saas-text-heading focus:ring-2 focus:ring-brand-indigo/20 focus:border-brand-indigo outline-none transition-all resize-none shadow-sm/soft" 
                                      placeholder="ENTER TRANSACTION SPECIFICS OR AUDIT NOTES...">{{ old('description') }}</textarea>
                        </x-enterprise.form-group>
                    </div>
                </x-enterprise.premium-card>
            </div>

            <!-- Sidebar Intelligence (Right) -->
            <div class="lg:col-span-4 space-y-8">
                <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered">
                    <div class="flex items-center gap-3 mb-8">
                        <i data-lucide="calendar-clock" class="w-5 h-5 text-brand-indigo" style="stroke-width: 1.5"></i>
                        <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic leading-none">Temporal Horizon</h3>
                    </div>

                    <div class="space-y-6">
                         <x-enterprise.form-group label="Settlement Deadline" name="due_date">
                            <div class="relative">
                                <x-enterprise.input type="date" name="due_date" :value="old('due_date')" class="font-bold text-saas-text-heading" />
                                <i data-lucide="calendar" class="absolute right-5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                            </div>
                        </x-enterprise.form-group>
                    </div>
                    
                    <div class="mt-12 pt-8 border-t border-slate-100 space-y-4">
                        <x-enterprise.button type="button" variant="brand" size="lg" class="w-full py-5 shadow-layered-indigo" onclick="initiateProvision(this)">
                            AUTHORIZE & ISSUE <i data-lucide="rocket" class="w-4 h-4 ml-2" style="stroke-width: 2"></i>
                        </x-enterprise.button>
                        
                        <x-enterprise.button :route="route('admin.invoices.index')" variant="secondary" size="lg" class="w-full py-5 text-[10px] font-bold opacity-60 hover:opacity-100">
                            ABORT MISSION
                        </x-enterprise.button>
                    </div>
                </x-enterprise.premium-card>

                <div class="p-8 bg-brand-indigo/[0.03] rounded-[2.5rem] border border-brand-indigo/10 shadow-sm relative overflow-hidden group">
                    <div class="absolute -right-4 -top-4 w-16 h-16 bg-brand-indigo/5 rounded-full blur-xl group-hover:scale-125 transition-transform"></div>
                    <div class="flex items-start gap-4 relative z-10">
                        <div class="w-10 h-10 bg-white border border-brand-indigo/10 rounded-xl flex items-center justify-center text-brand-indigo shadow-sm">
                            <i data-lucide="info" class="w-5 h-5" style="stroke-width: 2"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-outfit font-bold text-brand-indigo/80 uppercase tracking-widest leading-relaxed italic">
                                Transmission Protocol: Generated documents will be dispatched to the target node's digital hub immediately upon authorization.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function initiateProvision(btn) {
        // Simple visual feedback before submission
        btn.disabled = true;
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<div class="w-5 h-5 border-3 border-white/30 border-t-white rounded-full animate-spin mr-3"></div> INITIALIZING...';
        btn.classList.add('opacity-80', 'cursor-wait');
        
        // Let natural form submission happen
        document.getElementById('provisionForm').submit();
    }
</script>
@endpush
@endsection
