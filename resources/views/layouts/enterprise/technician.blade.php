@extends('layouts.enterprise.base')

@section('content')
<div class="flex min-h-screen bg-slate-50 text-saas-text-body font-plus-jakarta selection:bg-brand-indigo/10 selection:text-brand-indigo">
    <!-- Desktop Side Navigation Rail — Eugine Light -->
    <aside class="hidden lg:flex flex-col w-28 bg-white border-r border-slate-200/60 py-12 items-center justify-between sticky top-0 h-screen shadow-sm group/sidebar">
        <div class="flex flex-col items-center gap-14">
            <!-- Brand Hub -->
            <div class="w-14 h-14 rounded-[1.5rem] bg-brand-indigo flex items-center justify-center shadow-layered-indigo group hover:rotate-6 transition-all duration-500 scale-110">
                <i data-lucide="wrench" class="w-7 h-7 text-white"></i>
            </div>
            
            <nav class="flex flex-col gap-8">
                <x-enterprise.nav-item 
                    route="technician.dashboard" 
                    icon="layout-dashboard" 
                    label="COMMAND" 
                    :active="request()->routeIs('technician.dashboard')" 
                />
                <x-enterprise.nav-item 
                    route="technician.installations" 
                    icon="user-plus" 
                    label="PROVISION" 
                    :active="request()->routeIs('technician.installations')" 
                />
                <x-enterprise.nav-item 
                    route="technician.repairs" 
                    icon="activity" 
                    label="TRIAGE" 
                    :active="request()->routeIs('technician.repairs')" 
                />
                <x-enterprise.nav-item 
                    route="technician.tasks" 
                    icon="clipboard-list" 
                    label="MATRIX" 
                    :active="request()->routeIs('technician.tasks')" 
                />
                <x-enterprise.nav-item 
                    route="technician.map" 
                    icon="map" 
                    label="GNSS_MAP" 
                    :active="request()->routeIs('technician.map')" 
                />
            </nav>
        </div>

        <div class="flex flex-col gap-8 items-center">
            <a href="{{ route('technician.profile') }}" 
               class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-300 group relative {{ request()->routeIs('technician.profile') ? 'bg-brand-indigo/10 text-brand-indigo' : 'text-slate-400 hover:text-brand-indigo hover:bg-slate-50' }}">
                <i data-lucide="user-cog" class="w-5 h-5"></i>
            </a>
            
            <form action="{{ route('technician.logout') }}" method="POST" class="opacity-40 hover:opacity-100 transition-opacity">
                @csrf
                <button type="submit" class="w-12 h-12 rounded-2xl flex items-center justify-center text-danger-rose hover:bg-danger-rose/5 transition-all">
                    <i data-lucide="power" class="w-5 h-5"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-grow flex flex-col min-w-0 pb-24 lg:pb-0">
        <!-- Top Tactical Header -->
        <header class="h-20 lg:h-24 bg-white/80 backdrop-blur-xl flex items-center justify-between px-8 lg:px-14 sticky top-0 z-40 border-b border-slate-200/60 shadow-sm">
            <!-- Mobile Brand Pulse -->
            <div class="flex items-center gap-5 lg:hidden">
                <div class="w-12 h-12 rounded-2xl bg-brand-indigo flex items-center justify-center shadow-layered-indigo">
                    <i data-lucide="wrench" class="w-6 h-6 text-white"></i>
                </div>
                <div class="flex flex-col leading-none">
                    <span class="text-[13px] font-plus-jakarta font-black uppercase tracking-tighter text-saas-text-heading">FIELD<span class="text-brand-indigo">_OPS</span></span>
                    <span class="text-[9px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-1">Technician_Node</span>
                </div>
            </div>
            
            <!-- Desktop Strategic Title -->
            <div class="hidden lg:block">
                <div class="flex items-center gap-4 py-2 px-4 bg-slate-50 border border-slate-200 rounded-full">
                    <div class="w-2.5 h-2.5 bg-success-emerald rounded-full animate-pulse shadow-glow-emerald"></div>
                    <span class="text-[10px] font-montserrat font-black text-slate-500 uppercase tracking-[0.2em] leading-none">@yield('page-title', 'Operation Center') — Synchronized</span>
                </div>
            </div>

            <!-- Global Strategic Actions -->
            <div class="flex items-center gap-6">
                <!-- Unit Search Diagnostic Tool -->
                <button class="hidden md:flex items-center gap-4 px-6 py-3.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-2xl hover:bg-brand-indigo/10 transition-all group">
                    <i data-lucide="scan-eye" class="w-4.5 h-4.5 text-brand-indigo group-hover:scale-110 transition-transform duration-300"></i>
                    <span class="text-[10px] font-montserrat font-black uppercase tracking-widest text-brand-indigo leading-none">Diagnostic_Search</span>
                </button>

                <!-- Profile Node -->
                <div class="flex items-center gap-5 pl-8 border-l border-slate-100">
                    <div class="text-right hidden lg:block leading-none">
                        <p class="text-[11px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight">{{ auth()->user()->name ?? 'Op_Agent' }}</p>
                        <p class="text-[9px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-2 leading-none">TECH_LVL_1</p>
                    </div>
                    <div class="h-12 w-12 rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm p-1">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Tech') }}&background=f8fafc&color=4f46e5&bold=true&rounded=true" 
                             class="w-full h-full rounded-xl object-cover" alt="Node Avatar">
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Strategic Content -->
        <div class="p-6 lg:p-14 max-w-[1600px] mx-auto w-full">
            @yield('technician-content')
        </div>
    </main>

    <!-- Mobile Tactical Bottom Navigation -->
    <nav class="lg:hidden fixed bottom-8 left-8 right-8 h-20 bg-white/95 backdrop-blur-2xl border border-slate-200/60 rounded-[2.5rem] flex items-center justify-around px-4 z-50 shadow-premium">
        <x-mobile-nav-item 
            icon="layout-dashboard" 
            label="CMD" 
            active="{{ request()->routeIs('technician.dashboard') }}" 
            url="{{ route('technician.dashboard') }}" 
            class="scale-90"
        />
        <x-mobile-nav-item 
            icon="user-plus" 
            label="OPS" 
            active="{{ request()->routeIs('technician.installations') }}" 
            url="{{ route('technician.installations') }}" 
            class="scale-90"
        />
        <x-mobile-nav-item 
            icon="activity" 
            label="TRG" 
            active="{{ request()->routeIs('technician.repairs') }}" 
            url="{{ route('technician.repairs') }}" 
            class="scale-90"
        />
        <x-mobile-nav-item 
            icon="map" 
            label="MAP" 
            active="{{ request()->routeIs('technician.map') }}" 
            url="{{ route('technician.map') }}" 
            class="scale-90"
        />
    </nav>
</div>

<!-- Alpine.js Global State for Technical Views (Signals/Syncing) -->
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.store('techOps', {
            isSyncing: false,
            lastSync: new Date().toLocaleTimeString(),
            triggerSync() {
                this.isSyncing = true;
                setTimeout(() => {
                    this.isSyncing = false;
                    this.lastSync = new Date().toLocaleTimeString();
                }, 1500);
            }
        })
    })
</script>

<x-enterprise.toast />
@endsection
