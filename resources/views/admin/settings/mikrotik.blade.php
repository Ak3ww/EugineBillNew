@extends('layouts.enterprise.admin')

@section('title', __('messages.router_manager'))
@section('page-title-prefix', __('messages.nav_infrastructure'))
@section('page-title-suffix', __('messages.router_manager'))

@section('topbar-stats')
    <x-enterprise.back-button route="admin.settings.integrations" />
@endsection

@section('topbar-actions')
    <x-enterprise.button onclick="window.dispatchEvent(new CustomEvent('open-modal-modal-tambah'))" variant="primary" size="sm" class="shadow-glow-indigo px-6">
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
                        <x-enterprise.button onclick="editRouter({{ json_encode($r) }})" variant="ghost" size="sm" class="w-9 h-9 !p-0 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition-all">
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
                <div class="bg-brand-indigo/[0.03] border border-dashed border-brand-indigo/20 rounded-2xl p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                         <div class="w-8 h-8 rounded-xl bg-brand-indigo text-white flex items-center justify-center shadow-md shadow-brand-indigo/10">
                            <i data-lucide="shield" class="w-4 h-4"></i>
                         </div>
                         <div>
                            <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest block">VPN Tunnel Active</span>
                            <span class="text-[11px] font-mono font-bold text-brand-indigo">{{ $r->vpn_ip }}</span>
                         </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-success-emerald animate-pulse"></span>
                </div>
                @endif

                <!-- Actions -->
                <div class="pt-2 flex flex-col gap-2.5">
                    <x-enterprise.button onclick="provisionRouter('{{ $r->id }}')" variant="secondary" size="sm" class="w-full justify-center gap-3 px-5 font-headings py-3 bg-brand-indigo/5 hover:bg-brand-indigo/10 border-brand-indigo/20 group/btn shadow-sm transition-all duration-300 text-brand-indigo">
                        <i data-lucide="zap" class="w-4 h-4 text-brand-indigo animate-pulse"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest">Provision VPN ⚡</span>
                    </x-enterprise.button>

                    <x-enterprise.button :route="route('admin.mikrotik.sync.index', ['router_id' => $r->id])" variant="secondary" size="sm" class="w-full justify-center gap-3 px-5 font-headings py-3 bg-slate-100 hover:bg-slate-200 hover:border-brand-indigo/30 group/btn shadow-sm transition-all duration-300 text-slate-700">
                        <i data-lucide="repeat" class="w-4 h-4 text-slate-500 group-hover/btn:text-brand-indigo transition-colors"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest group-hover/btn:text-brand-indigo">{{ __('messages.sync_secrets') }}</span>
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
                :action="['label' => __('messages.add_router'), 'onclick' => 'window.dispatchEvent(new CustomEvent(\'open-modal-modal-tambah\'))', 'icon' => 'plus']"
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
    {{-- Modal Tambah Router --}}
    <x-enterprise.tactical-modal id="modal-tambah" :title="__('messages.add_router')" subtitle="Edge Infrastructure Node Configuration" icon="plus" maxWidth="lg">
        <form action="{{ route('admin.settings.mikrotik.routers.store') }}" method="POST" class="space-y-4">
            @csrf
            
            <!-- Section: Core Identity -->
            <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm overflow-hidden relative">
                <div class="absolute top-0 right-0 p-3 opacity-5">
                    <i data-lucide="info" class="w-10 h-10"></i>
                </div>
                <h4 class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                    <span class="w-4 h-[1px] bg-slate-200"></span>
                    {{ __('messages.core_infrastructure') }}
                </h4>
                <div class="grid grid-cols-2 gap-x-4 gap-y-3">
                    <div class="col-span-2">
                        <x-enterprise.form-group :label="__('messages.nas_identity')" icon="tag" :helper="__('messages.nas_identity_helper')">
                            <x-enterprise.input name="name" required :placeholder="__('messages.nas_identity_placeholder')" class="!py-2.5" />
                        </x-enterprise.form-group>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-enterprise.form-group :label="__('messages.router_host')" icon="globe" :helper="__('messages.router_host_helper')">
                            <x-enterprise.input name="host" required :placeholder="__('messages.router_host_placeholder')" class="font-mono text-xs !py-2.5" />
                        </x-enterprise.form-group>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-enterprise.form-group :label="__('messages.router_port')" icon="binary" :helper="__('messages.router_port_helper')">
                            <x-enterprise.input type="number" name="port" required value="8728" class="font-mono text-xs !py-2.5" />
                        </x-enterprise.form-group>
                    </div>
                </div>
            </div>

            <!-- Section: Access Control -->
            <div class="bg-slate-50/50 border border-slate-100 rounded-3xl p-5 relative">
                <h4 class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                    <span class="w-4 h-[1px] bg-slate-200"></span>
                    {{ __('messages.access_control') }}
                </h4>
                <div class="grid grid-cols-2 gap-x-4 gap-y-3">
                    <div class="col-span-2 sm:col-span-1">
                        <x-enterprise.form-group :label="__('messages.username')" icon="user">
                            <x-enterprise.input name="username" required placeholder="admin" class="font-mono text-xs !py-2.5" />
                        </x-enterprise.form-group>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-enterprise.form-group :label="__('messages.password')" icon="key">
                            <x-enterprise.input type="password" name="password" required placeholder="••••••••" class="font-mono text-xs !py-2.5" />
                        </x-enterprise.form-group>
                    </div>
                </div>
            </div>

            <!-- Section: Edge Tunneling (VPN) -->
            <div class="bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-3xl p-5 relative">
                <h4 class="text-[9px] font-black text-brand-indigo/60 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                    <span class="w-4 h-[1px] bg-brand-indigo/20"></span>
                    {{ __('messages.edge_protocol_vpn') }}
                </h4>
                <div class="grid grid-cols-2 gap-x-4 gap-y-4">
                    <div class="col-span-1">
                        <x-enterprise.form-group :label="__('messages.os_version')" icon="cpu">
                             <div class="flex bg-white border border-slate-200 rounded-2xl p-1 h-[52px]">
                                <label class="flex-1 relative cursor-pointer group">
                                    <input type="radio" name="ros_version" value="v6" checked class="peer sr-only">
                                    <div class="h-full flex items-center justify-center rounded-xl peer-checked:bg-brand-indigo peer-checked:text-white text-slate-400 font-black text-[10px] tracking-widest transition-all uppercase">v6 (L)</div>
                                </label>
                                <label class="flex-1 relative cursor-pointer group">
                                    <input type="radio" name="ros_version" value="v7" class="peer sr-only">
                                    <div class="h-full flex items-center justify-center rounded-xl peer-checked:bg-success-emerald peer-checked:text-white text-slate-400 font-black text-[10px] tracking-widest transition-all uppercase">v7 (E)</div>
                                </label>
                             </div>
                        </x-enterprise.form-group>
                    </div>
                    <div class="col-span-1">
                        <x-enterprise.form-group :label="__('messages.topology')" icon="map">
                             <x-enterprise.toggle name="has_public_ip" :label="__('messages.public_ip_ready')" checked class="!p-3 !bg-white !border-slate-200 !shadow-none h-[52px]" />
                        </x-enterprise.form-group>
                    </div>
                    <div class="col-span-2 bg-white/60 backdrop-blur-sm border border-brand-indigo/10 rounded-2xl p-3 flex items-center justify-between">
                         <div class="flex items-center gap-3">
                             <i data-lucide="radio" class="w-4 h-4 text-brand-indigo"></i>
                             <span class="text-[10px] font-black text-brand-indigo uppercase tracking-widest">{{ __('messages.router_active_start') }}</span>
                         </div>
                         <x-enterprise.toggle name="is_active" checked class="!p-0 !bg-transparent !border-none !shadow-none" />
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <x-enterprise.button type="submit" variant="primary" size="lg" class="w-full shadow-glow-indigo h-14 uppercase tracking-widest font-headings italic">
                    <i data-lucide="save" class="w-4 h-4 mr-2"></i> {{ __('messages.add_router') }}
                </x-enterprise.button>
            </div>
        </form>
    </x-enterprise.tactical-modal>

    {{-- Modal Edit Router --}}
    <x-enterprise.tactical-modal id="modal-edit" :title="__('messages.edit_router')" subtitle="Infrastructure Synchronization Center" icon="settings-2" maxWidth="lg">
        <form id="form_edit_router" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm overflow-hidden relative">
                <h4 class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                    <span class="w-4 h-[1px] bg-slate-200"></span>
                    {{ __('messages.core_infrastructure') }}
                </h4>
                <div class="grid grid-cols-2 gap-x-4 gap-y-3">
                    <div class="col-span-2">
                        <x-enterprise.form-group :label="__('messages.nas_identity')" icon="tag">
                            <x-enterprise.input name="name" id="edit_name" required class="!py-2.5" />
                        </x-enterprise.form-group>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-enterprise.form-group :label="__('messages.router_host')" icon="globe">
                            <x-enterprise.input name="host" id="edit_host" required class="font-mono text-xs !py-2.5" />
                        </x-enterprise.form-group>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-enterprise.form-group :label="__('messages.router_port')" icon="binary">
                            <x-enterprise.input type="number" name="port" id="edit_port" required class="font-mono text-xs !py-2.5" />
                        </x-enterprise.form-group>
                    </div>
                </div>
            </div>

            <!-- Section: Access Control -->
            <div class="bg-slate-50/50 border border-slate-100 rounded-3xl p-5 relative">
                <h4 class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                    <span class="w-4 h-[1px] bg-slate-200"></span>
                    {{ __('messages.access_control') }}
                </h4>
                <div class="grid grid-cols-2 gap-x-4 gap-y-3">
                    <div class="col-span-2 sm:col-span-1">
                        <x-enterprise.form-group :label="__('messages.username')" icon="user">
                            <x-enterprise.input name="username" id="edit_username" required class="font-mono text-xs !py-2.5" />
                        </x-enterprise.form-group>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-enterprise.form-group :label="__('messages.password')" icon="key" :helper="__('messages.router_password_helper')">
                            <x-enterprise.input type="password" name="password" placeholder="••••••••" class="font-mono text-xs !py-2.5" />
                        </x-enterprise.form-group>
                    </div>
                </div>
            </div>

            <!-- Section: Edge Protocol -->
            <div class="bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-3xl p-5 relative">
                <h4 class="text-[9px] font-black text-brand-indigo/60 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                    <span class="w-4 h-[1px] bg-brand-indigo/20"></span>
                    {{ __('messages.edge_protocol_vpn') }}
                </h4>
                <div class="grid grid-cols-2 gap-x-4 gap-y-4">
                    <div class="col-span-1">
                        <x-enterprise.form-group :label="__('messages.os_version')" icon="cpu">
                             <div class="flex bg-white border border-slate-200 rounded-2xl p-1 h-[52px]">
                                <label class="flex-1 relative cursor-pointer group">
                                    <input type="radio" name="ros_version" id="edit_ros_v6" value="v6" class="peer sr-only">
                                    <div class="h-full flex items-center justify-center rounded-xl peer-checked:bg-brand-indigo peer-checked:text-white text-slate-400 font-black text-[10px] tracking-widest transition-all uppercase">v6 (L)</div>
                                </label>
                                <label class="flex-1 relative cursor-pointer group">
                                    <input type="radio" name="ros_version" id="edit_ros_v7" value="v7" class="peer sr-only">
                                    <div class="h-full flex items-center justify-center rounded-xl peer-checked:bg-success-emerald peer-checked:text-white text-slate-400 font-black text-[10px] tracking-widest transition-all uppercase">v7 (E)</div>
                                </label>
                             </div>
                        </x-enterprise.form-group>
                    </div>
                    <div class="col-span-1">
                        <x-enterprise.form-group :label="__('messages.topology')" icon="map">
                             <x-enterprise.toggle name="has_public_ip" id="edit_has_public_ip" :label="__('messages.public_ip_ready')" class="!p-3 !bg-white !border-slate-200 !shadow-none h-[52px]" />
                        </x-enterprise.form-group>
                    </div>
                    <div class="col-span-2 bg-white/60 backdrop-blur-sm border border-brand-indigo/10 rounded-2xl p-3 flex items-center justify-between">
                         <div class="flex items-center gap-3">
                             <i data-lucide="radio" class="w-4 h-4 text-brand-indigo"></i>
                             <span class="text-[10px] font-black text-brand-indigo uppercase tracking-widest">{{ __('messages.router_active_start') }}</span>
                         </div>
                         <x-enterprise.toggle name="is_active" id="edit_is_active" class="!p-0 !bg-transparent !border-none !shadow-none" />
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <x-enterprise.button type="submit" variant="primary" size="lg" class="w-full shadow-glow-indigo h-14 uppercase tracking-widest font-headings italic">
                    <i data-lucide="check-circle" class="w-4 h-4 mr-2"></i> {{ __('messages.save_changes') }}
                </x-enterprise.button>
            </div>
        </form>
    </x-enterprise.tactical-modal>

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
    <x-enterprise.tactical-modal id="modal-vpn-script" title="VPN Bootstrap Script" subtitle="Manual NAT Traversal" icon="code" maxWidth="md">
        <div class="p-8 space-y-6">
            <div class="bg-brand-indigo/5 border border-brand-indigo/10 rounded-3xl p-6">
                <p class="text-[11px] font-bold text-brand-indigo/80 uppercase tracking-tight leading-relaxed italic mb-4">
                    Copy and execute this script in your Mikrotik terminal to establish the SSTP tunnel.
                </p>
                <div class="relative group">
                    <pre id="vpn_script_content" class="bg-gray-900 text-white p-6 rounded-2xl text-[11px] font-mono leading-relaxed break-all whitespace-pre-wrap selection:bg-brand-indigo selection:text-white"></pre>
                    <x-enterprise.button onclick="copyVpnScript()" variant="secondary" size="sm" class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity bg-white/10 hover:bg-white/20 text-white border-white/10">
                        <i data-lucide="copy" class="w-3 h-3"></i>
                    </x-enterprise.button>
                </div>
            </div>
            <x-enterprise.button onclick="window.dispatchEvent(new CustomEvent('close-modal-modal-vpn-script'))" variant="ghost" class="w-full">
                {{ __('messages.close') }}
            </x-enterprise.button>
        </div>
    </x-enterprise.tactical-modal>
@endpush

@push('scripts')
<script>
    // EDIT ROUTER
    function editRouter(router) {
        document.getElementById('edit_name').value = router.name;
        document.getElementById('edit_host').value = router.host;
        document.getElementById('edit_port').value = router.port;
        document.getElementById('edit_username').value = router.username;
        
        // Handle Radio Buttons for OS Version
        const rosV6 = document.getElementById('edit_ros_v6');
        const rosV7 = document.getElementById('edit_ros_v7');
        if (router.ros_version === 'v7') {
            if (rosV7) rosV7.checked = true;
        } else {
            if (rosV6) rosV6.checked = true;
        }
        
        // Handle Toggles
        const toggleActive = document.getElementById('edit_is_active');
        if (toggleActive) toggleActive.checked = !!router.is_active;

        const togglePublic = document.getElementById('edit_has_public_ip');
        if (togglePublic) togglePublic.checked = !!router.has_public_ip;

        // Set Form Action
        const form = document.getElementById('form_edit_router');
        form.action = `/admin/settings/mikrotik/routers/${router.id}`;

        window.dispatchEvent(new CustomEvent('open-modal-modal-edit'));
    }

    // PROVISION VPN
    function provisionRouter(routerId) {
        if (!confirm('Deploy VPN Tunnel to this infrastructure?')) return;

        window.dispatchEvent(new CustomEvent('open-modal-modal-provision'));

        fetch(`/admin/settings/mikrotik/routers/${routerId}/provision`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            window.dispatchEvent(new CustomEvent('close-modal-modal-provision'));
            
            if (data.status === 'success') {
                if (data.script) {
                    document.getElementById('vpn_script_content').innerText = data.script;
                    window.dispatchEvent(new CustomEvent('open-modal-modal-vpn-script'));
                } else {
                    alert('VPN Provisioned successfully! Interface established on Mikrotik.');
                    location.reload();
                }
            } else {
                alert('Provisioning Failed: ' + data.message);
            }
        })
        .catch(err => {
            window.dispatchEvent(new CustomEvent('close-modal-modal-provision'));
            alert('A system error occurred during provisioning.');
        });
    }

    function copyVpnScript() {
        const text = document.getElementById('vpn_script_content').innerText;
        navigator.clipboard.writeText(text).then(() => {
            alert('Script copied to clipboard!');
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
