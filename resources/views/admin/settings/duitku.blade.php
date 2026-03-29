@extends('layouts.enterprise.admin')

@section('title', 'Duitku Gateway: Financial Settlement')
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
                
                <form action="{{ route('admin.settings.duitku.save') }}" method="POST" class="space-y-8">
                    @csrf
                    
                    <div class="p-6 bg-slate-50 border border-slate-200 rounded-2xl">
                        <label class="flex items-center gap-4 cursor-pointer group/toggle">
                            <div class="relative w-12 h-6 bg-slate-200 rounded-full transition-colors group-hover:bg-slate-300 peer-checked:bg-success-emerald">
                                <input type="checkbox" name="enabled" value="true" {{ $settings['enabled'] === 'true' ? 'checked' : '' }} class="sr-only peer">
                                <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-all peer-checked:left-7"></div>
                            </div>
                            <span class="text-[11px] font-montserrat font-black text-saas-text-heading uppercase tracking-widest">ACTIVATE_SETTLEMENT_CORE</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <x-enterprise.form-group label="MERCHANT_CODE" name="merchant_code">
                            <x-enterprise.input name="merchant_code" value="{{ $settings['merchant_code'] }}" required placeholder="ex: D1234" class="font-black" />
                        </x-enterprise.form-group>
                        
                        <x-enterprise.form-group label="SECURE_API_KEY" name="api_key">
                            <x-enterprise.input type="password" name="api_key" value="{{ $settings['api_key'] }}" required class="font-black" />
                        </x-enterprise.form-group>
                    </div>

                    <div class="p-6 bg-brand-indigo/5 border border-brand-indigo/10 rounded-2xl">
                        <label class="flex items-center gap-4 cursor-pointer">
                            <input type="checkbox" name="is_production" value="true" {{ $settings['is_production'] === 'true' ? 'checked' : '' }} class="w-5 h-5 rounded border-brand-indigo/20 text-brand-indigo focus:ring-brand-indigo">
                            <span class="text-[11px] font-montserrat font-black text-saas-text-heading uppercase tracking-widest">PRODUCTION_MODE_ACTIVE</span>
                        </label>
                    </div>

                    <div class="p-8 bg-slate-50 border border-slate-100 rounded-[2rem] space-y-4">
                        <h4 class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-widest">CALLBACK_ORCHESTRATION_URL</h4>
                        <div class="flex items-center gap-3">
                            <code class="flex-1 px-4 py-3 bg-white border border-slate-200 rounded-xl text-[12px] font-geist-mono font-bold text-brand-indigo truncate">
                                {{ config('app.url') }}/api/duitku/callback
                            </code>
                            <button type="button" onclick="copyToClipboard('{{ config('app.url') }}/api/duitku/callback', 'Callback URL')" class="w-12 h-12 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm">
                                <i data-lucide="copy" class="w-5 h-5"></i>
                            </button>
                        </div>
                        <p class="text-[9px] font-montserrat font-bold text-slate-400 uppercase tracking-wide italic">Inject this endpoint into your Duitku merchant dashboard.</p>
                    </div>

                    <div class="flex items-center gap-4 pt-6">
                        <x-enterprise.button type="submit" variant="brand" size="lg" class="px-10 py-6 h-auto shadow-layered-indigo">
                            <i data-lucide="save" class="w-5 h-5 mr-3"></i> COMMIT_PARAMETERS
                        </x-enterprise.button>
                        
                        <x-enterprise.button type="button" variant="secondary" size="lg" onclick="testConnection()" class="px-10 py-6 h-auto border-slate-200 text-slate-600 hover:text-brand-indigo">
                            <i data-lucide="zap" class="w-5 h-5 mr-3" id="test-icon"></i> RUN_PULSE_TEST
                        </x-enterprise.button>
                    </div>
                </form>
            </x-enterprise.premium-card>
        </div>

        <!-- Info strategy sidepanel -->
        <div class="space-y-8">
            <x-enterprise.premium-card class="p-8 border-slate-200/60 shadow-sm/soft">
                <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading uppercase mb-8 flex items-center gap-3">
                    <i data-lucide="activity" class="w-5 h-5 text-success-emerald"></i> SETTLEMENT_DIAGNOSTICS
                </h3>
                
                <div id="testPlaceholder" class="py-12 text-center space-y-4">
                    <div class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center text-slate-200 mx-auto">
                        <i data-lucide="unplug" class="w-8 h-8"></i>
                    </div>
                    <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest leading-relaxed px-4">Executive Signal Test required to validate merchant synchronization.</p>
                </div>

                <div id="testResult" class="hidden space-y-6">
                    <div id="testStatus" class="p-6 rounded-2xl space-y-4">
                        <div class="flex items-center gap-3" id="statusHeader">
                            <i data-lucide="check-circle" class="w-5 h-5" id="statusIcon"></i>
                            <span class="text-[11px] font-montserrat font-black uppercase tracking-widest" id="statusTitle">SIGNAL_LOCKED</span>
                        </div>
                        <p class="text-[10px] font-montserrat font-bold text-slate-500 uppercase leading-relaxed" id="statusMessage"></p>
                    </div>
                </div>
            </x-enterprise.premium-card>

            <div class="p-8 bg-brand-indigo/5 border border-brand-indigo/10 rounded-[2.5rem] relative overflow-hidden group">
                <h4 class="text-[12px] font-montserrat font-black text-brand-indigo uppercase mb-4 flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-5 h-5"></i> SUPPORTED_CHANNELS
                </h4>
                <div class="space-y-3 relative z-10">
                    @foreach(['QRIS_INSTANT_SETTLEMENT', 'VIRTUAL_ACCOUNT_AUTO', 'E-WALLET_DIRECT', 'RETAIL_OUTLET_SYNC'] as $channel)
                    <div class="flex items-center gap-3">
                        <span class="w-1.5 h-1.5 bg-brand-indigo rounded-full"></span>
                        <span class="text-[10px] font-montserrat font-bold text-brand-indigo/70 uppercase tracking-widest">{{ $channel }}</span>
                    </div>
                    @endforeach
                </div>
                <i data-lucide="credit-card" class="absolute -right-8 -bottom-8 w-32 h-32 text-brand-indigo opacity-10 rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
            </div>
        </div>
    </div>
</div>

<script>
function testConnection() {
    const btn = event.currentTarget;
    const icon = document.getElementById('test-icon');
    
    btn.disabled = true;
    icon.classList.add('animate-spin');
    
    window.dispatchEvent(new CustomEvent('toast', { 
        detail: { title: 'Duitku Diagnostic', message: 'INITIATING_SIGNAL_PULSE...', type: 'info' } 
    }));

    fetch('{{ route("admin.settings.duitku.test") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(r => r.json())
    .then(data => {
        const resultDiv = document.getElementById('testResult');
        const statusDiv = document.getElementById('testStatus');
        const statusHeader = document.getElementById('statusHeader');
        const statusIcon = document.getElementById('statusIcon');
        const statusTitle = document.getElementById('statusTitle');
        const statusMessage = document.getElementById('statusMessage');

        document.getElementById('testPlaceholder').classList.add('hidden');
        resultDiv.classList.remove('hidden');

        if (data.success) {
            statusDiv.className = 'p-6 bg-success-emerald/5 border border-success-emerald/10 rounded-2xl space-y-4 animate-in zoom-in duration-300';
            statusHeader.className = 'flex items-center gap-3 text-success-emerald';
            statusIcon.setAttribute('data-lucide', 'check-circle');
            statusTitle.textContent = 'SIGNAL_LOCKED';
            statusMessage.textContent = `${data.message.toUpperCase()} :: ${data.methods_count} CHANNELS_STABLE`;
            
            window.dispatchEvent(new CustomEvent('toast', { 
                detail: { title: 'Diagnostic Success', message: 'MERCHANT_SYNC_VERIFIED', type: 'success' } 
            }));
        } else {
            statusDiv.className = 'p-6 bg-danger-rose/5 border border-danger-rose/10 rounded-2xl space-y-4 animate-in zoom-in duration-300';
            statusHeader.className = 'flex items-center gap-3 text-danger-rose';
            statusIcon.setAttribute('data-lucide', 'alert-octagon');
            statusTitle.textContent = 'LINK_FAILURE';
            statusMessage.textContent = data.message.toUpperCase();

            window.dispatchEvent(new CustomEvent('toast', { 
                detail: { title: 'Diagnostic Failure', message: 'PARAMETERS_REJECTED', type: 'danger' } 
            }));
        }
        if (typeof lucide !== 'undefined') lucide.createIcons();
    })
    .catch(e => {
        window.dispatchEvent(new CustomEvent('toast', { 
            detail: { title: 'System Error', message: 'CORE_IO_TIMEOUT', type: 'danger' } 
        }));
    })
    .finally(() => {
        btn.disabled = false;
        icon.classList.remove('animate-spin');
    });
}
</script>
@endsection
