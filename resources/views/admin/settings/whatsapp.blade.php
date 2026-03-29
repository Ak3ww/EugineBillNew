@extends('layouts.enterprise.admin')

@section('page-title-prefix', 'Integrations')
@section('page-title-suffix', 'WhatsApp Gateway')
@section('title', 'WhatsApp Connectivity')

@section('topbar-actions')
    <div class="flex items-center gap-3">
        <x-enterprise.button type="button" variant="primary" size="sm" class="h-9 px-6 shadow-glow-indigo font-black uppercase tracking-widest text-[9px]" onclick="showTestModal()">
            <i data-lucide="zap" class="w-3.5 h-3.5 mr-2"></i> SIGNAL_TEST
        </x-enterprise.button>
        <div class="h-4 w-px bg-slate-200 mx-1"></div>
        <x-enterprise.button type="button" variant="secondary" size="sm" class="h-9 px-6 font-black uppercase tracking-widest text-[9px] border-slate-200" onclick="document.querySelector('form').submit()">
            <i data-lucide="save" class="w-3.5 h-3.5 mr-2"></i> COMMIT_CHANGES
        </x-enterprise.button>
    </div>
@endsection

@section('content')
<div class="space-y-12 animate-in fade-in duration-700 pb-24">

    @if(session('success'))
    <div class="p-8 bg-success-emerald/5 border border-success-emerald/10 rounded-[2.5rem] flex items-center gap-6 animate-in zoom-in duration-500">
        <div class="w-14 h-14 bg-white border border-success-emerald/10 rounded-2xl flex items-center justify-center text-success-emerald shadow-sm/soft">
            <i data-lucide="check-circle" class="w-7 h-7"></i>
        </div>
        <div>
            <span class="text-[10px] font-montserrat font-black text-success-emerald uppercase tracking-widest block leading-none mb-1">State Synchronized</span>
            <p class="text-[13px] font-montserrat font-extrabold text-saas-text-heading uppercase tracking-tight">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Main Configuration form -->
        <div class="lg:col-span-2">
            <x-enterprise.premium-card class="p-10 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase mb-10 flex items-center gap-3">
                    <i data-lucide="settings-2" class="w-5 h-5 text-brand-indigo"></i> GATEWAY_LOGIC :: PARAMETERS
                </h3>
                
                <form action="{{ route('admin.settings.whatsapp.save') }}" method="POST" class="space-y-8">
                    @csrf
                    
                    <x-enterprise.form-group label="GATEWAY_IDENTITY_LABEL" name="name">
                        <x-enterprise.input name="name" value="{{ $setting->name ?? 'WhatsApp Gateway' }}" placeholder="ex: Primary Fonnte Hub" />
                    </x-enterprise.form-group>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <x-enterprise.form-group label="API_ENDPOINT_URL" name="api_url">
                            <x-enterprise.input type="url" name="api_url" id="api_url" value="{{ $setting->getConfig('api_url') }}" required placeholder="https://api.fonnte.com" />
                        </x-enterprise.form-group>
                        
                        <x-enterprise.form-group label="SECURE_API_KEY" name="api_key">
                            <x-enterprise.input type="password" name="api_key" id="api_key" value="{{ $setting->getConfig('api_key') }}" required class="font-black" />
                        </x-enterprise.form-group>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <x-enterprise.form-group label="SENDER_NODE_ID" name="sender">
                            <x-enterprise.input name="sender" value="{{ $setting->getConfig('sender') }}" placeholder="628123456789" class="font-plus-jakarta font-black" />
                        </x-enterprise.form-group>
                        
                        <x-enterprise.form-group label="ADMIN_MONITOR_NODE" name="admin_phone">
                            <x-enterprise.input name="admin_phone" value="{{ $setting->getConfig('admin_phone') }}" placeholder="628123456789" class="font-plus-jakarta font-black" />
                        </x-enterprise.form-group>
                    </div>

                    <div class="p-6 bg-slate-50 border border-slate-200 rounded-2xl">
                        <label class="flex items-center gap-4 cursor-pointer group/toggle">
                            <div class="relative w-12 h-6 bg-slate-200 rounded-full transition-colors group-hover:bg-slate-300 peer-checked:bg-success-emerald">
                                <input type="checkbox" name="enabled" value="1" {{ $setting->enabled ? 'checked' : '' }} class="sr-only peer">
                                <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-all peer-checked:left-7"></div>
                            </div>
                            <span class="text-[11px] font-montserrat font-black text-saas-text-heading uppercase tracking-widest">ACTIVATE_REALTIME_STREAM</span>
                        </label>
                    </div>
                </form>
            </x-enterprise.premium-card>
        </div>

        <!-- Diagnostic Sidepanel -->
        <div class="space-y-8">
            <x-enterprise.premium-card class="p-8 border-slate-200/60 shadow-sm/soft">
                <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading uppercase mb-8 flex items-center gap-3">
                    <i data-lucide="activity" class="w-5 h-5 text-success-emerald"></i> DIAGNOSTIC_FEED
                </h3>
                
                <div id="testPlaceholder" class="py-12 text-center space-y-4">
                    <div class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center text-slate-200 mx-auto">
                        <i data-lucide="send" class="w-8 h-8"></i>
                    </div>
                    <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest leading-relaxed">Initiate Signal Pulse to verify connectivity matrix</p>
                </div>

                <div id="testLoading" class="hidden py-12 text-center space-y-4">
                    <div class="w-16 h-16 bg-brand-indigo/5 border border-brand-indigo/10 rounded-2xl flex items-center justify-center text-brand-indigo mx-auto animate-pulse">
                        <i data-lucide="refresh-cw" class="w-8 h-8 animate-spin"></i>
                    </div>
                    <p class="text-[10px] font-montserrat font-black text-brand-indigo uppercase tracking-[0.2em]">TRANSMITTING...</p>
                </div>

                <div id="testResult" class="hidden space-y-6">
                    <div id="testSuccess" class="hidden p-6 bg-success-emerald/5 border border-success-emerald/10 rounded-2xl space-y-3">
                        <div class="flex items-center gap-3 text-success-emerald">
                            <i data-lucide="check-circle" class="w-5 h-5"></i>
                            <span class="text-[11px] font-montserrat font-black uppercase tracking-widest">SIGNAL_ACKNOWLEDGED</span>
                        </div>
                        <p class="text-[10px] font-montserrat font-bold text-slate-500 uppercase leading-relaxed">Remote endpoint successfully accepted the transmission packet.</p>
                    </div>

                    <div id="testError" class="hidden p-6 bg-danger-rose/5 border border-danger-rose/10 rounded-2xl space-y-3">
                        <div class="flex items-center gap-3 text-danger-rose">
                            <i data-lucide="x-circle" class="w-5 h-5"></i>
                            <span class="text-[11px] font-montserrat font-black uppercase tracking-widest">LINK_FAILURE</span>
                        </div>
                        <p class="text-[10px] font-montserrat font-bold text-danger-rose uppercase leading-relaxed" id="errorMessage">UNKNOWN_ERROR</p>
                    </div>
                </div>

                @if($setting->last_tested_at)
                <div class="mt-8 pt-8 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[9px] font-montserrat font-bold text-slate-300 uppercase tracking-widest">LAST_TEST_SEQUENCE:</span>
                    <span class="text-[10px] font-plus-jakarta font-black text-slate-400 uppercase">{{ $setting->last_tested_at->translatedFormat('d M H:i') }}</span>
                </div>
                @endif
            </x-enterprise.premium-card>

            <div class="p-8 bg-emerald-500/5 border border-emerald-500/10 rounded-[2.5rem] relative overflow-hidden group">
                <h4 class="text-[12px] font-montserrat font-black text-emerald-600 uppercase mb-4 flex items-center gap-2">
                    <i data-lucide="check-check" class="w-5 h-5"></i> SUPPORTED_HUBS
                </h4>
                <div class="space-y-3 relative z-10">
                    @foreach(['FONNTE_ORCHESTRATION', 'WABLAS_BRIDGE', 'WOOWA_PULSE', 'CUSTOM_JSON_API'] as $hub)
                    <div class="flex items-center gap-3">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                        <span class="text-[10px] font-montserrat font-bold text-emerald-600/80 uppercase tracking-widest">{{ $hub }}</span>
                    </div>
                    @endforeach
                </div>
                <i data-lucide="message-square" class="absolute -right-8 -bottom-8 w-32 h-32 text-emerald-500 opacity-10 rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
            </div>
        </div>
    </div>
</div>

<!-- Test Modal -->
<div id="testModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden items-center justify-center z-50 animate-in fade-in duration-300">
    <div class="bg-white rounded-[3rem] p-10 w-full max-w-md mx-4 shadow-2xl border border-slate-100 animate-in zoom-in-95 duration-300">
        <h3 class="text-[18px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight mb-8">Test Signal Transmission</h3>
        <div class="space-y-6 mb-10">
            <x-enterprise.form-group label="TARGET_RECEIVER_NUMBER" name="test_number">
                <x-enterprise.input type="text" id="test_number" placeholder="628123456789" class="font-plus-jakarta font-black" />
            </x-enterprise.form-group>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <x-enterprise.button onclick="testConnection()" variant="brand" size="lg" class="shadow-layered-indigo">
                <i data-lucide="send" class="w-4 h-4 mr-2"></i> TRANSMIT
            </x-enterprise.button>
            <x-enterprise.button onclick="hideTestModal()" variant="secondary" size="lg" class="border-slate-200">
                ABORT
            </x-enterprise.button>
        </div>
    </div>
</div>

<script>
function showTestModal() { 
    document.getElementById('testModal').classList.remove('hidden'); 
    document.getElementById('testModal').classList.add('flex'); 
}
function hideTestModal() { 
    document.getElementById('testModal').classList.add('hidden'); 
    document.getElementById('testModal').classList.remove('flex'); 
}

function testConnection() {
    const api_url = document.getElementById('api_url').value;
    const api_key = document.getElementById('api_key').value;
    const test_number = document.getElementById('test_number').value;
    
    if (!api_url || !api_key || !test_number) { 
        alert('SCHEMA_INCOMPLETE: Please finalize all required pulse parameters.'); 
        return; 
    }
    
    hideTestModal();
    document.getElementById('testPlaceholder').classList.add('hidden');
    document.getElementById('testResult').classList.add('hidden');
    document.getElementById('testLoading').classList.remove('hidden');
    
    fetch('{{ route("admin.settings.whatsapp.test") }}', {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json', 
            'X-CSRF-TOKEN': '{{ csrf_token() }}' 
        },
        body: JSON.stringify({ api_url, api_key, test_number })
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('testLoading').classList.add('hidden');
        document.getElementById('testResult').classList.remove('hidden');
        if (data.success) {
            document.getElementById('testSuccess').classList.remove('hidden');
            document.getElementById('testError').classList.add('hidden');
            lucide.createIcons(); // Re-render icons for dynamic content
        } else {
            document.getElementById('testSuccess').classList.add('hidden');
            document.getElementById('testError').classList.remove('hidden');
            document.getElementById('errorMessage').textContent = data.message.toUpperCase();
            lucide.createIcons();
        }
    })
    .catch(e => {
        document.getElementById('testLoading').classList.add('hidden');
        document.getElementById('testResult').classList.remove('hidden');
        document.getElementById('testError').classList.remove('hidden');
        document.getElementById('errorMessage').textContent = e.message.toUpperCase();
        lucide.createIcons();
    });
}
</script>
@endsection
