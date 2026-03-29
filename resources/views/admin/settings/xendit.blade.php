@extends('layouts.enterprise.admin')

@section('title', 'Xendit Gateway: Financial Settlement')
@section('page-title-prefix', 'Payment')
@section('page-title-suffix', 'Integration')

@section('topbar-stats')
    <x-enterprise.back-button route="admin.settings.integrations" />
@endsection

@section('content')
<div class="space-y-12 animate-in fade-in duration-700 pb-24">

    @if(session('success'))
    <div class="p-8 bg-success-emerald/5 border border-success-emerald/10 rounded-[2.5rem] flex items-center gap-6 animate-in zoom-in duration-500">
        <div class="w-14 h-14 bg-white border border-success-emerald/10 rounded-2xl flex items-center justify-center text-success-emerald shadow-sm/soft">
            <i data-lucide="check-circle" class="w-7 h-7"></i>
        </div>
        <div>
            <span class="text-[10px] font-montserrat font-black text-success-emerald uppercase tracking-widest block leading-none mb-1">Parameters Persisted</span>
            <p class="text-[13px] font-montserrat font-extrabold text-saas-text-heading uppercase tracking-tight">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Main Configuration form -->
        <div class="lg:col-span-2">
            <x-enterprise.premium-card class="p-10 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase mb-10 flex items-center gap-3">
                    <i data-lucide="settings-2" class="w-5 h-5 text-brand-indigo"></i> FINANCIAL_LOGIC :: CONFIG
                </h3>
                
                <form action="{{ route('admin.settings.xendit.save') }}" method="POST" class="space-y-8">
                    @csrf
                    
                    <div class="p-6 bg-slate-50 border border-slate-200 rounded-2xl">
                        <label class="flex items-center gap-4 cursor-pointer group/toggle">
                            <div class="relative w-12 h-6 bg-slate-200 rounded-full transition-colors group-hover:bg-slate-300 peer-checked:bg-success-emerald">
                                <input type="checkbox" name="enabled" value="1" {{ $setting->enabled ? 'checked' : '' }} class="sr-only peer">
                                <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-all peer-checked:left-7"></div>
                            </div>
                            <span class="text-[11px] font-montserrat font-black text-saas-text-heading uppercase tracking-widest">ACTIVATE_SETTLEMENT_CORE</span>
                        </label>
                    </div>

                    <div class="space-y-8">
                        <x-enterprise.form-group label="SECRET_API_KEY" name="secret_key">
                            <x-enterprise.input type="password" name="secret_key" value="{{ $setting->getConfig('secret_key') }}" required class="font-black" />
                        </x-enterprise.form-group>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <x-enterprise.form-group label="PUBLIC_API_KEY" name="public_key">
                                <x-enterprise.input name="public_key" value="{{ $setting->getConfig('public_key') }}" placeholder="ex: xnd_public_..." class="font-black" />
                            </x-enterprise.form-group>
                            
                            <x-enterprise.form-group label="CALLBACK_VERIFICATION_TOKEN" name="callback_token">
                                <x-enterprise.input name="callback_token" value="{{ $setting->getConfig('callback_token') }}" placeholder="optional" class="font-black" />
                            </x-enterprise.form-group>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-6">
                        <x-enterprise.button type="submit" variant="brand" size="lg" class="px-10 py-6 h-auto shadow-layered-indigo">
                            <i data-lucide="save" class="w-5 h-5 mr-3"></i> COMMIT_PARAMETERS
                        </x-enterprise.button>
                    </div>
                </form>
            </x-enterprise.premium-card>
        </div>

        <!-- Info strategy sidepanel -->
        <div class="space-y-8">
            <x-enterprise.premium-card class="p-8 border-slate-200/60 shadow-sm/soft">
                <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading uppercase mb-8 flex items-center gap-3">
                    <i data-lucide="activity" class="w-5 h-5 text-success-emerald"></i> CONFIG_PULSE
                </h3>
                
                <div class="p-6 bg-slate-50 border border-slate-100 rounded-2xl space-y-4">
                    <h4 class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-widest">CALLBACK_ORCHESTRATION_URL</h4>
                    <div class="flex flex-col gap-3">
                        <code class="px-4 py-3 bg-white border border-slate-200 rounded-xl text-[10px] font-geist-mono font-bold text-brand-indigo break-all">
                            {{ url('/api/payment/xendit/callback') }}
                        </code>
                        <button type="button" onclick="copyToClipboard('{{ url('/api/payment/xendit/callback') }}', 'Callback URL')" class="w-full py-3 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center gap-2 transition-all shadow-sm text-[9px] font-black uppercase tracking-widest">
                            <i data-lucide="copy" class="w-4 h-4"></i> REPLICATE_ENDPOINT
                        </button>
                    </div>
                </div>
            </x-enterprise.premium-card>

            <div class="p-8 bg-indigo-500/5 border border-indigo-500/10 rounded-[2.5rem] relative overflow-hidden group">
                <h4 class="text-[12px] font-montserrat font-black text-indigo-600 uppercase mb-4 flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-5 h-5"></i> ACCESS_KEYS_PROTOCOL
                </h4>
                <ol class="space-y-3 relative z-10 text-[10px] font-montserrat font-bold text-indigo-600/80 uppercase tracking-widest list-decimal list-inside">
                    <li>Launch dashboard.xendit.co</li>
                    <li>Access Settings > API Keys</li>
                    <li>Generate New Secret Key</li>
                    <li>Acquire & Store Securely</li>
                </ol>
                <i data-lucide="key" class="absolute -right-8 -bottom-8 w-32 h-32 text-indigo-500 opacity-10 rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
            </div>
        </div>
    </div>
</div>
@endsection
