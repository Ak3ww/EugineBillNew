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
    <!-- Global Tunnel Registry (RESTORED LIGHT) -->
    @php $mikrotikSetting = \App\Models\IntegrationSetting::mikrotik(); @endphp
    <div class="bg-white border border-slate-200 p-10 rounded-[3rem] shadow-xl relative overflow-hidden group">
        <div class="absolute inset-0 bg-brand-indigo/[0.01] opacity-0 group-hover:opacity-100 transition-opacity"></div>
        <div class="relative">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-10">
                <div class="flex items-center gap-8">
                    <div class="w-20 h-20 bg-brand-indigo/5 rounded-[2rem] flex items-center justify-center text-brand-indigo border border-brand-indigo/10 shadow-inner">
                        <i data-lucide="shield-check" class="w-10 h-10"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 italic tracking-tight uppercase leading-none font-outfit">GLOBAL_TUNNEL_REGISTRY</h2>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-3 italic">Infrastructure Gateway Parameters</p>
                    </div>
                </div>

                <form action="{{ route('admin.settings.mikrotik.update_global') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full lg:w-auto items-end">
                    @csrf
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest italic ml-1">VPS_PUBLIC_IP</label>
                        <input type="text" name="vps_public_ip" value="{{ $mikrotikSetting?->config['vps_public_ip'] ?? env('VPN_PUBLIC_IP') }}" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 text-xs font-mono font-bold text-brand-indigo focus:ring-4 focus:ring-brand-indigo/5 focus:border-brand-indigo transition-all outline-none">
                    </div>
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest italic ml-1">WG_PUBLIC_KEY</label>
                        <input type="text" name="vps_wg_public_key" value="{{ $mikrotikSetting?->config['vps_wg_public_key'] ?? env('VPN_WG_PUBLIC_KEY') }}" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 text-xs font-mono font-bold text-slate-500 focus:ring-4 focus:ring-brand-indigo/5 focus:border-brand-indigo transition-all outline-none" placeholder="Optional for L2TP">
                    </div>
                    <button type="submit" class="bg-brand-indigo hover:bg-brand-indigo-dark text-white px-8 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all shadow-xl shadow-brand-indigo/20 hover:scale-[1.02] active:scale-95">
                        UPDATE_REGISTRY
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Fleet Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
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
                                <div id="signal-{{ $r->id }}" class="w-2.5 h-2.5 rounded-full bg-slate-200 shadow-sm" title="{{ __('messages.checking_signal') }}"></div>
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
                            <x-enterprise.button type="submit" variant="ghost" size="sm" class="w-9 h-9 !p-0 rounded-xl hover:bg-rose-50 hover:text-rose-600 transition-all text-slate-300" :disabled="$r->customers_count > 0">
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
                             <span class="text-[12px] font-black text-brand-indigo">{{ $r->customers_count }}</span>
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
                            <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest block">{{ $r->vpn_status === 'pending' ? __('messages.awaiting_connection') : __('messages.vpn_tunnel_active') }}</span>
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
                        <span class="text-[10px] font-black uppercase tracking-widest">{{ __('messages.provision_vpn') }} ⚡</span>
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
                <h4 class="text-lg font-headings font-black text-saas-text-heading tracking-tight uppercase italic leading-none">{{ __('messages.deploying_tunnel') }}</h4>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-3">{{ __('messages.establishing_connection') }}</p>
            </div>
        </div>
    </x-enterprise.tactical-modal>

    {{-- Modal VPN Script --}}
    <x-enterprise.tactical-modal id="modal-vpn-script" title="VPN Bootstrap Script" subtitle="Manual NAT Traversal" icon="code" maxWidth="lg">
        <div class="p-8 space-y-6">
            <div id="vpn_script_container" class="space-y-4 max-h-[40vh] overflow-y-auto pr-2 custom-scrollbar border-b border-slate-50 pb-4">
                <!-- Dynamic Script Cards will be injected here -->
            </div>

            <div class="bg-warning-amber/5 border border-warning-amber/10 p-5 rounded-2xl flex items-start gap-4 shadow-sm">
                <i data-lucide="info" class="w-5 h-5 text-warning-amber shrink-0"></i>
                <p class="text-[11px] font-medium text-warning-amber/80 leading-relaxed italic font-outfit">
                    Note: Once all commands are executed, the dashboard will automatically detect the link and turn <span class="text-success-emerald font-black underline decoration-success-emerald/30">Active</span>.
                </p>
            </div>
            
            <x-enterprise.button onclick="window.dispatchEvent(new CustomEvent('close-modal-modal-vpn-script'))" variant="secondary" class="w-full bg-slate-100 border-slate-200 text-slate-600 hover:bg-slate-200 rounded-2xl py-4 font-black uppercase text-[10px] tracking-widest">
                {{ __('messages.close') }}
            </x-enterprise.button>
        </div>
    </x-enterprise.tactical-modal>
@endpush

@push('scripts')
<script>
    // CONFIRM DELETE
    function confirmDelete(id, name) {
        Swal.fire({
            title: 'LUPAKAN MIKROTIK?',
            html: `<div class="text-[10px] font-black uppercase text-slate-400 mb-2 italic tracking-widest">NAS_NODE: ${name}</div>
                   <div class="text-[11px] text-slate-500 italic leading-relaxed font-outfit">
                       Router akan ditendang dari VPN Hub. Pastikan Anda menjalankan <a href="{{ route('admin.settings.mikrotik.clearcommand') }}" class="text-brand-indigo font-black underline decoration-brand-indigo/30">CLEANUP_COMMANDS</a> di Winbox untuk membersihkan sisa konfigurasi secara manual.
                   </div>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#f43f5e',
            confirmButtonText: 'YA, TENDANG & HAPUS',
            cancelButtonText: 'BATALKAN',
            background: '#ffffff',
            customClass: {
                title: 'font-outfit font-black text-slate-900 italic tracking-tight uppercase',
                popup: 'rounded-[3rem] border border-slate-200 shadow-2xl p-10',
                confirmButton: 'rounded-2xl px-10 py-4 text-[10px] font-black uppercase tracking-widest shadow-xl shadow-brand-indigo/20',
                cancelButton: 'rounded-2xl px-10 py-4 text-[10px] font-black uppercase tracking-widest'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }

    // PROVISION VPN
    function provisionRouter(routerId, version = null, hasPublic = null) {
        // Skip confirmation ONLY for v6 NAT (Manual)
        const isManual = (version === 'v6' && hasPublic === 0);
        
        if (!isManual) {
            if (!confirm('{{ __('messages.confirm_provision') }}')) return;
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
                if (data.is_manual) {
                    // Redirect to the dedicated Provisioning Hub
                    window.location.href = `/admin/settings/mikrotik/routers/${routerId}/provisioning-hub`;
                } else {
                    // Auto Case: Show Provisioning Hub and then success
                    window.dispatchEvent(new CustomEvent('open-modal-modal-provision'));
                    setTimeout(() => {
                        window.dispatchEvent(new CustomEvent('close-modal-modal-provision'));
                        window.dispatchEvent(new CustomEvent('toast', {
                            detail: { message: data.message || '{{ __('messages.provision_success') }}', type: 'success' }
                        }));
                        setTimeout(() => location.reload(), 2000);
                    }, 1500);
                }
            } else {
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: '{{ __('messages.provision_failed') }} ' + data.message, type: 'danger' }
                }));
            }
        })
        .catch(err => {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: { message: '{{ __('messages.critical_handshake_error') }}', type: 'danger' }
            }));
        });
    }

    function copySingleCommand(btn) {
        // Find the command text in the same card
        const card = btn.closest('.group');
        const cmd = card.querySelector('.cmd-text').innerText;
        
        const icon = btn.querySelector('i');
        const span = btn.querySelector('span');
        
        navigator.clipboard.writeText(cmd).then(() => {
            const originalIcon = icon.getAttribute('data-lucide');
            const originalText = span.innerText;
            
            span.innerText = '{{ __('messages.copied') }}';
            span.classList.add('text-success-emerald');
            icon.setAttribute('data-lucide', 'check');
            lucide.createIcons();
            
            setTimeout(() => {
                span.innerText = originalText;
                span.classList.remove('text-success-emerald');
                icon.setAttribute('data-lucide', originalIcon);
                lucide.createIcons();
            }, 2000);
        });
    }

    function copyVpnScript() {
        // Legacy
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
                        el.title = '{{ __('messages.signal_stable') }} (' + data.latency + 'ms)';
                    } else {
                        el.classList.remove('bg-success-emerald', 'animate-pulse');
                        el.classList.add('bg-rose-500');
                        el.title = '{{ __('messages.signal_lost') }}';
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
