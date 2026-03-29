@extends('layouts.enterprise.admin')

@section('title', isset($profile) ? 'Edit Profile' : 'New Profile')
@section('page-title', 'Profile Settings')

@section('content')
<div class="max-w-4xl mx-auto space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex items-center gap-6 px-2">
        <x-enterprise.button :route="route('admin.vouchers.hotspot.profiles')" variant="secondary" size="lg" class="w-14 h-14 p-0 flex items-center justify-center rounded-2xl shadow-sm">
            <i data-lucide="arrow-left" class="w-6 h-6"></i>
        </x-enterprise.button>
        <div>
            <h1 class="text-3xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">
                {{ isset($profile) ? 'Edit' : 'Create' }}<br>
                <span class="text-brand-indigo">{{ isset($profile) ? 'Profile Settings' : 'New Profile' }}</span>
            </h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                {{ isset($profile) ? 'Adjusting bandwidth and connection limits for this profile.' : 'Define new bandwidth and connection rules.' }}
            </p>
        </div>
    </div>

    <!-- Configuration Interface -->
    <form action="{{ isset($profile) ? route('admin.vouchers.hotspot.profiles.update', $profile) : route('admin.vouchers.hotspot.profiles.store') }}" method="POST" class="space-y-10">
        @csrf
        @if(isset($profile)) @method('PUT') @endif

        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-10">
            <div class="flex items-center gap-4 mb-10">
                <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo">
                    <i data-lucide="settings-2" class="w-5 h-5"></i>
                </div>
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Profile Details</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <!-- Profile Identity -->
                <div class="space-y-8">
                    <x-enterprise.form-group label="Profile Name" name="name">
                        <x-enterprise.input name="name" value="{{ old('name', $profile->name ?? '') }}" required placeholder="e.g. 5Mbps Daily" class="font-outfit font-black italic uppercase tracking-widest" />
                        <p class="text-[8px] font-outfit font-bold text-slate-400 uppercase tracking-widest mt-2 ml-1 italic opacity-60">A unique name for this service profile.</p>
                    </x-enterprise.form-group>

                    <x-enterprise.form-group label="Speed Limit" name="rate_limit">
                        <x-enterprise.input name="rate_limit" value="{{ old('rate_limit', $profile->rate_limit ?? '') }}" placeholder="e.g. 1M/5M" class="font-geist font-black italic tracking-widest tabular-nums" />
                        <p class="text-[8px] font-outfit font-bold text-slate-400 uppercase tracking-widest mt-2 ml-1 italic opacity-60">Format: 1M/5M (Upload/Download)</p>
                    </x-enterprise.form-group>
                </div>

                <!-- Temporal & Access Dynamics -->
                <div class="space-y-8">
                    <div class="grid grid-cols-2 gap-6">
                        <x-enterprise.form-group label="Shared Users" name="shared_users">
                            <x-enterprise.input type="number" name="shared_users" value="{{ old('shared_users', $profile->shared_users ?? 1) }}" min="1" class="font-geist font-black italic tabular-nums" />
                        </x-enterprise.form-group>
                        
                        <x-enterprise.form-group label="Session Timeout" name="session_timeout">
                            <x-enterprise.input name="session_timeout" value="{{ old('session_timeout', $profile->session_timeout ?? '') }}" placeholder="e.g. 1h, 1d" class="font-geist font-black italic tabular-nums" />
                        </x-enterprise.form-group>
                    </div>

                    <x-enterprise.form-group label="Validity Period" name="validity">
                        <x-enterprise.input name="validity" value="{{ old('validity', $profile->validity ?? '') }}" placeholder="e.g. 7d, 30d" class="font-geist font-black italic tabular-nums" />
                        <p class="text-[8px] font-outfit font-bold text-slate-400 uppercase tracking-widest mt-2 ml-1 italic opacity-60">How long the account remains active after first use.</p>
                    </x-enterprise.form-group>
                </div>
            </div>
        </x-enterprise.premium-card>

        <!-- Pricing Settings -->
        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-10">
            <div class="flex items-center gap-4 mb-10">
                <div class="w-10 h-10 rounded-xl bg-success-emerald/5 border border-success-emerald/10 flex items-center justify-center text-success-emerald">
                    <i data-lucide="banknote" class="w-5 h-5"></i>
                </div>
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Member Prices</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <x-enterprise.form-group label="Customer Price" name="price">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none text-[10px] font-outfit font-black text-slate-300 italic uppercase">RP</div>
                        <input type="number" name="price" value="{{ old('price', $profile->price ?? 0) }}" min="0" class="w-full pl-14 pr-8 py-5 bg-slate-50 border border-slate-200 rounded-[1.5rem] text-[13px] font-geist font-black text-saas-text-heading outline-none focus:border-success-emerald/50 transition-all tabular-nums italic">
                    </div>
                </x-enterprise.form-group>

                <x-enterprise.form-group label="Agent Price" name="agent_price">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none text-[10px] font-outfit font-black text-slate-300 italic uppercase">RP</div>
                        <input type="number" name="agent_price" value="{{ old('agent_price', $profile->agent_price ?? 0) }}" min="0" class="w-full pl-14 pr-8 py-5 bg-slate-50 border border-slate-200 rounded-[1.5rem] text-[13px] font-geist font-black text-saas-text-heading outline-none focus:border-brand-indigo/50 transition-all tabular-nums italic">
                    </div>
                </x-enterprise.form-group>
            </div>
        </x-enterprise.premium-card>

        <!-- Save Actions -->
        <x-enterprise.premium-card class="bg-slate-50 border-slate-200/60 shadow-inner/soft p-10">
            <div class="flex flex-col md:flex-row items-center gap-10">
                <div class="space-y-4 flex-1">
                    <h4 class="text-[11px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em] italic leading-none">Sync Settings</h4>
                    <p class="text-[10px] font-outfit font-bold text-saas-text-muted italic leading-relaxed opacity-70">Define the automated synchronization behavior. Saving will update the profile on your Mikrotik router.</p>
                </div>
                <div class="flex flex-wrap items-center gap-6">
                    <label class="relative flex items-center gap-4 cursor-pointer p-5 bg-white border border-slate-200 rounded-[2rem] hover:shadow-layered transition-all active:scale-95 group">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $profile->is_active ?? true) ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-12 h-6 bg-slate-100 rounded-full peer peer-checked:bg-success-emerald transition-all after:content-[''] after:absolute after:top-1.5 after:left-1.5 after:bg-white after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:after:translate-x-6 shadow-inner"></div>
                        <span class="text-[11px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">Active Status</span>
                    </label>
                    <label class="relative flex items-center gap-4 cursor-pointer p-5 bg-white border border-slate-200 rounded-[2rem] hover:shadow-layered transition-all active:scale-95 group">
                        <input type="checkbox" name="sync_to_mikrotik" value="1" checked class="sr-only peer">
                        <div class="w-12 h-6 bg-slate-100 rounded-full peer peer-checked:bg-brand-indigo transition-all after:content-[''] after:absolute after:top-1.5 after:left-1.5 after:bg-white after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:after:translate-x-6 shadow-inner"></div>
                        <span class="text-[11px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">Auto Sync</span>
                    </label>
                </div>
            </div>
        </x-enterprise.premium-card>

        <!-- Form Submission -->
        <div class="flex flex-col md:flex-row items-center justify-between gap-8 pt-6">
            <div class="flex items-center gap-4 bg-white/50 px-6 py-4 rounded-2xl border border-slate-100">
                <i data-lucide="shield-check" class="w-5 h-5 text-success-emerald"></i>
                <p class="text-[10px] font-outfit font-bold text-saas-text-muted italic max-w-sm">Saving will update the profile rules on your Mikrotik router. Active users will remain connected but subject to new limits.</p>
            </div>
            
            <button type="submit" class="w-full md:w-auto px-20 py-8 bg-brand-indigo text-white font-outfit font-black text-[12px] uppercase tracking-[0.3em] rounded-[2.5rem] shadow-layered-indigo hover:scale-[1.02] active:scale-95 transition-all italic flex items-center justify-center gap-4 group">
                <i data-lucide="cpu" class="w-6 h-6 group-hover:rotate-12 transition-transform duration-500"></i> {{ isset($profile) ? 'Save Profile' : 'Create Profile' }}
            </button>
        </div>
    </form>
</div>
@endsection
