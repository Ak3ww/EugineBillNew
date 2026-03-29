@extends('layouts.enterprise.admin')

@section('page-title', 'Service Optimization')
@section('title', 'Service Refactoring: ' . $package->name)

@section('topbar-stats')
    <x-enterprise.back-button :route="route('admin.packages.index')" />
@endsection

@section('topbar-actions')
    <x-enterprise.button form="editForm" type="submit" variant="primary" size="sm" class="h-9 px-6 shadow-glow-indigo font-black uppercase tracking-widest text-[9px]">
        <i data-lucide="refresh-cw" class="w-3.5 h-3.5 mr-2"></i> COMMIT_STATE
    </x-enterprise.button>
@endsection

@section('content')
<div class="max-w-5xl mx-auto space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    

    <!-- The Refactoring Interface -->
    <form action="{{ route('admin.packages.update', $package) }}" method="POST" class="space-y-8" id="editForm">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-8">
            <!-- Core Geometry (Left) -->
            <div class="xl:col-span-8 space-y-8">
                <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-10">
                    <div class="flex items-center gap-4 mb-10">
                        <div class="w-11 h-11 rounded-2xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                            <i data-lucide="settings-2" class="w-5 h-5" style="stroke-width: 1.5"></i>
                        </div>
                        <div class="space-y-0.5">
                            <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Service Geometry</h3>
                            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">PRIMARY_PROVISION_PARAMS</p>
                        </div>
                    </div>

                    <div class="space-y-8">
                        <x-enterprise.form-group label="Service Mnemonic (Unique Identity)" name="name">
                            <x-enterprise.input name="name" :value="old('name', $package->name)" required placeholder="e.g. ULTRA_STREAM_100M" />
                        </x-enterprise.form-group>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <x-enterprise.form-group label="Throughput Allocation (MBPS)" name="speed">
                                <x-enterprise.input type="number" name="speed" :value="old('speed', $package->speed)" placeholder="100" class="font-geist font-black italic" />
                            </x-enterprise.form-group>
                            <x-enterprise.form-group label="Base Settlement Value (IDR)" name="price">
                                <x-enterprise.input type="number" name="price" :value="old('price', $package->price)" required placeholder="150000" class="font-geist font-black italic" />
                            </x-enterprise.form-group>
                        </div>

                        <x-enterprise.form-group label="Service Technical Metadata" name="description">
                            <textarea name="description" rows="4" placeholder="Elaborate on service constraints or unique selling propositions..." 
                                      class="w-full bg-slate-50 border border-slate-200 rounded-[2rem] px-8 py-6 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all resize-none shadow-sm/soft">{{ old('description', $package->description) }}</textarea>
                        </x-enterprise.form-group>
                    </div>
                </x-enterprise.premium-card>

                <!-- Technical Advanced Matrix -->
                <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-10">
                    <div class="flex items-center gap-4 mb-10">
                        <div class="w-11 h-11 rounded-2xl bg-warning-amber/5 flex items-center justify-center border border-warning-amber/10 text-warning-amber">
                            <i data-lucide="zap" class="w-5 h-5" style="stroke-width: 1.5"></i>
                        </div>
                        <div class="space-y-0.5">
                            <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Network Logic</h3>
                            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">EDGE_SYNCHRONIZATION_LAYER</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <x-enterprise.form-group label="Fiscal Recovery Rate (%)" name="tax_rate">
                            <x-enterprise.input type="number" name="tax_rate" :value="old('tax_rate', $package->tax_rate)" step="0.01" class="font-geist font-black italic" />
                        </x-enterprise.form-group>
                        <x-enterprise.form-group label="MikroTik Queue Profile" name="pppoe_profile">
                            <x-enterprise.input name="pppoe_profile" :value="old('pppoe_profile', $package->pppoe_profile)" placeholder="100MBPS_PROFILE" class="font-geist font-black uppercase italic" />
                        </x-enterprise.form-group>
                    </div>
                </x-enterprise.premium-card>
            </div>

            <!-- Side Strategy (Right) -->
            <div class="xl:col-span-4 space-y-8">
                <!-- Status & Commitment -->
                <x-enterprise.premium-card class="bg-brand-indigo/[0.02] border-brand-indigo/10 shadow-layered-indigo/10 p-10 relative overflow-hidden group">
                    <i data-lucide="shield-check" class="absolute -right-6 -top-6 w-32 h-32 text-brand-indigo opacity-[0.03] group-hover:opacity-[0.05] transition-opacity"></i>
                    
                    <div class="space-y-10 relative z-10">
                        <div>
                            <p class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.3em] italic leading-none mb-6">Service State</p>
                            <label class="relative flex items-center gap-4 cursor-pointer p-6 bg-white border border-slate-200 rounded-[2.5rem] hover:shadow-layered transition-all active:scale-95">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $package->is_active) ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-14 h-7 bg-slate-100 rounded-full peer peer-checked:bg-success-emerald transition-all after:content-[''] after:absolute after:top-1.5 after:left-1.5 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-7 shadow-inner"></div>
                                <span class="text-[11px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">PROVISIONING_ON</span>
                            </label>
                        </div>

                    </div>
                </x-enterprise.premium-card>

                <!-- Impact Insight -->
                <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-10">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-300 border border-slate-200">
                            <i data-lucide="users" class="w-5 h-5" style="stroke-width: 1.5"></i>
                        </div>
                        <h4 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic">Asset Exposure</h4>
                    </div>
                    
                    <div class="p-6 bg-slate-50/50 rounded-3xl border border-slate-100">
                        <p class="text-[9px] font-outfit font-black text-slate-400 uppercase tracking-widest italic leading-none mb-3">Linked Active Nodes</p>
                        <p class="text-3xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums leading-none">{{ $package->customers()->count() }}</p>
                    </div>

                    <div class="mt-8 space-y-4">
                        <div class="flex items-start gap-3">
                            <i data-lucide="info" class="w-4 h-4 text-brand-indigo shrink-0 mt-0.5"></i>
                            <p class="text-[10px] font-outfit font-medium text-saas-text-muted leading-relaxed italic opacity-80">
                                Modification to throughput limits will trigger Interim-Update signals to all active PPPoE sessions. Node re-authentication might occur.
                            </p>
                        </div>
                    </div>
                </x-enterprise.premium-card>
            </div>
        </div>
    </form>
</div>
@endsection
