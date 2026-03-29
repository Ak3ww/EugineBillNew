@extends('layouts.enterprise.admin')

@section('title', __('messages.view') . ': ' . $customer->name)
@section('page-title', __('messages.subscriber_identity'))

@section('topbar-stats')
    <x-enterprise.back-button route="admin.customers.index" />
    <div class="h-4 w-px bg-slate-200 mx-2"></div>
    <div class="flex items-center gap-3">
        <h1 class="text-[13px] font-headings font-black text-saas-text-heading uppercase tracking-tight">{{ $customer->name }}</h1>
        <x-enterprise.status-pill :status="$customer->status" class="scale-90 origin-left" />
    </div>
@endsection

@section('topbar-actions')
    <div class="flex items-center gap-3">
        <x-enterprise.button variant="secondary" size="sm" class="h-9 px-6 bg-white border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 shadow-sm" 
                           onclick="window.dispatchEvent(new CustomEvent('open-modal-wan-modal'))">
            <i data-lucide="zap" class="w-3.5 h-3.5 mr-2 text-brand-indigo animate-pulse"></i> {{ __('messages.modal_wan_title') }}
        </x-enterprise.button>
        <x-enterprise.button :route="route('admin.customers.edit', $customer)" variant="primary" size="sm" class="h-9 px-6 shadow-glow-indigo font-black uppercase tracking-widest text-[9px]">
            <i data-lucide="edit-3" class="w-3.5 h-3.5 mr-2"></i> {{ __('messages.edit') }}
        </x-enterprise.button>
    </div>
@endsection

@section('content')
<div class="p-8 space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-1000 pb-24">
    
    <!-- Compact Identity Summary -->
    <div class="flex flex-wrap items-center gap-8 lg:gap-12 px-2 py-4 border-b border-slate-100">
        <div class="flex items-center gap-3 group/meta cursor-pointer" @click="copyToClipboard('{{ $customer->phone }}', 'Phone Number')">
            <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400 group-hover:text-brand-indigo transition-all border border-slate-100 shadow-sm">
                <i data-lucide="smartphone" class="w-3.5 h-3.5"></i>
            </div>
            <span class="text-[12px] font-geist-mono font-bold text-saas-text-heading group-hover:text-brand-indigo transition-colors uppercase">{{ $customer->phone ?? 'No Phone' }}</span>
        </div>
        <div class="flex items-center gap-3 group/meta cursor-pointer" @click="copyToClipboard('{{ $customer->email }}', 'Email Address')">
            <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400 group-hover:text-brand-indigo transition-all border border-slate-100 shadow-sm">
                <i data-lucide="mail" class="w-3.5 h-3.5"></i>
            </div>
            <span class="text-[12px] font-geist font-bold text-saas-text-muted italic truncate max-w-[200px] group-hover:text-brand-indigo transition-colors">{{ $customer->email ?? 'no-email@system.local' }}</span>
        </div>
        <div class="flex items-center gap-3">
             <div @click="copyToClipboard('{{ $customer->username }}', 'Unified ID')" class="inline-flex items-center gap-2 px-3 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-lg text-[10px] font-geist-mono font-bold text-brand-indigo cursor-copy hover:bg-brand-indigo/10 transition-all">
                <i data-lucide="fingerprint" class="w-3.5 h-3.5"></i>
                <span class="opacity-50 text-[8px] uppercase tracking-widest font-headings">UID:</span>
                {{ $customer->username }}
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
        <!-- Infrastructure & Security (Left 8) -->
        <div class="lg:col-span-8 space-y-8">
            <!-- Credential Isolation Vault -->
            <x-enterprise.premium-card class="bg-slate-50/40 border-slate-200/60">
                <div class="p-8 space-y-8">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-slate-900 text-white rounded-2xl flex items-center justify-center shadow-lg">
                                <i data-lucide="key" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h2 class="text-[12px] font-headings font-black text-saas-text-heading uppercase tracking-widest leading-none">Security Vault</h2>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-1 opacity-70 italic">End-to-End Encrypted Handshake Credentials</p>
                            </div>
                        </div>
                        <div class="hidden sm:flex -space-x-3 overflow-hidden">
                             <div class="inline-block h-8 w-8 rounded-full ring-4 ring-white bg-slate-100 flex items-center justify-center text-[10px] font-black text-slate-300 border border-slate-200">MK</div>
                             <div class="inline-block h-8 w-8 rounded-full ring-4 ring-white bg-slate-100 flex items-center justify-center text-[10px] font-black text-slate-300 border border-slate-200 uppercase">{{ substr($customer->router->name ?? 'NAS', 0, 2) }}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- PPPoE Access Row -->
                        <div class="p-8 bg-white rounded-[2rem] border border-slate-200/60 space-y-6 group/vault relative overflow-hidden transition-all hover:border-brand-indigo/30">
                            <div class="absolute -right-8 -bottom-8 opacity-[0.03] group-hover/vault:opacity-[0.08] transition-all">
                                <i data-lucide="radio" class="w-24 h-24"></i>
                            </div>
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest italic">PPPoE Link Identity</span>
                                <i data-lucide="shield" class="w-4 h-4 text-brand-indigo/40"></i>
                            </div>
                            <div class="space-y-6">
                                <div class="flex justify-between items-center cursor-copy group/cid" @click="copyToClipboard('{{ $customer->pppoe_username }}', 'PPPoE User')">
                                    <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest">Username</span>
                                    <span class="text-[14px] font-geist-mono font-extrabold text-saas-text-heading group-hover/cid:text-brand-indigo transition-colors">{{ $customer->pppoe_username ?? 'UNSET' }}</span>
                                </div>
                                <div class="flex justify-between items-center cursor-copy group/cid" @click="copyToClipboard('{{ $customer->pppoe_password }}', 'PPPoE Pass')">
                                    <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest">Password</span>
                                    <span class="text-[14px] font-geist-mono font-extrabold text-brand-indigo tracking-tight">{{ $customer->pppoe_password ?? 'PENDING' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Portal Access Row -->
                        <div class="p-8 bg-white rounded-[2rem] border border-brand-indigo/10 space-y-6 group/vault relative overflow-hidden transition-all hover:border-brand-indigo/30">
                             <div class="absolute -right-8 -bottom-8 opacity-[0.03] group-hover/vault:opacity-[0.08] transition-all">
                                <i data-lucide="layout" class="w-24 h-24 text-brand-indigo"></i>
                            </div>
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <span class="text-[10px] font-headings font-black text-brand-indigo uppercase tracking-widest italic">Hub Master Access</span>
                                <i data-lucide="lock" class="w-4 h-4 text-brand-indigo/40"></i>
                            </div>
                            <div class="space-y-6">
                                <div class="flex justify-between items-center cursor-copy group/cid" @click="copyToClipboard('{{ $customer->username }}', 'Portal User')">
                                    <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest">Portal ID</span>
                                    <span class="text-[14px] font-geist-mono font-extrabold text-saas-text-heading group-hover/cid:text-brand-indigo transition-colors uppercase">{{ $customer->username }}</span>
                                </div>
                                <div class="flex justify-between items-center cursor-copy group/cid" @click="copyToClipboard('{{ $customer->portal_pin }}', 'Portal PIN')">
                                    <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest">Master PIN</span>
                                    <span class="text-xl font-geist-mono font-black text-brand-indigo tracking-[0.2em]">{{ $customer->portal_pin ?? '----' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </x-enterprise.premium-card>

            <!-- Topology & GIS Section -->
            <x-enterprise.premium-card class="bg-white border-slate-200/60 overflow-hidden">
                <div class="p-8 space-y-8">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-warning-amber text-white rounded-2xl flex items-center justify-center shadow-glow-amber">
                                <i data-lucide="map" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h2 class="text-[12px] font-headings font-black text-saas-text-heading uppercase tracking-widest leading-none">Network Topology</h2>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-1 opacity-70 italic">Physical Passive Optical Network Route</p>
                            </div>
                        </div>
                    </div>

                    @if($customer->cableRoutes && $customer->cableRoutes->isNotEmpty())
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            @foreach($customer->cableRoutes as $route)
                                <div class="p-8 bg-slate-50/50 rounded-[2rem] border border-slate-100 hover:border-warning-amber/20 transition-all group relative overflow-hidden">
                                     <div class="absolute -right-10 -top-10 opacity-[0.02] group-hover:opacity-[0.05] transition-all">
                                        <i data-lucide="box" class="w-32 h-32 text-warning-amber"></i>
                                    </div>
                                    <div class="flex flex-col gap-8 relative z-10">
                                        <div class="flex justify-between items-start">
                                            <div class="space-y-1">
                                                <span class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest block mb-2 opacity-60">Distribution Node</span>
                                                <h4 class="text-xl font-headings font-black text-saas-text-heading italic uppercase tracking-tighter">{{ $route->odp->name ?? 'N/A' }}</h4>
                                                <p class="text-[10px] font-geist-mono font-bold text-warning-amber uppercase tracking-[0.2em] mt-2">{{ $route->odp->code ?? 'UNCODED' }}</p>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest block mb-2 opacity-60">Port Allocation</span>
                                                <div class="text-4xl font-geist-mono font-black text-brand-indigo leading-none italic">#{{ str_pad($route->port_number, 2, '0', STR_PAD_LEFT) }}</div>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between pt-6 border-t border-slate-200/50">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-white border border-slate-100 flex items-center justify-center text-slate-400 group-hover:text-brand-indigo transition-colors shadow-sm">
                                                    <i data-lucide="ruler" class="w-4 h-4"></i>
                                                </div>
                                                <span class="text-[12px] font-geist-mono font-black text-saas-text-heading italic">{{ $route->cable_length }}M <span class="text-slate-400 font-normal ml-1">Dropcore</span></span>
                                            </div>
                                            <x-enterprise.status-pill :status="$route->status" />
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <x-enterprise.empty-state icon="map-pin-off" :title="__('messages.no_data')" subtitle="Physical mapping has not been initialized for this node." />
                    @endif
                </div>
            </x-enterprise.premium-card>
        </div>

        <!-- System Summary Sidebar (Right 4) -->
        <div class="lg:col-span-4 space-y-8">
            <!-- Active Service Plan -->
            <div class="bg-white border border-slate-200/60 p-10 rounded-[2.5rem] shadow-layered group relative overflow-hidden transition-all duration-500 hover:border-brand-indigo/30">
                <div class="absolute -right-16 -top-16 w-48 h-48 bg-brand-indigo/[0.03] rounded-full blur-3xl group-hover:bg-brand-indigo/[0.06] transition-all"></div>
                
                <div class="relative space-y-8">
                    <div class="space-y-2">
                        <span class="text-[10px] font-headings font-black text-brand-indigo uppercase tracking-[0.3em] italic leading-none mb-3 block">Selected Plan</span>
                        <h3 class="text-3xl font-headings font-black text-saas-text-heading italic tracking-tighter uppercase leading-none">{{ $customer->package->name ?? 'No Plan' }}</h3>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-5 bg-slate-50 border border-slate-100 rounded-[1.5rem] group-hover:bg-white transition-colors">
                            <span class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest block mb-1 opacity-60">Speed Limit</span>
                            <span class="text-2xl font-geist-mono font-black text-brand-indigo leading-none">{{ $customer->package->speed_limit ?? 'N/A' }}</span>
                        </div>
                        <div class="p-5 bg-slate-50 border border-slate-200/60 rounded-[1.5rem] group-hover:bg-white transition-colors">
                            <span class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest block mb-1 opacity-60">Type</span>
                            <span class="text-2xl font-headings font-black text-saas-text-heading leading-none italic">UNL</span>
                        </div>
                    </div>
                    
                    <div class="pt-8 border-t border-slate-100 flex items-center justify-between">
                        <div class="space-y-1">
                            <p class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest leading-none mb-2">Monthly Subscription</p>
                            <p class="text-2xl font-geist-mono font-black text-saas-text-heading italic">Rp {{ number_format($customer->package->price ?? 0, 0, ',', '.') }}</p>
                        </div>
                        <div class="w-12 h-12 bg-slate-900 text-white rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                             <i data-lucide="zap" class="w-6 h-6 fill-amber-400 text-amber-400"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Operational Statistics -->
            <x-enterprise.premium-card class="bg-slate-50/50 border-slate-200/60">
                <div class="p-10 space-y-8">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-[0.2em] italic leading-none">Activity Analytics</h3>
                        <i data-lucide="bar-chart-3" class="w-4 h-4 text-slate-300"></i>
                    </div>
                    
                    <div class="space-y-4">
                         <div class="flex items-center justify-between p-5 bg-white border border-slate-100 rounded-2xl group hover:border-brand-indigo/30 transition-all shadow-sm/soft">
                            <span class="text-[11px] font-headings font-black text-saas-text-muted uppercase tracking-widest">Billing Cycles</span>
                            <span class="text-[16px] font-geist-mono font-black text-saas-text-heading">{{ $stats['total_invoices'] }}</span>
                        </div>
                        <div class="flex items-center justify-between p-5 bg-white border border-slate-100 rounded-2xl group hover:border-success-emerald/30 transition-all shadow-sm/soft">
                            <span class="text-[11px] font-headings font-black text-saas-text-muted uppercase tracking-widest">Cleared</span>
                            <span class="text-[16px] font-geist-mono font-black text-success-emerald">{{ $stats['paid_invoices'] }}</span>
                        </div>
                         <div class="flex items-center justify-between p-5 bg-white border border-slate-100 rounded-2xl group hover:border-danger-rose/30 transition-all shadow-sm/soft">
                            <span class="text-[11px] font-headings font-black text-saas-text-muted uppercase tracking-widest">Arrears</span>
                            <span class="text-[16px] font-geist-mono font-black text-danger-rose">{{ $stats['unpaid_invoices'] }}</span>
                        </div>
                    </div>

                    <div class="pt-8 border-t border-slate-200/60 mt-4 space-y-8">
                        <div>
                             <p class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-[0.2em] mb-3 italic flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-success-emerald rounded-full"></span> Lifetime Revenue (LTV)
                            </p>
                            <p class="text-3xl font-geist-mono font-black text-saas-text-heading tracking-tight italic">Rp {{ number_format($stats['total_paid'], 0, ',', '.') }}</p>
                        </div>
                        <div class="opacity-40 grayscale group-hover:opacity-100 group-hover:grayscale-0 transition-all">
                             <p class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-[0.2em] mb-2 italic flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-slate-300 rounded-full"></span> Pending Liabilities
                            </p>
                            <p class="text-xl font-geist-mono font-bold text-slate-400 tracking-tight italic">Rp {{ number_format($stats['total_unpaid'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </x-enterprise.premium-card>

             <!-- Termination Safety Area -->
            <div class="pt-4">
                 <x-enterprise.button variant="secondary" size="lg" class="w-full py-5 uppercase text-[10px] tracking-widest font-black opacity-40 hover:opacity-100 border-dashed hover:border-danger-rose hover:text-danger-rose transition-all h-auto" 
                                    @click="$dispatch('open-confirm', { 
                                    title: '{{ __('messages.confirm_delete_title') }}', 
                                    message: '{{ __('messages.confirm_delete_msg') }}',
                                    variant: 'danger',
                                    confirmText: '{{ __('messages.delete') }}',
                                    onConfirm: () => document.getElementById('terminate-form').submit()
                                })">
                    <i data-lucide="trash-2" class="w-4 h-4 mr-2.5"></i> {{ __('messages.btn_delete_subscriber') }}
                </x-enterprise.button>
                <form id="terminate-form" action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="hidden">
                    @csrf @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</div>

@push('modals')
<x-enterprise.tactical-modal id="wan-modal" title="{{ __('messages.modal_wan_title') }}" icon="satellite" maxWidth="sm">
    <x-slot name="header">
        <div class="flex flex-col gap-4 p-4">
            <div class="flex items-center gap-4">
                 <div class="w-12 h-12 bg-brand-indigo/5 border border-brand-indigo/10 rounded-2xl flex items-center justify-center text-brand-indigo">
                    <i data-lucide="bar-chart-4" class="w-6 h-6"></i>
                 </div>
                 <div>
                    <h4 class="text-[12px] font-headings font-black text-saas-text-heading uppercase tracking-widest leading-none">{{ $customer->name }}</h4>
                    <p class="text-[10px] font-geist-mono font-bold text-brand-indigo uppercase tracking-widest mt-1 opacity-70 italic">{{ $customer->username }}</p>
                 </div>
            </div>
            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em] leading-relaxed border-t border-slate-100 pt-4">
                Executing real-time WAN handshake diagnostic across Edge Infrastructure.
            </p>
        </div>
    </x-slot>

    <div id="pingResult" class="hidden p-8 rounded-3xl font-geist-mono text-sm font-bold transition-all border border-transparent shadow-inner-sm"></div>

    <x-slot name="footer">
        <button id="btnTestPing" onclick="triggerPingTest()" class="w-full py-6 bg-slate-900 text-white rounded-[1.5rem] text-[11px] font-headings font-black uppercase tracking-[0.3em] shadow-xl flex items-center justify-center transition-all active:scale-95 group/ping">
            <i data-lucide="play" class="w-4 h-4 mr-3 text-brand-indigo group-hover:translate-x-1 transition-transform"></i> {{ __('messages.btn_initiate_ping') }}
        </button>
    </x-slot>
</x-enterprise.tactical-modal>
@endpush

@push('scripts')
<script>
    function triggerPingTest() {
        const btn = document.getElementById('btnTestPing');
        const resBox = document.getElementById('pingResult');
        
        btn.disabled = true;
        btn.innerHTML = '<div class="w-5 h-5 border-[3px] border-white/30 border-t-white rounded-full animate-spin mr-3"></div> INITIALIZING...';
        
        resBox.classList.remove('hidden');
        resBox.className = 'p-10 rounded-3xl font-geist-mono text-sm font-bold transition-all border bg-slate-50/50 text-slate-400 border-slate-100 flex flex-col items-center justify-center gap-4 text-center';
        resBox.innerHTML = '<x-enterprise.loading-spinner size="lg" /> <span class="text-[10px] font-headings font-black uppercase tracking-widest animate-pulse mt-2">Connecting to Edge Node...</span>';
        
        fetch(`{{ route('admin.customers.test-wan', $customer) }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(r => r.json())
        .then(data => {
            if(data.success) {
                let colorClass = data.latency < 50 ? 'border-success-emerald/20 bg-success-emerald/[0.03] text-success-emerald' : 
                                 (data.latency < 150 ? 'border-amber-400/20 bg-amber-400/[0.03] text-amber-500' : 'border-danger-rose/20 bg-danger-rose/[0.03] text-danger-rose');
                resBox.className = 'p-10 rounded-3xl font-geist-mono text-sm font-bold transition-all border shadow-inner-sm ' + colorClass;
                resBox.innerHTML = '<div class="flex flex-col items-center gap-5 text-center">' +
                                   '<div class="w-14 h-14 rounded-2xl bg-current/10 flex items-center justify-center mb-1 ring-4 ring-current/5"><i data-lucide="activity" class="w-7 h-7"></i></div>' +
                                   '<div class="space-y-2">' +
                                       '<p class="text-[9px] uppercase tracking-[0.3em] opacity-50 font-headings font-black">WAN Status Verified</p>' +
                                       '<p class="text-3xl font-headings font-black tracking-tight uppercase italic leading-none">' + data.message + '</p>' +
                                   '</div>' +
                                   '</div>';
            } else {
                resBox.className = 'p-10 rounded-3xl font-geist-mono text-sm font-bold transition-all border border-danger-rose/20 bg-danger-rose/[0.03] text-danger-rose';
                resBox.innerHTML = '<div class="flex flex-col items-center gap-4 text-center"><div class="w-12 h-12 rounded-xl bg-danger-rose/10 flex items-center justify-center"><i data-lucide="alert-circle" class="w-6 h-6"></i></div><p class="text-[11px] font-headings font-black uppercase tracking-wide leading-relaxed">' + data.message + '</p></div>';
            }
            if (typeof lucide !== 'undefined') lucide.createIcons();
            btn.disabled = false;
            btn.innerHTML = '<i data-lucide="refresh-cw" class="w-4 h-4 mr-3"></i> RE-RUN DIAGNOSTIC';
        })
        .catch(e => {
            resBox.innerHTML = 'Gateway Connection Error';
            btn.disabled = false;
            btn.innerHTML = 'RETRY';
        });
    }
</script>
@endpush
@endsection
