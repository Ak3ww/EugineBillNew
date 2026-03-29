@extends('layouts.enterprise.customer')

@section('title', 'Customer Dashboard — Eugine Light')
@section('page-title', 'Protocol_Home')

@section('customer-content')
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Welcome Header Matrix -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-montserrat font-black text-brand-indigo uppercase tracking-[0.2em]">Subscriber Node Active</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase leading-none">Hello,<br><span class="text-brand-indigo">{{ explode(' ', $customer->name)[0] }}!</span></h1>
            <p class="text-[11px] font-montserrat font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 leading-none">
                Identity_Trace: {{ $customer->customer_id ?? 'UID-000' }} • {{ $customer->package->name ?? 'Enterprise_Tier' }}
            </p>
        </div>
        <div class="flex items-center gap-4 bg-white border border-slate-200/60 p-2 pr-8 rounded-[2rem] shadow-sm/soft">
            <div class="w-14 h-14 bg-brand-indigo/5 border border-brand-indigo/10 text-brand-indigo rounded-[1.25rem] flex items-center justify-center shadow-inner/soft">
                <i data-lucide="calendar" class="w-7 h-7"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Current_Epoch</span>
                <span class="text-[14px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight">{{ now()->format('F Y') }}</span>
            </div>
        </div>
    </div>

    @php 
        $unpaidInvoice = $customer->invoices()->where('status', 'unpaid')->orderBy('created_at', 'desc')->first();
    @endphp

    <!-- Next Bill Hero Command -->
    <div class="bg-white border border-brand-indigo/20 rounded-[3.5rem] p-10 lg:p-14 relative overflow-hidden group shadow-layered-indigo/5">
        <!-- Brand Accents -->
        <div class="absolute -top-24 -right-24 w-80 h-80 bg-brand-indigo/5 rounded-full blur-[100px] group-hover:bg-brand-indigo/10 transition-all duration-700"></div>
        <div class="absolute -bottom-24 -left-24 w-60 h-60 bg-success-emerald/5 rounded-full blur-[80px]"></div>
        
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-12">
            <div class="space-y-8">
                @if($unpaidInvoice)
                    <x-enterprise.badge variant="danger" size="sm" class="flex items-center gap-2 !rounded-lg !tracking-widest">
                         <span class="w-1.5 h-1.5 bg-danger-rose rounded-full animate-pulse shadow-glow-rose"></span> BILLING_PENDING
                    </x-enterprise.badge>
                @else
                    <x-enterprise.badge variant="success" size="sm" class="flex items-center gap-2 !rounded-lg !tracking-widest">
                         <span class="w-1.5 h-1.5 bg-success-emerald rounded-full shadow-glow-emerald"></span> ACCOUNT_STANDING_OK
                    </x-enterprise.badge>
                @endif
                
                <div class="space-y-3">
                    <p class="text-[11px] font-montserrat font-black text-slate-400 uppercase tracking-[0.3em] leading-none">Total Settlement Required</p>
                    <h2 class="text-6xl lg:text-8xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter leading-none flex items-start gap-4 tabular-nums">
                        <span class="text-2xl lg:text-3xl text-brand-indigo/30 mt-2 uppercase">Rp</span>{{ number_format($unpaidInvoice ? $unpaidInvoice->total_amount : 0, 0, ',', '.') }}
                    </h2>
                </div>
            </div>

            @if($unpaidInvoice)
            <div class="flex flex-col sm:flex-row gap-5">
                <a href="{{ route('customer.invoices.show', $unpaidInvoice->id) }}" class="px-12 py-6 bg-brand-indigo text-white font-montserrat font-black text-[10px] uppercase tracking-[0.3em] rounded-[2.5rem] shadow-layered-indigo hover:scale-105 transition-all text-center">
                    EXECUTE_PAYMENT
                </a>
                <a href="{{ route('customer.invoices') }}" class="px-10 py-6 bg-white border border-slate-200 text-slate-400 font-montserrat font-black text-[10px] uppercase tracking-widest rounded-[2.5rem] hover:text-brand-indigo hover:border-brand-indigo/30 transition-all text-center">
                    VIEW_LEDGER
                </a>
            </div>
            @else
            <div class="p-8 bg-success-emerald/5 border border-success-emerald/10 rounded-[2.5rem] flex items-center gap-6 shadow-sm/soft group-hover:scale-105 transition-transform">
                <div class="w-14 h-14 bg-white border border-success-emerald/10 rounded-2xl flex items-center justify-center text-success-emerald shadow-sm/soft">
                    <i data-lucide="shield-check" class="w-8 h-8"></i>
                </div>
                <div>
                    <h4 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight leading-none mb-2">State: Synchronized</h4>
                    <p class="text-[10px] font-montserrat font-bold text-success-emerald/80 uppercase tracking-widest leading-none">Zero latency in financial ledger.</p>
                </div>
            </div>
            @endif
        </div>
        <i data-lucide="receipt" class="absolute -right-16 -bottom-16 w-64 h-64 text-brand-indigo opacity-[0.03] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
    </div>

    <!-- Telemetry Flux Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
        <x-stat-card icon="zap" label="Provisioning_Tier" value="{{ $customer->package->name ?? 'Basic' }}" subvalue="{{ $customer->package->speed ?? 'Upto 10Mbps' }}" variant="brand" class="font-plus-jakarta" />
        <x-stat-card icon="activity" label="Connection_Pulse" value="Active" subvalue="{{ strtoupper($customer->nas_name ?? 'Main_Gateway') }}" variant="success" class="font-plus-jakarta" />
        <x-stat-card icon="shield-check" label="Auth_Protocol" value="Encrypted" subvalue="Multi-Factor Layer Engaged" class="font-plus-jakarta" />
        <x-stat-card icon="clock" label="SLA_Stability" value="99.9%" subvalue="Stabil 30 Hari Terakhir" class="font-plus-jakarta" />
    </div>

    <!-- Activity Matrix Trace -->
    <div class="space-y-6">
        <div class="flex items-center justify-between px-2">
             <div class="flex items-center gap-3">
                 <div class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400">
                    <i data-lucide="list" class="w-4 h-4"></i>
                 </div>
                 <h3 class="text-[11px] font-montserrat font-black text-saas-text-heading uppercase tracking-[0.3em]">Historical Transaction Matrix</h3>
             </div>
             <a href="{{ route('customer.invoices') }}" class="text-[9px] font-montserrat font-black text-brand-indigo uppercase tracking-widest hover:underline">ACCESS_GLOBAL_LEDGER</a>
        </div>

        <x-enterprise.data-table>
            <thead class="bg-slate-50/80 border-b border-slate-200/60 text-left">
                <tr>
                    <th class="px-8 py-4 text-[9px] font-montserrat font-extrabold text-saas-text-muted uppercase tracking-[0.2em]">Packet ID</th>
                    <th class="px-8 py-4 text-[9px] font-montserrat font-extrabold text-saas-text-muted uppercase tracking-[0.2em]">Temporal Trace</th>
                    <th class="px-8 py-4 text-[9px] font-montserrat font-extrabold text-saas-text-muted uppercase tracking-[0.2em] text-right">Yield Value</th>
                    <th class="px-8 py-4 text-[9px] font-montserrat font-extrabold text-saas-text-muted uppercase tracking-[0.2em]">Ledger State</th>
                    <th class="px-8 py-4 text-[9px] font-montserrat font-extrabold text-saas-text-muted uppercase tracking-[0.2em] text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($customer->invoices()->latest()->take(5)->get() as $invoice)
                <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                    <td class="px-8 py-5">
                        <div class="flex flex-col">
                            <span class="text-[12px] font-plus-jakarta font-black text-saas-text-heading uppercase">{{ $invoice->invoice_number }}</span>
                            <span class="text-[8px] font-plus-jakarta font-bold text-slate-300 tracking-[0.2em] uppercase mt-0.5">UID_{{ strtoupper(substr($invoice->id, -8)) }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <span class="text-[12px] font-montserrat font-bold text-saas-text-muted tabular-nums">{{ \Carbon\Carbon::parse($invoice->created_at)->format('d M Y') }}</span>
                    </td>
                    <td class="px-8 py-5 text-right">
                        <span class="text-[13px] font-plus-jakarta font-black text-saas-text-heading tabular-nums">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</span>
                    </td>
                    <td class="px-8 py-5">
                        @if($invoice->status == 'paid')
                        <x-enterprise.badge variant="success" size="sm" class="!rounded-lg !tracking-widest uppercase">SETTLED</x-enterprise.badge>
                        @else
                        <x-enterprise.badge variant="danger" size="sm" class="!rounded-lg !tracking-widest uppercase">PENDING</x-enterprise.badge>
                        @endif
                    </td>
                    <td class="px-8 py-5 text-right">
                         <a href="{{ route('customer.invoices.show', $invoice->id) }}" class="inline-flex items-center gap-2 text-[10px] font-montserrat font-black text-brand-indigo uppercase tracking-widest hover:scale-105 transition-transform">
                             VIEW_TRACE <i data-lucide="arrow-right" class="w-3 h-3"></i>
                         </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-12 text-center grayscale opacity-60">
                         <p class="text-[10px] font-montserrat font-bold text-saas-text-muted uppercase tracking-widest">Void Ledger State</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </x-enterprise.data-table>
    </div>

    <!-- Support Directive Hub -->
    <div class="p-8 bg-slate-50 border border-slate-200/60 rounded-[3rem] flex flex-col md:flex-row items-center justify-between group overflow-hidden relative gap-8">
        <div class="flex items-center gap-8 relative z-10">
            <div class="w-14 h-14 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-slate-300 shadow-sm/soft group-hover:scale-110 transition-transform duration-500 shrink-0">
                <i data-lucide="help-circle" class="w-7 h-7"></i>
            </div>
            <div>
                <h4 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight leading-none mb-2">Technical Assurance Hub</h4>
                <p class="text-[11px] font-montserrat font-bold text-saas-text-muted leading-relaxed opacity-80">Experiencing suboptimal throughput or anomalous connectivity? Our engineering fleet is synchronized to your node 24/7/365.</p>
            </div>
        </div>
        <a href="{{ route('customer.support') }}" class="px-8 py-4 bg-white border border-slate-200 text-slate-400 font-montserrat font-black text-[9px] uppercase tracking-widest rounded-2xl hover:text-brand-indigo hover:border-brand-indigo/30 transition-all relative z-10 shrink-0">OPEN_TICKET</a>
        <i data-lucide="activity" class="absolute -right-12 -bottom-12 w-48 h-48 text-slate-300 opacity-[0.03] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
    </div>
</div>
@endsection
