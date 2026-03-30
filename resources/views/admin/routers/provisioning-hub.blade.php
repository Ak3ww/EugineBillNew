@extends('layouts.enterprise.admin')

@section('page-title-prefix', 'Infrastructure')
@section('page-title-suffix', 'Deployment Hub')
@section('title', 'NAS Provisioning Hub')

@section('content')
<div class="min-h-[85vh] flex flex-col items-center justify-center py-12 px-6">
    <!-- Header Protocol -->
    <div class="max-w-4xl w-full text-center mb-12 space-y-4">
        <div class="inline-flex items-center gap-3 bg-brand-indigo/10 border border-brand-indigo/10 px-6 py-2 rounded-full mb-4">
            <div class="w-2 h-2 rounded-full bg-brand-indigo animate-ping"></div>
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-brand-indigo italic">Infrastructure_Deployment_Mode</span>
        </div>
        <h1 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight leading-tight font-outfit">
            Provisioning <span class="bg-gradient-to-r from-brand-indigo to-brand-slate bg-clip-text text-transparent italic">{{ $router->name }}</span>
        </h1>
        <p class="text-slate-500 max-w-2xl mx-auto text-sm md:text-base font-medium leading-relaxed italic">
            Please follow the granular instructions below to establish a secure tunnel between your Mikrotik and the central backbone.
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
                            <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Security_Sentinel</h3>
                            <span id="connection-status-badge" class="px-3 py-1 bg-warning-amber/10 text-warning-amber text-[9px] font-black uppercase tracking-widest rounded-full italic">Waiting_Link</span>
                        </div>
                        <div id="connection-pulse" class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden relative">
                            <div class="absolute inset-y-0 left-0 bg-brand-indigo animate-[shimmer_2s_infinite] w-1/3 rounded-full"></div>
                        </div>
                        <p class="text-[11px] text-slate-400 font-medium italic">Our system is actively listening for the SSTP pulse from your infrastructure.</p>
                    </div>

                    <hr class="border-slate-100">

                    <!-- Meta Data -->
                    <div class="space-y-4">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Node_Identity</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-[11px]">
                                <span class="text-slate-400 font-bold uppercase tracking-tighter italic">NAS_UID</span>
                                <span class="text-slate-900 font-black font-mono">NAS-{{ str_pad($router->id, 3, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="flex justify-between items-center text-[11px]">
                                <span class="text-slate-400 font-bold uppercase tracking-tighter italic">Protocol</span>
                                <span class="text-brand-indigo font-black font-mono uppercase">SSTP_TUNNEL</span>
                            </div>
                        </div>
                    </div>

                    <!-- Cancel / Back -->
                    <div class="pt-4">
                        <a href="{{ route('admin.mikrotik.index') }}" class="flex items-center justify-center gap-2 w-full py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-danger-rose transition-colors border border-dashed border-slate-200 rounded-2xl">
                            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                            Abort Deployment
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Guide -->
        <div class="lg:col-span-8 space-y-6 pb-24">
            @foreach($script as $index => $item)
            @php $stepNum = str_pad($index + 1, 2, '0', STR_PAD_LEFT); @endphp
            <div class="bg-white/80 backdrop-blur-md border border-slate-200/60 p-8 rounded-[2.5rem] shadow-sm hover:shadow-md hover:border-brand-indigo/20 transition-all duration-500 group">
                <div class="flex flex-col md:flex-row gap-6">
                    <div class="shrink-0">
                        <div class="w-14 h-14 rounded-2xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-xl font-black text-brand-indigo font-mono italic group-hover:scale-110 transition-transform duration-500">
                            {{ $stepNum }}
                        </div>
                    </div>
                    <div class="flex-1 space-y-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic mb-1">Execution_Step</h3>
                                <p class="text-sm font-bold text-slate-800 leading-relaxed font-outfit italic px-1">{{ $item['tip'] }}</p>
                            </div>
                            <button onclick="copyCmd(this)" class="shrink-0 flex items-center gap-2 bg-slate-50 hover:bg-brand-indigo/10 text-brand-indigo border border-slate-100 hover:border-brand-indigo/20 px-4 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest transition-all group/btn">
                                <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                                <span>COPY CMD</span>
                            </button>
                        </div>
                        <div class="relative overflow-hidden rounded-2xl border border-slate-900 shadow-2xl">
                            <div class="bg-slate-800/50 absolute inset-0 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
                            <pre class="cmd-text bg-slate-900 text-slate-100 p-6 text-[11px] font-mono leading-relaxed whitespace-pre-wrap break-all border-l-4 border-brand-indigo">{{ $item['cmd'] }}</pre>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Final Note -->
            <div class="bg-brand-indigo text-white p-10 rounded-[2.5rem] shadow-2xl shadow-brand-indigo/20 relative overflow-hidden group">
                <div class="absolute -right-12 -bottom-12 w-64 h-64 bg-white/5 rounded-full blur-3xl group-hover:bg-white/10 transition-colors duration-1000"></div>
                <div class="relative flex items-start gap-6">
                    <div class="p-4 bg-white/10 rounded-2xl shrink-0">
                        <i data-lucide="shield-check" class="w-8 h-8 text-white"></i>
                    </div>
                    <div class="space-y-2">
                        <h4 class="text-lg font-black italic tracking-tight">Deployment Finalization</h4>
                        <p class="text-brand-indigo-light text-sm font-medium leading-relaxed italic opacity-80">
                            Once all commands are executed, leave this page open. Our sentinel will detect the incoming pulse and redirect you automatically.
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
    function copyCmd(btn) {
        const card = btn.closest('.group');
        const text = card.querySelector('.cmd-text').innerText;
        
        navigator.clipboard.writeText(text).then(() => {
            const span = btn.querySelector('span');
            const icon = btn.querySelector('i');
            const originalText = span.innerText;
            
            span.innerText = 'COPIED!';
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
        fetch('{{ route('admin.settings.mikrotik.routers.ping', $router->id) }}')
            .then(res => res.json())
            .then(data => {
                if (data.status === 'online' || data.vpn_status === 'linked') {
                    clearInterval(checkInterval);
                    
                    // Trigger Celebration & Redirect
                    const badge = document.getElementById('connection-status-badge');
                    const pulse = document.getElementById('connection-pulse').children[0];
                    
                    badge.innerText = 'CONNECTED_SUCCESS';
                    badge.classList.remove('bg-warning-amber/10', 'text-warning-amber');
                    badge.classList.add('bg-success-emerald/10', 'text-success-emerald');
                    
                    pulse.classList.remove('bg-brand-indigo');
                    pulse.classList.add('bg-success-emerald');
                    
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { message: 'Link Established! Node is now Active.', type: 'success' }
                    }));

                    setTimeout(() => {
                        window.location.href = '{{ route('admin.mikrotik.index') }}';
                    }, 2500);
                }
            })
            .catch(err => console.error('Sentinel handshake failed...', err));
    }, 5000); // 5 Seconds poll
</script>
@endpush
@endsection
