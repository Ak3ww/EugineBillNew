@extends('layouts.enterprise.admin')

@section('title', 'STEP 4: NAS FINALIZATION')
@section('page-title', 'Final System Handover & Policy Deployment')

@section('content')
<div class="flex flex-col lg:flex-row gap-6 animate-in fade-in slide-in-from-bottom-4 duration-500 min-h-[calc(100vh-140px)]" x-data="{ loading: false }">

    {{-- ATOMIC LOADING OVERLAY (v24.146) --}}
    <div x-show="loading" 
         class="fixed inset-0 z-[110] flex flex-col items-center justify-center bg-slate-900/60 backdrop-blur-md" x-cloak>
        <div class="relative">
            <div class="w-20 h-20 border-4 border-success-emerald/20 border-t-success-emerald rounded-full animate-spin"></div>
            <i data-lucide="rocket" class="w-8 h-8 text-success-emerald absolute inset-0 m-auto animate-pulse"></i>
        </div>
        <h3 class="mt-6 text-xl font-headings font-black text-white uppercase tracking-tighter">FINALIZING_DEPLOYMENT...</h3>
        <p class="text-[10px] font-bold text-white/40 uppercase tracking-[0.2em] mt-2">Provisioning RADIUS & Integrity Daemons</p>
    </div>
    
    <!-- Left Column: Migration Orchestrator Sidebar -->
    @include('admin.mikrotik.sync.partials.wizard-sidebar')

    <!-- Right Column: Viewport Content -->
    <div class="flex-1 flex flex-col space-y-6 w-full">
        <!-- Phase Header (Responsive & Sharp) -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between px-6 py-4 border-b border-slate-100 bg-white rounded-3xl shadow-sm relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-success-emerald"></div>
            <div class="flex items-center gap-5">
                <div class="w-12 h-12 bg-success-emerald/5 border border-success-emerald/10 rounded-xl flex items-center justify-center text-success-emerald shadow-inner-sm shrink-0">
                    <i data-lucide="rocket" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-[10px] font-headings font-black text-success-emerald uppercase tracking-[0.2em] block leading-none mb-1">{{ __('messages.phase_04') }}</span>
                    <h2 class="text-xl font-headings font-black text-slate-900 uppercase tracking-tighter leading-none">{{ __('messages.sync_phase_04') }}</h2>
                </div>
            </div>
            <div class="mt-4 sm:mt-0 flex items-center gap-4 self-end sm:self-center">
                 <div class="flex flex-col items-end">
                      <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest leading-none mb-1">{{ __('messages.status_protocol') }}</span>
                      @if($finalized)
                      <span class="text-[11px] font-headings font-black text-success-emerald uppercase bg-success-emerald/5 px-3 py-1 rounded-xl border border-success-emerald/10 tracking-widest tabular-nums">{{ __('messages.fully_deployed') }}</span>
                      @else
                      <span class="text-[11px] font-headings font-black text-warning-amber uppercase bg-warning-amber/5 px-3 py-1 rounded-xl border border-warning-amber/10 tracking-widest tabular-nums">{{ __('messages.ready_for_deployment') }}</span>
                      @endif
                 </div>
            </div>
        </div>

        @if(session('success'))
        <div class="px-6 py-4 bg-success-emerald/5 border border-success-emerald/10 rounded-3xl flex items-center gap-5 animate-in slide-in-from-top-2 duration-300 shadow-sm shrink-0">
             <div class="w-10 h-10 rounded-xl bg-success-emerald/10 flex items-center justify-center shrink-0">
                <i data-lucide="check-circle" class="w-6 h-6 text-success-emerald"></i>
             </div>
              <div>
                <span class="text-[12px] font-geist font-bold text-success-emerald uppercase tracking-tight block leading-none mb-1">{{ __('messages.deployment_successful') }}</span>
                <span class="text-[10px] font-geist font-medium text-success-emerald/60">{{ __('messages.radius_orchestration_active') }}</span>
              </div>
        </div>
        @endif

        <div class="flex flex-col lg:flex-row gap-6 w-full">
            <!-- Left Panel: Audit Checklist -->
            <div class="xl:flex-[3] lg:flex-[2] flex flex-col gap-6">
                <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden flex flex-col shadow-sm">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between shrink-0">
                        <div class="flex items-center gap-3">
                            <i data-lucide="clipboard-check" class="w-5 h-5 text-slate-900"></i>
                            <h3 class="text-[11px] font-headings font-black text-slate-900 uppercase tracking-[0.2em]">{{ __('messages.configuration_checklist') }}</h3>
                        </div>
                    </div>
                    
                    <!-- VPN Readiness Pre-Check -->
                    <div class="p-6 pb-0">
                        <div class="flex flex-col sm:flex-row items-center justify-between p-5 rounded-3xl bg-brand-indigo/[0.03] border border-brand-indigo/10 shadow-sm relative overflow-hidden group/vpn">
                            <div class="absolute top-0 right-0 p-4 opacity-5 group-hover/vpn:opacity-10 transition-opacity">
                                <i data-lucide="link" class="w-16 h-16 text-brand-indigo -rotate-12"></i>
                            </div>
                            <div class="flex items-center gap-5 relative z-10">
                                <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-brand-indigo shadow-layered-indigo">
                                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="text-[11px] font-headings font-black text-brand-indigo uppercase tracking-widest leading-none mb-1.5">L2TP_GATEWAY_INTEGRITY</h4>
                                    <div class="flex items-center gap-2">
                                        <div class="w-1.5 h-1.5 rounded-full bg-success-emerald animate-pulse shadow-glow-emerald"></div>
                                        <span class="text-[13px] font-geist-mono font-black text-slate-900 tracking-tighter tabular-nums">192.168.100.1</span>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 sm:mt-0 px-4 py-2 bg-success-emerald/10 border border-success-emerald/20 rounded-xl relative z-10">
                                <span class="text-[9px] font-headings font-black text-success-emerald uppercase tracking-widest italic leading-none">VPN_PATH_READY</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <div class="group flex flex-col sm:flex-row items-start sm:items-center gap-6 p-6 rounded-2xl border border-slate-100 bg-slate-50/30 hover:border-brand-indigo/30 hover:bg-white transition-all duration-300 shadow-sm relative">
                            <div class="w-12 h-12 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-brand-indigo shadow-sm shrink-0 group-hover:scale-105 transition-transform">
                                <i data-lucide="database" class="w-6 h-6"></i>
                            </div>
                             <div class="flex-1 min-w-0">
                                <h4 class="text-[12px] font-headings font-black text-slate-900 uppercase tracking-widest mb-1">RADIUS AAA PROTOCOL</h4>
                                <p class="text-[11px] font-geist font-medium text-slate-600 leading-snug break-words">{{ __('messages.radius_aaa_desc') }}</p>
                            </div>
                            <div class="absolute top-4 right-4 sm:relative sm:top-0 sm:right-0 shrink-0">
                                <div class="w-7 h-7 rounded-full border border-brand-indigo/20 flex items-center justify-center bg-white">
                                    <div class="w-2.5 h-2.5 rounded-full bg-brand-indigo animate-pulse"></div>
                                </div>
                            </div>
                        </div>

                        <div class="group flex flex-col sm:flex-row items-start sm:items-center gap-6 p-6 rounded-2xl border border-slate-100 bg-slate-50/30 hover:border-warning-amber/30 hover:bg-white transition-all duration-300 shadow-sm relative">
                            <div class="w-12 h-12 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-warning-amber shadow-sm shrink-0 group-hover:scale-105 transition-transform">
                                <i data-lucide="activity" class="w-6 h-6"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-[12px] font-headings font-black text-slate-900 uppercase tracking-widest mb-1">NETWATCH FAILOVER DAEMON</h4>
                                <p class="text-[11px] font-geist font-medium text-slate-600 leading-snug break-words">{{ __('messages.netwatch_desc') }}</p>
                            </div>
                            <div class="absolute top-4 right-4 sm:relative sm:top-0 sm:right-0 shrink-0">
                                <div class="w-7 h-7 rounded-full border border-warning-amber/20 flex items-center justify-center bg-white">
                                    <div class="w-2.5 h-2.5 rounded-full bg-warning-amber animate-pulse"></div>
                                </div>
                            </div>
                        </div>

                        <div class="group flex flex-col sm:flex-row items-start sm:items-center gap-6 p-6 rounded-2xl border border-slate-100 bg-slate-50/30 hover:border-success-emerald/30 hover:bg-white transition-all duration-300 shadow-sm relative">
                            <div class="w-12 h-12 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-success-emerald shadow-sm shrink-0 group-hover:scale-105 transition-transform">
                                <i data-lucide="tag" class="w-6 h-6"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-[12px] font-headings font-black text-slate-900 uppercase tracking-widest mb-1">ENTITY TAGGING ORCHESTRATION</h4>
                                <p class="text-[11px] font-geist font-medium text-slate-600 leading-snug break-words">{{ __('messages.tagging_desc') }}</p>
                            </div>
                            <div class="absolute top-4 right-4 sm:relative sm:top-0 sm:right-0 shrink-0">
                                <div class="w-7 h-7 rounded-full border border-success-emerald/20 flex items-center justify-center bg-white">
                                    <div class="w-2.5 h-2.5 rounded-full bg-success-emerald animate-pulse"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sticky Deploy Footer (Always Accessible Action) -->
                    <div class="sticky bottom-0 bg-white border-t border-slate-100 p-8 flex flex-col gap-6 z-20 shadow-[0_-4px_20px_-10px_rgba(0,0,0,0.05)]">
                        <form action="{{ route('admin.mikrotik.sync.finalize.deploy') }}" method="POST">
                            @csrf
                            <input type="hidden" name="router_id" value="{{ $router_id }}">
                            <div class="flex flex-col gap-6">
                                <div class="flex items-start gap-4 p-4 rounded-2xl bg-danger-rose/[0.03] border border-danger-rose/10 group">
                                    <i data-lucide="alert-octagon" class="w-5 h-5 text-danger-rose shrink-0 mt-0.5 group-hover:animate-bounce"></i>
                                    <p class="text-[10px] font-geist font-bold text-danger-rose italic leading-normal uppercase tracking-widest">{{ __('messages.finalization_warning') }}</p>
                                </div>
                                <button type="submit" @click="loading = true" class="w-full relative group/btn overflow-hidden cursor-pointer active:scale-95 transition-all">
                                    <div class="absolute inset-0 bg-success-emerald translate-y-full group-hover/btn:translate-y-0 transition-transform duration-500 ease-out"></div>
                                    <div class="relative bg-success-emerald text-white rounded-2xl py-5 px-10 flex items-center justify-center gap-4 border border-success-emerald/10 shadow-glow-emerald group-hover/btn:border-transparent transition-all">
                                        <span class="text-[13px] font-outfit font-black uppercase italic tracking-[0.25em] group-hover/btn:text-white transition-colors">EXECUTE_FINALIZATION</span>
                                        <div class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center group-hover/btn:rotate-12 group-hover/btn:bg-white transition-all">
                                            <i data-lucide="rocket" class="w-4 h-4 text-white group-hover/btn:text-success-emerald fill-current"></i>
                                        </div>
                                    </div>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Panel: Strategic Tips (Clean Design) -->
            <div class="xl:flex-[2] lg:flex-[1.5] flex flex-col gap-6">
                 <div class="bg-white border border-slate-200 rounded-3xl p-8 flex flex-col gap-6 shadow-sm group hover:border-brand-indigo/30 transition-all">
                     <div class="flex items-center gap-4">
                          <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo shadow-inner-sm">
                              <i data-lucide="help-circle" class="w-5 h-5"></i>
                          </div>
                          <h3 class="text-[10px] font-black text-slate-900 uppercase tracking-[0.2em] italic">{{ __('messages.why_netwatch') }}</h3>
                     </div>
                     <p class="text-[12px] font-geist font-medium text-slate-600 italic leading-relaxed">
                          {{ __('messages.netwatch_tip') }}
                     </p>
                 </div>

                 <div class="bg-white border border-slate-200 rounded-3xl p-8 flex flex-col gap-6 shadow-sm group hover:border-success-emerald/30 transition-all">
                     <div class="flex items-center gap-4">
                          <div class="w-10 h-10 rounded-xl bg-success-emerald/5 border border-success-emerald/10 flex items-center justify-center text-success-emerald shadow-inner-sm">
                              <i data-lucide="tag" class="w-5 h-5"></i>
                          </div>
                          <h3 class="text-[10px] font-black text-slate-900 uppercase tracking-[0.2em] italic">{{ __('messages.auto_tagging') }}</h3>
                     </div>
                     <p class="text-[12px] font-geist font-medium text-slate-600 italic leading-relaxed">
                          {{ __('messages.tagging_tip') }}
                     </p>
                 </div>

                 @if($finalized)
                 <div class="bg-success-emerald/5 border border-success-emerald/10 rounded-3xl p-8 flex items-center justify-between group hover:bg-success-emerald/10 transition-all cursor-pointer shadow-sm ring-1 ring-success-emerald/5">
                     <div class="flex flex-col gap-1">
                          <span class="text-[11px] font-black text-success-emerald uppercase italic tracking-[0.2em] block">{{ __('messages.nas_secured') }}</span>
                          <span class="text-[9px] font-geist font-medium text-success-emerald/60 italic leading-none uppercase tracking-widest">Identity security established</span>
                     </div>
                     <i data-lucide="shield-check" class="w-6 h-6 text-success-emerald group-hover:scale-110 transition-transform"></i>
                 </div>
                 @endif

            </div>
        </div>
    </div>
</div>
@endsection
