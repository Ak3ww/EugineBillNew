@extends('layouts.enterprise.admin')

@section('title', __('messages.voucher_generate'))
@section('page-title', 'Create New Vouchers')

@section('content')
<div class="max-w-4xl mx-auto space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24" x-data="{ 
    voucherType: '{{ request('type', 'online') }}',
    printVouchers: false
}">
    <!-- Premium Header Strategy -->
    <div class="flex items-center gap-6 px-2">
        <x-enterprise.button :route="route('admin.vouchers.index')" variant="secondary" size="lg" class="w-14 h-14 p-0 flex items-center justify-center rounded-2xl shadow-sm">
            <i data-lucide="arrow-left" class="w-6 h-6"></i>
        </x-enterprise.button>
        <div>
            <h1 class="text-3xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Voucher<br><span class="text-brand-indigo">Generation</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">Automated batch creation and system synchronization.</p>
        </div>
    </div>

    <!-- Technical Guidance Matrix -->
    <div class="p-8 bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-[2.5rem] flex items-start gap-6 relative overflow-hidden group shadow-inner/soft">
        <div class="w-12 h-12 bg-white border border-brand-indigo/20 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm relative z-10">
            <i data-lucide="info" class="w-6 h-6"></i>
        </div>
        <div class="space-y-3 relative z-10">
            <h4 class="text-[12px] font-outfit font-black text-brand-indigo uppercase italic tracking-widest leading-none">Sync Options</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-2">
                <div class="space-y-1">
                    <p class="text-[10px] font-outfit font-black text-saas-text-heading uppercase italic">Local Database Only</p>
                    <p class="text-[9px] font-outfit font-bold text-saas-text-muted italic leading-relaxed">Vouchers are saved in the system but not yet pushed to the router.</p>
                </div>
                <div class="space-y-1">
                    <p class="text-[10px] font-outfit font-black text-success-emerald uppercase italic">Instant Router Sync</p>
                    <p class="text-[9px] font-outfit font-bold text-saas-text-muted italic leading-relaxed">Vouchers are immediately active and usable on the network.</p>
                </div>
            </div>
        </div>
        <i data-lucide="cpu" class="absolute -right-8 -top-8 w-40 h-40 text-brand-indigo opacity-[0.03] pointer-events-none group-hover:rotate-12 transition-transform duration-1000"></i>
    </div>

    <!-- Genesis Interface -->
    <form action="{{ route('admin.vouchers.generate.store') }}" method="POST" class="space-y-10">
        @csrf

        <!-- Channel Selection Strategy -->
        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-10">
            <div class="flex items-center gap-4 mb-10">
                <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo">
                    <i data-lucide="layers" class="w-5 h-5"></i>
                </div>
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Select Target System</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <label class="relative group cursor-pointer">
                    <input type="radio" name="type" value="online" x-model="voucherType" class="sr-only">
                    <div class="p-8 border-2 rounded-[2.5rem] transition-all relative overflow-hidden" 
                         :class="voucherType === 'online' ? 'border-brand-indigo bg-brand-indigo/[0.02] shadow-layered' : 'border-slate-100 bg-slate-50/50 grayscale hover:grayscale-0 hover:border-slate-200'">
                        <div class="flex items-center gap-6">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center transition-all bg-white shadow-sm border border-slate-100"
                                 :class="voucherType === 'online' ? 'text-brand-indigo' : 'text-slate-300'">
                                <i data-lucide="shopping-cart" class="w-7 h-7"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-outfit font-black uppercase italic tracking-tight" :class="voucherType === 'online' ? 'text-saas-text-heading' : 'text-slate-400'">Online Sales</h4>
                                <p class="text-[9px] font-outfit font-bold uppercase tracking-widest italic" :class="voucherType === 'online' ? 'text-brand-indigo' : 'text-slate-300'">For automated web purchase</p>
                            </div>
                        </div>
                        <i data-lucide="check-circle" class="absolute right-8 top-1/2 -translate-y-1/2 w-6 h-6 text-brand-indigo opacity-0 transition-all scale-50" :class="voucherType === 'online' && 'opacity-100 scale-100'"></i>
                    </div>
                </label>

                <label class="relative group cursor-pointer">
                    <input type="radio" name="type" value="hotspot" x-model="voucherType" class="sr-only">
                    <div class="p-8 border-2 rounded-[2.5rem] transition-all relative overflow-hidden" 
                         :class="voucherType === 'hotspot' ? 'border-success-emerald bg-success-emerald/[0.02] shadow-layered' : 'border-slate-100 bg-slate-50/50 grayscale hover:grayscale-0 hover:border-slate-200'">
                        <div class="flex items-center gap-6">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center transition-all bg-white shadow-sm border border-slate-100"
                                 :class="voucherType === 'hotspot' ? 'text-success-emerald' : 'text-slate-300'">
                                <i data-lucide="wifi" class="w-7 h-7"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-outfit font-black uppercase italic tracking-tight" :class="voucherType === 'hotspot' ? 'text-saas-text-heading' : 'text-slate-400'">Hotspot System</h4>
                                <p class="text-[9px] font-outfit font-bold uppercase tracking-widest italic" :class="voucherType === 'hotspot' ? 'text-success-emerald' : 'text-slate-300'">Sync directly to Mikrotik</p>
                            </div>
                        </div>
                        <i data-lucide="check-circle" class="absolute right-8 top-1/2 -translate-y-1/2 w-6 h-6 text-success-emerald opacity-0 transition-all scale-50" :class="voucherType === 'hotspot' && 'opacity-100 scale-100'"></i>
                    </div>
                </label>
            </div>
        </x-enterprise.premium-card>

        <!-- Dynamic Configuration Layer -->
        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-10">
            <!-- Online Specifics -->
            <div x-show="voucherType === 'online'" x-cloak class="space-y-10 animate-in fade-in zoom-in-95 duration-500">
                <div class="flex items-center gap-4">
                    <i data-lucide="box" class="w-5 h-5 text-brand-indigo"></i>
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Product Assignment</h3>
                </div>
                <div class="grid grid-cols-1 gap-8">
                    <x-enterprise.form-group label="Pricing Plan" name="pricing_id">
                        <select name="pricing_id" :required="voucherType === 'online'" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-[1.5rem] py-5 px-6 outline-none focus:border-brand-indigo/50 transition-all font-outfit font-black text-[12px] uppercase tracking-widest italic shadow-sm/soft">
                            <option value="">-- Select Pricing Plan --</option>
                            @foreach($pricings as $pricing)
                            <option value="{{ $pricing->id }}">{{ $pricing->package_name }} [Rp {{ number_format($pricing->customer_price, 0, ',', '.') }}]</option>
                            @endforeach
                        </select>
                    </x-enterprise.form-group>
                </div>
            </div>

            <!-- Hotspot Specifics -->
            <div x-show="voucherType === 'hotspot'" x-cloak class="space-y-10 animate-in fade-in zoom-in-95 duration-500">
                <div class="flex items-center gap-4">
                    <i data-lucide="server" class="w-5 h-5 text-success-emerald"></i>
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Network Settings</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <x-enterprise.form-group label="Service Profile" name="profile_id">
                        <select name="profile_id" :required="voucherType === 'hotspot'" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-[1.5rem] py-5 px-6 outline-none focus:border-brand-indigo/50 transition-all font-outfit font-black text-[12px] uppercase tracking-widest italic shadow-sm/soft">
                            <option value="">-- Select Profile --</option>
                            @foreach($hotspotProfiles as $profile)
                            <option value="{{ $profile->id }}">{{ $profile->name }} @if($profile->rate_limit) [{{ $profile->rate_limit }}]@endif</option>
                            @endforeach
                        </select>
                    </x-enterprise.form-group>

                    <x-enterprise.form-group label="Temporary Session Limit" name="limit_uptime">
                        <x-enterprise.input name="limit_uptime" placeholder="e.g. 1h, 3h, 1d" class="font-geist font-black italic tabular-nums" />
                        <p class="text-[8px] font-outfit font-bold text-slate-400 uppercase tracking-widest mt-2 ml-1 italic opacity-60">Null = Default Profile Duration</p>
                    </x-enterprise.form-group>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12 pt-12 border-t border-slate-100">
                <x-enterprise.form-group label="Number of Vouchers" name="quantity">
                    <x-enterprise.input type="number" name="quantity" value="10" min="1" max="1000" required class="font-geist font-black italic tabular-nums" />
                </x-enterprise.form-group>

                <x-enterprise.form-group label="Voucher Prefix" name="prefix">
                    <x-enterprise.input name="prefix" value="VC" maxlength="10" class="uppercase font-geist font-black italic tracking-widest" />
                </x-enterprise.form-group>

                <x-enterprise.form-group label="Code Length" name="length">
                    <x-enterprise.input type="number" name="length" value="6" min="4" max="12" class="font-geist font-black italic tabular-nums" />
                </x-enterprise.form-group>
            </div>
        </x-enterprise.premium-card>

        <!-- Command Execution Layer -->
        <x-enterprise.premium-card x-show="voucherType === 'hotspot'" x-cloak class="bg-slate-50 border-slate-200/60 shadow-inner/soft p-10 animate-in slide-in-from-top-4 duration-500">
            <div class="flex flex-col md:flex-row items-center gap-10">
                <div class="space-y-4 flex-1">
                    <h4 class="text-[11px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em] italic leading-none">Automation Workflow</h4>
                    <p class="text-[10px] font-outfit font-bold text-saas-text-muted italic leading-relaxed opacity-70">Define the automated workflow following code instantiation. Real-time injection ensures zero latency between generation and usability.</p>
                </div>
                <div class="flex flex-wrap items-center gap-6">
                    <label class="relative flex items-center gap-4 cursor-pointer p-5 bg-white border border-slate-200 rounded-[2rem] hover:shadow-layered transition-all active:scale-95 group">
                        <input type="checkbox" name="sync_to_mikrotik" value="1" checked class="sr-only peer">
                        <div class="w-12 h-6 bg-slate-100 rounded-full peer peer-checked:bg-success-emerald transition-all after:content-[''] after:absolute after:top-1.5 after:left-1.5 after:bg-white after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:after:translate-x-6 shadow-inner"></div>
                        <span class="text-[11px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">Auto Sync</span>
                    </label>
                    <label class="relative flex items-center gap-4 cursor-pointer p-5 bg-white border border-slate-200 rounded-[2rem] hover:shadow-layered transition-all active:scale-95 group">
                        <input type="checkbox" name="print_vouchers" value="1" x-model="printVouchers" class="sr-only peer">
                        <div class="w-12 h-6 bg-slate-100 rounded-full peer peer-checked:bg-brand-indigo transition-all after:content-[''] after:absolute after:top-1.5 after:left-1.5 after:bg-white after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:after:translate-x-6 shadow-inner"></div>
                        <span class="text-[11px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">Print After Create</span>
                    </label>
                </div>
            </div>
        </x-enterprise.premium-card>

        <!-- Final Commitment Layer -->
        <div class="flex flex-col md:flex-row items-center justify-between gap-8 pt-6">
            <div class="flex items-center gap-4 bg-white/50 px-6 py-4 rounded-2xl border border-slate-100">
                <i data-lucide="shield-alert" class="w-5 h-5" :class="voucherType === 'hotspot' ? 'text-success-emerald' : 'text-brand-indigo'"></i>
                <p class="text-[10px] font-outfit font-bold text-saas-text-muted italic max-w-sm">Voucher generation will initiate based on selected settings. Please ensure pricing and distribution channel are correct before proceeding.</p>
            </div>
            <button type="submit" class="w-full md:w-auto px-20 py-8 bg-brand-indigo text-white font-outfit font-black text-[12px] uppercase tracking-[0.3em] rounded-[2.5rem] shadow-layered-indigo hover:scale-[1.02] active:scale-95 transition-all italic flex items-center justify-center gap-4 group">
                <i data-lucide="zap" class="w-6 h-6 group-hover:scale-125 transition-transform duration-500"></i> Generate Now
            </button>
        </div>
    </form>
</div>
@endsection
