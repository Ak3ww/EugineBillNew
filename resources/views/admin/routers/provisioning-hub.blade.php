@extends('layouts.enterprise.admin')

@section('page-title-prefix', 'Infrastructure')
@section('page-title-suffix', 'Deployment Hub')
@section('title', 'NAS Provisioning Hub')

@section('content')
<div class="min-h-[85vh] flex flex-col items-center justify-center py-8 sm:py-12 px-4 sm:px-6">
    <!-- Header Protocol -->
    <div class="max-w-4xl w-full text-center mb-10 sm:mb-12 space-y-4">
        <div class="inline-flex items-center gap-3 bg-brand-indigo/10 border border-brand-indigo/10 px-4 sm:px-6 py-2 rounded-full mb-2 sm:mb-4">
            <div class="w-2 h-2 rounded-full bg-brand-indigo animate-ping"></div>
            <span class="text-[9px] sm:text-[10px] font-black uppercase tracking-[0.2em] text-brand-indigo italic">{{ __('messages.infra_dep_mode') }}</span>
        </div>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-black text-slate-900 tracking-tight leading-loose font-outfit">
            {{ __('messages.provisioning_hub_title') }} <br class="sm:hidden"> <span class="bg-gradient-to-r from-brand-indigo to-brand-slate bg-clip-text text-transparent italic">{{ $router->name }}</span>
        </h1>
        <p class="text-slate-500 max-w-2xl mx-auto text-xs sm:text-sm md:text-base font-medium leading-relaxed italic px-2">
            {{ __('messages.provisioning_hub_subtitle') }}
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 max-w-6xl w-full">
        <!-- Sidebar: Status & Pulse -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white/70 backdrop-blur-xl border border-slate-200/60 p-8 rounded-[2.5rem] shadow-sm sticky top-24">
                <div class="space-y-8">
                    <!-- Live Sentinel -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">{{ __('messages.sec_sentinel') }}</h3>
                            <span id="connection-status-badge" class="px-3 py-1 bg-warning-amber/10 text-warning-amber text-[9px] font-black uppercase tracking-widest rounded-full italic">{{ __('messages.waiting_link') }}</span>
                        </div>
                        <div id="connection-pulse" class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden relative">
                            <div class="absolute inset-y-0 left-0 bg-brand-indigo animate-[shimmer_2s_infinite] w-1/3 rounded-full"></div>
                        </div>
                        <p id="sentinel-status-text" class="text-[11px] text-slate-400 font-medium italic">{{ __('messages.sentinel_listening') }}</p>
                    </div>

                    <hr class="border-slate-100">

                    <!-- Meta Data -->
                    <div class="space-y-4">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">{{ __('messages.node_identity') }}</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-[11px]">
                                <span class="text-slate-400 font-bold uppercase tracking-tighter italic">{{ __('messages.nas_uid') }}</span>
                                <span class="text-slate-900 font-black font-mono">NAS-{{ str_pad($router->id, 3, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="flex justify-between items-center text-[11px]">
                                <span class="text-slate-400 font-bold uppercase tracking-tighter italic">{{ __('messages.protocol') }}</span>
                                <span class="text-brand-indigo font-black font-mono uppercase">{{ __('messages.' . ($router->vpn_protocol ?? 'sstp') . '_tunnel') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Cancel / Back -->
                    <div id="abort-container" class="pt-4">
                        <a href="{{ route('admin.settings.mikrotik') }}" class="flex items-center justify-center gap-2 w-full py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-danger-rose transition-colors border border-dashed border-slate-200 rounded-2xl">
                            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                            {{ __('messages.abort_deployment') }}
                        </a>
                    </div>
                    
                    <!-- Finish / Success -->
                    <div id="finish-container" class="pt-4 hidden animate-in zoom-in-95 duration-500">
                        <a href="{{ route('admin.settings.mikrotik') }}" class="flex items-center justify-center gap-2 w-full py-5 bg-brand-indigo text-white text-[10px] font-black uppercase tracking-widest rounded-2xl shadow-xl shadow-brand-indigo/30 hover:scale-[1.02] active:scale-95 transition-all">
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            FINISH & BACK TO DASHBOARD
                        </a>
                    </div>
                    
                    <div id="test-connection-container" class="hidden animate-in fade-in slide-in-from-bottom-4 duration-1000">
                        <button onclick="testVpnConnection()" class="flex items-center justify-center gap-3 w-full py-5 bg-success-emerald text-white text-[11px] font-black uppercase tracking-[0.2em] rounded-[1.5rem] shadow-xl shadow-success-emerald/20 hover:scale-[1.02] active:scale-95 transition-all">
                            <i data-lucide="zap" class="w-4 h-4 fill-current"></i>
                            {{ __('messages.test_connection_btn') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Guide -->
        <div class="lg:col-span-8 space-y-8 pb-24">
            <!-- MASTER SCRIPT (UPGRADED) -->
            <div class="bg-white border border-slate-200 p-8 rounded-[2.5rem] shadow-xl relative group overflow-hidden">
                <div class="absolute inset-0 bg-brand-indigo/[0.02] opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="relative space-y-6">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-5">
                            <div class="w-14 h-14 bg-brand-indigo/5 rounded-2xl flex items-center justify-center text-brand-indigo border border-brand-indigo/10">
                                <i data-lucide="zap" class="w-7 h-7"></i>
                            </div>
                            <div>
                                <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 italic mb-1">PROVISIONING_SHORTCUT</h3>
                                <p class="text-lg font-black text-slate-900 uppercase italic leading-none font-outfit">UNIFIED_SETUP_MASTER_SCRIPT</p>
                            </div>
                        </div>
                        <button onclick="copyMasterScript()" class="w-full sm:w-auto bg-brand-indigo hover:bg-brand-indigo-dark text-white px-8 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all shadow-xl shadow-brand-indigo/20 hover:scale-[1.02] active:scale-95">
                            COPY_ALL_COMMANDS
                        </button>
                    </div>
                    
                    <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 font-mono text-[10px] text-slate-600 overflow-hidden line-clamp-3 italic shadow-inner">
                        {{ $masterScript }}
                    </div>
                    <div class="flex items-start gap-3 p-4 bg-brand-indigo/5 rounded-2xl border border-brand-indigo/10">
                        <i data-lucide="info" class="w-4 h-4 text-brand-indigo shrink-0"></i>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-tighter italic leading-relaxed">
                            ⚡ Tip: Gunakan tombol di atas untuk menyalin seluruh settingan dalam sekali klik. Buka Terminal Winbox dan tekan <span class="bg-white px-1.5 py-0.5 rounded border border-slate-200 text-brand-indigo font-black">Ctrl+V</span> (Paste).
                        </p>
                    </div>
                </div>
                <div id="master-script-raw" class="hidden">{{ $masterScript }}</div>
            </div>

            @foreach($script as $index => $item)
            @php $stepNum = str_pad($index + 1, 2, '0', STR_PAD_LEFT); @endphp
            <div class="bg-white border border-slate-200 p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl hover:border-brand-indigo/20 transition-all duration-500 group relative overflow-hidden">
                <div class="absolute inset-0 bg-brand-indigo/[0.01] opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex flex-col md:flex-row gap-8 relative">
                    <div class="shrink-0">
                        <div class="w-16 h-16 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center text-2xl font-black text-slate-400 font-outfit italic group-hover:bg-brand-indigo/10 group-hover:text-brand-indigo group-hover:border-brand-indigo/20 transition-all duration-500">
                            {{ $stepNum }}
                        </div>
                    </div>
                    <div class="flex-1 space-y-6 min-w-0">
                        <div class="flex flex-col sm:flex-row justify-between items-start gap-4">
                            <div class="min-w-0 flex-1">
                                <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic mb-2">{{ __('messages.execution_step') }}</h3>
                                <p class="text-sm sm:text-base font-bold text-slate-800 leading-relaxed font-outfit italic break-words">{{ $item['tip'] }}</p>
                            </div>
                            <button onclick="copyCmd(this)" class="shrink-0 flex items-center gap-2 bg-slate-50 hover:bg-brand-indigo text-slate-400 hover:text-white border border-slate-100 hover:border-brand-indigo px-5 py-3 rounded-xl text-[9px] font-black uppercase tracking-widest transition-all w-full sm:w-auto justify-center shadow-sm">
                                <i data-lucide="copy" class="w-4 h-4"></i>
                                <span>{{ __('messages.copy_cmd') }}</span>
                            </button>
                        </div>

                        <!-- Terminal Block (Light Optimized) -->
                        <div class="relative overflow-hidden rounded-3xl border border-slate-200 bg-slate-50 shadow-inner group/terminal">
                            <div class="flex items-center justify-between px-5 py-3 bg-white border-b border-slate-200">
                                <div class="flex gap-2">
                                    <div class="w-2.5 h-2.5 rounded-full bg-slate-200"></div>
                                    <div class="w-2.5 h-2.5 rounded-full bg-slate-200"></div>
                                    <div class="w-2.5 h-2.5 rounded-full bg-slate-200"></div>
                                </div>
                                <span class="text-[9px] font-black text-slate-300 uppercase tracking-widest italic">routeros — shell</span>
                            </div>
                            
                            <div class="p-6 sm:p-8 overflow-x-auto custom-scrollbar">
                                <pre class="cmd-text text-brand-indigo text-[11px] sm:text-xs font-mono font-bold leading-relaxed whitespace-pre-wrap break-all">{{ $item['cmd'] }}</pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Final Note -->
            <div class="bg-gradient-to-br from-brand-indigo to-indigo-800 text-white p-12 rounded-[3.5rem] shadow-2xl relative overflow-hidden group">
                <div class="absolute -right-24 -bottom-24 w-80 h-80 bg-white/10 rounded-full blur-[100px] group-hover:bg-white/20 transition-colors duration-1000"></div>
                <div class="relative flex flex-col md:flex-row items-center gap-8 text-center md:text-left">
                    <div class="p-5 bg-white/10 rounded-3xl shrink-0 backdrop-blur-md border border-white/10">
                        <i data-lucide="shield-check" class="w-10 h-10 text-white"></i>
                    </div>
                    <div class="space-y-3">
                        <h4 class="text-2xl font-black italic tracking-tight font-outfit">{{ __('messages.deployment_finalization') }}</h4>
                        <p class="text-white/70 text-sm font-medium leading-relaxed italic max-w-xl">
                            {{ __('messages.finalization_desc') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(300%); }
    }
</style>
@endpush

@push('scripts')
<script>
    function copyMasterScript() {
        const text = document.getElementById('master-script-raw').innerText;
        navigator.clipboard.writeText(text).then(() => {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: { message: 'Master Setup Script Copied to Clipboard!', type: 'success' }
            }));
        });
    }

    function copyCmd(btn) {
        const card = btn.closest('.group');
        const text = card.querySelector('.cmd-text').innerText;
        
        navigator.clipboard.writeText(text).then(() => {
            const span = btn.querySelector('span');
            const icon = btn.querySelector('i');
            const originalText = span.innerText;
            
            span.innerText = '{{ __('messages.copied') }}';
            btn.classList.add('bg-success-emerald/10', 'text-success-emerald', 'border-success-emerald/20');
            btn.classList.remove('bg-slate-50', 'text-brand-indigo', 'border-slate-100');
            icon.setAttribute('data-lucide', 'check');
            lucide.createIcons();
            
            setTimeout(() => {
                span.innerText = originalText;
                btn.classList.remove('bg-success-emerald/10', 'text-success-emerald', 'border-success-emerald/20');
                btn.classList.add('bg-slate-50', 'text-brand-indigo', 'border-slate-100');
                icon.setAttribute('data-lucide', 'copy');
                lucide.createIcons();
            }, 2000);
        });
    }

    // Live Connection Watcher (Sentinel Loop)
    let checkInterval = setInterval(() => {
        fetch('{{ route('admin.settings.mikrotik.routers.check_status', $router->id) }}')
            .then(res => res.json())
            .then(data => {
                if (data.status === 'connected') {
                    clearInterval(checkInterval);
                    
                    // Trigger Celebration & Status Update
                    const badge = document.getElementById('connection-status-badge');
                    const pulse = document.getElementById('connection-pulse').children[0];
                    const sentinelText = document.getElementById('sentinel-status-text');
                    
                    badge.innerText = '{{ __('messages.connected_success') }}';
                    badge.classList.remove('bg-warning-amber/10', 'text-warning-amber');
                    badge.classList.add('bg-success-emerald/10', 'text-success-emerald');
                    
                    pulse.classList.remove('bg-brand-indigo');
                    pulse.classList.add('bg-success-emerald');
                    
                    if (sentinelText) {
                        sentinelText.innerHTML = `Tunnel Established! Internal IP: <span id="internal-vpn-ip" class="text-brand-indigo font-black mono">${data.ip}</span>`;
                    }

                    document.getElementById('test-connection-container').classList.remove('hidden');
                    
                    // Hide Abort, Show Finish
                    document.getElementById('abort-container').classList.add('hidden');
                    document.getElementById('finish-container').classList.remove('hidden');

                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { message: '{{ __('messages.link_established_msg') }}', type: 'success' }
                    }));

                    // We stay on the page so the user can "Test Connection" if they want
                    // or we can auto-redirect after a longer delay
                }
            })
            .catch(err => console.error('{{ __('messages.sentinel_failed') }}', err));
    }, 3000); // 3 Seconds poll

    function testVpnConnection() {
        const btn = event.currentTarget;
        const originalContent = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="w-4 h-4 animate-spin" data-lucide="loader-2"></i> Testing...';
        lucide.createIcons();

        // Get the IP from the sentinel text we just set
        const ip = document.getElementById('internal-vpn-ip').innerText;

        fetch('{{ route('admin.settings.mikrotik.routers.test_connection_secure', $router->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({}) // No payload needed! Securely handled on server.
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: 'API Connection Successful! Routing via Tunnel.', type: 'success' }
                }));
                setTimeout(() => {
                    window.location.href = '{{ route('admin.settings.mikrotik') }}';
                }, 2000);
            } else {
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: 'API Failed: ' + data.message, type: 'error' }
                }));
                btn.disabled = false;
                btn.innerHTML = originalContent;
                lucide.createIcons();
            }
        })
        .catch(err => {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: { message: 'Network Error during Test', type: 'error' }
            }));
            btn.disabled = false;
            btn.innerHTML = originalContent;
            lucide.createIcons();
        });
    }
</script>
@endpush
@endsection
