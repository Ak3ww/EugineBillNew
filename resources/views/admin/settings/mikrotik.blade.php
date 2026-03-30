@extends('layouts.enterprise.admin')

@section('title', __('messages.router_manager'))
@section('page-title-prefix', __('messages.nav_infrastructure'))
@section('page-title-suffix', __('messages.router_manager'))

@section('topbar-stats')
    <x-enterprise.back-button route="admin.settings.integrations" />
@endsection

@section('topbar-actions')
    <x-enterprise.button :route="route('admin.settings.mikrotik.routers.create')" variant="primary" size="sm" class="shadow-glow-indigo px-6">
        <i data-lucide="plus" class="w-4 h-4 mr-2"></i> {{ __('messages.add_router') }}
    </x-enterprise.button>
@endsection

@section('content')
<div class="p-8 space-y-12 animate-in fade-in duration-1000">
    <!-- Main Fleet Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($routers as $r)
        <x-enterprise.premium-card class="group flex flex-col h-full bg-white border-slate-200/60 transition-all duration-500 hover:shadow-layered-indigo hover:-translate-y-1">
            <!-- Header Glow -->
            <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-brand-indigo/40 via-purple-400/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>

            <div class="p-8 flex-1 flex flex-col space-y-8 relative">
                <!-- Card Header -->
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-5">
                        <div class="relative">
                            <div class="w-14 h-14 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center text-brand-indigo group-hover:bg-brand-indigo group-hover:text-white transition-all duration-500 shadow-sm">
                                <i data-lucide="server" class="w-6 h-6 stroke-[1.5]"></i>
                            </div>
                            @if($r->is_active)
                                <span class="absolute -top-1.5 -right-1.5 w-4 h-4 bg-success-emerald border-4 border-white rounded-full shadow-sm animate-pulse"></span>
                            @endif
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-headings font-black text-saas-text-heading tracking-tight uppercase italic leading-none group-hover:text-brand-indigo transition-colors">{{ $r->name }}</h3>
                                <div id="signal-{{ $r->id }}" class="w-2.5 h-2.5 rounded-full bg-slate-200 shadow-sm" title="Checking Signal..."></div>
                            </div>
                            <p class="text-[10px] font-mono font-bold text-slate-400 uppercase tracking-widest mt-2 flex items-center gap-1.5">
                                <i data-lucide="globe" class="w-3 h-3 text-slate-300"></i>
                                {{ $r->host }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-x-4 group-hover:translate-x-0">
                        <x-enterprise.button :route="route('admin.settings.mikrotik.routers.edit', $r)" variant="ghost" size="sm" class="w-9 h-9 !p-0 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition-all">
                            <i data-lucide="settings-2" class="w-4 h-4"></i>
                        </x-enterprise.button>
                        
                        <form action="{{ route('admin.settings.mikrotik.destroy', $r) }}" method="POST" onsubmit="return confirm('{{ __('messages.confirm_delete_router', ['name' => $r->name]) }}')">
                            @csrf @method('DELETE')
                            <x-enterprise.button type="submit" variant="ghost" size="sm" class="w-9 h-9 !p-0 rounded-xl hover:bg-rose-50 hover:text-rose-600 transition-all text-slate-300" :disabled="$r->customers()->count() > 0">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </x-enterprise.button>
                        </form>
                    </div>
                </div>

                <!-- Metrics -->
                <div class="grid grid-cols-2 gap-px bg-slate-100 border border-slate-100 rounded-2xl overflow-hidden shadow-inner-sm">
                    <div class="bg-white p-4 space-y-1">
                        <span class="text-[8px] font-headings font-black text-slate-400 uppercase tracking-[0.2em] block">{{ __('messages.nas_identity') }}</span>
                        <div class="flex items-center gap-2">
                             <span class="text-[11px] font-mono font-bold text-saas-text-heading tracking-tight uppercase">{{ $r->username }}</span>
                        </div>
                    </div>
                    <div class="bg-white p-4 space-y-1 border-l border-slate-100">
                        <span class="text-[8px] font-headings font-black text-slate-400 uppercase tracking-[0.2em] block">{{ __('messages.active_subscribers') }}</span>
                        <div class="flex items-center gap-2">
                             <span class="text-[12px] font-black text-brand-indigo">{{ $r->customers()->count() }}</span>
                        </div>
                    </div>
                </div>

                @if($r->vpn_ip)
                <div class="{{ $r->vpn_status === 'pending' ? 'bg-amber-500/5 border-amber-500/20' : 'bg-brand-indigo/[0.03] border-brand-indigo/20' }} border border-dashed rounded-2xl p-4 flex items-center justify-between transition-colors duration-500">
                    <div class="flex items-center gap-3">
                         <div class="w-8 h-8 rounded-xl {{ $r->vpn_status === 'pending' ? 'bg-amber-500' : 'bg-brand-indigo' }} text-white flex items-center justify-center shadow-md">
                            <i data-lucide="{{ $r->vpn_status === 'pending' ? 'clock' : 'shield' }}" class="w-4 h-4"></i>
                         </div>
                         <div>
                            <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest block">{{ $r->vpn_status === 'pending' ? 'Awaiting Connection' : 'VPN Tunnel Active' }}</span>
                            <span class="text-[11px] font-mono font-bold {{ $r->vpn_status === 'pending' ? 'text-amber-600' : 'text-brand-indigo' }}">{{ $r->vpn_ip }}</span>
                         </div>
                    </div>
                    <span class="w-2 h-2 rounded-full {{ $r->vpn_status === 'pending' ? 'bg-amber-400' : 'bg-success-emerald' }} animate-pulse"></span>
                </div>
                @endif

                <!-- Actions -->
                <div class="pt-2 flex flex-col gap-2.5">
                    <x-enterprise.button onclick="provisionRouter('{{ $r->id }}', '{{ $r->ros_version }}', {{ $r->has_public_ip ? 1 : 0 }})" variant="secondary" size="sm" class="w-full justify-center gap-3 px-5 font-headings py-3 bg-brand-indigo/5 hover:bg-brand-indigo/10 border-brand-indigo/20 group/btn shadow-sm transition-all duration-300 text-brand-indigo">
                        <i data-lucide="zap" class="w-4 h-4 text-brand-indigo animate-pulse"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest">Provision VPN ⚡</span>
                    </x-enterprise.button>

                    <x-enterprise.button :route="route('admin.mikrotik.sync.index', ['router_id' => $r->id])" variant="secondary" size="sm" 
                        class="w-full justify-center gap-3 px-5 font-headings py-3 {{ $r->vpn_status === 'linked' ? 'bg-slate-100 hover:bg-slate-200 text-slate-700' : 'bg-slate-50 opacity-40 cursor-not-allowed text-slate-400' }} group/btn shadow-sm transition-all duration-300"
                        :disabled="$r->vpn_status !== 'linked'">
                        <i data-lucide="repeat" class="w-4 h-4 {{ $r->vpn_status === 'linked' ? 'text-slate-500 group-hover/btn:text-brand-indigo' : 'text-slate-300' }} transition-colors"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest {{ $r->vpn_status === 'linked' ? 'group-hover/btn:text-brand-indigo' : '' }}">{{ __('messages.sync_secrets') }}</span>
                    </x-enterprise.button>
                </div>
            </div>
        </x-enterprise.premium-card>
        @empty
        <div class="col-span-full text-center py-20">
             <x-enterprise.empty-state 
                :title="__('messages.no_data')" 
                :subtitle="__('messages.no_routers')" 
                icon="server-off"
                :action="['label' => __('messages.add_router'), 'route' => route('admin.settings.mikrotik.routers.create'), 'icon' => 'plus']"
             />
        </div>
        @endforelse
    </div>

    <!-- Implementation Guide -->
    <div class="mt-16">
        <x-enterprise.premium-card class="bg-slate-50 border-slate-200 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 right-0 p-8 opacity-5">
                <i data-lucide="book-open" class="w-32 h-32"></i>
            </div>
            
            <div class="p-10 space-y-10">
                <div>
                    <h2 class="text-2xl font-headings font-black text-saas-text-heading tracking-tight uppercase italic leading-none">{{ __('messages.implementation_guide') }}</h2>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-3">{{ __('messages.edge_protocol') }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach(['1', '2', '3', '4'] as $step)
                    <div class="relative group">
                        <div class="text-4xl font-headings font-black text-slate-200/50 group-hover:text-brand-indigo/20 transition-colors duration-500 mb-4 select-none italic tracking-tighter">0{{ $step }}</div>
                        <p class="text-[12px] font-medium text-slate-600 leading-relaxed font-outfit">
                            {{ __('messages.guide_step_'.$step) }}
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>
        </x-enterprise.premium-card>
    </div>
</div>

@push('modals')
    {{-- Modal Provision Process --}}
    <x-enterprise.tactical-modal id="modal-provision" title="Provisioning Hub" subtitle="Security Tunnel Deployment" icon="zap" maxWidth="md">
        <div id="provision_content" class="p-8 text-center flex flex-col items-center gap-6">
            <div class="relative w-20 h-20">
                <div class="absolute inset-0 bg-brand-indigo/20 rounded-full animate-ping"></div>
                <div class="relative w-20 h-20 bg-brand-indigo text-white rounded-full flex items-center justify-center shadow-lg shadow-brand-indigo/30 z-10 transition-transform hover:scale-110 duration-500">
                    <i data-lucide="zap" class="w-10 h-10"></i>
                </div>
            </div>
            <div>
                <h4 class="text-lg font-headings font-black text-saas-text-heading tracking-tight uppercase italic leading-none">Deploying Tunnel...</h4>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-3">Establishing encrypted connection to Edge Infrastructure</p>
            </div>
        </div>
    </x-enterprise.tactical-modal>

    {{-- Modal VPN Script --}}
    <x-enterprise.tactical-modal id="modal-vpn-script" title="VPN Bootstrap Script" subtitle="Manual NAT Traversal" icon="code" maxWidth="lg">
        <div class="p-8 space-y-8">
            <!-- Instruction Steps -->
            <div class="space-y-4">
                <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 italic">Quick Deployment Guide</h4>
                <div class="grid grid-cols-1 gap-3">
                    <div class="flex items-center gap-4 bg-slate-50 border border-slate-100 p-4 rounded-2xl group hover:border-brand-indigo/30 transition-all duration-300">
                        <div class="w-8 h-8 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-xs font-black text-slate-400 group-hover:text-brand-indigo group-hover:border-brand-indigo/20 transition-colors">01</div>
                        <p class="text-[11px] font-medium text-slate-600 font-outfit">Open <span class="font-bold text-slate-900 underline decoration-brand-indigo/30">Winbox</span> and access your Mikrotik terminal.</p>
                    </div>
                    <div class="flex items-center gap-4 bg-slate-50 border border-slate-100 p-4 rounded-2xl group hover:border-brand-indigo/30 transition-all duration-300">
                        <div class="w-8 h-8 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-xs font-black text-slate-400 group-hover:text-brand-indigo group-hover:border-brand-indigo/20 transition-colors">02</div>
                        <p class="text-[11px] font-medium text-slate-600 font-outfit">Click the <span class="font-bold text-brand-indigo italic">COPY</span> button below to grab the unique bootstrap script.</p>
                    </div>
                    <div class="flex items-center gap-4 bg-slate-50 border border-slate-100 p-4 rounded-2xl group hover:border-brand-indigo/30 transition-all duration-300">
                        <div class="w-8 h-8 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-xs font-black text-slate-400 group-hover:text-brand-indigo group-hover:border-brand-indigo/20 transition-colors">03</div>
                        <p class="text-[11px] font-medium text-slate-600 font-outfit"><span class="font-bold text-success-emerald">PASTE</span> (Right Click) in the terminal and hit Enter to establish the link.</p>
                    </div>
                </div>
            </div>

            <!-- Script Area -->
            <div class="space-y-3">
                <div class="flex items-center justify-between px-1">
                    <span class="text-[10px] font-black uppercase tracking-[0.2em] text-brand-indigo italic">Unique Bootstrap Script</span>
                    <button id="copy_btn" onclick="copyVpnScript()" class="flex items-center gap-2 text-[9px] font-black uppercase tracking-widest text-brand-indigo hover:text-brand-indigo-dark transition-all group/copy">
                        <i id="copy_icon" data-lucide="copy" class="w-3.5 h-3.5 group-hover/copy:scale-110 transition-transform"></i>
                        <span id="copy_text">COPY SCRIPT</span>
                    </button>
                </div>
                <div class="relative group">
                    <pre id="vpn_script_content" class="bg-gray-900 text-white p-8 rounded-3xl text-[11px] font-mono leading-relaxed break-all whitespace-pre-wrap selection:bg-brand-indigo selection:text-white border border-white/5 shadow-2xl"></pre>
                </div>
            </div>

            <div class="bg-warning-amber/5 border border-warning-amber/10 p-5 rounded-2xl flex items-start gap-4">
                <i data-lucide="info" class="w-5 h-5 text-warning-amber shrink-0"></i>
                <p class="text-[11px] font-medium text-warning-amber/80 leading-relaxed italic font-outfit">
                    Note: Once the script is executed, the dashboard will automatically detect the connection and turn <span class="text-success-emerald font-black underline decoration-success-emerald/30">Active</span>.
                </p>
            </div>
            
            <x-enterprise.button onclick="window.dispatchEvent(new CustomEvent('close-modal-modal-vpn-script'))" variant="ghost" class="w-full">
                {{ __('messages.close') }}
            </x-enterprise.button>
        </div>
    </x-enterprise.tactical-modal>
@endpush

@push('scripts')
<script>
    // PROVISION VPN
    function provisionRouter(routerId, version = null, hasPublic = null) {
        // Skip confirmation ONLY for v6 NAT (Manual)
        const isManual = (version === 'v6' && hasPublic === 0);
        
        if (!isManual) {
            if (!confirm('Deploy VPN Tunnel to this infrastructure?')) return;
        }

        // Perform fetch first
        fetch(`/admin/settings/mikrotik/routers/${routerId}/provision`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.is_manual && data.script) {
                    // Manual Case: Just show script modal
                    document.getElementById('vpn_script_content').innerText = data.script;
                    window.dispatchEvent(new CustomEvent('open-modal-modal-vpn-script'));
                } else {
                    // Auto Case: Show Provisioning Hub and then success
                    window.dispatchEvent(new CustomEvent('open-modal-modal-provision'));
                    setTimeout(() => {
                        window.dispatchEvent(new CustomEvent('close-modal-modal-provision'));
                        window.dispatchEvent(new CustomEvent('toast', {
                            detail: { message: data.message || 'Provisioned successfully!', type: 'success' }
                        }));
                        setTimeout(() => location.reload(), 2000);
                    }, 1500);
                }
            } else {
                alert('Provisioning Failed: ' + data.message);
            }
        })
        .catch(err => {
            alert('A system error occurred during provisioning.');
        });
    }

    function copyVpnScript() {
        const text = document.getElementById('vpn_script_content').innerText;
        const btn = document.getElementById('copy_btn');
        const icon = document.getElementById('copy_icon');
        const span = document.getElementById('copy_text');
        
        navigator.clipboard.writeText(text).then(() => {
            const originalIcon = icon.getAttribute('data-lucide');
            const originalText = span.innerText;
            
            // Success State
            span.innerText = 'COPIED!';
            span.classList.add('text-success-emerald');
            icon.setAttribute('data-lucide', 'check');
            lucide.createIcons();
            
            window.dispatchEvent(new CustomEvent('toast', {
                detail: { message: 'Script copied to clipboard!', type: 'success' }
            }));
            
            // Reset State after 2s
            setTimeout(() => {
                span.innerText = originalText;
                span.classList.remove('text-success-emerald');
                icon.setAttribute('data-lucide', originalIcon);
                lucide.createIcons();
            }, 2000);
        });
    }

    window.addEventListener('close-modal-modal-vpn-script', () => {
        location.reload();
    });

    // SIGNAL HEARTBEAT
    function refreshSignals() {
        document.querySelectorAll('[id^="signal-"]').forEach(el => {
            const routerId = el.id.split('-')[1];
            fetch(`/admin/settings/mikrotik/routers/${routerId}/ping`)
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'online') {
                        el.classList.remove('bg-slate-200', 'bg-rose-500');
                        el.classList.add('bg-success-emerald', 'animate-pulse');
                        el.title = 'Signal Stable (' + data.latency + 'ms)';
                    } else {
                        el.classList.remove('bg-success-emerald', 'animate-pulse');
                        el.classList.add('bg-rose-500');
                        el.title = 'Signal Lost';
                    }
                })
                .catch(() => {
                    el.classList.add('bg-rose-500');
                });
        });
    }

    // Auto refresh signals every 30s
    setTimeout(refreshSignals, 2000);
    setInterval(refreshSignals, 30000);
</script>
@endpush
@endsection
