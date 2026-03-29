@extends('layouts.enterprise.admin')

@section('title', 'GenieACS: CPE Orchestration Core')
@section('page-title-prefix', 'Protocol')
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
            <span class="text-[10px] font-montserrat font-black text-success-emerald uppercase tracking-widest block leading-none mb-1">Infrastructure Updated</span>
            <p class="text-[13px] font-montserrat font-extrabold text-saas-text-heading uppercase tracking-tight">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Main Configuration form -->
        <div class="lg:col-span-2">
            <x-enterprise.premium-card class="p-10 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase mb-10 flex items-center gap-3">
                    <i data-lucide="router" class="w-5 h-5 text-brand-indigo"></i> ACS_LOGIC :: PARAMETERS
                </h3>
                
                <form action="{{ route('admin.settings.genieacs.save') }}" method="POST" class="space-y-8">
                    @csrf
                    
                    <x-enterprise.form-group label="SERVER_NODE_IDENTITY" name="name">
                        <x-enterprise.input name="name" value="{{ $setting->name ?? 'GenieACS Orchestrator' }}" placeholder="ex: Primary ACS Hub" class="font-black" />
                    </x-enterprise.form-group>

                    <x-enterprise.form-group label="NBI_API_ENDPOINT_URL" name="url">
                        <x-enterprise.input type="url" name="url" id="url" value="{{ $setting->getConfig('url') }}" required placeholder="http://192.168.1.100:7557" class="font-plus-jakarta font-black" />
                        <p class="text-[9px] font-montserrat font-bold text-slate-400 uppercase mt-3 italic tracking-wide">Standard NBI Northbound interface typically resides on port 7557.</p>
                    </x-enterprise.form-group>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <x-enterprise.form-group label="AUTH_CREDENTIAL_UID" name="username">
                            <x-enterprise.input name="username" id="username" value="{{ $setting->getConfig('username') }}" placeholder="optional" class="font-black" />
                        </x-enterprise.form-group>
                        
                        <x-enterprise.form-group label="AUTH_CREDENTIAL_SEC" name="password">
                            <x-enterprise.input type="password" name="password" id="password" value="{{ $setting->getConfig('password') }}" placeholder="optional" class="font-black" />
                        </x-enterprise.form-group>
                    </div>

                    <div class="p-6 bg-slate-50 border border-slate-200 rounded-2xl">
                        <label class="flex items-center gap-4 cursor-pointer group/toggle">
                            <div class="relative w-12 h-6 bg-slate-200 rounded-full transition-colors group-hover:bg-slate-300 peer-checked:bg-brand-indigo">
                                <input type="checkbox" name="enabled" value="1" {{ $setting->enabled ? 'checked' : '' }} class="sr-only peer">
                                <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-all peer-checked:left-7"></div>
                            </div>
                            <span class="text-[11px] font-montserrat font-black text-saas-text-heading uppercase tracking-widest">ACTIVATE_TR-069_ORCHESTRATION</span>
                        </label>
                    </div>

                    <div class="flex items-center gap-4 pt-6">
                        <x-enterprise.button type="submit" variant="brand" size="lg" class="px-10 py-6 h-auto shadow-layered-indigo">
                            <i data-lucide="save" class="w-5 h-5 mr-3"></i> COMMIT_PARAMETERS
                        </x-enterprise.button>
                        
                        <x-enterprise.button type="button" variant="secondary" size="lg" onclick="testConnection()" class="px-10 py-6 h-auto border-slate-200 text-slate-600 hover:text-brand-indigo">
                            <i data-lucide="zap" class="w-5 h-5 mr-3" id="test-icon"></i> EXECUTE_PULSE_TEST
                        </x-enterprise.button>
                    </div>
                </form>
            </x-enterprise.premium-card>
        </div>

        <!-- Diagnostic sidepanel -->
        <div class="space-y-8">
            <x-enterprise.premium-card class="p-8 border-slate-200/60 shadow-sm/soft">
                <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading uppercase mb-8 flex items-center gap-3">
                    <i data-lucide="activity" class="w-5 h-5 text-success-emerald"></i> DIAGNOSTIC_FEED
                </h3>
                
                <div id="testPlaceholder" class="py-12 text-center space-y-4">
                    <div class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center text-slate-200 mx-auto">
                        <i data-lucide="wifi" class="w-8 h-8"></i>
                    </div>
                    <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest leading-relaxed px-4">Initiate Pulse Test to verify CPE fleet connectivity.</p>
                </div>

                <div id="testResult" class="hidden space-y-6">
                    <div id="testStatus" class="p-6 rounded-2xl space-y-4">
                        <div class="flex items-center gap-3" id="statusHeader">
                            <i data-lucide="check-circle" class="w-5 h-5" id="statusIcon"></i>
                            <span class="text-[11px] font-montserrat font-black uppercase tracking-widest" id="statusTitle">ACS_SYNC_LOCKED</span>
                        </div>
                        <p class="text-[10px] font-montserrat font-bold text-slate-500 uppercase leading-relaxed" id="statusMessage"></p>
                    </div>
                </div>

                @if($setting->last_tested_at)
                <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[9px] font-montserrat font-bold text-slate-300 uppercase tracking-widest">LAST_PULSE:</span>
                    <span class="text-[10px] font-plus-jakarta font-black {{ $setting->last_test_success ? 'text-success-emerald' : 'text-danger-rose' }} uppercase tracking-tighter italic">{{ $setting->last_tested_at->diffForHumans() }}</span>
                </div>
                @endif
            </x-enterprise.premium-card>

            <div class="p-8 bg-brand-indigo/5 border border-brand-indigo/10 rounded-[2.5rem] relative overflow-hidden group">
                <h4 class="text-[12px] font-montserrat font-black text-brand-indigo uppercase mb-4 flex items-center gap-2">
                    <i data-lucide="info" class="w-5 h-5"></i> PROTOCOL_DIRECTIVES
                </h4>
                <div class="space-y-3 relative z-10 text-[10px] font-montserrat font-bold text-brand-indigo/70 uppercase tracking-widest leading-relaxed">
                    <div class="flex items-center gap-3">
                        <span class="w-1.5 h-1.5 bg-brand-indigo rounded-full shrink-0"></span>
                        <span>NBI_PORT: 7557</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-1.5 h-1.5 bg-brand-indigo rounded-full shrink-0"></span>
                        <span>CWMP_PORT: 7547</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-1.5 h-1.5 bg-brand-indigo rounded-full shrink-0"></span>
                        <span>UI_PORT: 3000</span>
                    </div>
                </div>
                <i data-lucide="zap" class="absolute -right-8 -bottom-8 w-32 h-32 text-brand-indigo opacity-10 rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
            </div>
        </div>
    </div>
</div>

<script>
function testConnection() {
    const btn = event.currentTarget;
    const icon = document.getElementById('test-icon');
    
    const url = document.getElementById('url').value;
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;

    if (!url) {
        window.dispatchEvent(new CustomEvent('toast', { 
            detail: { title: 'Validation Error', message: 'SCHEMA_INCOMPLETE: NBI_URL missing.', type: 'warning' } 
        }));
        return;
    }

    btn.disabled = true;
    icon.classList.add('animate-spin');
    
    window.dispatchEvent(new CustomEvent('toast', { 
        detail: { title: 'GenieACS Pulse', message: 'ATTACHING_TO_NBI_INTERFACE...', type: 'info' } 
    }));

    fetch('{{ route("admin.settings.genieacs.test") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ url, username, password })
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
            statusTitle.textContent = 'ACS_SYNC_LOCKED';
            statusMessage.textContent = `DEVICES_DETECTED: ${data.data.device_count || 0} :: SIGNAL_STABLE`;
            
            window.dispatchEvent(new CustomEvent('toast', { 
                detail: { title: 'Pulse Success', message: 'NBI_HANDSHAKE_VERIFIED', type: 'success' } 
            }));
        } else {
            statusDiv.className = 'p-6 bg-danger-rose/5 border border-danger-rose/10 rounded-2xl space-y-4 animate-in zoom-in duration-300';
            statusHeader.className = 'flex items-center gap-3 text-danger-rose';
            statusIcon.setAttribute('data-lucide', 'alert-octagon');
            statusTitle.textContent = 'LINK_FAILURE';
            statusMessage.textContent = data.message.toUpperCase();

            window.dispatchEvent(new CustomEvent('toast', { 
                detail: { title: 'Pulse Failure', message: 'ATTACHMENT_REJECTED', type: 'danger' } 
            }));
        }
        if (typeof lucide !== 'undefined') lucide.createIcons();
    })
    .catch(e => {
        window.dispatchEvent(new CustomEvent('toast', { 
            detail: { title: 'System Error', message: 'CORE_IO_EXCEPTION', type: 'danger' } 
        }));
    })
    .finally(() => {
        btn.disabled = false;
        icon.classList.remove('animate-spin');
    });
}
</script>
@endsection
