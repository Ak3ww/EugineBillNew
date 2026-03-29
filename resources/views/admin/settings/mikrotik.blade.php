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
                <!-- Card Header: Identity & Context Menu -->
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
                            <h3 class="text-lg font-headings font-black text-saas-text-heading tracking-tight uppercase italic leading-none group-hover:text-brand-indigo transition-colors">{{ $r->name }}</h3>
                            <p class="text-[10px] font-geist-mono font-bold text-slate-400 uppercase tracking-widest mt-2 flex items-center gap-1.5">
                                <i data-lucide="globe" class="w-3 h-3 text-slate-300"></i>
                                {{ $r->host }}
                            </p>
                        </div>
                    </div>

                    <!-- Context Menu: Compact Utilities -->
                    <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-x-4 group-hover:translate-x-0">
                        <x-enterprise.button :route="route('admin.settings.mikrotik.edit', $r)" variant="ghost" size="sm" class="w-9 h-9 !p-0 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition-all" title="{{ __('messages.edit_settings') }}">
                            <i data-lucide="settings-2" class="w-4 h-4"></i>
                        </x-enterprise.button>
                        
                        <form action="{{ route('admin.settings.mikrotik.destroy', $r) }}" method="POST" onsubmit="return confirm('{{ __('messages.confirm_delete_router', ['name' => $r->name]) }}')">
                            @csrf @method('DELETE')
                            <x-enterprise.button type="submit" variant="ghost" size="sm" class="w-9 h-9 !p-0 rounded-xl hover:bg-rose-50 hover:text-rose-600 transition-all text-slate-300" :disabled="$r->customers()->count() > 0" title="{{ __('messages.delete') }}">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </x-enterprise.button>
                        </form>
                    </div>
                </div>

                <!-- Metrics: Enterprise Density -->
                <div class="grid grid-cols-2 gap-px bg-slate-100 border border-slate-100 rounded-2xl overflow-hidden shadow-inner-sm">
                    <div class="bg-white p-4 space-y-1">
                        <span class="text-[8px] font-headings font-black text-slate-400 uppercase tracking-[0.2em] block">{{ __('messages.nas_identity') }}</span>
                        <div class="flex items-center gap-2">
                             <span class="text-[11px] font-geist-mono font-bold text-saas-text-heading tracking-tight uppercase">{{ $r->username }}</span>
                        </div>
                    </div>
                    <div class="bg-white p-4 space-y-1 border-l border-slate-100">
                        <span class="text-[8px] font-headings font-black text-slate-400 uppercase tracking-[0.2em] block">{{ __('messages.active_subscribers') }}</span>
                        <div class="flex items-center gap-2">
                             <span class="text-[12px] font-geist-mono font-black text-brand-indigo">{{ $r->customers()->count() }}</span>
                             <div class="flex -space-x-1.5">
                                 @for($i=0; $i < min(3, $r->customers()->count()); $i++)
                                    <div class="w-4 h-4 rounded-full border border-white bg-slate-200"></div>
                                 @endfor
                             </div>
                        </div>
                    </div>
                </div>

                <!-- Actions: Bold & Primary -->
                <div class="pt-2 flex flex-col gap-2.5">
                    <x-enterprise.button :route="route('admin.mikrotik.sync.index', ['router_id' => $r->id])" variant="secondary" size="sm" class="w-full justify-center gap-3 px-5 font-headings py-3 bg-slate-100 hover:bg-slate-200 hover:border-brand-indigo/30 group/btn shadow-sm transition-all duration-300 cursor-pointer text-slate-700">
                        <i data-lucide="repeat" class="w-4 h-4 text-slate-500 group-hover/btn:text-brand-indigo transition-colors animate-spin-slow group-hover/btn:animate-spin"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest group-hover/btn:text-brand-indigo">{{ __('messages.sync_secrets') }}</span>
                    </x-enterprise.button>
                    
                    <x-enterprise.button onclick="openSyncRadiusModal('{{ $r->id }}', '{{ addslashes($r->name) }}')" variant="secondary" size="sm" class="w-full justify-center gap-3 px-5 font-headings py-3 bg-slate-100 hover:bg-slate-200 hover:border-purple-300 group/btn shadow-sm transition-all duration-300 cursor-pointer text-slate-700">
                        <i data-lucide="zap" class="w-4 h-4 text-slate-500 group-hover/btn:text-purple-600 transition-colors"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest group-hover/btn:text-purple-600">{{ __('messages.sync_radius') }}</span>
                    </x-enterprise.button>
                </div>
            </div>
        </x-enterprise.premium-card>
        @empty
        <div class="col-span-full">
            <x-enterprise.empty-state 
                :title="__('messages.no_data')" 
                :subtitle="__('messages.no_routers')" 
                icon="server-off"
                :action="['label' => __('messages.add_router'), 'onclick' => '$dispatch(\'open-modal-modal-tambah\')', 'icon' => 'plus']"
            />
        </div>
        @endforelse
    </div>

    <!-- Technical Implementation Guide -->
    <div class="relative group/guide">
        <div class="absolute inset-x-0 -top-px h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent"></div>
        <x-enterprise.premium-card class="p-12 border-slate-200/60 relative z-10 bg-white/60 backdrop-blur-md overflow-hidden shadow-sm hover:shadow-md transition-all duration-500">
            <div class="absolute top-0 right-0 p-12 opacity-[0.03] group-hover/guide:opacity-[0.08] group-hover/guide:-translate-y-2 group-hover/guide:translate-x-2 transition-all duration-1000">
                <i data-lucide="book-open" class="w-48 h-48 rotate-12"></i>
            </div>

            <div class="flex items-center gap-5 mb-12">
                <div class="w-12 h-12 bg-saas-text-heading text-white rounded-2xl flex items-center justify-center shadow-lg shadow-slate-200 ring-4 ring-slate-50">
                    <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                </div>
                <div>
                   <h3 class="text-xl font-headings font-black text-saas-text-heading tracking-tight uppercase italic leading-none">{{ __('messages.implementation_guide') }}</h3>
                   <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.3em] mt-2">Standard Operating Procedure for Edge Infrastructure</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-16 gap-y-10 relative z-10">
                <div class="space-y-10">
                    <div class="flex gap-6 group/item">
                        <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-400 font-headings font-black text-[11px] flex items-center justify-center shrink-0 border border-slate-200/60 group-hover/item:bg-brand-indigo group-hover/item:text-white group-hover/item:border-brand-indigo transition-all shadow-sm">01</div>
                        <p class="text-[12px] font-bold text-slate-500 leading-relaxed uppercase tracking-tight group-hover/item:text-saas-text-heading transition-colors">
                            {{ __('messages.guide_step_1') }}
                        </p>
                    </div>
                    <div class="flex gap-6 group/item">
                        <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-400 font-headings font-black text-[11px] flex items-center justify-center shrink-0 border border-slate-200/60 group-hover/item:bg-brand-indigo group-hover/item:text-white group-hover/item:border-brand-indigo transition-all shadow-sm">02</div>
                        <p class="text-[12px] font-bold text-slate-500 leading-relaxed uppercase tracking-tight group-hover/item:text-saas-text-heading transition-colors">
                            {{ __('messages.guide_step_2') }}
                        </p>
                    </div>
                </div>
                <div class="space-y-10">
                    <div class="flex gap-6 group/item">
                        <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-400 font-headings font-black text-[11px] flex items-center justify-center shrink-0 border border-slate-200/60 group-hover/item:bg-brand-indigo group-hover/item:text-white group-hover/item:border-brand-indigo transition-all shadow-sm">03</div>
                        <p class="text-[12px] font-bold text-slate-500 leading-relaxed uppercase tracking-tight group-hover/item:text-saas-text-heading transition-colors">
                            {!! __('messages.guide_step_3', [
                                'raw' => '<code class="bg-brand-indigo/5 px-2 py-0.5 rounded-lg text-brand-indigo font-geist-mono border border-brand-indigo/10 mx-1">8728</code>',
                                'ssl' => '<code class="bg-brand-indigo/5 px-2 py-0.5 rounded-lg text-brand-indigo font-geist-mono border border-brand-indigo/10 mx-1">8729</code>'
                            ]) !!}
                        </p>
                    </div>
                    <div class="flex gap-6 group/item">
                        <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-400 font-headings font-black text-[11px] flex items-center justify-center shrink-0 border border-slate-200/60 group-hover/item:bg-brand-indigo group-hover/item:text-white group-hover/item:border-brand-indigo transition-all shadow-sm">04</div>
                        <p class="text-[12px] font-bold text-slate-500 leading-relaxed uppercase tracking-tight group-hover/item:text-saas-text-heading transition-colors">
                            {{ __('messages.guide_step_4') }}
                        </p>
                    </div>
                </div>
            </div>
        </x-enterprise.premium-card>
    </div>
</div>

{{-- Modal Deploy NAS --}}
<x-enterprise.tactical-modal id="modal_tambah" :title="__('messages.add_router')" subtitle="Mikrotik Node Provisioning" icon="server" maxWidth="md">
    <form action="{{ route('admin.settings.mikrotik.store') }}" method="POST" class="space-y-6">
        @csrf
        <div class="grid grid-cols-2 gap-5">
            <div class="col-span-2">
                <x-enterprise.form-group :label="__('messages.nas_identity')">
                    <x-enterprise.input-group prefix="tag">
                        <x-enterprise.input name="name" required placeholder="Tegal Core Router" />
                    </x-enterprise.input-group>
                </x-enterprise.form-group>
            </div>
            <div class="col-span-2 sm:col-span-1">
                <x-enterprise.form-group :label="__('messages.router_host')">
                    <x-enterprise.input-group prefix="globe">
                        <x-enterprise.input name="host" required placeholder="172.168.1.1" />
                    </x-enterprise.input-group>
                </x-enterprise.form-group>
            </div>
            <div class="col-span-2 sm:col-span-1">
                <x-enterprise.form-group :label="__('messages.router_port')">
                    <x-enterprise.input-group prefix="binary">
                        <x-enterprise.input type="number" name="port" required value="8728" />
                    </x-enterprise.input-group>
                </x-enterprise.form-group>
            </div>
            <div class="col-span-2 sm:col-span-1">
                <x-enterprise.form-group label="Username">
                    <x-enterprise.input-group prefix="user">
                        <x-enterprise.input name="username" required placeholder="admin" />
                    </x-enterprise.input-group>
                </x-enterprise.form-group>
            </div>
            <div class="col-span-2 sm:col-span-1">
                <x-enterprise.form-group label="Password">
                    <x-enterprise.input-group prefix="key">
                        <x-enterprise.input type="password" name="password" required placeholder="••••••••" />
                    </x-enterprise.input-group>
                </x-enterprise.form-group>
            </div>
            <div class="col-span-2">
                <x-enterprise.toggle 
                    name="is_active" 
                    :label="__('messages.router_active_start')" 
                    :description="__('messages.router_active_desc')" 
                    checked 
                />
            </div>
        </div>
        
        <x-slot name="footer">
            <x-enterprise.button type="submit" variant="primary" size="lg" class="w-full shadow-glow-indigo">
                {{ __('messages.add_router') }}
            </x-enterprise.button>
        </x-slot>
    </form>
</x-enterprise.tactical-modal>

{{-- Modal Sync RADIUS --}}
<x-enterprise.tactical-modal id="modal_sync_radius" :title="__('messages.sync_radius')" subtitle="Authorize NAS to Cloud Radius" icon="zap" maxWidth="md">
    <form id="formSyncRadius" method="POST" class="space-y-6">
        @csrf
        
        <div class="p-6 bg-purple-50/50 border border-purple-100 rounded-[1.5rem] flex gap-5">
            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-purple-600 shadow-sm border border-purple-100 shrink-0">
                <i data-lucide="info" class="w-5 h-5"></i>
            </div>
            <p class="text-[10px] font-bold text-purple-700/80 leading-relaxed uppercase tracking-tight italic">
                Pushing Radius IP <strong class="text-purple-600">to Winbox Engine</strong> and authorizing for remote edge authentication.
            </p>
        </div>

        <x-enterprise.form-group :label="__('messages.radius_server_ip')">
            <x-enterprise.input-group prefix="shield" suffix="10.10.10.2" :suffixIcon="false">
                <x-enterprise.input name="radius_ip" required value="10.10.10.2" placeholder="10.10.10.2" class="font-geist-mono" />
            </x-enterprise.input-group>
        </x-enterprise.form-group>

        <x-slot name="footer">
            <x-enterprise.button type="submit" variant="primary" size="lg" class="w-full shadow-glow-purple !bg-purple-600 hover:!bg-purple-700">
                <i data-lucide="send" class="w-4 h-4 mr-2"></i> {{ __('messages.start_sync') }}
            </x-enterprise.button>
        </x-slot>
    </form>
</x-enterprise.tactical-modal>

@push('scripts')
<script>
    window.openSyncRadiusModal = function(routerId, routerName) {
        const form = document.getElementById('formSyncRadius');
        form.action = `/admin/settings/mikrotik/routers/${routerId}/sync-radius`;
        window.dispatchEvent(new CustomEvent('open-modal-modal-sync-radius'));
    }
</script>
@endpush
@endsection
