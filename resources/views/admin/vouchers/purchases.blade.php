@extends('layouts.enterprise.admin')

@section('title', 'Payment History')
@section('page-title', 'Voucher Transactions')

@section('content')
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Payment History</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Voucher<br><span class="text-brand-indigo">Transactions</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                History of all voucher purchases and payments.
            </p>
        </div>
        <x-enterprise.button :route="route('admin.vouchers.index')" variant="secondary" size="lg" class="px-8 py-5 shadow-sm/soft italic">
            <i data-lucide="arrow-left" class="w-5 h-5 mr-3"></i> Back
        </x-enterprise.button>
    </div>

    <!-- Triage Filter Matrix -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-2">
        <form method="GET" action="{{ route('admin.vouchers.purchases') }}" class="flex flex-col lg:flex-row gap-6">
            <div class="flex-1 relative group">
                <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-indigo transition-colors">
                    <i data-lucide="search" class="w-5 h-5" style="stroke-width: 2.5"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="w-full pl-16 pr-8 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[13px] font-geist font-bold text-saas-text-heading placeholder:text-slate-400 focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all shadow-sm/soft italic"
                    placeholder="Search by AUTH_CREDENTIAL or ACQUISITION_IDENTITY...">
            </div>
            
            <div class="flex flex-wrap items-center gap-4">
                <div class="relative">
                    <select name="status" class="appearance-none pl-6 pr-12 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all cursor-pointer shadow-sm/soft italic">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                    <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                </div>

                <button type="submit" class="px-10 py-5 bg-brand-indigo text-white rounded-[2rem] text-[10px] font-outfit font-black uppercase tracking-widest hover:shadow-layered-indigo transition-all active:scale-95 italic">
                    Filter
                </button>
            </div>
        </form>
    </x-enterprise.premium-card>

    <!-- Global Archive Matrix -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden p-0">
        <div class="px-10 py-7 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo">
                    <i data-lucide="history" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Transaction History</h3>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none opacity-60">Audit trail for all payments.</p>
                </div>
            </div>
        </div>

        <x-enterprise.data-table>
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Date & Time</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Customer</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Reference</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Amount</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Status</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">ACTIONS</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($purchases as $purchase)
                <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                    <td class="px-10 py-6">
                        <span class="text-[11px] font-geist font-black text-slate-400 tracking-widest uppercase italic tabular-nums leading-none">{{ $purchase->created_at->format('d/m • H:i:s') }}</span>
                    </td>
                    <td class="px-10 py-6">
                        <div class="flex flex-col gap-1">
                            <span class="text-[13px] font-geist font-black text-saas-text-heading italic uppercase tracking-tighter leading-none group-hover:text-brand-indigo transition-colors">{{ $purchase->customer_name ?? 'System' }}</span>
                            <span class="text-[9px] font-geist font-bold text-slate-300 uppercase italic opacity-60 tracking-widest">{{ $purchase->customer_phone ?? 'No ID' }}</span>
                        </div>
                    </td>
                    <td class="px-10 py-6">
                        <div class="px-3 py-1 bg-slate-50 border border-slate-100 rounded-lg w-fit group-hover:border-brand-indigo/10 transition-all">
                            <span class="text-[10px] font-outfit font-black text-saas-text-heading uppercase italic tracking-widest">TRX-{{ str_pad($purchase->id, 6, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </td>
                    <td class="px-10 py-6">
                        <span class="text-[14px] font-geist font-black text-saas-text-heading italic tabular-nums tracking-tighter leading-none">Rp {{ number_format($purchase->amount ?? 0, 0, ',', '.') }}</span>
                    </td>
                    <td class="px-10 py-6">
                        @php
                            $statusVariant = match($purchase->status) {
                                'completed' => 'success',
                                'pending' => 'warning',
                                'failed' => 'danger',
                                default => 'neutral'
                            };
                            $statusLabel = match($purchase->status) {
                            'completed' => 'Paid',
                            'pending' => 'Waiting',
                            'failed' => 'Failed',
                            default => strtoupper($purchase->status ?? 'NULL')
                            };
                        @endphp
                        <x-enterprise.badge :variant="$statusVariant" size="sm" class="italic font-black px-4 uppercase tracking-[0.1em] shadow-sm">
                            {{ $statusLabel }}
                        </x-enterprise.badge>
                    </td>
                    <td class="px-10 py-6 text-right">
                         <div class="flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-all translate-x-4 group-hover:translate-x-0">
                            <button type="button" class="w-10 h-10 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm">
                                <i data-lucide="eye" class="w-5 h-5"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-10 py-32 text-center grayscale opacity-40">
                         <div class="w-20 h-20 bg-slate-50 border border-slate-100 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 shadow-inner/soft">
                            <i data-lucide="shopping-cart" class="w-10 h-10 text-slate-200"></i>
                        </div>
                        <h5 class="text-[13px] font-outfit font-black uppercase tracking-widest italic leading-none">No Transactions</h3>
                        <p class="text-[10px] font-outfit font-bold text-saas-text-muted mt-2 italic">No voucher transactions found in this period.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </x-enterprise.data-table>
        
        @if($purchases->hasPages())
        <div class="p-8 border-t border-slate-100 bg-slate-50/30">
            {{ $purchases->withQueryString()->links('vendor.pagination.enterprise') }}
        </div>
        @endif
    </x-enterprise.premium-card>
</div>
@endsection
