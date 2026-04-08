@extends('layouts.enterprise.admin')

@section('title', 'MIGRATION_HUB: Network Convergence')
@section('page-title', 'Legacy Data Orchestration')

@section('content')
<div class="flex flex-col lg:flex-row gap-6 animate-in fade-in slide-in-from-bottom-4 duration-500 h-[calc(100vh-140px)] overflow-hidden" x-data="{ loading: false }">
    
    {{-- ATOMIC LOADING OVERLAY (v24.146) --}}
    <div x-show="loading" 
         class="fixed inset-0 z-[110] flex flex-col items-center justify-center bg-slate-900/60 backdrop-blur-md" x-cloak>
        <div class="relative">
            <div class="w-20 h-20 border-4 border-brand-indigo/20 border-t-brand-indigo rounded-full animate-spin"></div>
            <i data-lucide="zap" class="w-8 h-8 text-brand-indigo absolute inset-0 m-auto animate-pulse"></i>
        </div>
        <h3 class="mt-6 text-xl font-headings font-black text-white uppercase tracking-tighter">DATA_ORCHESTRATION_IN_PROGRESS...</h3>
        <p class="text-[10px] font-bold text-white/40 uppercase tracking-[0.2em] mt-2">Refining 200+ Subscriber Nodes</p>
    </div>
    
    <!-- Left Column: Migration Orchestrator Sidebar -->
    @include('admin.mikrotik.sync.partials.wizard-sidebar')

    <!-- Right Column: Viewport Content -->
    <div class="flex-1 flex flex-col space-y-6 overflow-y-auto no-scrollbar pr-2">
        <!-- Unified Header: Slim Control Strip -->
        <div class="flex items-center justify-between px-6 py-4 bg-white border border-slate-200 rounded-2xl shadow-sm relative overflow-hidden group shrink-0">
            <div class="absolute inset-y-0 left-0 w-1 bg-brand-indigo"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="flex flex-col">
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-indigo animate-pulse"></span>
                        <h2 class="text-sm font-headings font-black text-saas-text-heading uppercase tracking-tighter leading-none">{{ $routerName }}</h2>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-8 relative z-10">
                <div class="flex items-center gap-4">
                    <span class="text-[8px] font-headings font-extrabold text-slate-400 uppercase tracking-widest leading-none">PROGRESS</span>
                    <div class="w-32 h-1 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-brand-indigo transition-all duration-1000" style="width: {{ $progress }}%"></div>
                    </div>
                    <span class="text-[14px] font-headings font-black text-brand-indigo leading-none">{{ $progress }}%</span>
                </div>
            </div>
            <i data-lucide="zap" class="absolute -right-4 -bottom-4 w-16 h-16 text-brand-indigo opacity-[0.03] pointer-events-none rotate-12"></i>
        </div>

        @if(session('success'))
        <div class="p-8 bg-success-emerald/5 border border-success-emerald/10 rounded-[3rem] flex items-center gap-8 animate-in slide-in-from-top-4 duration-500">
            <div class="w-16 h-16 bg-white border border-success-emerald/20 rounded-2xl flex items-center justify-center text-success-emerald shadow-sm">
                <i data-lucide="check-circle" class="w-8 h-8" style="stroke-width: 1.5"></i>
            </div>
            <div class="flex-1">
                <span class="text-[10px] font-headings font-extrabold text-success-emerald uppercase tracking-[0.2em] block mb-1">MIGRATION_STEP_SUCCESS</span>
                <p class="text-[13px] font-geist font-bold text-saas-text-heading tracking-tight">{{ session('success') }}</p>
            </div>
            @if(session('sync_report'))
            <x-enterprise.button onclick="document.getElementById('syncReportOverlay').classList.remove('hidden')" variant="success" size="lg" class="px-10 italic">
                VIEW_PDF_LOG <i data-lucide="file-text" class="w-4 h-4 ml-2"></i>
            </x-enterprise.button>
            @endif
        </div>
        @endif

        @if(!$connected)
        <div class="p-20 bg-white border border-slate-200 rounded-[4rem] relative overflow-hidden shadow-layered text-center">
            <div class="absolute -right-20 -top-20 w-80 h-80 bg-danger-rose/[0.03] rounded-full blur-3xl"></div>
            <div class="relative z-10 max-w-2xl mx-auto flex flex-col items-center">
                <div class="w-32 h-32 bg-danger-rose/5 border border-danger-rose/10 rounded-[2.5rem] flex items-center justify-center text-danger-rose shadow-sm mb-10">
                    <i data-lucide="zap-off" class="w-16 h-16" style="stroke-width: 1.2"></i>
                </div>
                <h3 class="text-4xl font-headings font-extrabold text-saas-text-heading uppercase tracking-tighter mb-4">NODE_FAULT</h3>
                <p class="text-[12px] font-headings font-bold text-danger-rose/60 uppercase tracking-widest leading-relaxed mb-10 px-10">{{ $error ?? 'Unable to establish secure telemetry link with the selected NAS node. Please verify credentials.' }}</p>
                <x-enterprise.button :route="route('admin.settings.mikrotik')" variant="danger" size="lg" class="px-16 shadow-layered-rose italic">
                     REPAIR_CONNECTION <i data-lucide="settings-2" class="w-5 h-5 ml-3"></i>
                </x-enterprise.button>
            </div>
            <i data-lucide="shield-alert" class="absolute -right-12 -bottom-12 w-64 h-64 text-danger-rose opacity-[0.02] pointer-events-none rotate-12"></i>
        </div>
        <!-- Metrics Ribbon -->
        <div class="grid grid-cols-4 gap-4">
            <div class="bg-white border border-slate-100 p-4 rounded-xl flex items-center gap-4 group hover:border-brand-indigo/20 transition-all cursor-default">
                <div class="w-10 h-10 bg-brand-indigo/5 rounded-lg flex items-center justify-center text-brand-indigo group-hover:scale-110 transition-transform">
                    <i data-lucide="database" class="w-5 h-5 opacity-60"></i>
                </div>
                <div>
                    <span class="text-[8px] font-headings font-extrabold text-slate-400 uppercase tracking-widest block leading-none mb-1">{{ __('messages.local_data') }}</span>
                    <span class="text-lg font-geist font-black text-saas-text-heading tabular-nums leading-none">{{ $localDataCount }}</span>
                </div>
            </div>

            <div class="bg-white border border-slate-100 p-4 rounded-xl flex items-center gap-4 group hover:border-warning-amber/20 transition-all cursor-default">
                <div class="w-10 h-10 bg-warning-amber/5 rounded-lg flex items-center justify-center text-warning-amber group-hover:scale-110 transition-transform">
                    <i data-lucide="router" class="w-5 h-5 opacity-60"></i>
                </div>
                <div>
                    <span class="text-[8px] font-headings font-extrabold text-slate-400 uppercase tracking-widest block leading-none mb-1">{{ __('messages.router_data') }}</span>
                    <span class="text-lg font-geist font-black text-saas-text-heading tabular-nums leading-none">{{ $routerDataCount }}</span>
                </div>
            </div>

            <div class="bg-white border border-slate-100 p-4 rounded-xl flex items-center gap-4 group hover:border-success-emerald/20 transition-all cursor-default">
                <div class="w-10 h-10 bg-success-emerald/5 rounded-lg flex items-center justify-center text-success-emerald group-hover:scale-110 transition-transform">
                    <i data-lucide="check-circle" class="w-5 h-5 opacity-60"></i>
                </div>
                <div>
                    <span class="text-[8px] font-headings font-extrabold text-slate-400 uppercase tracking-widest block leading-none mb-1">{{ __('messages.synced') }}</span>
                    <span class="text-lg font-geist font-black text-saas-text-heading tabular-nums leading-none">{{ $syncedCount }}</span>
                </div>
            </div>

            <div class="bg-white border border-slate-100 p-4 rounded-xl flex items-center gap-4 group hover:border-brand-indigo/20 transition-all cursor-default">
                <div class="w-10 h-10 bg-brand-indigo/5 rounded-lg flex items-center justify-center text-brand-indigo group-hover:scale-110 transition-transform">
                    <i data-lucide="trending-up" class="w-5 h-5 opacity-60"></i>
                </div>
                <div>
                    <span class="text-[8px] font-headings font-extrabold text-slate-400 uppercase tracking-widest block leading-none mb-1">{{ __('messages.progress') }}</span>
                    <span class="text-lg font-geist font-black text-saas-text-heading tabular-nums leading-none">{{ $progress }}%</span>
                </div>
            </div>
        </div>

        <!-- Compact Phase Grid -->
        <div class="grid grid-cols-2 gap-4 shrink-0">
            <!-- Phase 01 -->
            <x-enterprise.premium-card class="group relative bg-white border-slate-100 p-6 overflow-hidden hover:border-brand-indigo/20 transition-all">
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <div class="w-8 h-8 bg-slate-50 border border-slate-100 rounded-lg flex items-center justify-center text-brand-indigo font-outfit font-black text-xs italic">01</div>
                    @if($step1Done)
                        <span class="px-3 py-1 bg-success-emerald/5 text-success-emerald rounded-full text-[8px] font-black uppercase tracking-widest border border-success-emerald/10 italic">DONE</span>
                    @endif
                </div>
                <h3 class="text-sm font-outfit font-extrabold text-saas-text-heading uppercase italic tracking-tighter leading-none mb-3">Profile_Alignment</h3>
                <p class="text-[9px] font-geist font-bold text-saas-text-muted uppercase tracking-widest italic leading-relaxed mb-6 opacity-60">Map NAS profiles to local packages.</p>
                <x-enterprise.button :route="route('admin.mikrotik.sync.profiles', ['router_id' => $selectedRouterId])" variant="secondary" size="sm" class="w-full h-8 !p-0 italic text-[9px] uppercase tracking-widest font-black">
                    INIT_STEP <i data-lucide="chevron-right" class="w-3 h-3 ml-1"></i>
                </x-enterprise.button>
            </x-enterprise.premium-card>

            <!-- Phase 02 -->
            <x-enterprise.premium-card class="group relative bg-white border-slate-100 p-6 overflow-hidden {{ !$step1Done ? 'opacity-40 grayscale' : 'hover:border-success-emerald/20' }} transition-all">
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <div class="w-8 h-8 bg-slate-50 border border-slate-100 rounded-lg flex items-center justify-center text-success-emerald font-outfit font-black text-xs italic">02</div>
                    @if($step2Done)
                        <span class="px-3 py-1 bg-success-emerald/5 text-success-emerald rounded-full text-[8px] font-black uppercase tracking-widest border border-success-emerald/10 italic">DONE</span>
                    @endif
                </div>
                <h3 class="text-sm font-outfit font-extrabold text-saas-text-heading uppercase italic tracking-tighter leading-none mb-3 text-success-emerald">Secret_Ingestion</h3>
                <p class="text-[9px] font-geist font-bold text-saas-text-muted uppercase tracking-widest italic leading-relaxed mb-6 opacity-60">Batch synchronize valid secrets.</p>
                @if($step1Done)
                    <x-enterprise.button :route="route('admin.mikrotik.sync.secrets', ['router_id' => $selectedRouterId])" variant="secondary" size="sm" class="w-full h-8 !p-0 italic text-[9px] uppercase tracking-widest font-black border-success-emerald/20 text-success-emerald">
                        RUN_EXEC <i data-lucide="chevron-right" class="w-3 h-3 ml-1"></i>
                    </x-enterprise.button>
                @else
                    <div class="w-full h-8 bg-slate-50 border border-slate-100 text-slate-300 rounded-lg text-[8px] font-black uppercase tracking-widest flex items-center justify-center italic"><i data-lucide="lock" class="w-3 h-3 mr-2"></i> LOCKED</div>
                @endif
            </x-enterprise.premium-card>

            <!-- Phase 03 -->
            <x-enterprise.premium-card class="group relative bg-white border-slate-100 p-6 overflow-hidden {{ !$step1Done ? 'opacity-40 grayscale' : 'hover:border-warning-amber/20' }} transition-all">
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <div class="w-8 h-8 bg-slate-50 border border-slate-100 rounded-lg flex items-center justify-center text-warning-amber font-outfit font-black text-xs italic">03</div>
                </div>
                <h3 class="text-sm font-outfit font-extrabold text-saas-text-heading uppercase italic tracking-tighter leading-none mb-3 text-warning-amber">Hotspot_Migrate</h3>
                <p class="text-[9px] font-geist font-bold text-saas-text-muted uppercase tracking-widest italic leading-relaxed mb-6 opacity-60">Handover WiFi vouchers.</p>
                @if($step1Done)
                    <x-enterprise.button :route="route('admin.mikrotik.sync.hotspot', ['router_id' => $selectedRouterId])" variant="secondary" size="sm" class="w-full h-8 !p-0 italic text-[9px] uppercase tracking-widest font-black border-warning-amber/20 text-warning-amber">
                        SCAN_WIFI <i data-lucide="chevron-right" class="w-3 h-3 ml-1"></i>
                    </x-enterprise.button>
                @else
                    <div class="w-full h-8 bg-slate-50 border border-slate-100 text-slate-300 rounded-lg text-[8px] font-black uppercase tracking-widest flex items-center justify-center italic"><i data-lucide="lock" class="w-3 h-3 mr-2"></i> LOCKED</div>
                @endif
            </x-enterprise.premium-card>

            <!-- Phase 04 -->
            <x-enterprise.premium-card class="group relative bg-white border-slate-100 p-6 overflow-hidden {{ (!$step1Done || !$step2Done) ? 'opacity-40 grayscale' : 'hover:border-danger-rose/20' }} transition-all">
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <div class="w-8 h-8 bg-slate-50 border border-slate-100 rounded-lg flex items-center justify-center text-danger-rose font-outfit font-black text-xs italic">04</div>
                </div>
                <h3 class="text-sm font-outfit font-extrabold text-saas-text-heading uppercase italic tracking-tighter leading-none mb-3 text-danger-rose">Finalization</h3>
                <p class="text-[9px] font-geist font-bold text-saas-text-muted uppercase tracking-widest italic leading-relaxed mb-6 opacity-60">RADIUS and Netwatch active.</p>
                @if($step1Done && $step2Done)
                    <form action="{{ route('admin.mikrotik.sync.deploy-netwatch') }}" method="POST">
                        @csrf
                        <input type="hidden" name="router_id" value="{{ $selectedRouterId }}">
                        <x-enterprise.button type="submit" variant="danger" size="sm" class="w-full h-8 !p-0 italic text-[9px] uppercase tracking-widest font-black bg-danger-rose text-white">
                            COMMIT <i data-lucide="zap" class="w-3 h-3 ml-1 fill-current"></i>
                        </x-enterprise.button>
                    </form>
                @else
                    <div class="w-full h-8 bg-slate-50 border border-slate-100 text-slate-300 rounded-lg text-[8px] font-black uppercase tracking-widest flex items-center justify-center italic"><i data-lucide="lock" class="w-3 h-3 mr-2"></i> LOCKED</div>
                @endif
            </x-enterprise.premium-card>
        </div>

        <!-- Documentation Toggle (Minimalist) -->
        <div x-data="{ showDocs: false }" class="shrink-0 bg-slate-50/50 border border-slate-100 rounded-2xl p-4 transition-all" :class="showDocs ? 'flex-1 overflow-y-auto' : ''">
            <button @click="showDocs = !showDocs" class="flex items-center justify-between w-full text-[9px] font-black uppercase tracking-widest text-slate-400 hover:text-brand-indigo transition-colors px-2 italic">
                <span class="flex items-center gap-2"><i data-lucide="book" class="w-3.5 h-3.5"></i> Deployment_Protocol_Details</span>
                <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="showDocs ? 'rotate-180' : ''"></i>
            </button>
            
            <div x-show="showDocs" x-cloak class="mt-6 grid grid-cols-2 gap-8 animate-in fade-in slide-in-from-top-2 duration-300">
                <div class="space-y-4">
                    <h4 class="text-[11px] font-black text-saas-text-heading italic uppercase border-b border-slate-100 pb-2">A. MIG_PHASE_IDENT</h4>
                    <p class="text-[9px] font-geist font-bold text-slate-500 leading-relaxed uppercase italic opacity-80 font-mono">Map NAS profiles to local packages. Ensures correct billing and speed tiers.</p>
                </div>
                <div class="space-y-4">
                    <h4 class="text-[11px] font-black text-saas-text-heading italic uppercase border-b border-slate-100 pb-2">B. MIG_PHASE_INGEST</h4>
                    <p class="text-[9px] font-geist font-bold text-slate-500 leading-relaxed uppercase italic opacity-80 font-mono">Converts local users to RADIUS authority. Real-time auth transition.</p>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Sync Report Modal (Already Modernized) --}}
@if(session('sync_report'))
<div id="syncReportOverlay" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 backdrop-blur-md animate-in fade-in duration-300">
    <div class="bg-white border border-slate-200 rounded-[4rem] p-16 w-full max-w-2xl shadow-layered relative overflow-hidden">
        <div class="flex flex-col items-center text-center">
            <div class="w-24 h-24 bg-brand-indigo/5 border border-brand-indigo/10 rounded-[2.5rem] flex items-center justify-center text-brand-indigo shadow-sm mb-12">
                <i data-lucide="file-text" class="w-12 h-12" style="stroke-width: 1.5"></i>
            </div>
            <h3 class="text-3xl font-outfit font-extrabold text-saas-text-heading uppercase italic tracking-tighter mb-6 leading-none">MIGRATION_AUDIT_READY</h3>
            
            <div class="p-10 bg-warning-amber/5 border border-warning-amber/10 rounded-[3rem] mb-12 text-left">
                <span class="text-[10px] font-outfit font-extrabold text-warning-amber uppercase tracking-widest block mb-4 italic">CRITICAL_ACTION_REQUIRED</span>
                <p class="text-[12px] font-geist font-bold text-saas-text-muted leading-relaxed uppercase tracking-widest italic mb-6 leading-relaxed">The {{ session('sync_type', 'PPPoE') }} migration used the <strong class="text-saas-text-heading">ZERO_DOWNTIME</strong> protocol. Customer sessions are current but using legacy credentials.</p>
                <p class="text-[12px] font-geist font-bold text-saas-text-muted leading-relaxed uppercase tracking-widest italic italicCaps">Dispatch technical teams to remote-login to customer ONTs and force a Re-dial using the new generated <b class="text-brand-indigo">UID</b> credentials mapped in the PDF report.</p>
            </div>

            <div class="flex gap-4 w-full">
                <button onclick="document.getElementById('syncReportOverlay').classList.add('hidden')" class="flex-1 py-5 bg-slate-100 text-slate-500 rounded-3xl text-[11px] font-outfit font-black uppercase tracking-[0.2em] hover:bg-slate-200 transition-all italic">DISMISS</button>
                <form action="{{ route('admin.mikrotik.sync.hotspot.report') }}" method="POST" target="_blank" class="flex-1">
                    @csrf
                    <input type="hidden" name="report_data" value="{{ json_encode(session('sync_report')) }}">
                    <input type="hidden" name="sync_type" value="{{ session('sync_type', 'PPPoE') }}">
                    <x-enterprise.button type="submit" variant="brand" size="lg" class="w-full py-5 italic text-[11px] shadow-layered-indigo">
                        DOWNLOAD_PDF_LOG <i data-lucide="download" class="w-4 h-4 ml-3"></i>
                    </x-enterprise.button>
                </form>
            </div>
        </div>
        <i data-lucide="clipboard-check" class="absolute -right-12 -top-12 w-64 h-64 text-brand-indigo opacity-[0.02] pointer-events-none rotate-12"></i>
    </div>
</div>
@endif
@endsection
