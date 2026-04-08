<!-- Migration Orchestrator Sidebar -->
<aside class="w-full lg:w-64 flex-shrink-0 flex flex-col gap-5 lg:sticky lg:top-24 lg:h-fit self-start">
    <!-- Node Selection Card -->
    <x-enterprise.premium-card class="p-6 border-slate-200/60 shadow-soft bg-white relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-24 h-24 bg-brand-indigo/[0.03] rounded-full -mr-12 -mt-12 group-hover:scale-110 transition-transform duration-700"></div>
        <div class="space-y-4 relative z-10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-brand-indigo/10 rounded-xl flex items-center justify-center text-brand-indigo shadow-inner-sm">
                    <i data-lucide="router" class="w-5 h-5 text-brand-indigo"></i>
                </div>
                <div class="flex-1 overflow-hidden">
                    <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest block leading-none mb-1">{{ __('messages.target_node') }}</span>
                    <h4 class="text-[14px] font-headings font-black text-slate-900 uppercase truncate">{{ $router?->name ?? __('messages.select_node') }}</h4>
                </div>
            </div>

            <div class="pt-2">
                <div class="flex items-center gap-3 px-4 py-3 {{ $connected ? 'bg-success-emerald/5 text-success-emerald border-success-emerald/10' : 'bg-danger-rose/5 text-danger-rose border-danger-rose/10' }} rounded-2xl text-[10px] font-headings font-black uppercase tracking-[0.1em] border transition-all shadow-sm">
                    <span class="w-2.5 h-2.5 {{ $connected ? 'bg-success-emerald' : 'bg-danger-rose' }} rounded-full {{ $connected ? 'animate-pulse' : '' }} shadow-[0_0_10px_currentColor]"></span>
                    {{ $connected ? __('messages.conn_stable') : __('messages.conn_error') }}
                </div>
            </div>
        </div>
    </x-enterprise.premium-card>

    <!-- Vertical Stepper (Phase Control) -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-soft relative overflow-hidden group flex-1">
        <div class="absolute inset-x-0 top-0 h-1.5 bg-brand-indigo/5 group-hover:bg-brand-indigo/10 transition-all"></div>
        
        <div class="flex items-center justify-between mb-6 px-1">
            <p class="text-[11px] font-headings font-black text-slate-400 uppercase tracking-[0.2em] flex items-center gap-2">
                <i data-lucide="layers-3" class="w-4 h-4"></i> {{ __('messages.migration_stages') }}
            </p>
            <div class="w-2 h-2 rounded-full bg-brand-indigo/20"></div>
        </div>
        
        <nav class="space-y-3 relative z-10">
            <!-- Phase 01 -->
            <a href="{{ route('admin.mikrotik.sync.profiles', ['router_id' => $selectedRouterId]) }}" 
               @click="window.dispatchEvent(new CustomEvent('app:show-loading'))"
               class="flex flex-col p-4 rounded-2xl border-2 transition-all {{ $step1Done ? (request()->routeIs('admin.mikrotik.sync.profiles') ? 'bg-success-emerald/5 border-success-emerald/20 ring-2 ring-success-emerald/5' : 'bg-success-emerald/[0.02] border-success-emerald/20') : (request()->routeIs('admin.mikrotik.sync.profiles') ? 'bg-brand-indigo/5 border-brand-indigo/20 ring-2 ring-brand-indigo/5' : 'bg-slate-50 border-slate-100 opacity-80') }} hover:border-brand-indigo/30 group/step relative">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-[10px] font-headings font-black {{ $step1Done ? 'text-success-emerald' : 'text-brand-indigo' }} uppercase tracking-widest truncate">{{ __('messages.sync_phase_01') }}</span>
                    @if($step1Done)
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-success-emerald fill-success-emerald/10"></i>
                    @else
                        <i data-lucide="chevron-right" class="w-4 h-4 text-brand-indigo/40 group-hover/step:translate-x-1 transition-transform"></i>
                    @endif
                </div>
            </a>

            <!-- Phase 02 -->
            <a href="{{ $step1Done ? route('admin.mikrotik.sync.secrets', ['router_id' => $selectedRouterId]) : '#' }}" 
               @click="if('{{ $step1Done }}') window.dispatchEvent(new CustomEvent('app:show-loading'))"
               class="flex flex-col p-4 rounded-2xl border-2 transition-all {{ $step2Done ? (request()->routeIs('admin.mikrotik.sync.secrets') ? 'bg-success-emerald/5 border-success-emerald/20 ring-2 ring-success-emerald/5' : 'bg-success-emerald/[0.02] border-success-emerald/20') : (request()->routeIs('admin.mikrotik.sync.secrets') ? 'bg-brand-indigo/5 border-brand-indigo/20 ring-2 ring-brand-indigo/5' : ($step1Done ? 'bg-slate-50 border-slate-100' : 'bg-slate-50/50 border-slate-100 opacity-40 grayscale pointer-events-none text-slate-300')) }} hover:border-brand-indigo/30 group/step relative">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-[10px] font-headings font-black {{ $step2Done ? 'text-success-emerald' : ($step1Done ? 'text-brand-indigo' : 'text-slate-400') }} uppercase tracking-widest truncate">{{ __('messages.sync_phase_02') }}</span>
                    @if($step2Done)
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-success-emerald fill-success-emerald/10"></i>
                    @elseif($step1Done)
                        <i data-lucide="chevron-right" class="w-4 h-4 text-brand-indigo/40 group-hover/step:translate-x-1 transition-transform"></i>
                    @else
                        <i data-lucide="lock" class="w-3.5 h-3.5 text-slate-300"></i>
                    @endif
                </div>
            </a>

            <!-- Phase 03 -->
            <a href="{{ $step1Done ? route('admin.mikrotik.sync.hotspot', ['router_id' => $selectedRouterId]) : '#' }}" 
               @click="if('{{ $step1Done }}') window.dispatchEvent(new CustomEvent('app:show-loading'))"
               class="flex flex-col p-4 rounded-2xl border-2 transition-all {{ request()->routeIs('admin.mikrotik.sync.hotspot') ? 'bg-brand-indigo/5 border-brand-indigo/20 ring-2 ring-brand-indigo/5' : ($step1Done ? 'bg-slate-50 border-slate-100' : 'bg-slate-50/50 border-slate-100 opacity-40 grayscale pointer-events-none text-slate-300') }} hover:border-brand-indigo/30 group/step relative"
               title="{{ __('messages.sync_phase_03_desc') }}">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-[10px] font-headings font-black {{ $step1Done ? 'text-brand-indigo' : 'text-slate-400' }} uppercase tracking-widest truncate">{{ __('messages.sync_phase_03') }}</span>
                    @if($step1Done)
                        <i data-lucide="chevron-right" class="w-4 h-4 text-brand-indigo/40 group-hover/step:translate-x-1 transition-transform"></i>
                    @else
                        <i data-lucide="lock" class="w-3.5 h-3.5 text-slate-300"></i>
                    @endif
                </div>
            </a>

            <!-- Phase 04 -->
            <a href="{{ ($step1Done && $step2Done) ? route('admin.mikrotik.sync.finalize', ['router_id' => $selectedRouterId]) : '#' }}" 
               @click="if('{{ $step1Done && $step2Done }}') window.dispatchEvent(new CustomEvent('app:show-loading'))"
               class="flex flex-col p-4 rounded-2xl border-2 transition-all {{ request()->routeIs('admin.mikrotik.sync.finalize') ? ($finalized ? 'bg-success-emerald/5 border-success-emerald/20 ring-2 ring-success-emerald/5' : 'bg-brand-indigo/5 border-brand-indigo/20 ring-2 ring-brand-indigo/5') : ($finalized ? 'bg-success-emerald/[0.02] border-success-emerald/20' : (($step1Done && $step2Done) ? 'bg-slate-50 border-slate-100' : 'bg-slate-50/50 border-slate-100 opacity-40 grayscale pointer-events-none text-slate-300')) }} hover:border-brand-indigo/30 group/step relative">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-[10px] font-headings font-black {{ $finalized ? 'text-success-emerald' : (($step1Done && $step2Done) ? 'text-brand-indigo' : 'text-slate-400') }} uppercase tracking-widest truncate">{{ __('messages.sync_phase_04') }}</span>
                    @if($finalized)
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-success-emerald fill-success-emerald/10"></i>
                    @elseif($step1Done && $step2Done)
                        <i data-lucide="chevron-right" class="w-4 h-4 text-brand-indigo/40 group-hover/step:translate-x-1 transition-transform"></i>
                    @else
                        <i data-lucide="lock" class="w-4 h-4 text-slate-300"></i>
                    @endif
                </div>
            </a>
        </nav>

        <div class="mt-8 pt-6 border-t border-slate-100">
            <a href="{{ route('admin.mikrotik.index', ['router_id' => $selectedRouterId]) }}" class="group/back flex items-center justify-center gap-3 w-full p-4 bg-slate-50 hover:bg-white border border-slate-200 hover:border-brand-indigo/30 rounded-2xl transition-all duration-300 shadow-sm relative overflow-hidden text-[11px] font-headings font-black text-slate-500 hover:text-brand-indigo uppercase tracking-widest">
                <div class="absolute inset-0 bg-brand-indigo/[0.02] opacity-0 group-hover/back:opacity-100 transition-opacity"></div>
                <i data-lucide="layout-grid" class="w-4 h-4 transition-transform group-hover/back:-translate-x-1"></i> 
                {{ __('messages.back_to_dashboard') }}
            </a>
        </div>
    </div>
</aside>
