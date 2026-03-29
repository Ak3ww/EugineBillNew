@extends('layouts.enterprise.admin')

@section('title', __('messages.dash_title'))
@section('page-title-prefix', __('messages.dash_subtitle'))
@section('page-title-suffix', '')

@section('topbar-stats')
    <div class="flex items-center gap-6">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-success-emerald shadow-[0_0_8px_rgba(16,185,129,0.4)]"></span>
            <span class="text-[10px] font-sora font-black text-slate-500 uppercase tracking-widest leading-none">{{ __('messages.stat_active_nodes') }}:</span>
            <span class="text-[11px] font-geist-mono font-bold text-blue-600 leading-none">{{ $stats['active_customers'] }}/{{ $stats['total_customers'] }}</span>
        </div>
        <div class="flex items-center gap-2 border-l border-slate-200 pl-6 h-4">
            <span class="w-2 h-2 rounded-full bg-blue-600 shadow-[0_0_8px_rgba(37,99,235,0.4)]"></span>
            <span class="text-[10px] font-sora font-black text-slate-500 uppercase tracking-widest leading-none">Revenue:</span>
            <span class="text-[11px] font-geist-mono font-bold text-success-emerald leading-none">Rp{{ number_format($stats['total_revenue'] / 1000000, 1, ',', '.') }}M</span>
        </div>
    </div>
@endsection

@section('topbar-actions')
    <div class="flex items-center gap-3">
        <div class="hidden xl:flex items-center gap-2 px-4 py-2 bg-slate-100 rounded-xl border border-slate-200">
            <i data-lucide="calendar" class="w-3.5 h-3.5 text-brand-indigo"></i>
            <span class="text-[10px] font-sora font-black text-slate-500 uppercase tracking-widest">{{ now()->format('d M Y') }}</span>
        </div>
        <x-enterprise.button variant="secondary" size="sm" class="h-9 px-6 bg-white border-slate-200 text-slate-600 hover:text-brand-indigo hover:border-brand-indigo/30 shadow-sm font-black uppercase tracking-widest text-[9px]">
            <i data-lucide="download" class="w-3.5 h-3.5 mr-2"></i> {{ __('messages.all_status') }}
        </x-enterprise.button>
    </div>
@endsection

@section('content')
<div class="space-y-8 animate-in fade-in duration-700 p-8">
    
    <!-- Stats Matrix -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Customers -->
        <x-enterprise.premium-card class="border-slate-200 shadow-sm group hover:border-brand-indigo/30 transition-all">
            <div class="flex justify-between items-start">
                <div class="space-y-3">
                    <p class="text-[10px] font-sora font-bold text-slate-400 uppercase tracking-widest mb-1">{{ __('messages.stat_total_subscribers') }}</p>
                    <h3 class="text-4xl font-geist-mono font-black text-saas-text-heading tracking-tighter tabular-nums group-hover:text-brand-indigo transition-colors">{{ $stats['total_customers'] }}</h3>
                    <div class="flex items-center gap-2">
                         <span class="w-1.5 h-1.5 rounded-full bg-success-emerald animate-pulse"></span>
                         <span class="text-[10px] font-sora font-black text-success-emerald uppercase tracking-widest">{{ $stats['active_customers'] }} {{ __('messages.stat_active_nodes') }}</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:bg-brand-indigo/5 group-hover:text-brand-indigo group-hover:border-brand-indigo/10 transition-all">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
            </div>
        </x-enterprise.premium-card>

        <!-- Revenue -->
        <x-enterprise.premium-card class="border-slate-200 shadow-sm group hover:border-success-emerald/30 transition-all">
            <div class="flex justify-between items-start">
                <div class="space-y-3">
                    <p class="text-[10px] font-sora font-bold text-slate-400 uppercase tracking-widest mb-1">{{ __('messages.stat_gross_revenue') }}</p>
                    <div class="flex items-end gap-1">
                        <span class="text-3xl font-geist-mono font-black text-saas-text-heading tracking-tighter tabular-nums">Rp{{ number_format($stats['total_revenue'] / 1000000, 1, ',', '.') }}</span>
                        <span class="text-xs font-black text-slate-400 mb-1 uppercase font-sora">M</span>
                    </div>
                    <div class="flex items-center gap-2">
                         <i data-lucide="trending-up" class="w-3.5 h-3.5 text-success-emerald"></i>
                         <span class="text-[10px] font-sora font-black text-slate-500 uppercase tracking-widest">{{ __('messages.stat_monthly_stretch') }}</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:bg-success-emerald/5 group-hover:text-success-emerald group-hover:border-success-emerald/10 transition-all">
                    <i data-lucide="banknote" class="w-5 h-5"></i>
                </div>
            </div>
        </x-enterprise.premium-card>

        <!-- Arrears -->
        <x-enterprise.premium-card class="border-slate-200 shadow-sm group hover:border-danger-rose/30 transition-all">
            <div class="flex justify-between items-start">
                <div class="space-y-3">
                    <p class="text-[10px] font-sora font-bold text-slate-400 uppercase tracking-widest mb-1">{{ __('messages.stat_receivables') }}</p>
                    <div class="flex items-end gap-1">
                        <span class="text-3xl font-geist-mono font-black text-saas-text-heading tracking-tighter tabular-nums">Rp{{ number_format($stats['pending_revenue'] / 1000000, 1, ',', '.') }}</span>
                        <span class="text-xs font-black text-slate-400 mb-1 uppercase font-sora">M</span>
                    </div>
                    <div class="flex items-center gap-2">
                         <i data-lucide="alert-circle" class="w-3.5 h-3.5 text-danger-rose"></i>
                         <span class="text-[10px] font-sora font-black text-danger-rose uppercase tracking-widest">{{ $stats['unpaid_invoices'] }} {{ __('messages.stat_pending_invoices') }}</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:bg-danger-rose/5 group-hover:text-danger-rose group-hover:border-danger-rose/10 transition-all">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
            </div>
        </x-enterprise.premium-card>

        <!-- Service Profiles -->
        <x-enterprise.premium-card class="border-slate-200 shadow-sm group hover:border-brand-indigo/30 transition-all">
            <div class="flex justify-between items-start">
                <div class="space-y-3">
                    <p class="text-[10px] font-sora font-bold text-slate-400 uppercase tracking-widest mb-1">{{ __('messages.stat_service_mix') }}</p>
                    <h3 class="text-4xl font-geist-mono font-black text-saas-text-heading tracking-tighter tabular-nums group-hover:text-brand-indigo transition-colors">{{ $stats['total_packages'] }}</h3>
                    <div class="flex items-center gap-2">
                         <i data-lucide="layers" class="w-3.5 h-3.5 text-slate-400"></i>
                         <span class="text-[10px] font-sora font-black text-slate-400 uppercase tracking-widest">{{ __('messages.stat_active_portfolio') }}</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:bg-brand-indigo/5 group-hover:text-brand-indigo group-hover:border-brand-indigo/10 transition-all">
                    <i data-lucide="package" class="w-5 h-5"></i>
                </div>
            </div>
        </x-enterprise.premium-card>
    </div>

    <!-- Analytics Architecture -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Revenue Intelligence -->
        <x-enterprise.premium-card class="lg:col-span-2 border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-10">
                <div>
                     <h4 class="text-[15px] font-sora font-black text-saas-text-heading uppercase tracking-tight">{{ __('messages.chart_revenue_trace') }}</h4>
                     <p class="text-[10px] font-sora font-bold text-slate-400 uppercase tracking-widest mt-1">{{ __('messages.chart_trajectory') }}</p>
                </div>
                <div class="flex items-center gap-4">
                     <div class="flex items-center gap-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-brand-indigo"></div>
                        <span class="text-[10px] font-sora font-black text-slate-500 uppercase tracking-widest">Gross Revenue</span>
                     </div>
                </div>
            </div>
            <div class="h-[350px]">
                <canvas id="revenueChart"></canvas>
            </div>
        </x-enterprise.premium-card>

        <!-- Package Mix -->
        <x-enterprise.premium-card class="lg:col-span-1 flex flex-col border-slate-200 shadow-sm">
            <div class="mb-10 text-center">
                 <h4 class="text-[15px] font-sora font-black text-saas-text-heading uppercase tracking-tight">{{ __('messages.chart_network_mix') }}</h4>
                 <p class="text-[10px] font-sora font-bold text-slate-400 uppercase tracking-widest mt-1">{{ __('messages.stat_service_mix') }}</p>
            </div>
            <div class="flex-1 min-h-[300px] flex items-center justify-center">
                <canvas id="packageChart"></canvas>
            </div>
        </x-enterprise.premium-card>
    </div>

    <!-- Dynamic Activity Feed -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
        <!-- Recent Intelligence -->
        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden flex flex-col">
            <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/30">
                <div>
                     <h4 class="text-[12px] font-sora font-black text-saas-text-heading uppercase tracking-widest leading-none">{{ __('messages.list_recent_cashflow') }}</h4>
                     <p class="text-[9px] font-sora font-black text-slate-400 uppercase tracking-widest mt-2">{{ __('messages.list_ledger_entries') }}</p>
                </div>
            </div>
            <div class="divide-y divide-slate-100 overflow-y-auto no-scrollbar" style="max-height: 480px;">
                @forelse($recent_invoices as $invoice)
                    <div class="px-8 py-5 flex items-center justify-between hover:bg-slate-50 transition-all group cursor-pointer border-b border-slate-50 last:border-0" onclick="window.location='{{ route('admin.invoices.show', $invoice) }}'">
                        <div class="flex items-center gap-5">
                            <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 border transition-all shadow-sm {{ $invoice->status === 'paid' ? 'bg-success-emerald/5 text-success-emerald border-success-emerald/10' : 'bg-warning-amber/5 text-warning-amber border-warning-amber/10' }} group-hover:scale-105">
                                <i data-lucide="{{ $invoice->status === 'paid' ? 'shield-check' : 'activity' }}" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="font-manrope font-extrabold text-[13px] text-saas-text-heading uppercase tracking-tight group-hover:text-brand-indigo transition-colors">{{ Str::limit($invoice->customer->name, 20) }}</p>
                                <p class="text-[9px] text-slate-400 font-geist-mono font-bold uppercase tracking-widest mt-1">{{ $invoice->invoice_number }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-geist-mono font-black text-[13px] text-saas-text-heading tracking-tight tabular-nums">Rp{{ number_format($invoice->amount, 0, ',', '.') }}</p>
                            <div class="mt-1.5 flex justify-end">
                                <x-enterprise.badge :variant="$invoice->status === 'paid' ? 'success' : 'warning'" size="sm" class="font-black uppercase tracking-widest text-[8px] px-2 py-0.5 border-slate-200">
                                    {{ strtoupper($invoice->status) }}
                                </x-enterprise.badge>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-20 text-center">
                         <i data-lucide="inbox" class="w-10 h-10 text-slate-200 mx-auto mb-4"></i>
                         <p class="text-[10px] font-sora font-black text-slate-400 uppercase tracking-widest">{{ __('messages.no_data') }}</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- New Deployments -->
        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden flex flex-col">
            <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/30">
                <div>
                     <h4 class="text-[12px] font-sora font-black text-saas-text-heading uppercase tracking-widest leading-none">{{ __('messages.list_activation_logs') }}</h4>
                     <p class="text-[9px] font-sora font-black text-slate-400 uppercase tracking-widest mt-2">{{ __('messages.list_new_deployments') }}</p>
                </div>
            </div>
            <div class="divide-y divide-slate-100 overflow-y-auto no-scrollbar" style="max-height: 480px;">
                @forelse($recent_customers as $customer)
                    <div class="px-8 py-5 flex items-center justify-between hover:bg-slate-50 transition-all group cursor-pointer border-b border-slate-50 last:border-0" onclick="window.location='{{ route('admin.customers.show', $customer) }}'">
                        <div class="flex items-center gap-5">
                            <div class="h-11 w-11 rounded-xl flex items-center justify-center border border-slate-200 shadow-sm overflow-hidden group-hover:scale-105 transition-transform bg-slate-100">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($customer->name) }}&background=f1f5f9&color=4f46e5&size=100&bold=true" class="w-full h-full object-cover rounded-lg">
                            </div>
                            <div>
                                <p class="font-manrope font-extrabold text-[13px] text-saas-text-heading uppercase tracking-tight group-hover:text-brand-indigo transition-colors">{{ Str::limit($customer->name, 20) }}</p>
                                <p class="text-[9px] text-slate-400 font-geist-mono font-bold tracking-widest mt-1 uppercase">{{ $customer->phone }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                             <div class="flex items-center gap-2 justify-end mb-1.5">
                                <span class="text-[9px] font-sora font-black text-brand-indigo uppercase tracking-widest leading-none">{{ Str::limit($customer->package->name ?? 'BASE_PLAN', 12) }}</span>
                             </div>
                             <div class="flex justify-end">
                                <x-enterprise.badge :variant="$customer->status === 'active' ? 'success' : 'secondary'" size="sm" class="font-black uppercase tracking-widest text-[8px] px-2 py-0.5 border-slate-200">
                                    {{ strtoupper($customer->status) }}
                                </x-enterprise.badge>
                             </div>
                        </div>
                    </div>
                @empty
                    <div class="py-20 text-center">
                         <i data-lucide="users-2" class="w-10 h-10 text-slate-200 mx-auto mb-4"></i>
                         <p class="text-[10px] font-sora font-black text-slate-400 uppercase tracking-widest">{{ __('messages.no_data') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const CHART_PALETTE = {
        primary: '#4f46e5',
        primaryLite: 'rgba(79, 70, 229, 0.1)',
        primaryFaint: 'rgba(79, 70, 229, 0.02)',
        success: '#10b981',
        danger: '#f43f5e',
        muted: '#94a3b8',
        border: '#f1f5f9'
    };

    Chart.defaults.font.family = "'Manrope', 'Sora', sans-serif";
    Chart.defaults.font.size = 10;
    Chart.defaults.color = '#64748b';
    Chart.defaults.plugins.tooltip.backgroundColor = '#1e293b';
    Chart.defaults.plugins.tooltip.titleFont = { size: 12, weight: '800' };
    Chart.defaults.plugins.tooltip.padding = 16;
    Chart.defaults.plugins.tooltip.cornerRadius = 12;

    // 1. Revenue Stream Trajectory
    const revCtx = document.getElementById('revenueChart').getContext('2d');
    const revGrad = revCtx.createLinearGradient(0, 0, 0, 350);
    revGrad.addColorStop(0, CHART_PALETTE.primaryLite);
    revGrad.addColorStop(1, 'rgba(255, 255, 255, 0)');

    new Chart(revCtx, {
        type: 'line',
        data: {
            labels: @json($months),
            datasets: [{
                label: 'Gross Revenue',
                data: @json($revenueData),
                borderColor: CHART_PALETTE.primary,
                backgroundColor: revGrad,
                borderWidth: 4,
                tension: 0.4,
                fill: true,
                pointRadius: 0,
                pointHoverRadius: 6,
                pointHoverBackgroundColor: CHART_PALETTE.primary,
                pointHoverBorderColor: '#fff',
                pointHoverBorderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            interaction: { intersect: false, mode: 'index' },
            scales: {
                y: { 
                    grid: { color: CHART_PALETTE.border, drawBorder: false }, 
                    border: { display: false },
                    ticks: { callback: v => 'Rp' + (v/1000000).toFixed(1) + 'M', padding: 12, font: { family: 'Geist Mono', weight: '700' } } 
                },
                x: { grid: { display: false }, border: { display: false }, ticks: { padding: 12, font: { weight: '800' } } }
            }
        }
    });

    // 2. Package Distribution Mix
    new Chart(document.getElementById('packageChart'), {
        type: 'doughnut',
        data: {
            labels: @json($packageStats->pluck('name')),
            datasets: [{
                data: @json($packageStats->pluck('customers_count')),
                backgroundColor: [CHART_PALETTE.primary, '#6366f1', '#818cf8', '#a5b4fc', '#c7d2fe', '#e2e8f0'],
                borderWidth: 0,
                hoverOffset: 20
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '80%',
            plugins: { 
                legend: { 
                    position: 'bottom', 
                    labels: { boxWidth: 6, boxHeight: 6, padding: 30, usePointStyle: true, font: { weight: '800', size: 9 } } 
                } 
            }
        }
    });
</script>
@endpush
@endsection
