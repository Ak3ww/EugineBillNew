@extends('layouts.enterprise.admin')

@section('page-title-prefix', 'Network')
@section('page-title-suffix', 'Edge Aggregator Matrix')
@section('title', 'Router Management')

@section('topbar-actions')
    <div class="flex items-center gap-3">
        <!-- EMERGENCY BUTTON (Global) -->
        <button type="button" 
                onclick="confirmEmergencyStop()"
                class="h-9 px-6 bg-danger-rose/10 border border-danger-rose/20 text-danger-rose hover:bg-danger-rose hover:text-white transition-all font-black uppercase tracking-widest text-[9px] rounded-xl flex items-center gap-2 group shadow-sm shadow-danger-rose/5">
            <i data-lucide="zap-off" class="w-3.5 h-3.5 group-hover:animate-pulse"></i> EMERGENCY_KILL_ALL_VPN
        </button>

        <x-enterprise.button :route="route('admin.settings.mikrotik.routers.create')" variant="primary" size="sm" class="h-9 px-6 shadow-glow-indigo font-black uppercase tracking-widest text-[9px]">
            <i data-lucide="plus-circle" class="w-3.5 h-3.5 mr-2"></i> PROVISION_ROUTER
        </x-enterprise.button>
    </div>
@endsection

@section('content')
<div class="space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-1000 pb-24">

    <!-- TERMINATION CLEANUP MODAL -->
    @if(session('cleanup_script'))
        <div id="cleanup-modal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-md animate-in fade-in duration-300">
            <div class="w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden animate-in zoom-in-95 duration-300">
                <div class="px-8 py-10">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-14 h-14 bg-danger-rose/10 rounded-2xl flex items-center justify-center text-danger-rose shimmer border border-danger-rose/20">
                            <i data-lucide="shield-alert" class="w-8 h-8"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">NODE_TERMINATED_SUCCESSFULLY</h3>
                            <p class="text-[11px] font-outfit font-bold text-slate-400 uppercase tracking-tighter mt-2 opacity-80">Router <strong>{{ session('router_name') }}</strong> telah dihapus dari sistem & ditendang dari VPN.</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="p-6 bg-warning-amber/5 border border-warning-amber/20 rounded-2xl">
                            <p class="text-[10px] font-outfit font-black text-warning-amber uppercase tracking-widest mb-4 flex items-center gap-2">
                                <i data-lucide="terminal" class="w-3.5 h-3.5 text-warning-amber"></i> Lakukan Pembersihan Manual di MikroTik:
                            </p>
                            
                            <div class="bg-black/90 p-5 rounded-2xl border border-white/10 font-mono text-[11px] text-emerald-400/90 shadow-2xl relative group">
                                <button onclick="copyCleanupScript()" class="absolute top-3 right-3 text-[9px] font-bold text-white/40 hover:text-white transition-colors uppercase">Copy_to_Clipboard</button>
                                <div id="raw-cleanup-script" class="hidden">@foreach(session('cleanup_script') as $cmd){{ $cmd . "\n" }}@endforeach</div>
                                <div class="space-y-1">
                                    @foreach(session('cleanup_script') as $cmd)
                                        <div class="flex gap-3">
                                            <span class="text-white/20 select-none">$</span>
                                            <code class="whitespace-nowrap">{{ $cmd }}</code>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end gap-3">
                            <button onclick="document.getElementById('cleanup-modal').remove()" class="px-8 py-3 bg-slate-900 text-white rounded-xl font-outfit font-black uppercase text-[10px] tracking-widest hover:bg-slate-800 transition-all shadow-glow-indigo">SAYA MENGERTI & LANJUT</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function copyCleanupScript() {
                const text = document.getElementById('raw-cleanup-script').innerText;
                navigator.clipboard.writeText(text).then(() => {
                    alert('✅ Script Copy To Clipboard! Silakan paste di Terminal Winbox.');
                });
            }
        </script>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-enterprise.premium-card class="group hover:border-brand-indigo/20 transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-brand-indigo/5 rounded-xl flex items-center justify-center text-brand-indigo border border-brand-indigo/10">
                    <i data-lucide="server" class="w-6 h-6" style="stroke-width: 1.5"></i>
                </div>
                <span class="text-[8px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Inventory</span>
            </div>
            <div class="space-y-1">
                <p class="text-3xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums">{{ $routers->count() }}</p>
                <span class="text-[9px] font-outfit font-bold text-saas-text-muted uppercase tracking-widest">Aggregate Nodes</span>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="group hover:border-success-emerald/20 transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-success-emerald/5 rounded-xl flex items-center justify-center text-success-emerald border border-success-emerald/10">
                    <i data-lucide="shield-check" class="w-6 h-6" style="stroke-width: 1.5"></i>
                </div>
                <span class="text-[8px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Health Status</span>
            </div>
            <div class="space-y-1">
                <p class="text-3xl font-geist font-black text-success-emerald italic tracking-tighter tabular-nums">{{ $routers->where('vpn_status', 'linked')->count() }}</p>
                <span class="text-[9px] font-outfit font-bold text-saas-text-muted uppercase tracking-widest">Active Tunnels</span>
            </div>
        </x-enterprise.premium-card>
        
        <div class="lg:col-span-2 hidden lg:block"></div>
    </div>

    <!-- Fleet Registry Table -->
    <x-enterprise.data-table>
        <thead class="bg-slate-50/80 border-b border-slate-200/60 sticky top-0 z-10 backdrop-blur-md">
            <tr>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Aggregate Node</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Network Link Mask</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-center">Protocol Security</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Capacity</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">Operations</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($routers as $router)
            <tr class="group hover:bg-slate-50/50 transition-all duration-300" id="router-row-{{ $router->id }}">
                <!-- Aggregate Node -->
                <td class="px-8 py-6">
                    <div class="flex items-center gap-4">
                        <div class="w-11 h-11 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 group-hover:text-brand-indigo group-hover:border-brand-indigo/30 transition-all shadow-sm relative">
                            <i data-lucide="cpu" class="w-5 h-5 shadow-glow-indigo" style="stroke-width: 1.5"></i>
                            @if($router->vpn_status === 'linked')
                                <span class="absolute -top-1 -right-1 w-3 h-3 bg-success-emerald rounded-full border-2 border-white animate-pulse"></span>
                            @endif
                        </div>
                        <div class="space-y-1">
                            <span class="text-[14px] font-outfit font-extrabold text-saas-text-heading group-hover:text-brand-indigo transition-colors uppercase italic tracking-tight leading-none">{{ $router->name }}</span>
                            <div class="flex items-center gap-2">
                            <div class="flex items-center gap-2">
                                <span class="px-1.5 py-0.5 rounded-md bg-slate-100 border border-slate-200 text-[8px] font-black text-slate-400 uppercase tracking-widest italic">OS_{{ $router->os_version ?: 'V6_LEGACY' }}</span>
                                @if($router->vpn_status === 'linked' && $router->vpn_ip)
                                    <span class="text-[9px] font-geist font-black text-success-emerald uppercase tracking-tighter bg-success-emerald/5 px-1.5 py-0.5 rounded-md border border-success-emerald/10 flex items-center gap-1.5">
                                        <i data-lucide="shield-check" class="w-3 h-3"></i> SECURE_LINK: {{ $router->vpn_ip }}
                                    </span>
                                @else
                                    <span class="text-[9px] font-geist font-bold text-slate-400/80">{{ $router->host }}</span>
                                @endif
                            </div>
                            </div>
                        </div>
                    </div>
                </td>

                <!-- Link Matrix -->
                <td class="px-8 py-6">
                    @if($router->vpn_status === 'unprovisioned')
                        <button onclick="startProvisioning({{ $router->id }})" class="group/shield flex items-center gap-3 px-4 py-2.5 bg-brand-indigo/5 border border-brand-indigo/10 hover:border-brand-indigo/40 rounded-xl transition-all shadow-sm">
                            <i data-lucide="link" class="w-4 h-4 text-brand-indigo group-hover/shield:rotate-12 transition-transform"></i>
                            <div class="text-left">
                                <p class="text-[9px] font-outfit font-black text-brand-indigo uppercase tracking-widest leading-none">INITIALIZE_LINK</p>
                                <p class="text-[8px] font-outfit font-medium text-slate-400 uppercase tracking-tighter italic">One-Click Setup</p>
                            </div>
                        </button>
                    @elseif($router->vpn_status === 'provisioning')
                        <div class="flex items-center gap-3 px-4 py-2.5 bg-warning-amber/5 border border-warning-amber/20 rounded-xl">
                            <div class="w-4 h-4 rounded-full border-2 border-warning-amber border-t-transparent animate-spin"></div>
                            <div class="text-left">
                                <p class="text-[9px] font-outfit font-black text-warning-amber uppercase tracking-widest leading-none">PROVISIONING...</p>
                                <p class="text-[8px] font-outfit font-medium text-slate-400 uppercase tracking-tighter italic italic animate-pulse">Handshaking via API</p>
                            </div>
                        </div>
                    @else
                        <div class="flex flex-col gap-1.5 p-4 bg-success-emerald/5 border border-success-emerald/10 rounded-xl">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-success-emerald animate-pulse"></span>
                                <span class="text-[9px] font-black text-success-emerald uppercase tracking-widest leading-none">{{ __('messages.vpn_tunnel_active') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i data-lucide="shield" class="w-3 h-3 text-success-emerald opacity-60"></i>
                                <span class="text-[10px] font-geist font-black text-slate-900 font-mono tracking-tighter">{{ $router->vpn_ip }}</span>
                            </div>
                        </div>
                    @endif
                </td>

                <!-- Protocol Security -->
                <td class="px-8 py-6 text-center">
                    @if($router->vpn_status === 'linked')
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-white border border-slate-100 rounded-xl shadow-sm">
                            @if($router->vpn_protocol === 'wireguard')
                                <span class="w-2 h-2 rounded-full bg-brand-indigo shadow-glow-indigo"></span>
                                <span class="text-[9px] font-outfit font-black text-slate-900 uppercase tracking-widest italic">MODERN_WG_V7</span>
                            @else
                                <span class="w-2 h-2 rounded-full bg-warning-amber shadow-glow-amber"></span>
                                <span class="text-[9px] font-outfit font-black text-slate-900 uppercase tracking-widest italic">TUNNEL_L2TP_V6</span>
                            @endif
                        </div>
                    @else
                        <span class="text-[9px] font-outfit font-extrabold text-slate-300 uppercase italic tracking-widest">Protocol Pending</span>
                    @endif
                </td>

                <!-- Capacity -->
                <td class="px-8 py-6">
                    <div class="flex items-baseline gap-1">
                        <span class="text-xl font-geist font-black text-saas-text-heading tracking-tighter tabular-nums leading-none">{{ $router->customers()->count() }}</span>
                        <span class="text-[10px] font-outfit font-bold text-slate-400 uppercase italic tracking-widest opacity-60">Tenants</span>
                    </div>
                </td>

                <!-- Operations -->
                <td class="px-8 py-6">
                    <div class="flex items-center justify-end gap-2.5">
                        <a href="{{ route('admin.settings.mikrotik.routers.edit', $router) }}" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Edit Node">
                            <i data-lucide="settings" class="w-4 h-4" style="stroke-width: 1.5"></i>
                        </a>
                        <form action="{{ route('admin.settings.mikrotik.routers.destroy', $router) }}" method="POST" class="inline" id="delete-router-{{ $router->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" @click="$dispatch('open-confirm', { 
                                    title: 'Terminate Node?', 
                                    message: 'Are you sure you want to terminate {{ $router->name }}? This will sever all VPN links.',
                                    variant: 'danger',
                                    confirmText: 'TERMINATE_NOW',
                                    onConfirm: () => document.getElementById('delete-router-{{ $router->id }}').submit() 
                                })" 
                                class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-danger-rose hover:border-danger-rose/30 rounded-xl flex items-center justify-center transition-all shadow-sm" {{ $router->customers()->count() > 0 ? 'disabled style="opacity:0.2; cursor:not-allowed"' : '' }}>
                                <i data-lucide="trash-2" class="w-4 h-4" style="stroke-width: 1.5"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-8 py-32 text-center">
                    <div class="w-20 h-20 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 border border-slate-100 grayscale opacity-40">
                        <i data-lucide="shield-off" class="w-10 h-10 text-slate-400"></i>
                    </div>
                    <h5 class="text-lg font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic leading-none">Intelligence Matrix Empty</h5>
                    <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.2em] mt-3 italic opacity-60 leading-none">No edge aggregator nodes found in the registry.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </x-enterprise.data-table>
</div>

@push('scripts')
<script>
function startProvisioning(routerId) {
    if(!confirm('⚡ Mulai One-Click Provisioning? Sistem akan otomatis menghubungkan Mikrotik ke VPS melalui jalur aman.')) return;
    
    // UI Progress State
    const row = document.getElementById(`router-row-${routerId}`);
    // Refresh page for now to show loading state from backend, or use AJAX for better UX
    fetch(`/admin/routers/${routerId}/provision`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if(data.success) {
            window.location.reload();
        } else {
            alert('🚨 Provisioning Gagal: ' + data.message);
        }
    })
    .catch(err => alert('🚨 Error Koneksi: ' + err.message));
}

function checkHeartbeat(btn, id) {
    const original = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<div class="w-3 h-3 border-2 border-brand-indigo/30 border-t-brand-indigo rounded-full animate-spin"></div>';

    fetch(`/admin/routers/${id}/ping`)
        .then(r => r.json())
        .then(data => {
            if (data.status === 'online') {
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: `✅ SIGNAL_ONLINE: ${data.latency}`, type: 'success' }
                }));
                if(data.vpn_status === 'linked') {
                    // Refresh if was pending to show full green
                    setTimeout(() => window.location.reload(), 1000);
                }
            } else {
                 window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: `🚨 SIGNAL_OFFLINE: ${data.latency}`, type: 'danger' }
                }));
            }
        })
        .catch(err => {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: { message: '🚨 NETWORK_ERROR: Gagal menghubungi server.', type: 'danger' }
            }));
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = original;
            lucide.createIcons();
        });
}

function confirmEmergencyStop() {
    if(!confirm('‼️ PERINGATAN DARURAT: Anda akan mematikan SELURUH jalur VPN dari VPS ke semua Mikrotik secara instan. Lanjutkan?')) return;
    
    fetch('{{ route('admin.routers.emergency_stop') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        alert('✅ Protokol Darurat Selesai: ' + data.message);
        window.location.reload();
    })
    .catch(err => alert('🚨 Gagal menjalankan protokol darurat: ' + err.message));
}
</script>
@endpush
@endsection
