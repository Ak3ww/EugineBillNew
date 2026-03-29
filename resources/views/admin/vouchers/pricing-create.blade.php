@extends('layouts.enterprise.admin')

@section('title', 'Add New Price')
@section('page-title', 'Revenue Yield Configuration')

@section('content')
<div class="max-w-4xl mx-auto space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex items-center gap-6 px-2">
        <x-enterprise.button :route="route('admin.vouchers.pricing')" variant="secondary" size="lg" class="w-14 h-14 p-0 flex items-center justify-center rounded-2xl shadow-sm">
            <i data-lucide="arrow-left" class="w-6 h-6"></i>
        </x-enterprise.button>
        <div>
            <h1 class="text-3xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Price<br><span class="text-brand-indigo">Settings</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">Set the selling price and commission for your vouchers.</p>
        </div>
    </div>

    <!-- Provisioning Interface -->
    <form action="{{ route('admin.vouchers.pricing.store') }}" method="POST" class="space-y-10">
        @csrf

        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-10">
            <div class="flex items-center gap-4 mb-10">
                <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo">
                    <i data-lucide="tag" class="w-5 h-5"></i>
                </div>
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Product Details</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <x-enterprise.form-group label="Package Name" name="package_name">
                    <x-enterprise.input name="package_name" value="{{ old('package_name') }}" required placeholder="e.g. VOUCHER_1_HOUR_LINK" class="font-outfit font-black italic uppercase tracking-widest" />
                    <p class="text-[8px] font-outfit font-bold text-slate-400 uppercase tracking-widest mt-2 ml-1 italic opacity-60">The name customers see when buying vouchers.</p>
                </x-enterprise.form-group>

                <x-enterprise.form-group label="Temporal Link Duration (Hours)" name="duration">
                    <x-enterprise.input type="number" name="duration" value="{{ old('duration', 1) }}" required min="1" class="font-geist font-black italic tabular-nums" />
                    <p class="text-[8px] font-outfit font-bold text-slate-400 uppercase tracking-widest mt-2 ml-1 italic opacity-60">Effective duration of the voucher once activated.</p>
                </x-enterprise.form-group>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-10">
            <div class="flex items-center gap-4 mb-10">
                <div class="w-10 h-10 rounded-xl bg-success-emerald/5 border border-success-emerald/10 flex items-center justify-center text-success-emerald">
                    <i data-lucide="banknote" class="w-5 h-5"></i>
                </div>
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Price & Commission</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <x-enterprise.form-group label="Retail Yield (Customer)" name="customer_price">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none text-[9px] font-outfit font-black text-slate-300 italic">RP</div>
                        <input type="number" name="customer_price" value="{{ old('customer_price', 0) }}" required min="0" class="w-full pl-12 pr-6 py-4 bg-slate-50 border border-slate-200 rounded-xl text-[13px] font-geist font-black text-saas-text-heading outline-none focus:border-success-emerald/50 transition-all tabular-nums italic">
                    </div>
                </x-enterprise.form-group>

                <x-enterprise.form-group label="Distribution Yield (Agent)" name="agent_price">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none text-[9px] font-outfit font-black text-slate-300 italic">RP</div>
                        <input type="number" name="agent_price" value="{{ old('agent_price', 0) }}" required min="0" class="w-full pl-12 pr-6 py-4 bg-slate-50 border border-slate-200 rounded-xl text-[13px] font-geist font-black text-saas-text-heading outline-none focus:border-brand-indigo/50 transition-all tabular-nums italic">
                    </div>
                </x-enterprise.form-group>

                <x-enterprise.form-group label="Agent Commission" name="commission_amount">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none text-[9px] font-outfit font-black text-slate-300 italic">RP</div>
                        <input type="number" name="commission_amount" value="{{ old('commission_amount', 0) }}" required min="0" class="w-full pl-12 pr-6 py-4 bg-slate-50 border border-slate-200 rounded-xl text-[13px] font-geist font-black text-saas-text-heading outline-none focus:border-purple-500/50 transition-all tabular-nums italic">
                    </div>
                </x-enterprise.form-group>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-10">
            <x-enterprise.form-group label="Extended Product Metadata (Optional)" name="description">
                <textarea name="description" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-6 text-[13px] font-outfit font-bold text-saas-text-heading outline-none focus:border-brand-indigo/50 transition-all italic placeholder:text-slate-300" placeholder="Optional details about this pricing setup...">{{ old('description') }}</textarea>
            </x-enterprise.form-group>

            <div class="mt-8 flex items-center gap-4">
                <label class="relative flex items-center gap-4 cursor-pointer p-4 bg-slate-50 border border-slate-100 rounded-2xl hover:border-success-emerald/20 transition-all active:scale-95 group">
                    <input type="checkbox" name="is_active" value="1" checked class="sr-only peer">
                    <div class="w-10 h-5 bg-slate-200 rounded-full peer peer-checked:bg-success-emerald transition-all after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:after:translate-x-5 shadow-inner"></div>
                    <span class="text-[10px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">Active Status</span>
                </label>
            </div>
        </x-enterprise.premium-card>

        <div class="flex flex-col md:flex-row items-center justify-between gap-8 pt-6">
            <div class="flex items-center gap-4 bg-white/50 px-6 py-4 rounded-2xl border border-slate-100">
                <i data-lucide="shield-alert" class="w-5 h-5 text-brand-indigo"></i>
                <p class="text-[10px] font-outfit font-bold text-saas-text-muted italic max-w-sm">New prices are immediately active in the system. Please verify all amounts before saving.</p>
            </div>
            
            <button type="submit" class="w-full md:w-auto px-20 py-8 bg-brand-indigo text-white font-outfit font-black text-[12px] uppercase tracking-[0.3em] rounded-[2.5rem] shadow-layered-indigo hover:scale-[1.02] active:scale-95 transition-all italic flex items-center justify-center gap-4 group">
                <i data-lucide="save" class="w-6 h-6 group-hover:scale-110 transition-transform"></i> COMMIT_INITIALIZATION
            </button>
        </div>
    </form>
</div>
@endsection
