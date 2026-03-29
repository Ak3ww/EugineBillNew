@extends('layouts.enterprise.admin')

@section('title', 'Protocol Modification: ' . $invoice->invoice_number)
@section('page-title', 'Billing Governance')

@section('content')
<div class="max-w-5xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-20">
    
    <!-- Premium Header -->
    <div class="flex items-center gap-6 px-2">
        <a href="{{ route('admin.invoices.show', $invoice) }}" class="w-11 h-11 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 transition-all shadow-sm group">
            <i data-lucide="chevron-left" class="w-5 h-5 group-hover:-translate-x-0.5 transition-transform" style="stroke-width: 1.5"></i>
        </a>
        <div class="space-y-1">
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Modify<br><span class="text-brand-indigo">Protocol</span></h1>
            <p class="text-[10px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Overriding active financial document parameters
            </p>
        </div>
    </div>

    <form action="{{ route('admin.invoices.update', $invoice) }}" method="POST" id="modifyForm">
        @csrf
        @method('PUT')
        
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
                                    <i data-lucide="settings-2" class="w-5 h-5" style="stroke-width: 1.5"></i>
                                </div>
                                <div class="space-y-0.5">
                                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Protocol Definition</h3>
                                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">INSTANCE_{{ $invoice->invoice_number }}</p>
                                </div>
                            </div>
                            
                            <!-- Customer Selection (Disabled in Edit typically, but if enabled it's here) -->
                            <x-enterprise.form-group label="Target Subscriber Identity" name="customer_id">
                                <div class="relative">
                                    <select name="customer_id" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-2 focus:ring-brand-indigo/20 outline-none appearance-none transition-all shadow-sm/soft cursor-not-allowed opacity-60">
                                        <option value="{{ $invoice->customer_id }}" selected>{{ strtoupper($invoice->customer->name) }} — {{ $invoice->customer->phone ?? 'NO_TEL' }}</option>
                                    </select>
                                    <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-slate-300">
                                        <i data-lucide="lock" class="w-4 h-4"></i>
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
                                                <option value="{{ $package->id }}" {{ old('package_id', $invoice->package_id) == $package->id ? 'selected' : '' }}>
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
                                            <option value="monthly" {{ old('invoice_type', $invoice->invoice_type) == 'monthly' ? 'selected' : '' }}>MONTHLY CYCLE</option>
                                            <option value="installation" {{ old('invoice_type', $invoice->invoice_type) == 'installation' ? 'selected' : '' }}>INFRASTRUCTURE</option>
                                            <option value="voucher" {{ old('invoice_type', $invoice->invoice_type) == 'voucher' ? 'selected' : '' }}>ACCESS TOKEN</option>
                                            <option value="other" {{ old('invoice_type', $invoice->invoice_type) == 'other' ? 'selected' : '' }}>MISCELLANEOUS</option>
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
                                    <x-enterprise.input type="number" name="amount" :value="old('amount', $invoice->amount)" required min="0" 
                                                       placeholder="0.00" class="font-black text-lg tabular-nums text-saas-text-heading focus:ring-brand-indigo/20" />
                                </x-enterprise.form-group>
                                <x-enterprise.form-group label="Governmental Surcharge (IDR)" name="tax_amount">
                                    <x-enterprise.input type="number" name="tax_amount" :value="old('tax_amount', $invoice->tax_amount)" min="0" 
                                                       placeholder="0.00" class="font-bold tabular-nums text-slate-400 focus:text-saas-text-heading focus:ring-brand-indigo/20" />
                                </x-enterprise.form-group>
                            </div>
                        </div>

                        <!-- Description -->
                        <x-enterprise.form-group label="Operational Context / Description" name="description">
                            <textarea name="description" rows="3" 
                                      class="w-full bg-slate-50 border border-slate-200 rounded-[2rem] px-6 py-5 text-[13px] font-geist font-medium text-saas-text-heading focus:ring-2 focus:ring-brand-indigo/20 focus:border-brand-indigo outline-none transition-all resize-none shadow-sm/soft" 
                                      placeholder="ENTER TRANSACTION SPECIFICS OR AUDIT NOTES...">{{ old('description', $invoice->description) }}</textarea>
                        </x-enterprise.form-group>
                    </div>
                </x-enterprise.premium-card>
            </div>

            <!-- Sidebar Intelligence (Right) -->
            <div class="lg:col-span-4 space-y-8">
                <!-- Compliance & Scheduling -->
                <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered">
                    <div class="flex items-center gap-3 mb-8">
                        <i data-lucide="shield-check" class="w-5 h-5 text-brand-indigo" style="stroke-width: 1.5"></i>
                        <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic leading-none">Governance Hub</h3>
                    </div>

                    <div class="space-y-8">
                         <x-enterprise.form-group label="Settlement Boundary (Due Date)" name="due_date">
                            <div class="relative">
                                <x-enterprise.input type="date" name="due_date" :value="old('due_date', $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '')" class="font-bold text-saas-text-heading" />
                                <i data-lucide="calendar" class="absolute right-5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                            </div>
                        </x-enterprise.form-group>

                        <x-enterprise.form-group label="Compliance Status" name="status">
                            <div class="relative">
                                <select name="status" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-2 focus:ring-brand-indigo/20 outline-none appearance-none transition-all shadow-sm/soft">
                                    <option value="unpaid" {{ old('status', $invoice->status) == 'unpaid' ? 'selected' : '' }}>PENDING (UNPAID)</option>
                                    <option value="paid" {{ old('status', $invoice->status) == 'paid' ? 'selected' : '' }}>SETTLED (PAID)</option>
                                </select>
                                <i data-lucide="check-circle" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300"></i>
                            </div>
                        </x-enterprise.form-group>
                    </div>
                    
                    <div class="mt-12 pt-8 border-t border-slate-100 space-y-4">
                        <x-enterprise.button type="button" variant="brand" size="lg" class="w-full py-5 shadow-layered-indigo" onclick="initiateCommit(this)">
                            COMMIT UPDATES <i data-lucide="check" class="w-4 h-4 ml-2" style="stroke-width: 2.5"></i>
                        </x-enterprise.button>
                        
                        <x-enterprise.button :route="route('admin.invoices.show', $invoice)" variant="secondary" size="lg" class="w-full py-5 text-[10px] font-bold opacity-60 hover:opacity-100">
                             DISCARD CHANGES
                        </x-enterprise.button>
                    </div>
                </x-enterprise.premium-card>

                <!-- Information Block -->
                <div class="p-8 bg-brand-indigo/[0.03] rounded-[2.5rem] border border-brand-indigo/10 shadow-sm relative overflow-hidden group">
                    <div class="absolute -right-4 -top-4 w-16 h-16 bg-brand-indigo/5 rounded-full blur-xl group-hover:scale-125 transition-transform"></div>
                    <div class="flex items-start gap-4 relative z-10">
                        <div class="w-10 h-10 bg-white border border-brand-indigo/10 rounded-xl flex items-center justify-center text-brand-indigo shadow-sm">
                            <i data-lucide="alert-triangle" class="w-5 h-5" style="stroke-width: 2"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-outfit font-bold text-brand-indigo/80 uppercase tracking-widest leading-relaxed italic">
                                Governance Protocol: Modifying settled (paid) invoices may impact historical revenue reporting. Exercise senior-level caution.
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
    function initiateCommit(btn) {
        btn.disabled = true;
        btn.innerHTML = '<div class="w-5 h-5 border-3 border-white/30 border-t-white rounded-full animate-spin mr-3"></div> COMMITTING...';
        btn.classList.add('opacity-80', 'cursor-wait');
        document.getElementById('modifyForm').submit();
    }
</script>
@endpush
@endsection
