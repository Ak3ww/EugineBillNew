@extends('layouts.enterprise.admin')

@section('title', 'Price Settings')
@section('page-title', 'Voucher Prices')

@section('content')
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Price List</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Pricing<br><span class="text-brand-indigo">Settings</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Configure your voucher prices and agent commissions.
            </p>
        </div>
        <div class="flex items-center gap-4">
            <x-enterprise.button :route="route('admin.vouchers.index')" variant="secondary" size="lg" class="px-8 py-5 shadow-sm/soft italic">
                <i data-lucide="arrow-left" class="w-5 h-5 mr-3"></i> {{ __('messages.back') }}
            </x-enterprise.button>
            <x-enterprise.button :route="route('admin.vouchers.pricing.create')" variant="brand" size="lg" class="px-10 py-5 shadow-layered-indigo italic">
                <i data-lucide="plus" class="w-5 h-5 mr-3"></i> New Price
            </x-enterprise.button>
        </div>
    </div>

    @if($pricings->isEmpty())
    <!-- Strategic Empty State -->
    <div class="py-32 text-center bg-slate-50 border-2 border-dashed border-slate-200 rounded-[5rem] overflow-hidden relative group">
        <div class="w-24 h-24 bg-white border border-slate-100 rounded-[3rem] flex items-center justify-center mx-auto mb-8 shadow-inner/soft group-hover:scale-110 transition-transform duration-700">
            <i data-lucide="ticket" class="w-12 h-12 text-slate-200"></i>
        </div>
        <h3 class="text-xl font-outfit font-black text-saas-text-heading uppercase tracking-widest italic">No Prices Set</h3>
        <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.2em] mt-3 italic mb-10">No pricing settings found. Please add a new price.</p>
        
        <div class="flex justify-center items-center gap-6">
            <a href="{{ route('admin.vouchers.pricing.create') }}" class="px-12 py-5 bg-brand-indigo text-white font-outfit font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-layered-indigo hover:scale-105 transition-all italic">Add Manually</a>
            <form action="{{ route('admin.vouchers.pricing.seed') }}" method="POST">
                @csrf
                <button type="submit" class="px-12 py-5 bg-success-emerald text-white font-outfit font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-layered-success hover:scale-105 transition-all italic underline decoration-success-emerald/30 underline-offset-4">Seed Sample Data</button>
            </form>
        </div>
        <i data-lucide="scan" class="absolute -right-20 -bottom-20 w-80 h-80 text-brand-indigo opacity-[0.03] pointer-events-none"></i>
    </div>
    @else
    <!-- Pricing Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @foreach($pricings as $pricing)
        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden p-0 group hover:border-brand-indigo/30 transition-all duration-500">
            <div class="p-8">
                <!-- Package Details -->
                <div class="flex items-center justify-between mb-8">
                    <div class="space-y-1">
                        <h3 class="text-xl font-outfit font-black text-saas-text-heading italic uppercase tracking-tight leading-none group-hover:text-brand-indigo transition-colors">{{ $pricing->package_name }}</h3>
                        <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">{{ $pricing->duration }} Hours</p>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                        <x-enterprise.badge :variant="$pricing->is_active ? 'success' : 'neutral'" size="sm" class="italic font-black px-3 uppercase tracking-tighter">
                            {{ $pricing->is_active ? 'Active' : 'Inactive' }}
                        </x-enterprise.badge>
                    </div>
                </div>

                <!-- Price Summary -->
                <div class="space-y-4 mb-10">
                    <div class="p-4 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-between group/row">
                        <span class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic tracking-widest">Customer Price</span>
                        <span class="text-[14px] font-geist font-black text-saas-text-heading tabular-nums italic tracking-tighter">Rp {{ number_format($pricing->customer_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="p-4 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-between group/row">
                        <span class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic tracking-widest">Agent Price</span>
                        <span class="text-[14px] font-geist font-black text-brand-indigo tabular-nums italic tracking-tighter">Rp {{ number_format($pricing->agent_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="p-4 bg-success-emerald/[0.02] border border-success-emerald/5 rounded-2xl flex items-center justify-between group/row">
                        <span class="text-[9px] font-outfit font-bold text-success-emerald uppercase italic tracking-widest">Commission</span>
                        <span class="text-[14px] font-geist font-black text-success-emerald tabular-nums italic tracking-tighter">Rp {{ number_format($pricing->commission_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Edit Price -->
                <form action="{{ route('admin.vouchers.pricing.update') }}" method="POST" class="space-y-6 pt-6 border-t border-slate-100">
                    @csrf
                    <input type="hidden" name="id" value="{{ $pricing->id }}">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-[8px] font-outfit font-black text-slate-400 uppercase tracking-widest italic ml-1">Customer Price</label>
                            <input type="number" name="customer_price" value="{{ $pricing->customer_price }}" class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-4 text-[13px] font-geist font-bold text-saas-text-heading outline-none focus:border-brand-indigo/30 transition-all tabular-nums italic">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[8px] font-outfit font-black text-slate-400 uppercase tracking-widest italic ml-1">Agent Price</label>
                            <input type="number" name="agent_price" value="{{ $pricing->agent_price }}" class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-4 text-[13px] font-geist font-bold text-saas-text-heading outline-none focus:border-brand-indigo/30 transition-all tabular-nums italic">
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label class="text-[8px] font-outfit font-black text-slate-400 uppercase tracking-widest italic ml-1">Commission Amount</label>
                        <input type="number" name="commission_amount" value="{{ $pricing->commission_amount }}" class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-4 text-[13px] font-geist font-bold text-saas-text-heading outline-none focus:border-brand-indigo/30 transition-all tabular-nums italic">
                    </div>

                    <div class="flex items-center justify-between pt-4">
                        <label class="relative flex items-center gap-2 cursor-pointer group/switch">
                            <input type="checkbox" name="is_active" value="1" {{ $pricing->is_active ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-10 h-5 bg-slate-100 rounded-full peer peer-checked:bg-success-emerald transition-all after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:after:translate-x-5 shadow-inner"></div>
                            <span class="text-[9px] font-outfit font-black text-slate-400 uppercase italic tracking-widest group-hover/switch:text-success-emerald transition-colors">Active</span>
                        </label>
                        
                        <button type="submit" class="px-6 py-2.5 bg-brand-indigo text-white font-outfit font-black text-[9px] uppercase tracking-widest rounded-xl shadow-layered-indigo hover:scale-105 transition-all italic active:scale-95">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
            <div class="absolute -right-4 -bottom-4 opacity-[0.02] pointer-events-none group-hover:rotate-12 transition-transform duration-1000">
                <i data-lucide="layers" class="w-32 h-32 text-brand-indigo"></i>
            </div>
        </x-enterprise.premium-card>
        @endforeach
    </div>
    @endif
</div>
@endsection
