@extends('layouts.enterprise.admin')

@section('page-title-prefix', 'Integration')
@section('page-title-suffix', 'Control Matrix')

@section('content')
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">

    <!-- Integration Grid (Tactical Cards) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        
        <!-- NAS Orchestration -->
        <x-enterprise.premium-card class="p-8 group">
            <div class="flex justify-between items-start mb-10">
                <div class="w-14 h-14 bg-orange-500/5 border border-orange-500/10 rounded-[1.5rem] flex items-center justify-center text-orange-500 shadow-sm transition-transform group-hover:scale-110">
                    <i data-lucide="server" class="w-7 h-7"></i>
                </div>
                @php $routerCount = \App\Models\Router::where('is_active', true)->count(); @endphp
                <x-enterprise.badge :variant="$routerCount > 0 ? 'success' : 'danger'" size="sm">
                    {{ $routerCount > 0 ? 'ACTIVE_' . $routerCount : 'VOID_STATE' }}
                </x-enterprise.badge>
            </div>
            <div class="mb-8">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight mb-2">Network NAS Hub</h3>
                <p class="text-[11px] font-montserrat font-bold text-saas-text-muted tracking-wide">Multi-NAS Mikrotik RouterOS Cluster</p>
            </div>
            <div class="space-y-4 mb-10 text-[11px] font-montserrat font-bold text-slate-400">
                @if($routerCount > 0)
                    <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-success-emerald"></i> {{ $routerCount }} Nodes Synchronized</p>
                    <p class="flex items-center gap-2"><i data-lucide="zap" class="w-3.5 h-3.5 text-orange-500"></i> PPPoE & Hotspot Layer Ready</p>
                @else
                    <p class="flex items-center gap-2 opacity-60"><i data-lucide="x" class="w-3.5 h-3.5"></i> No active routers detected</p>
                @endif
            </div>
            <a href="{{ route('admin.settings.mikrotik') }}" class="flex items-center justify-center gap-2 w-full py-4 bg-orange-500 text-white font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-layered-orange hover:shadow-glow-orange hover:scale-[1.02] active:scale-95 transition-all">
                <i data-lucide="settings-2" class="w-4 h-4"></i> MANAGE_NAS_POOL
            </a>
        </x-enterprise.premium-card>

        <!-- RADIUS Protocol -->
        <x-enterprise.premium-card class="p-8 group">
            <div class="flex justify-between items-start mb-10">
                <div class="w-14 h-14 bg-purple-500/5 border border-purple-500/10 rounded-[1.5rem] flex items-center justify-center text-purple-500 shadow-sm transition-transform group-hover:scale-110">
                    <i data-lucide="shield-check" class="w-7 h-7"></i>
                </div>
                <x-enterprise.badge :variant="($integrations['radius'] && $integrations['radius']->enabled) ? 'success' : 'danger'" size="sm">
                    {{ ($integrations['radius'] && $integrations['radius']->enabled) ? 'AUTH_ENABLED' : 'AUTH_GATED' }}
                </x-enterprise.badge>
            </div>
            <div class="mb-8">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight mb-2">RADIUS Authorization</h3>
                <p class="text-[11px] font-montserrat font-bold text-saas-text-muted tracking-wide">FreeRADIUS Database Engine</p>
            </div>
            <div class="space-y-4 mb-4 text-[11px] font-montserrat font-bold text-slate-400">
                @if($integrations['radius'])
                    <p class="flex items-center gap-2 font-plus-jakarta font-black text-purple-500/70 tabular-nums"><i data-lucide="link" class="w-3.5 h-3.5"></i> {{ $integrations['radius']->getConfig('host', '0.0.0.0') }}</p>
                    @if($integrations['radius']->last_tested_at)
                    <p class="flex items-center gap-2"><i data-lucide="activity" class="w-3.5 h-3.5 {{ $integrations['radius']->last_test_success ? 'text-success-emerald' : 'text-danger-rose' }}"></i> PULSE: {{ $integrations['radius']->last_tested_at->diffForHumans() }}</p>
                    @endif
                @else
                    <p class="opacity-60">Configuration void</p>
                @endif
            </div>

            <!-- Primary Auth Source Toggle -->
            <div class="mb-10 p-4 bg-purple-500/5 border border-purple-500/10 rounded-2xl">
                <p class="text-[9px] font-montserrat font-black text-purple-500 uppercase tracking-widest mb-3">Primary_Auth_Driver</p>
                <div class="flex gap-2">
                    @php 
                        $currentDriver = $integrations['radius'] ? $integrations['radius']->getConfig('primary_driver', 'mikrotik') : 'mikrotik';
                    @endphp
                    <button onclick="updateAuthDriver('radius')" class="flex-1 py-2 text-[8px] font-black uppercase tracking-widest rounded-lg transition-all {{ $currentDriver == 'radius' ? 'bg-purple-500 text-white shadow-glow-purple' : 'bg-white text-slate-400 border border-slate-100 hover:border-purple-300' }}">
                        RADIUS_DB
                    </button>
                    <button onclick="updateAuthDriver('mikrotik')" class="flex-1 py-2 text-[8px] font-black uppercase tracking-widest rounded-lg transition-all {{ $currentDriver == 'mikrotik' ? 'bg-orange-500 text-white shadow-glow-orange' : 'bg-white text-slate-400 border border-slate-100 hover:border-orange-300' }}">
                        MIKROTIK
                    </button>
                </div>
            </div>
            <a href="{{ route('admin.settings.radius') }}" class="flex items-center justify-center gap-2 w-full py-4 bg-purple-500 text-white font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-layered-purple hover:shadow-glow-purple hover:scale-[1.02] active:scale-95 transition-all">
                <i data-lucide="command" class="w-4 h-4"></i> CONFIGURE_RADIUS
            </a>
        </x-enterprise.premium-card>

        <!-- GenieACS (TR-069) -->
        <x-enterprise.premium-card class="p-8 group">
            <div class="flex justify-between items-start mb-10">
                <div class="w-14 h-14 bg-brand-indigo/5 border border-brand-indigo/10 rounded-[1.5rem] flex items-center justify-center text-brand-indigo shadow-sm transition-transform group-hover:scale-110">
                    <i data-lucide="router" class="w-7 h-7"></i>
                </div>
                <x-enterprise.badge :variant="($integrations['genieacs'] && $integrations['genieacs']->enabled) ? 'success' : 'danger'" size="sm">
                    {{ ($integrations['genieacs'] && $integrations['genieacs']->enabled) ? 'ACS_ONLINE' : 'ACS_OFFLINE' }}
                </x-enterprise.badge>
            </div>
            <div class="mb-8">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight mb-2">GenieACS Orchestrator</h3>
                <p class="text-[11px] font-montserrat font-bold text-saas-text-muted tracking-wide">TR-069 CPE Orchestration</p>
            </div>
            <div class="space-y-4 mb-10 text-[11px] font-montserrat font-bold text-slate-400">
                @if($integrations['genieacs'])
                    <p class="flex items-center gap-2 truncate opacity-70"><i data-lucide="globe" class="w-3.5 h-3.5"></i> {{ $integrations['genieacs']->getConfig('url', 'N/A') }}</p>
                    @if($integrations['genieacs']->last_tested_at)
                    <p class="flex items-center gap-2"><i data-lucide="activity" class="w-3.5 h-3.5 {{ $integrations['genieacs']->last_test_success ? 'text-success-emerald' : 'text-danger-rose' }}"></i> SYNC: {{ $integrations['genieacs']->last_tested_at->diffForHumans() }}</p>
                    @endif
                @else
                    <p class="opacity-60">Hardware sync void</p>
                @endif
            </div>
            <a href="{{ route('admin.settings.genieacs') }}" class="flex items-center justify-center gap-2 w-full py-4 bg-brand-indigo text-white font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-layered-indigo hover:shadow-glow-indigo hover:scale-[1.02] active:scale-95 transition-all">
                <i data-lucide="zap" class="w-4 h-4"></i> MANAGE_TR-069
            </a>
        </x-enterprise.premium-card>

        <!-- WhatsApp Gateway -->
        <x-enterprise.premium-card class="p-8 group">
            <div class="flex justify-between items-start mb-10">
                <div class="w-14 h-14 bg-emerald-500/5 border border-emerald-500/10 rounded-[1.5rem] flex items-center justify-center text-emerald-500 shadow-sm transition-transform group-hover:scale-110">
                    <i data-lucide="message-square" class="w-7 h-7"></i>
                </div>
                <x-enterprise.badge :variant="($integrations['whatsapp'] && $integrations['whatsapp']->enabled) ? 'success' : 'danger'" size="sm">
                    {{ ($integrations['whatsapp'] && $integrations['whatsapp']->enabled) ? 'COMMS_ON' : 'COMMS_OFF' }}
                </x-enterprise.badge>
            </div>
            <div class="mb-8">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight mb-2">WhatsApp Gateway</h3>
                <p class="text-[11px] font-montserrat font-bold text-saas-text-muted tracking-wide">Automated Packet Dispatcher</p>
            </div>
            <div class="space-y-4 mb-10 text-[11px] font-montserrat font-bold text-slate-400">
                @if($integrations['whatsapp'])
                    <p class="flex items-center gap-2 truncate opacity-70"><i data-lucide="link" class="w-3.5 h-3.5"></i> {{ $integrations['whatsapp']->getConfig('api_url', 'N/A') }}</p>
                    @if($integrations['whatsapp']->last_tested_at)
                    <p class="flex items-center gap-2"><i data-lucide="activity" class="w-3.5 h-3.5 {{ $integrations['whatsapp']->last_test_success ? 'text-success-emerald' : 'text-danger-rose' }}"></i> LAST: {{ $integrations['whatsapp']->last_tested_at->diffForHumans() }}</p>
                    @endif
                @else
                    <p class="opacity-60">Communications void</p>
                @endif
            </div>
            <a href="{{ route('admin.settings.whatsapp') }}" class="flex items-center justify-center gap-2 w-full py-4 bg-emerald-500 text-white font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-layered-emerald hover:shadow-glow-emerald hover:scale-[1.02] active:scale-95 transition-all">
                <i data-lucide="send" class="w-4 h-4"></i> Tweak_NOTIFICATION_API
            </a>
        </x-enterprise.premium-card>

        <!-- Settlement Cores (Global PG) -->
        <x-enterprise.premium-card class="p-8 group border-success-emerald/10">
            <div class="flex justify-between items-start mb-10">
                <div class="w-14 h-14 bg-success-emerald/5 border border-success-emerald/10 rounded-[1.5rem] flex items-center justify-center text-success-emerald shadow-sm transition-transform group-hover:scale-110">
                    <i data-lucide="credit-card" class="w-7 h-7"></i>
                </div>
                <x-enterprise.badge variant="success" size="sm">SETTLEMENT_CORE</x-enterprise.badge>
            </div>
            <div class="mb-8">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight mb-2">Financial Gateways</h3>
                <p class="text-[11px] font-montserrat font-bold text-saas-text-muted tracking-wide">Midtrans, Xendit & Duitku</p>
            </div>
            <div class="flex flex-wrap gap-2 mb-10">
                @foreach(['midtrans', 'xendit', 'duitku'] as $pg)
                <span class="px-2 py-1 bg-slate-50 border border-slate-100 text-slate-400 rounded-lg text-[8px] font-montserrat font-black uppercase tracking-widest flex items-center gap-1.5">
                    <span class="w-1 h-1 rounded-full {{ ($integrations[$pg] ?? false) ? 'bg-success-emerald' : 'bg-slate-200' }}"></span> {{ $pg }}
                </span>
                @endforeach
            </div>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('admin.settings.midtrans') }}" class="py-2.5 bg-brand-indigo/5 text-brand-indigo border border-brand-indigo/20 rounded-xl text-[9px] font-black uppercase tracking-widest text-center hover:bg-brand-indigo hover:text-white transition-all font-montserrat">MID_CORE</a>
                <a href="{{ route('admin.settings.xendit') }}" class="py-2.5 bg-brand-indigo/5 text-brand-indigo border border-brand-indigo/20 rounded-xl text-[9px] font-black uppercase tracking-widest text-center hover:bg-brand-indigo hover:text-white transition-all font-montserrat">XEN_CORE</a>
            </div>
        </x-enterprise.premium-card>

        <!-- Backbone Infrastructure -->
        <x-enterprise.premium-card class="p-8 group border-pink-500/10">
            <div class="flex justify-between items-start mb-10">
                <div class="w-14 h-14 bg-pink-500/5 border border-pink-500/10 rounded-[1.5rem] flex items-center justify-center text-pink-500 shadow-sm transition-transform group-hover:scale-110">
                    <i data-lucide="broadcast-tower" class="w-7 h-7"></i>
                </div>
                <x-enterprise.badge variant="brand" size="sm">BACKBONE_ACTIVE</x-enterprise.badge>
            </div>
            <div class="mb-8">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight mb-2">OLT Network Protocol</h3>
                <p class="text-[11px] font-montserrat font-bold text-saas-text-muted tracking-wide">SNMP/Telnet GPON/EPON Layer</p>
            </div>
            <div class="space-y-4 mb-10 text-[11px] font-montserrat font-bold text-slate-400">
                <p class="flex items-center gap-2"><i data-lucide="cpu" class="w-3.5 h-3.5"></i> Fiber backbone orchestration</p>
                <p class="flex items-center gap-2"><i data-lucide="zap" class="w-3.5 h-3.5"></i> Global OLT Master configuration</p>
            </div>
            <a href="{{ route('admin.olt.index') }}" class="flex items-center justify-center gap-2 w-full py-4 bg-pink-500 text-white font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-layered-pink hover:shadow-glow-pink hover:scale-[1.02] active:scale-95 transition-all">
                <i data-lucide="shield" class="w-4 h-4"></i> ACCESS_BACKBONE
            </a>
        </x-enterprise.premium-card>

    </div>

    <!-- Supplementary Interconnects -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 pb-20">
        <!-- NOC Alerts -->
        <div class="bg-white border border-slate-200/60 rounded-[3.5rem] p-10 shadow-layered-indigo/5 relative overflow-hidden group">
            <div class="flex items-center gap-4 mb-10">
                <div class="w-12 h-12 bg-sky-500/5 border border-sky-500/10 rounded-2xl flex items-center justify-center text-sky-500 shadow-sm">
                    <i data-lucide="bell-ring" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight">Intelligence Alerts</h3>
                    <p class="text-[10px] font-montserrat font-bold text-saas-text-muted uppercase tracking-widest opacity-60">Telegram NOC Bot & Internal Pings</p>
                </div>
            </div>
            <p class="text-[11px] font-montserrat font-bold text-slate-400 leading-relaxed mb-8">Deploy real-time LOS (Loss of Signal) alerts and network diagnostic reports directly to your operations terminal via Telegram.</p>
            <button onclick="alert('Module Telegram in optimization queue.')" class="px-10 py-4 bg-white border border-slate-200 text-slate-400 font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl hover:text-brand-indigo hover:border-brand-indigo/30 transition-all">CONFIGURE_NOC_BOT</button>
            <i data-lucide="send" class="absolute -right-10 -bottom-10 w-48 h-48 text-sky-500 opacity-[0.03] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
        </div>

        <!-- CRM & ERP Bridge -->
        <div class="bg-white border border-slate-200/60 rounded-[3.5rem] p-10 shadow-layered-indigo/5 relative overflow-hidden group">
            <div class="flex items-center gap-4 mb-10">
                <div class="w-12 h-12 bg-teal-500/5 border border-teal-500/10 rounded-2xl flex items-center justify-center text-teal-500 shadow-sm">
                    <i data-lucide="layers" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight">Enterprise ERP Link</h3>
                    <p class="text-[10px] font-montserrat font-bold text-saas-text-muted uppercase tracking-widest opacity-60">Accounting & CRM Synchronization</p>
                </div>
            </div>
            <p class="text-[11px] font-montserrat font-bold text-slate-400 leading-relaxed mb-8">Unified ledger synchronization with Jurnal, Accurate, and custom CRM API endpoints for absolute financial audit control.</p>
            <div class="flex gap-4">
                <a href="{{ route('admin.integration.crm') }}" class="px-8 py-4 bg-white border border-slate-200 text-slate-400 font-montserrat font-black text-[9px] uppercase tracking-widest rounded-2xl hover:text-teal-600 hover:border-teal-600/30 transition-all">SYNC_CRM</a>
                <a href="{{ route('admin.integration.accounting') }}" class="px-8 py-4 bg-white border border-slate-200 text-slate-400 font-montserrat font-black text-[9px] uppercase tracking-widest rounded-2xl hover:text-emerald-600 hover:border-emerald-600/30 transition-all">ACC_LEDGER</a>
            </div>
            <i data-lucide="wallet" class="absolute -right-10 -bottom-10 w-48 h-48 text-teal-500 opacity-[0.03] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
        </div>
    </div>

    <!-- Direct Directive Box -->
    <div class="p-8 bg-brand-indigo/5 border border-brand-indigo/10 rounded-[2.5rem] flex items-start gap-6 relative group overflow-hidden">
        <div class="w-12 h-12 bg-white border border-brand-indigo/10 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm shrink-0">
            <i data-lucide="info" class="w-6 h-6"></i>
        </div>
        <div class="space-y-2">
            <h4 class="text-[12px] font-montserrat font-black text-saas-text-heading uppercase">Protocol Directives</h4>
            <p class="text-[11px] font-montserrat font-bold text-saas-text-muted leading-relaxed">
                Configurations are persisted in the primary system cluster. Manual modification of `.env` packets is not required for established integrations. Always perform a 'Signal Pulse Test' before committing new gateway parameters to production.
            </p>
        </div>
        <i data-lucide="shield-check" class="absolute -right-12 -bottom-12 w-48 h-48 text-brand-indigo opacity-[0.03] pointer-events-none"></i>
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateAuthDriver(driver) {
    // Premium SaaS Feedback: Loading logic
    const buttons = document.querySelectorAll('button[onclick^="updateAuthDriver"]');
    buttons.forEach(btn => {
        btn.disabled = true;
        btn.style.opacity = '0.5';
    });

    fetch("{{ route('admin.settings.radius.update-driver') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ driver: driver })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Hot reload approach for premium feel
            window.location.reload();
        } else {
            alert("Protocol Error: " + data.message);
            buttons.forEach(btn => {
                btn.disabled = false;
                btn.style.opacity = '1';
            });
        }
    })
    .catch(error => {
        console.error("Transmission Error:", error);
        buttons.forEach(btn => {
            btn.disabled = false;
            btn.style.opacity = '1';
        });
    });
}
</script>
@endpush
