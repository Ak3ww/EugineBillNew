@extends('layouts.enterprise.customer')

@section('title', 'Financial Ledger — Eugine Light')
@section('page-title', 'Billing_Ledger')

@section('customer-content')
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Matrix -->
    <div class="px-2 space-y-4">
        <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
            <span class="text-[10px] font-montserrat font-black text-brand-indigo uppercase tracking-[0.2em]">Transaction Registry Active</span>
        </div>
        <h1 class="text-4xl font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase leading-none">Billing<br><span class="text-brand-indigo">Ledger History</span></h1>
        <p class="text-[11px] font-montserrat font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 leading-none">Complete archive of financial settlements and service provisioning</p>
    </div>

    <!-- Ledger Filter Matrix -->
    <div class="bg-white border border-slate-200/60 p-4 rounded-[2.5rem] shadow-sm/soft">
        <div class="flex flex-col lg:flex-row gap-4">
            <div class="flex-1 relative group">
                <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-indigo transition-colors duration-500">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </div>
                <input type="text" placeholder="Search by Invoice ID or Temporal Marker..." 
                    class="w-full pl-16 pr-8 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[12px] font-montserrat font-bold text-saas-text-heading placeholder:text-slate-400 focus:border-brand-indigo transition-all outline-none">
            </div>
        </div>
    </div>

    <!-- The Ledger (Data Table) -->
    <div class="bg-white border border-slate-200/60 rounded-[3.5rem] overflow-hidden shadow-sm/soft">
        <x-enterprise.data-table>
            <thead class="bg-slate-50/80 border-b border-slate-200/60 text-left">
                <tr>
                    <th class="px-10 py-6 text-[10px] font-montserrat font-extrabold text-saas-text-muted uppercase tracking-[0.2em]">Packet ID</th>
                    <th class="px-10 py-6 text-[10px] font-montserrat font-extrabold text-saas-text-muted uppercase tracking-[0.2em]">Billing Cycle</th>
                    <th class="px-10 py-6 text-[10px] font-montserrat font-extrabold text-saas-text-muted uppercase tracking-[0.2em]">Temporal Trace</th>
                    <th class="px-10 py-6 text-[10px] font-montserrat font-extrabold text-saas-text-muted uppercase tracking-[0.2em] text-right">Yield Value</th>
                    <th class="px-10 py-6 text-[10px] font-montserrat font-extrabold text-saas-text-muted uppercase tracking-[0.2em]">Ledger State</th>
                    <th class="px-10 py-6 text-[10px] font-montserrat font-extrabold text-saas-text-muted uppercase tracking-[0.2em] text-right">Control Trace</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($invoices as $invoice)
                <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                    <td class="px-10 py-7">
                        <div class="flex flex-col">
                            <span class="text-[14px] font-plus-jakarta font-black text-saas-text-heading uppercase group-hover:text-brand-indigo transition-colors">{{ $invoice->invoice_number }}</span>
                            <span class="text-[9px] font-plus-jakarta font-bold text-slate-300 tracking-[0.2em] uppercase mt-1">REF_{{ strtoupper(substr($invoice->id, -8)) }}</span>
                        </div>
                    </td>
                    <td class="px-10 py-7">
                        <div class="flex items-center gap-4">
                             <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo group-hover:scale-110 transition-transform">
                                <i data-lucide="calendar" class="w-5 h-5"></i>
                             </div>
                             <span class="text-[13px] font-montserrat font-black text-saas-text-heading">{{ $invoice->period ?? \Carbon\Carbon::parse($invoice->created_at)->format('F Y') }}</span>
                        </div>
                    </td>
                    <td class="px-10 py-7 text-[12px] font-montserrat font-bold text-saas-text-muted tabular-nums">
                        {{ \Carbon\Carbon::parse($invoice->created_at)->format('d M Y') }}
                    </td>
                    <td class="px-10 py-7 text-right">
                        <span class="text-[15px] font-plus-jakarta font-black text-saas-text-heading tabular-nums">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</span>
                    </td>
                    <td class="px-10 py-7">
                        @if($invoice->status == 'paid')
                        <x-enterprise.badge variant="success" size="sm" class="flex items-center gap-2 !rounded-lg !tracking-widest capitalize">
                             <span class="w-1 h-1 bg-current rounded-full animate-pulse shadow-glow-emerald"></span> SETTLED
                        </x-enterprise.badge>
                        @else
                        <x-enterprise.badge variant="danger" size="sm" class="!rounded-lg !tracking-widest uppercase">PENDING_SETTLEMENT</x-enterprise.badge>
                        @endif
                    </td>
                    <td class="px-10 py-7">
                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('customer.invoices.show', $invoice->id) }}" class="w-12 h-12 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-2xl flex items-center justify-center transition-all shadow-sm group/btn" title="DETAIL_TRACE">
                                <i data-lucide="eye" class="w-5 h-5 group-hover/btn:scale-110 transition-transform"></i>
                            </a>
                            @if($invoice->status != 'paid')
                                <a href="{{ route('customer.invoices.show', $invoice->id) }}" class="px-8 py-3.5 bg-brand-indigo text-white font-montserrat font-black text-[9px] uppercase tracking-widest rounded-xl shadow-layered-indigo hover:scale-105 transition-all">
                                    PAY_NOW
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-10 py-32 text-center grayscale opacity-60">
                         <div class="w-24 h-24 bg-slate-50 border border-slate-100 rounded-[2.5rem] flex items-center justify-center mx-auto mb-8 shadow-inner/soft">
                            <i data-lucide="file-x" class="w-10 h-10 text-slate-200"></i>
                        </div>
                        <p class="text-[11px] font-montserrat font-bold text-saas-text-muted uppercase tracking-widest leading-none">Void Ledger History localized.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </x-enterprise.data-table>
    </div>

    <!-- Pagination Interface -->
    @if($invoices->hasPages())
    <div class="pt-8 text-center">
        {{ $invoices->links() }}
    </div>
    @endif
</div>
@endsection
