@extends('layouts.enterprise.base')

@section('content')
<div class="flex min-h-screen bg-slate-50 text-saas-text-body font-plus-jakarta selection:bg-brand-indigo/10 selection:text-brand-indigo">
    <!-- Desktop Side Navigation Rail — Eugine Light (Collector Variant) -->
    <aside class="hidden lg:flex flex-col w-28 bg-white border-r border-slate-200/60 py-12 items-center justify-between sticky top-0 h-screen shadow-sm group/sidebar">
        <div class="flex flex-col items-center gap-14">
            <!-- Brand Hub (Collector/Settlement Pulse) -->
            <div class="w-14 h-14 rounded-[1.5rem] bg-brand-indigo flex items-center justify-center shadow-layered-indigo group hover:rotate-6 transition-all duration-500 scale-110">
                <i data-lucide="hand-coins" class="w-7 h-7 text-white"></i>
            </div>
            
            <nav class="flex flex-col gap-8">
                <x-enterprise.nav-item 
                    route="collector.dashboard" 
                    icon="layout-dashboard" 
                    label="COMMAND" 
                    :active="request()->routeIs('collector.dashboard')" 
                />
                <x-enterprise.nav-item 
                    route="collector.invoices" 
                    icon="file-search" 
                    label="LEDGER" 
                    :active="request()->routeIs('collector.invoices')" 
                />
                <x-enterprise.nav-item 
                    route="collector.collect" 
                    icon="wallet" 
                    label="SETTLE" 
                    :active="request()->routeIs('collector.collect')" 
                />
                <x-enterprise.nav-item 
                    route="collector.history" 
                    icon="history" 
                    label="AUDIT" 
                    :active="request()->routeIs('collector.history')" 
                />
            </nav>
        </div>

        <div class="flex flex-col gap-8 items-center">
            <a href="{{ route('collector.profile') }}" 
               class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-300 group relative {{ request()->routeIs('collector.profile') ? 'bg-brand-indigo/10 text-brand-indigo' : 'text-slate-400 hover:text-brand-indigo hover:bg-slate-50' }}">
                <i data-lucide="user-cog" class="w-5 h-5"></i>
            </a>
            
            <form action="{{ route('collector.logout') }}" method="POST" class="opacity-40 hover:opacity-100 transition-opacity">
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
                    <i data-lucide="hand-coins" class="w-6 h-6 text-white"></i>
                </div>
                <div class="flex flex-col leading-none">
                    <span class="text-[13px] font-plus-jakarta font-black uppercase tracking-tighter text-saas-text-heading">REVN<span class="text-brand-indigo">_COLL</span></span>
                    <span class="text-[9px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-1">Field_Settlement</span>
                </div>
            </div>
            
            <!-- Desktop Strategic Title -->
            <div class="hidden lg:block">
                <div class="flex items-center gap-4 py-2 px-4 bg-slate-50 border border-slate-200 rounded-full">
                    <div class="w-2.5 h-2.5 bg-success-emerald rounded-full animate-pulse shadow-glow-emerald"></div>
                    <span class="text-[10px] font-montserrat font-black text-slate-500 uppercase tracking-[0.2em] leading-none">@yield('page-title', 'Collection Center') — Node_Synchronized</span>
                </div>
            </div>

            <!-- Global Revenue / Strategic Actions -->
            <div class="flex items-center gap-6">
                <!-- Daily Tally Matrix -->
                <div class="hidden md:flex flex-col items-end leading-none mr-4">
                    <p class="text-[8px] font-montserrat font-black text-slate-400 uppercase tracking-[0.2em] mb-1.5">SETTLED_TODAY</p>
                    <p class="text-[16px] font-plus-jakarta font-black text-saas-text-heading tabular-nums text-success-emerald leading-tight">Rp {{ number_format($todayTotal ?? 0, 0, ',', '.') }}</p>
                </div>

                <!-- Profile Node -->
                <div class="flex items-center gap-5 pl-8 border-l border-slate-100">
                    <div class="h-12 w-12 rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm p-1">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Coll') }}&background=f8fafc&color=4f46e5&bold=true&rounded=true" 
                             class="w-full h-full rounded-xl object-cover" alt="Node Avatar">
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Strategic Content -->
        <div class="p-6 lg:p-14 max-w-[1600px] mx-auto w-full">
            @yield('collector-content')
        </div>
    </main>

    <!-- Mobile Tactical Bottom Navigation -->
    <nav class="lg:hidden fixed bottom-8 left-8 right-8 h-20 bg-white/95 backdrop-blur-2xl border border-slate-200/60 rounded-[2.5rem] flex items-center justify-around px-4 z-50 shadow-premium">
        <x-mobile-nav-item 
            icon="layout-dashboard" 
            label="CMD" 
            active="{{ request()->routeIs('collector.dashboard') }}" 
            url="{{ route('collector.dashboard') }}" 
            class="scale-90"
        />
        <x-mobile-nav-item 
            icon="wallet" 
            label="SETL" 
            active="{{ request()->routeIs('collector.collect') }}" 
            url="{{ route('collector.collect') }}" 
            class="scale-90"
        />
        <x-mobile-nav-item 
            icon="file-search" 
            label="LDR" 
            active="{{ request()->routeIs('collector.invoices') }}" 
            url="{{ route('collector.invoices') }}" 
            class="scale-90"
        />
        <x-mobile-nav-item 
            icon="history" 
            label="AUD" 
            active="{{ request()->routeIs('collector.history') }}" 
            url="{{ route('collector.history') }}" 
            class="scale-90"
        />
    </nav>
</div>

<x-enterprise.toast />
@endsection
