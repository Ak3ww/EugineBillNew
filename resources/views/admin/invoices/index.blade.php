@extends('layouts.enterprise.admin')

@section('title', 'Financial Governance: Ledger')
@section('page-title-prefix', 'Billing')
@section('page-title-suffix', 'Ledger')

@section('topbar-stats')
    <div class="flex items-center gap-6">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-success-emerald shadow-[0_0_8px_rgba(16,185,129,0.4)]"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Settled:</span>
            <span class="text-[11px] font-geist-mono font-bold text-blue-600 leading-none">Rp{{ number_format($stats['paid_amount'] ?? 0, 0, ',', '.') }}</span>
        </div>
        <div class="flex items-center gap-2 border-l border-slate-200 pl-6 h-4">
            <span class="w-2 h-2 rounded-full bg-warning-amber shadow-[0_0_8px_rgba(245,158,11,0.4)]"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Awaiting:</span>
            <span class="text-[11px] font-geist-mono font-bold text-danger-rose leading-none">Rp{{ number_format($stats['unpaid_amount'] ?? 0, 0, ',', '.') }}</span>
        </div>
    </div>
@endsection

@section('topbar-actions')
    <x-enterprise.button route="admin.invoices.create" variant="primary" size="sm" class="shadow-glow-indigo px-6 h-9">
        <i data-lucide="plus-circle" class="w-3.5 h-3.5 mr-2"></i> NEW INVOICE
    </x-enterprise.button>
@endsection

@section('content')
<div class="space-y-6 animate-in fade-in duration-700 p-8">
    
    <!-- 1. Intelligence Filters -->
    <x-enterprise.premium-card class="border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('admin.invoices.index') }}" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6">
                <x-enterprise.form-group label="Lifecycle Status" name="status">
                    <div class="relative">
                        <select name="status" class="w-full bg-slate-100/60 border border-slate-200/80 rounded-2xl px-5 py-3 text-[13px] font-geist font-bold text-saas-text-heading focus:bg-white focus:border-brand-indigo transition-all outline-none appearance-none">
                            <option value="">ALL PROTOCOLS</option>
                            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>SETTLED (LUNAS)</option>
                            <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>PENDING (BELUM BAYAR)</option>
                        </select>
                        <i data-lucide="shield-check" class="absolute right-5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                    </div>
                </x-enterprise.form-group>

                <x-enterprise.form-group label="Start Horizon" name="date_from">
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full bg-slate-100/60 border border-slate-200/80 rounded-2xl px-5 py-3 text-[13px] font-geist font-bold text-saas-text-heading focus:bg-white focus:border-brand-indigo transition-all outline-none">
                </x-enterprise.form-group>

                <x-enterprise.form-group label="End Horizon" name="date_to">
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full bg-slate-100/60 border border-slate-200/80 rounded-2xl px-5 py-3 text-[13px] font-geist font-bold text-saas-text-heading focus:bg-white focus:border-brand-indigo transition-all outline-none">
                </x-enterprise.form-group>

                <div class="flex items-end gap-3 lg:col-span-2">
                    <x-enterprise.button type="submit" variant="primary" class="flex-1 h-12 uppercase tracking-widest text-[10px] font-black">
                        EXECUTE PROTOCOL
                    </x-enterprise.button>
                    <a href="{{ route('admin.invoices.index') }}" class="h-12 px-6 bg-slate-100 hover:bg-slate-200 text-slate-500 rounded-2xl flex items-center justify-center transition-all uppercase text-[10px] font-black tracking-widest">
                        RESET
                    </a>
                </div>
            </div>
            
            <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest">Density Controls</span>
                        <select name="per_page" onchange="this.form.submit()" class="bg-transparent border-none text-[11px] font-geist-mono font-black text-brand-indigo focus:ring-0 cursor-pointer p-0">
                            <option value="20" {{ request('per_page', 20) == 20 ? 'selected' : '' }}>20 RECORDS</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 RECORDS</option>
                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 RECORDS</option>
                        </select>
                    </div>
                </div>
                <p class="text-[9px] font-headings font-bold text-slate-300 uppercase tracking-widest">Financial Ledger Sync-Locked</p>
            </div>
        </form>
    </x-enterprise.premium-card>

    <!-- 2. Global Financial Ledger Table -->
    <x-enterprise.data-table density="compact" sticky="true">
        <thead class="bg-slate-50/80 border-b border-slate-200/60 sticky top-0 z-10 backdrop-blur-md">
            <tr>
                <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Lifecycle ID</th>
                <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Subscriber Node</th>
                <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Service Tier</th>
                <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Amount (IDR)</th>
                <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Compliance</th>
                <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Timestamp</th>
                <th class="px-8 py-4 text-right pr-12 text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Governance</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 bg-white">
            @forelse($invoices as $invoice)
            <tr class="group hover:bg-slate-50 transition-all duration-300 border-b border-slate-100/80 last:border-0 hover:shadow-xs">
                <td class="px-8 py-4">
                    <span class="font-geist-mono font-bold text-[13px] text-saas-text-heading group-hover:text-brand-indigo transition-colors uppercase leading-none">{{ $invoice->invoice_number }}</span>
                </td>
                <td class="px-8 py-4">
                    <div class="flex flex-col gap-0.5">
                        <span class="text-[12px] font-headings font-extrabold text-saas-text-heading group-hover:text-brand-indigo transition-colors uppercase leading-none">{{ $invoice->customer->name }}</span>
                        <span class="text-[9px] font-geist-mono font-bold text-slate-500 uppercase leading-none mt-1">{{ $invoice->customer->phone }}</span>
                    </div>
                </td>
                <td class="px-8 py-4">
                    <span class="text-[11px] font-headings font-black text-saas-text-heading uppercase leading-none">{{ $invoice->package->name ?? 'RECONFIGURATION' }}</span>
                </td>
                <td class="px-8 py-4">
                    <span class="text-[13px] font-geist-mono font-black text-saas-text-heading tracking-tighter leading-none">Rp{{ number_format($invoice->amount, 0, ',', '.') }}</span>
                </td>
                <td class="px-8 py-4">
                    <x-enterprise.badge :variant="$invoice->status === 'paid' ? 'success' : 'warning'" size="sm" class="font-black uppercase tracking-widest text-[9px] px-2.5 py-1 border-slate-200">
                        {{ strtoupper($invoice->status) }}
                    </x-enterprise.badge>
                </td>
                <td class="px-8 py-4">
                     <span class="text-[11px] font-geist-mono font-bold text-slate-600 leading-none">{{ $invoice->created_at->format('d/m/Y') }}</span>
                </td>
                <td class="px-8 py-4 pr-12 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.invoices.show', $invoice) }}" class="w-8 h-8 bg-white hover:bg-brand-indigo text-slate-400 hover:text-white rounded-lg flex items-center justify-center transition-all border border-slate-200 hover:border-brand-indigo shadow-sm" title="Inspect Ledger">
                            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                        </a>
                        <a href="{{ route('admin.invoices.print', $invoice) }}" target="_blank" class="w-8 h-8 bg-white hover:bg-slate-900 text-slate-400 hover:text-white rounded-lg flex items-center justify-center transition-all border border-slate-200 hover:border-slate-900 shadow-sm" title="Physical Print">
                            <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-10 py-32 text-center bg-white">
                        <div class="w-20 h-20 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <i data-lucide="file-x" class="w-10 h-10 text-slate-200"></i>
                        </div>
                        <h3 class="text-sm font-headings font-black text-slate-600 uppercase tracking-widest">No Financial Records Detected</h3>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </x-enterprise.data-table>

    <!-- 3. Pagination Hub -->
    @if($invoices->hasPages())
    <div class="px-4 pb-12">
        {{ $invoices->links() }}
    </div>
    @endif
</div>
@endsection
