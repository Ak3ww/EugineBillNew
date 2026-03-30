@extends('layouts.enterprise.admin')

@section('title', 'RADIUS Engine: Authentication Core')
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
                    <i data-lucide="database" class="w-5 h-5 text-purple-500"></i> PROTOCOL_LOGIC :: DATA_LINK
                </h3>
                
                <form action="{{ route('admin.settings.radius.save') }}" method="POST" class="space-y-8">
                    @csrf
                    
                    <x-enterprise.form-group label="SERVER_NODE_IDENTITY" name="name">
                        <x-enterprise.input name="name" value="{{ $setting->name ?? 'FreeRADIUS Server Cluster' }}" placeholder="ex: Primary RADIUS North" class="font-black" />
                    </x-enterprise.form-group>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <x-enterprise.form-group label="HOST_IP_ADDRESS" name="host">
                            <x-enterprise.input name="host" id="host" value="{{ $setting->getConfig('host') }}" required placeholder="127.0.0.1" class="font-plus-jakarta font-black" />
                        </x-enterprise.form-group>
                        
                        <x-enterprise.form-group label="MYSQL_PORT_NODE" name="port">
                            <x-enterprise.input type="number" name="port" id="port" value="{{ $setting->getConfig('port', 3306) }}" required placeholder="3306" class="font-plus-jakarta font-black" />
                        </x-enterprise.form-group>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <x-enterprise.form-group label="DATABASE_NAMESPACE" name="database">
                            <x-enterprise.input name="database" id="database" value="{{ $setting->getConfig('database', 'radius') }}" required placeholder="radius" class="font-black" />
                        </x-enterprise.form-group>
                        
                        <x-enterprise.form-group label="NAS_SHARED_SECRET" name="nas_secret">
                            <x-enterprise.input name="nas_secret" value="{{ $setting->getConfig('nas_secret', 'testing123') }}" placeholder="testing123" class="font-black" />
                        </x-enterprise.form-group>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <x-enterprise.form-group label="AUTH_USERNAME" name="username">
                            <x-enterprise.input name="username" id="username" value="{{ $setting->getConfig('username') }}" required placeholder="radius" class="font-black" />
                        </x-enterprise.form-group>
                        
                        <x-enterprise.form-group label="AUTH_PASSWORD" name="password">
                            <x-enterprise.input type="password" name="password" id="password" value="{{ $setting->getConfig('password') }}" required class="font-black" />
                        </x-enterprise.form-group>
                    </div>

                    <div class="p-6 bg-slate-50 border border-slate-200 rounded-2xl">
                        <label class="flex items-center gap-4 cursor-pointer group/toggle">
                            <div class="relative w-12 h-6 bg-slate-200 rounded-full transition-colors group-hover:bg-slate-300 peer-checked:bg-purple-500">
                                <input type="checkbox" name="enabled" value="1" {{ $setting->enabled ? 'checked' : '' }} class="sr-only peer">
                                <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-all peer-checked:left-7"></div>
                            </div>
                            <span class="text-[11px] font-montserrat font-black text-saas-text-heading uppercase tracking-widest">ACTIVATE_AUTHORIZATION_LINK</span>
                        </label>
                    </div>

                    <div class="flex items-center gap-4 pt-6">
                        <x-enterprise.button type="submit" variant="brand" size="lg" class="px-10 py-6 h-auto shadow-layered-indigo bg-purple-600 hover:bg-purple-700 border-purple-500">
                            <i data-lucide="save" class="w-5 h-5 mr-3"></i> COMMIT_INFRASTRUCTURE
                        </x-enterprise.button>
                        
                        <x-enterprise.button type="button" variant="secondary" size="lg" onclick="testConnection()" class="px-10 py-6 h-auto border-slate-200 text-slate-600 hover:text-purple-600">
                            <i data-lucide="zap" class="w-5 h-5 mr-3" id="test-icon"></i> EXECUTE_PULSE_CHECK
                        </x-enterprise.button>
                    </div>
                </form>
            </x-enterprise.premium-card>
        </div>

        <!-- Info strategy sidepanel -->
        <div class="space-y-8">
            <x-enterprise.premium-card class="p-8 border-slate-200/60 shadow-sm/soft">
                <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading uppercase mb-8 flex items-center gap-3">
                    <i data-lucide="activity" class="w-5 h-5 text-purple-500"></i> DIAGNOSTIC_FEED
                </h3>
                
                <div id="testPlaceholder" class="py-12 text-center space-y-4">
                    <div class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center text-slate-200 mx-auto">
                        <i data-lucide="database" class="w-8 h-8"></i>
                    </div>
                    <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest leading-relaxed px-4">Initiate Pulse Check to verify protocol integrity.</p>
                </div>

                <div id="testResult" class="hidden space-y-6">
                    <div id="testStatus" class="p-6 rounded-2xl space-y-4">
                        <div class="flex items-center gap-3" id="statusHeader">
                            <i data-lucide="check-circle" class="w-5 h-5" id="statusIcon"></i>
                            <span class="text-[11px] font-montserrat font-black uppercase tracking-widest" id="statusTitle">PROTOCOL_LOCKED</span>
                        </div>
                        <p class="text-[10px] font-montserrat font-bold text-slate-500 uppercase leading-relaxed" id="statusMessage"></p>
                    </div>
                </div>

                @if($setting->last_tested_at)
                <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[9px] font-montserrat font-bold text-slate-300 uppercase tracking-widest">LAST_SYNC:</span>
                    <span class="text-[10px] font-plus-jakarta font-black {{ $setting->last_test_success ? 'text-success-emerald' : 'text-danger-rose' }} uppercase tracking-tighter italic">{{ $setting->last_tested_at->diffForHumans() }}</span>
                </div>
                @endif
            </x-enterprise.premium-card>

            <div class="p-8 bg-purple-500/5 border border-purple-500/10 rounded-[2.5rem] relative overflow-hidden group">
                <h4 class="text-[12px] font-montserrat font-black text-purple-600 uppercase mb-4 flex items-center gap-2">
                    <i data-lucide="info" class="w-5 h-5"></i> PROTOCOL_DIRECTIVES
                </h4>
                <div class="space-y-4 relative z-10">
                    <div class="flex items-start gap-3">
                        <span class="w-1.5 h-1.5 bg-purple-500 rounded-full mt-1.5 shrink-0"></span>
                        <span class="text-[10px] font-montserrat font-bold text-purple-600/70 uppercase tracking-widest leading-relaxed">TABLE_NAMESPACE: RADCHECK, RADREPLY, RADUSERGROUP</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="w-1.5 h-1.5 bg-purple-500 rounded-full mt-1.5 shrink-0"></span>
                        <span class="text-[10px] font-montserrat font-bold text-purple-600/70 uppercase tracking-widest leading-relaxed">NAS_SECRET_SYNC_REQUIRED_FOR_COA</span>
                    </div>
                </div>
                <i data-lucide="shield" class="absolute -right-8 -bottom-8 w-32 h-32 text-purple-500 opacity-10 rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
            </div>
        </div>
    </div>
</div>

<script>
function testConnection() {
    const btn = event.currentTarget;
    const icon = document.getElementById('test-icon');
    
    const host = document.getElementById('host').value;
    const port = document.getElementById('port').value;
    const database = document.getElementById('database').value;
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;

    if (!host || !port || !database || !username || !password) {
        window.dispatchEvent(new CustomEvent('toast', { 
            detail: { title: 'Validation Error', message: 'SCHEMA_INCOMPLETE: Required fields void.', type: 'warning' } 
        }));
        return;
    }

    btn.disabled = true;
    icon.classList.add('animate-spin');
    
    window.dispatchEvent(new CustomEvent('toast', { 
        detail: { title: 'RADIUS Pulse', message: 'ATTACHING_TO_REMOTE_NODE...', type: 'info' } 
    }));

    fetch('{{ route("admin.settings.radius.test") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ host, port, database, username, password })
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
            statusTitle.textContent = 'PROTOCOL_LOCKED';
            statusMessage.textContent = `RADCHECK: ${data.data.has_radcheck ? 'ACTIVE' : 'VOID'} :: USERS: ${data.data.user_count}`;
            
            window.dispatchEvent(new CustomEvent('toast', { 
                detail: { title: 'Pulse Success', message: 'DATABASE_LOCKED_AND_LOADED', type: 'success' } 
            }));
        } else {
            statusDiv.className = 'p-6 bg-danger-rose/5 border border-danger-rose/10 rounded-2xl space-y-4 animate-in zoom-in duration-300';
            statusHeader.className = 'flex items-center gap-3 text-danger-rose';
            statusIcon.setAttribute('data-lucide', 'alert-triangle');
            statusTitle.textContent = 'LINK_FAILURE';
            statusMessage.textContent = data.message.toUpperCase();

            window.dispatchEvent(new CustomEvent('toast', { 
                detail: { title: 'Pulse Failure', message: 'REMOTE_CONNECTION_REJECTED', type: 'danger' } 
            }));
        }
        if (typeof lucide !== 'undefined') lucide.createIcons();
    })
    .catch(e => {
        const errorMsg = e.message || 'CORE_IO_EXCEPTION: Pulse signal interrupted.';
        window.dispatchEvent(new CustomEvent('toast', { 
            detail: { title: 'System Diagnostic', message: errorMsg.toUpperCase(), type: 'danger' } 
        }));
        
        // Also update the UI feed
        const statusMessage = document.getElementById('statusMessage');
        const statusTitle = document.getElementById('statusTitle');
        if (statusMessage) statusMessage.textContent = 'TERMINAL_CRASH: ' + errorMsg;
        if (statusTitle) statusTitle.textContent = 'NODE_FAILURE';
    })
    .finally(() => {
        btn.disabled = false;
        icon.classList.remove('animate-spin');
    });
}
</script>
@endsection
