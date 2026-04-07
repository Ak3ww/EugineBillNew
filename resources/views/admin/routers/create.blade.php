@extends('layouts.enterprise.admin')

@section('page-title-prefix', 'Network')
@section('page-title-suffix', 'Provision New Node')
@section('title', __('messages.add_router'))

@section('topbar-stats')
    <x-enterprise.back-button route="admin.settings.mikrotik" />
@endsection

@section('topbar-actions')
    <div class="flex items-center gap-4">
        <div id="connection_status_pill" class="hidden items-center gap-2.5 px-4 py-1.5 bg-slate-900 rounded-full border border-slate-700 shadow-lg animate-in fade-in zoom-in duration-700">
            <div id="status_dot" class="w-2.5 h-2.5 rounded-full bg-slate-500 shadow-[0_0_8px_rgba(148,163,184,0.5)]"></div>
            <span id="status_text" class="text-[10px] font-headings font-black uppercase tracking-[0.15em] text-slate-300">Node_Pending</span>
        </div>
        <x-enterprise.button type="button" variant="primary" size="sm" class="h-10 px-8 shadow-layered-indigo font-headings font-black uppercase tracking-[0.2em] text-[10px] bg-brand-indigo hover:scale-105 active:scale-95 transition-all duration-300 ring-1 ring-white/20" onclick="testRouterConnection(this)">
            <i data-lucide="activity" class="w-4 h-4 mr-2 text-brand-indigo-light"></i> {{ __('messages.test_signal') }}
        </x-enterprise.button>
        <div class="h-5 w-px bg-slate-200/60 mx-1"></div>
        <x-enterprise.button type="button" variant="secondary" size="sm" class="h-10 px-8 font-headings font-black uppercase tracking-[0.2em] text-[10px] border-slate-200 hover:bg-slate-50 hover:border-slate-300 transition-all duration-300" onclick="submitConfig(this)">
            <i data-lucide="plus-circle" class="w-4 h-4 mr-2 text-slate-400"></i> {{ __('messages.add_router') }}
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

        <form action="{{ route('admin.settings.mikrotik.routers.store') }}" method="POST" id="configForm">
            @csrf
            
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
                        <x-enterprise.input name="name" id="router_name" required placeholder="Main Core Router" :value="old('name')" icon="tag" class="h-12 bg-slate-50/30 font-semibold focus:bg-white transition-all" />
                    </x-enterprise.form-group>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <x-enterprise.form-group :label="__('messages.router_host')" name="host">
                            <x-enterprise.input name="host" id="router_host" required placeholder="192.168.1.1" :value="old('host')" class="h-12 font-geist-mono tracking-tight text-[13px]" icon="cpu" />
                        </x-enterprise.form-group>
                        
                        <x-enterprise.form-group :label="__('messages.router_port')" name="port">
                            <x-enterprise.input type="number" name="port" id="router_port" required value="8728" class="h-12 font-geist-mono text-center text-[13px]" icon="settings-2" />
                        </x-enterprise.form-group>
                    </div>

                    <!-- DISCOVERY CARD (Hidden by default) -->
                    <div id="discovery_card" class="hidden animate-in fade-in slide-in-from-top-4 duration-700">
                        <div class="bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-2xl p-6 relative overflow-hidden group/discovery">
                            <div class="absolute top-0 right-0 p-4 opacity-5 group-hover/discovery:opacity-20 transition-opacity">
                                <i data-lucide="zap" class="w-16 h-16 text-brand-indigo"></i>
                            </div>
                            <div class="relative z-10 space-y-4">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-[10px] font-headings font-black text-brand-indigo uppercase tracking-[0.2em]">INTELLIGENCE_REPORT</h4>
                                    <span id="discovery_badge" class="px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-widest text-white italic">DETECTION_PENDING</span>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest">RouterOS Version</p>
                                        <p id="discovery_version" class="text-xs font-black text-slate-700 italic">Scanning...</p>
                                    </div>
                                    <div>
                                        <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest">Aggregate Arch</p>
                                        <p id="discovery_arch" class="text-xs font-black text-slate-700 italic">Scanning...</p>
                                    </div>
                                </div>
                                <div class="pt-2 border-t border-brand-indigo/5">
                                    <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mb-1">Recommended Link Protocol</p>
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="shield-check" class="w-3 h-3 text-success-emerald"></i>
                                        <p id="discovery_recommendation" class="text-[10px] font-headings font-black text-success-emerald uppercase tracking-widest">PENDING_DETECTION</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Tactical Intelligence & Auth -->
                <div class="space-y-6">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-11 h-11 rounded-2xl bg-slate-900 flex items-center justify-center text-white shadow-layered-dark -rotate-3 group-hover/card:rotate-0 transition-transform duration-500">
                            <i data-lucide="shield-check" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-[12px] font-headings font-black text-saas-text-heading uppercase tracking-[0.1em] leading-none">Security Protocol</h3>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-2 leading-none">Access Credentials</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <x-enterprise.form-group :label="__('messages.pppoe_user')" icon="user">
                            <x-enterprise.input name="username" id="router_user" required placeholder="admin" :value="old('username')" class="h-12 bg-slate-50/30 font-semibold focus:bg-white transition-all" />
                        </x-enterprise.form-group>

                        <x-enterprise.form-group :label="__('messages.pppoe_pass')" icon="key">
                            <x-enterprise.input type="password" name="password" id="router_pass" required placeholder="••••••••" class="h-12" />
                        </x-enterprise.form-group>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <x-enterprise.form-group :label="__('messages.os_version')" icon="cpu">
                             <div class="flex bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-xl p-1 h-[50px] relative">
                                <label class="flex-1 relative cursor-pointer group z-10">
                                    <input type="radio" name="ros_version" value="v6" {{ old('ros_version', 'v6') === 'v6' ? 'checked' : '' }} class="peer sr-only">
                                    <div class="h-full flex items-center justify-center rounded-lg peer-checked:bg-brand-indigo peer-checked:text-white peer-checked:shadow-layered-indigo text-slate-900 font-black text-[10px] tracking-[0.15em] transition-all duration-300 uppercase">{{ __('messages.os_v6') }}</div>
                                </label>
                                <label class="flex-1 relative cursor-pointer group z-10">
                                    <input type="radio" name="ros_version" value="v7" {{ old('ros_version') === 'v7' ? 'checked' : '' }} class="peer sr-only">
                                    <div class="h-full flex items-center justify-center rounded-lg peer-checked:bg-brand-indigo peer-checked:text-white peer-checked:shadow-layered-indigo text-slate-900 font-black text-[10px] tracking-[0.15em] transition-all duration-300 uppercase">{{ __('messages.os_v7') }}</div>
                                </label>
                             </div>
                        </x-enterprise.form-group>

                        <x-enterprise.form-group :label="__('messages.topology')" icon="map">
                             <div class="flex bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-xl p-1 h-[50px] relative">
                                <label class="flex-1 relative cursor-pointer group z-10">
                                    <input type="radio" name="has_public_ip" value="1" {{ (old('has_public_ip', '1') == '1') ? 'checked' : '' }} class="peer sr-only">
                                    <div class="h-full flex items-center justify-center rounded-lg peer-checked:bg-brand-indigo peer-checked:text-white peer-checked:shadow-layered-indigo text-slate-900 font-black text-[10px] tracking-[0.15em] transition-all duration-300 uppercase">{{ __('messages.topo_public') }}</div>
                                </label>
                                <label class="flex-1 relative cursor-pointer group z-10">
                                    <input type="radio" name="has_public_ip" value="0" {{ (old('has_public_ip') == '0' && old('has_public_ip') !== null) ? 'checked' : '' }} class="peer sr-only">
                                    <div class="h-full flex items-center justify-center rounded-lg peer-checked:bg-brand-indigo peer-checked:text-white peer-checked:shadow-layered-indigo text-slate-900 font-black text-[10px] tracking-[0.15em] transition-all duration-300 uppercase">{{ __('messages.topo_static') }}</div>
                                </label>
                             </div>
                        </x-enterprise.form-group>
                    </div>

                    <div class="pt-2 space-y-4">
                        <x-enterprise.toggle 
                            name="is_active" 
                            :label="__('messages.node_active_label')" 
                            :description="__('messages.node_active_desc')" 
                            checked 
                        />
                        
                        <!-- Protocol Preview (Post Detection) -->
                        <div id="protocol_preview" class="hidden p-4 rounded-2xl border-2 border-dashed border-slate-100 flex items-center gap-4">
                             <div id="protocol_icon" class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-300">
                                 <i data-lucide="lock" class="w-5 h-5"></i>
                             </div>
                             <div>
                                 <p class="text-[9px] font-headings font-black text-slate-500 uppercase tracking-widest">VPN_PROVISIONING_MODE</p>
                                 <p id="protocol_text" class="text-[11px] font-outfit font-extrabold text-slate-400 uppercase italic">Will Auto-Setup on Save</p>
                             </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer: Global Impact -->
            <div class="mt-12 pt-8 border-t border-slate-100/80 flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="flex items-center gap-5 bg-slate-50/50 px-6 py-4 rounded-[1.5rem] border border-slate-100 grow">
                    <div class="w-10 h-10 rounded-xl bg-slate-200 flex items-center justify-center border border-slate-200 shadow-sm">
                        <i data-lucide="cpu" class="w-5 h-5 text-slate-400"></i>
                    </div>
                    <div>
                        <p class="text-[11px] font-headings font-black text-slate-800 uppercase tracking-[0.15em] leading-none mb-2">{{ __('messages.infra_discovery_title') }}</p>
                        <p class="text-[10px] font-bold text-slate-600 leading-relaxed uppercase tracking-widest max-w-lg">
                            {{ __('messages.infra_discovery_desc') }}
                        </p>
                    </div>
                </div>
                <div class="flex-none">
                    <x-enterprise.button type="button" variant="primary" size="lg" class="h-14 px-12 shadow-glow-indigo font-headings font-black uppercase tracking-[0.2em] text-[11px] group" onclick="submitConfig(this)">
                        <i data-lucide="check-circle" class="w-5 h-5 mr-3 group-hover:scale-110 transition-transform"></i> PROVISION_AND_LINK_NODE
                    </x-enterprise.button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rosToggles = document.querySelectorAll('input[name="ros_version"]');
        const ipToggles = document.querySelectorAll('input[name="has_public_ip"]');
        
        const updateMode = () => {
            const ros = document.querySelector('input[name="ros_version"]:checked').value;
            const hasPublic = document.querySelector('input[name="has_public_ip"]:checked').value;
            const pPreview = document.getElementById('protocol_preview');
            const pText = document.getElementById('protocol_text');
            const pIcon = document.getElementById('protocol_icon');

            // 🛡️ STRICT ROS v7 Enforcement (v24.105)
            if (ros === 'v7') {
                const publicRadio = document.querySelector('input[name="has_public_ip"][value="1"]');
                const privateRadio = document.querySelector('input[name="has_public_ip"][value="0"]');
                
                // If it was private, force to public to encourage Autopilot
                if (privateRadio.checked) {
                    publicRadio.checked = true;
                }
                
                pPreview.classList.remove('hidden');
                pText.innerHTML = 'Mandatory Link via <span class="text-brand-indigo underline font-black">WIREGUARD</span> (Autopilot Ready)';
                pIcon.innerHTML = '<i data-lucide="zap" class="w-5 h-5 text-brand-indigo"></i>';
                pIcon.className = 'w-10 h-10 rounded-xl bg-brand-indigo/10 flex items-center justify-center text-brand-indigo';
            } else {
                pPreview.classList.remove('hidden');
                if (hasPublic === '1') {
                    pText.innerHTML = 'System will Auto-Link via <span class="text-emerald-500 underline font-black">L2TP_DIRECT</span>';
                    pIcon.innerHTML = '<i data-lucide="zap" class="w-5 h-5"></i>';
                    pIcon.className = 'w-10 h-10 rounded-xl bg-success-emerald/10 flex items-center justify-center text-success-emerald';
                } else {
                    pText.innerHTML = 'Follow <span class="text-warning-amber underline font-black">MANUAL_L2TP_SCRIPT</span> on Save';
                    pIcon.innerHTML = '<i data-lucide="terminal" class="w-5 h-5"></i>';
                    pIcon.className = 'w-10 h-10 rounded-xl bg-warning-amber/10 flex items-center justify-center text-warning-amber';
                }
            }
            lucide.createIcons();
        };

        rosToggles.forEach(t => t.addEventListener('change', updateMode));
        ipToggles.forEach(t => t.addEventListener('change', updateMode));
        updateMode();
    });

    function submitConfig(btn) {
        const originalContent = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin mr-3"></div> INITIALIZING...';
        
        window.dispatchEvent(new CustomEvent('toast', {
            detail: { message: 'Finalizing Infrastructure Provisioning...', type: 'info' }
        }));
        
        setTimeout(() => {
            document.getElementById('configForm').submit();
        }, 800);
    }

    async function testRouterConnection(btn) {
        const originalContent = btn.innerHTML;
        const pill = document.getElementById('connection_status_pill');
        const dot = document.getElementById('status_dot');
        const text = document.getElementById('status_text');
        
        // Discovery Fields
        const dCard = document.getElementById('discovery_card');
        const dBadge = document.getElementById('discovery_badge');
        const dVersion = document.getElementById('discovery_version');
        const dArch = document.getElementById('discovery_arch');
        const dRec = document.getElementById('discovery_recommendation');
        const pPreview = document.getElementById('protocol_preview');

        btn.disabled = true;
        btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin mr-2"></div> PROBING...';
        
        const host = document.getElementById('router_host').value;
        const port = document.getElementById('router_port').value;
        const username = document.getElementById('router_user').value;
        const password = document.getElementById('router_pass').value;
        
        try {
            const response = await fetch('{{ route("admin.settings.mikrotik.routers.test_connection") }}', {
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

                // Discovery Card Data
                dCard.classList.remove('hidden');
                dBadge.innerText = data.data.recommendation.badge;
                dBadge.className = data.data.recommendation.protocol === 'wireguard' 
                    ? 'px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-widest bg-brand-indigo text-white italic'
                    : 'px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-widest bg-warning-amber text-white italic';
                
                dVersion.innerText = data.data.version;
                dArch.innerText = data.data.architecture;
                dRec.innerText = data.data.recommendation.reason;
                
                pPreview.classList.remove('hidden');
                document.getElementById('protocol_text').innerText = 'System will auto-link via ' + data.data.recommendation.protocol.toUpperCase();
                document.getElementById('protocol_icon').className = 'w-10 h-10 rounded-xl bg-success-emerald/10 flex items-center justify-center text-success-emerald';
                document.getElementById('protocol_icon').innerHTML = '<i data-lucide="zap" class="w-5 h-5"></i>';
                lucide.createIcons();

                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: 'Intelligence Gathered: ' + data.data.identity + ' identified.', type: 'success' }
                }));
            } else {
                dot.className = 'w-2.5 h-2.5 rounded-full bg-rose-500 shadow-[0_0_12px_rgba(244,63,94,0.6)]';
                text.innerText = 'Node_Failed';
                text.className = 'text-[10px] font-headings font-black uppercase tracking-[0.15em] text-rose-400';

                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: data.message || 'Probing Failed', type: 'danger' }
                }));
            }
        } catch (error) {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: { message: 'Tactical Error: Check console for telemetry', type: 'danger' }
            }));
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalContent;
            lucide.createIcons();
        }
    }
</script>
@endpush
@endsection
