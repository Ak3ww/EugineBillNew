@extends('layouts.enterprise.technician')

@section('title', 'Incident Management — EugineBill')
@section('page-title', 'Pusat Perbaikan Gangguan')

@section('technician-content')
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-danger-rose/5 border border-danger-rose/10 rounded-full">
                <span class="text-[10px] font-montserrat font-black text-danger-rose uppercase tracking-[0.2em]">Real-time Incident Response</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase leading-none">Pusat<br><span class="text-danger-rose">Perbaikan</span></h1>
            <p class="text-[11px] font-montserrat font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 leading-none">
                List of nodes with active connection anomalies
            </p>
        </div>
        <div class="flex items-center gap-4">
            <div class="px-6 py-4 bg-danger-rose/5 border border-danger-rose/10 rounded-2xl flex items-center gap-3">
                <span class="w-2.5 h-2.5 bg-danger-rose rounded-full animate-pulse"></span>
                <span class="text-[10px] font-montserrat font-black text-danger-rose uppercase tracking-widest leading-none">{{ count($repairs ?? []) }} TOTAL_INCIDENTS</span>
            </div>
        </div>
    </div>

    <!-- Repairs Grid -->
    <div class="grid grid-cols-1 gap-8 animate-in" style="animation-delay: 0.1s">
        @forelse($repairs ?? [] as $customer)
        <x-enterprise.premium-card class="p-8 lg:p-10 flex flex-col lg:flex-row items-center justify-between gap-10 group hover:border-danger-rose/30 transition-all border-l-4 border-l-danger-rose border-slate-200/60 shadow-sm/soft">
            <div class="flex flex-col lg:flex-row items-center gap-10 w-full lg:w-auto text-center lg:text-left">
                <!-- Status Icon -->
                <div class="relative shrink-0">
                    <div class="w-20 h-20 lg:w-24 lg:h-24 rounded-[2rem] bg-danger-rose/5 border border-danger-rose/10 flex items-center justify-center text-danger-rose group-hover:bg-danger-rose group-hover:text-white transition-all duration-500 shadow-inner/soft">
                        <i data-lucide="wrench" class="w-10 h-10"></i>
                    </div>
                </div>

                <!-- Info -->
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4">
                        <h2 class="text-2xl font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight">{{ $customer->name }}</h2>
                        <span class="text-[10px] bg-danger-rose/5 text-danger-rose px-4 py-1.5 rounded-xl font-plus-jakarta font-black border border-danger-rose/10 tracking-widest uppercase">DOWNTIME_DETECTED</span>
                    </div>
                    <div class="flex items-center justify-center lg:justify-start gap-4">
                        <div class="w-6 h-6 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center">
                            <i data-lucide="map-pin" class="w-3 h-3 text-slate-400"></i>
                        </div>
                        <p class="text-[11px] text-saas-text-muted font-montserrat font-bold uppercase tracking-widest opacity-80 decoration-danger-rose/30 underline-offset-4">{{ $customer->address }}</p>
                    </div>
                    <div class="flex items-center justify-center lg:justify-start gap-5 mt-6">
                        <x-enterprise.badge variant="danger" class="!py-2 px-6 !rounded-lg !tracking-widest uppercase">
                             {{ $customer->package->name ?? 'STANDARD_PACK' }}
                        </x-enterprise.badge>
                        <span class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest leading-none flex items-center gap-2">
                            <i data-lucide="clock" class="w-3.5 h-3.5 opacity-50"></i> PING_LOSS: {{ $customer->updated_at->diffForHumans() }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Field Actions -->
            <div class="flex flex-wrap items-center justify-center gap-4 w-full lg:w-auto pt-8 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $customer->phone) }}" target="_blank" 
                   class="flex items-center gap-4 px-8 py-5 bg-success-emerald/5 border border-success-emerald/10 rounded-2xl text-success-emerald hover:bg-success-emerald hover:text-white transition-all group/btn shadow-sm/soft">
                    <i data-lucide="message-circle" class="w-5 h-5 group-hover/btn:scale-110 transition-transform"></i>
                    <span class="text-[10px] font-montserrat font-black uppercase tracking-widest">CONNECT_COMMS</span>
                </a>
                
                <a href="https://maps.google.com/?q={{ $customer->latitude }},{{ $customer->longitude }}" target="_blank"
                   class="flex items-center gap-4 px-8 py-5 bg-white border border-slate-200 rounded-2xl text-slate-400 hover:bg-slate-50 hover:text-brand-indigo hover:border-brand-indigo/30 transition-all group/btn shadow-sm/soft">
                    <i data-lucide="navigation" class="w-5 h-5 group-hover/btn:scale-110 transition-transform"></i>
                    <span class="text-[10px] font-montserrat font-black uppercase tracking-widest">DEPLOY_NAV</span>
                </a>

                <a href="#" class="w-16 h-16 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-slate-400 hover:text-white hover:bg-danger-rose hover:border-danger-rose transition-all shadow-sm/soft active:scale-95 group/add">
                    <i data-lucide="plus" class="w-7 h-7 group-hover/add:scale-110 transition-transform"></i>
                </a>
            </div>
        </x-enterprise.premium-card>
        @empty
        <div class="py-48 text-center space-y-8 grayscale opacity-60 bg-slate-50 rounded-[4rem] border border-dashed border-slate-200">
            <div class="w-24 h-24 bg-white rounded-[3rem] flex items-center justify-center mx-auto text-success-emerald border border-slate-200 shadow-inner/soft">
                <i data-lucide="shield-check" class="w-12 h-12"></i>
            </div>
            <div>
                <h3 class="text-3xl font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tighter leading-none">System_Clear</h3>
                <p class="text-[11px] text-saas-text-muted font-montserrat font-bold uppercase tracking-[0.3em] mt-6 opacity-70">Zero tactical deployment packets awaiting evaluation in your sector.</p>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Interface Paginator Hub -->
    @if(isset($repairs) && $repairs->hasPages())
    <div class="pt-12 px-4">
        {{ $repairs->links() }}
    </div>
    @endif
</div>
@endsection
