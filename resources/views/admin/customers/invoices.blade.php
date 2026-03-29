@extends('layouts.enterprise.admin')

@section('title', 'Financial Ledger: ' . $customer->name)
@section('page-title', 'Revenue Pulse & Compliance Tracking')

@section('content')
<div class="max-w-7xl mx-auto space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-success-emerald/5 border border-success-emerald/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-success-emerald uppercase tracking-[0.2em]">Operational Ledger Alpha</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-black text-saas-text-heading tracking-tight italic uppercase leading-none">Financial<br><span class="text-brand-indigo">Ledger</span></h1>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.customers.show', $customer) }}" class="text-[10px] font-outfit font-bold text-slate-400 hover:text-brand-indigo uppercase tracking-widest transition-colors underline decoration-slate-200 underline-offset-8 italic">
                    RETURN TO NODE PROFILE
                </a>
                <span class="text-slate-200">/</span>
                <span class="text-[10px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">{{ $customer->name }}</span>
            </div>
        </div>
        
        <div class="flex items-center gap-4">
            <x-enterprise.button :route="route('admin.invoices.create', ['customer_id' => $customer->id])" variant="brand" size="lg" class="px-10 py-5 shadow-layered-indigo italic">
                <i data-lucide="plus-circle" class="w-5 h-5 mr-3" style="stroke-width: 2"></i> GENERATE INVOICE
            </x-enterprise.button>
        </div>
    </div>

    <!-- Financial Pulse Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-8 group">
            <div class="w-12 h-12 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-center text-slate-400 group-hover:bg-brand-indigo group-hover:text-white group-hover:border-brand-indigo transition-all duration-500">
                <i data-lucide="layers" class="w-6 h-6"></i>
            </div>
            <div class="mt-6">
                <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Total Cycles</p>
                <p class="text-4xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums mt-3">{{ $invoices->total() }}</p>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-8 group">
            <div class="w-12 h-12 bg-success-emerald/5 border border-success-emerald/10 rounded-2xl flex items-center justify-center text-success-emerald group-hover:scale-110 transition-all duration-500">
                <i data-lucide="shield-check" class="w-6 h-6"></i>
            </div>
            <div class="mt-6">
                <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Settled Protocol</p>
                <p class="text-4xl font-geist font-black text-success-emerald italic tracking-tighter tabular-nums mt-3">{{ $customer->invoices()->where('status', 'paid')->count() }}</p>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-8 group">
            <div class="w-12 h-12 bg-warning-amber/5 border border-warning-amber/10 rounded-2xl flex items-center justify-center text-warning-amber group-hover:rotate-12 transition-all duration-500">
                <i data-lucide="clock" class="w-6 h-6"></i>
            </div>
            <div class="mt-6">
                <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Pending Flux</p>
                <p class="text-4xl font-geist font-black text-warning-amber italic tracking-tighter tabular-nums mt-3">{{ $customer->invoices()->where('status', 'unpaid')->count() }}</p>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-8 group">
            <div class="w-12 h-12 bg-danger-rose/5 border border-danger-rose/10 rounded-2xl flex items-center justify-center text-danger-rose group-hover:-translate-y-1 transition-all duration-500">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
            </div>
            <div class="mt-6 overflow-hidden">
                <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Active Liabilities</p>
                <p class="text-[22px] font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums mt-3 line-clamp-1">Rp {{ number_format($customer->invoices()->where('status', 'unpaid')->sum('amount'), 0, ',', '.') }}</p>
            </div>
        </x-enterprise.premium-card>
    </div>

    <!-- Ledger Interactive Matrix -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden p-0">
        <x-enterprise.data-table>
            <thead class="bg-slate-50/50 border-y border-slate-200/60 text-left">
                <tr>
                    <th class="px-10 py-6 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Lifecycle identifier</th>
                    <th class="px-10 py-6 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Servicing Period</th>
                    <th class="px-10 py-6 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Value Matrix</th>
                    <th class="px-10 py-6 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Compliance Status</th>
                    <th class="px-10 py-6 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 italic">
                @forelse($invoices as $invoice)
                <tr class="group hover:bg-slate-50 transition-all duration-300">
                    <td class="px-10 py-8">
                        <div class="flex items-center gap-5">
                            <div class="w-12 h-12 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 group-hover:bg-brand-indigo group-hover:text-white group-hover:border-brand-indigo transition-all duration-500 shadow-sm">
                                <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
                            </div>
                            <div class="space-y-1">
                                <a href="{{ route('admin.invoices.show', $invoice) }}" class="text-[13px] font-geist font-black text-saas-text-heading tracking-tight tabular-nums uppercase hover:text-brand-indigo transition-colors leading-none block">
                                    {{ $invoice->invoice_number }}
                                </a>
                                <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest leading-none opacity-60 italic">{{ $invoice->package->name ?? 'ON-DEMAND_SERVICE' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-10 py-8">
                        <div class="flex flex-col gap-1.5">
                            <span class="text-[11px] font-geist font-bold text-saas-text-heading uppercase tracking-tighter tabular-nums leading-none">
                                {{ $invoice->period_start ? $invoice->period_start->format('d M') : 'PROV' }} — {{ $invoice->period_end ? $invoice->period_end->format('d M Y') : 'ACTIVE' }}
                            </span>
                            <div class="flex items-center gap-1.5 grayscale opacity-40">
                                <i data-lucide="calendar" class="w-3 h-3"></i>
                                <span class="text-[8px] font-outfit font-black text-slate-500 uppercase tracking-widest leading-none">CYCLE_ASSIGNED</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-10 py-8">
                        <div class="flex flex-col gap-1">
                            <span class="text-xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums leading-none">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</span>
                            <span class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest leading-none opacity-60">TAX_INCLUSIVE_NET</span>
                        </div>
                    </td>
                    <td class="px-10 py-8">
                        <x-enterprise.badge :variant="$invoice->status === 'paid' ? 'success' : 'warning'" size="sm" class="font-black italic px-4 uppercase leading-none">
                            {{ $invoice->status }}
                        </x-enterprise.badge>
                    </td>
                    <td class="px-10 py-8">
                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-all translate-x-4 group-hover:translate-x-0">
                            <a href="{{ route('admin.invoices.show', $invoice) }}" class="w-10 h-10 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Audit Detail">
                                <i data-lucide="eye" class="w-4 h-4" style="stroke-width: 1.5"></i>
                            </a>
                            
                            @if($invoice->status == 'unpaid')
                            <form action="{{ route('admin.invoices.pay', $invoice) }}" method="POST" class="inline">
                                @csrf
                                <button type="button" @click="$dispatch('open-confirm', { 
                                    title: 'Settle Cycle?', 
                                    message: 'Initialize settlement for invoice {{ $invoice->invoice_number }}? This operation will affect node balance.',
                                    variant: 'success',
                                    confirmText: 'Confirm Settle',
                                    onConfirm: () => {
                                        this.$el.closest('form').submit();
                                    }
                                })" class="w-10 h-10 bg-white border border-slate-200 text-success-emerald hover:border-success-emerald/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Manual Settle">
                                    <i data-lucide="check-circle" class="w-4 h-4" style="stroke-width: 2"></i>
                                </button>
                            </form>
                            @endif
                            
                            <a href="{{ route('admin.invoices.print', $invoice) }}" target="_blank" class="w-10 h-10 bg-white border border-slate-200 text-slate-400 hover:text-warning-amber hover:border-warning-amber/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Transmit PDF">
                                <i data-lucide="printer" class="w-4 h-4" style="stroke-width: 1.5"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-10 py-32 text-center">
                        <div class="w-20 h-20 bg-slate-50 border border-slate-100 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 grayscale opacity-40">
                            <i data-lucide="ghost" class="w-10 h-10 text-slate-300"></i>
                        </div>
                        <h5 class="text-xl font-outfit font-black text-slate-400 uppercase tracking-widest italic leading-none">Ledger Empty</h5>
                        <p class="text-[11px] font-outfit font-bold text-slate-500 uppercase tracking-[0.2em] mt-3 opacity-60">Node has no historical financial footprint registered in the system registry.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </x-enterprise.data-table>
        
        @if($invoices->hasPages())
        <div class="p-10 border-t border-slate-100">
            {{ $invoices->links('vendor.pagination.enterprise') }}
        </div>
        @endif
    </x-enterprise.premium-card>
</div>
@endsection
