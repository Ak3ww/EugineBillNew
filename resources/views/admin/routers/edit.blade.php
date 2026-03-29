@extends('layouts.enterprise.admin')

@section('page-title-prefix', 'Network')
@section('page-title-suffix', 'Edge Edit: ' . $router->name)
@section('title', __('messages.edit_router') . ': ' . $router->name)

@section('topbar-stats')
    <x-enterprise.back-button route="admin.settings.mikrotik" />
@endsection

@section('topbar-actions')
    <div class="flex items-center gap-4">
        <div id="connection_status_pill" class="hidden items-center gap-2.5 px-4 py-1.5 bg-slate-900 rounded-full border border-slate-700 shadow-lg animate-in fade-in zoom-in duration-700">
            <div id="status_dot" class="w-2.5 h-2.5 rounded-full bg-slate-500 shadow-[0_0_8px_rgba(148,163,184,0.5)]"></div>
            <span id="status_text" class="text-[10px] font-headings font-black uppercase tracking-[0.15em] text-slate-300">Node_Initializing</span>
        </div>
        <x-enterprise.button type="button" variant="primary" size="sm" class="h-10 px-8 shadow-layered-indigo font-headings font-black uppercase tracking-[0.2em] text-[10px] bg-brand-indigo hover:scale-105 active:scale-95 transition-all duration-300 ring-1 ring-white/20" onclick="testRouterConnection(this)">
            <i data-lucide="activity" class="w-4 h-4 mr-2 text-brand-indigo-light"></i> {{ __('messages.test_signal') }}
        </x-enterprise.button>
        <div class="h-5 w-px bg-slate-200/60 mx-1"></div>
        <x-enterprise.button type="button" variant="secondary" size="sm" class="h-10 px-8 font-headings font-black uppercase tracking-[0.2em] text-[10px] border-slate-200 hover:bg-slate-50 hover:border-slate-300 transition-all duration-300" onclick="submitConfig(this)">
            <i data-lucide="check-circle" class="w-4 h-4 mr-2 text-slate-400"></i> {{ __('messages.save_configuration') }}
        </x-enterprise.button>
    </div>
@endsection

@section('content')
<div class="max-w-5xl mx-auto p-4 animate-in fade-in slide-in-from-bottom-8 duration-1000 pb-24">

    <!-- Form -->
    <div class="bg-white border border-slate-200/80 rounded-[3rem] p-10 shadow-premium relative overflow-hidden group/card ring-1 ring-slate-100/50">
        <!-- Strategic Background Deco -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-brand-indigo/[0.02] rounded-full blur-3xl pointer-events-none group-hover/card:bg-brand-indigo/[0.04] transition-colors duration-1000"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-slate-50 rounded-full blur-3xl pointer-events-none opacity-50"></div>
        
        <form action="{{ route('admin.settings.mikrotik.update', $router) }}" method="POST" id="configForm">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 relative z-10">
                <!-- Left Column: Infrastructure Architecture -->
                <div class="space-y-6">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-11 h-11 rounded-2xl bg-brand-indigo flex items-center justify-center text-white shadow-layered-indigo rotate-3 group-hover/card:rotate-0 transition-transform duration-500">
                            <i data-lucide="layout-grid" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-[12px] font-headings font-black text-saas-text-heading uppercase tracking-[0.1em] leading-none">{{ __('messages.node_configuration') }}</h3>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-2 leading-none">Infrastructure Layer</p>
                        </div>
                    </div>

                    <x-enterprise.form-group :label="__('messages.nas_identity')" name="name">
                        <x-enterprise.input name="name" id="router_name" required placeholder="Main Core Router" :value="old('name', $router->name)" icon="tag" class="h-12 bg-slate-50/30 font-semibold focus:bg-white transition-all" />
                    </x-enterprise.form-group>

                    <div class="grid grid-cols-3 gap-6">
                        <div class="col-span-2">
                    <div class="grid grid-cols-2 gap-6">
                        <x-enterprise.form-group :label="__('messages.router_host')" name="host">
                            <x-enterprise.input name="host" id="router_host" required placeholder="192.168.1.1" :value="old('host', $router->host)" class="h-12 font-geist-mono tracking-tight text-[13px]" icon="cpu" />
                        </x-enterprise.form-group>

                        <x-enterprise.form-group label="VPN Tunnel IP (Optional)" name="vpn_ip">
                            <x-enterprise.input name="vpn_ip" id="vpn_ip" placeholder="192.168.100.x" :value="old('vpn_ip', $router->vpn_ip)" class="h-12 font-geist-mono tracking-tight text-[13px] text-brand-indigo" icon="link" />
                        </x-enterprise.form-group>
                    </div>
                        </div>
                        <div>
                            <x-enterprise.form-group :label="__('messages.router_port')" name="port">
                                <x-enterprise.input type="number" name="port" id="router_port" required :value="old('port', $router->port)" class="h-12 font-geist-mono text-center text-[13px]" icon="settings-2" />
                            </x-enterprise.form-group>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Tactical Intelligence & Auth -->
                <div class="space-y-6">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-11 h-11 rounded-2xl bg-purple-600 flex items-center justify-center text-white shadow-layered-purple -rotate-3 group-hover/card:rotate-0 transition-transform duration-500">
                            <i data-lucide="shield-check" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-[12px] font-headings font-black text-saas-text-heading uppercase tracking-[0.1em] leading-none">Security Protocol</h3>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-2 leading-none">Access Credentials</p>
                        </div>
                    </div>

                    <x-enterprise.form-group :label="__('messages.pppoe_user')" name="username">
                        <x-enterprise.input name="username" id="router_user" required placeholder="admin" :value="old('username', $router->username)" icon="user" class="h-12 bg-slate-50/30 font-semibold focus:bg-white transition-all" />
                    </x-enterprise.form-group>

                    <x-enterprise.form-group :label="__('messages.pppoe_pass')" name="password">
                        <x-enterprise.input type="password" name="password" id="router_pass" placeholder="••••••••" icon="key" class="h-12" />
                        <div class="flex items-center gap-2.5 mt-2.5 px-3 py-2 bg-slate-50 rounded-xl border border-slate-100">
                            <i data-lucide="lock" class="w-3 h-3 text-slate-300"></i>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest italic">{{ __('messages.router_active_desc') }}</p>
                        </div>
                    </x-enterprise.form-group>

                    <div class="pt-2">
                        <x-enterprise.toggle 
                            name="is_active" 
                            :label="__('messages.node_active_label')" 
                            :description="__('messages.node_active_desc')" 
                            :checked="$router->is_active" 
                        />
                    </div>
                </div>
            </div>

            <!-- Footer: Global Impact -->
            <div class="mt-12 pt-8 border-t border-slate-100/80 flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="flex items-center gap-5 bg-amber-50/30 px-6 py-4 rounded-[1.5rem] border border-amber-200/40 shadow-sm grow">
                    <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center border border-amber-200">
                        <i data-lucide="alert-octagon" class="w-5 h-5 text-amber-600 animate-pulse"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-headings font-black text-amber-800 uppercase tracking-[0.1em] leading-none mb-2">Protocol Change Impact</p>
                        <p class="text-[9px] font-bold text-amber-700/60 leading-relaxed uppercase tracking-widest max-w-lg">
                            {{ __('messages.changes_impact_note') }}
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function submitConfig(btn) {
        const originalContent = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<div class="w-3.5 h-3.5 border-2 border-slate-400/30 border-t-slate-400 rounded-full animate-spin mr-2"></div> {{ __("messages.save") }}...';
        
        window.dispatchEvent(new CustomEvent('toast', {
            detail: { message: '{{ __("messages.process_status") }}: Committing Changes...', type: 'info' }
        }));
        
        setTimeout(() => {
            document.getElementById('configForm').submit();
        }, 500);
    }

    async function testRouterConnection(btn) {
        const originalContent = btn.innerHTML;
        const pill = document.getElementById('connection_status_pill');
        const dot = document.getElementById('status_dot');
        const text = document.getElementById('status_text');

        btn.disabled = true;
        btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin mr-2"></div> TEST...';
        
        const host = document.getElementById('router_host').value;
        const port = document.getElementById('router_port').value;
        const username = document.getElementById('router_user').value;
        const password = document.getElementById('router_pass').value;
        
        try {
            const response = await fetch('{{ route("admin.settings.mikrotik.routers.test_connection", $router->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ host, port, username, password })
            });
            
            const data = await response.json();
            
            pill.classList.remove('hidden');
            pill.classList.add('flex');

            if (data.success) {
                dot.className = 'w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-[0_0_12px_rgba(16,185,129,0.6)] animate-pulse';
                text.innerText = 'Node_Ready: ' + (data.data.identity || 'ONLINE');
                text.className = 'text-[10px] font-headings font-black uppercase tracking-[0.15em] text-emerald-400';
                
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: 'Connected to ' + (data.data.identity || 'Mikrotik'), type: 'success' }
                }));
            } else {
                dot.className = 'w-2.5 h-2.5 rounded-full bg-rose-500 shadow-[0_0_12px_rgba(244,63,94,0.6)]';
                text.innerText = 'Node_Failed';
                text.className = 'text-[10px] font-headings font-black uppercase tracking-[0.15em] text-rose-400';

                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: data.message || 'Connection Failed', type: 'danger' }
                }));
            }
        } catch (error) {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: { message: 'Network Error: Check console for details', type: 'danger' }
            }));
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalContent;
        }
    }
</script>
@endpush
@endsection
