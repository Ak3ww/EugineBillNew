@extends('layouts.enterprise.admin')

@section('title', 'NAS Core: Mikrotik Management')
@section('page-title-prefix', 'Infrastructure')
@section('page-title-suffix', 'Gateway')

@section('topbar-stats')
    <div class="flex items-center gap-6">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-brand-indigo shadow-[0_0_8px_rgba(79,70,229,0.4)]"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Awaiting:</span>
            <span class="text-[11px] font-geist-mono font-bold text-brand-indigo leading-none">{{ $stats['pppoe_online'] ?? 0 }}</span>
        </div>
        <div class="flex items-center gap-2 border-l border-slate-200 pl-6 h-4">
            <span class="w-2 h-2 rounded-full bg-success-emerald shadow-[0_0_8px_rgba(16,185,129,0.4)]"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Settled:</span>
            <span class="text-[11px] font-geist-mono font-bold text-success-emerald leading-none">{{ $stats['hotspot_online'] ?? 0 }}</span>
        </div>
        <div class="flex items-center gap-4 border-l border-slate-200 pl-6 h-4">
            <div class="flex items-center gap-1.5 grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all cursor-pointer">
                <i data-lucide="cpu" class="w-3 h-3 text-slate-400"></i>
                <span class="text-[10px] font-geist-mono font-bold text-slate-600 leading-none">{{ $stats['cpu_load'] ?? 0 }}%</span>
            </div>
            <div class="flex items-center gap-1.5 grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all cursor-pointer">
                <i data-lucide="binary" class="w-3 h-3 text-slate-400"></i>
                <span class="text-[10px] font-geist-mono font-bold text-slate-600 leading-none">{{ $stats['memory_usage'] ?? 0 }}%</span>
            </div>
        </div>
    </div>
@endsection

@section('topbar-actions')
    <div class="flex items-center gap-3">
        @if(isset($routers) && $routers->count() > 0)
        <form method="GET" action="{{ route('admin.mikrotik.index') }}" class="flex">
            <select name="router_id" onchange="this.form.submit(); window.dispatchEvent(new CustomEvent('nav-loading'))" class="w-full bg-slate-100/60 border border-slate-200/80 rounded-2xl px-5 py-3 text-[13px] font-geist font-bold text-saas-text-heading focus:bg-white focus:border-brand-indigo transition-all outline-none appearance-none">
                @foreach($routers as $r)
                    <option value="{{ $r->id }}" {{ $selectedRouterId == $r->id ? 'selected' : '' }}>{{ $r->name }} [{{ $r->host }}]</option>
                @endforeach
            </select>
        </form>
        @endif

        <div class="w-px h-6 bg-slate-200 mx-1"></div>

        @if($connected ?? false)
            {{-- SEAMLESS CONVERGENCE TRIGGER --}}
            <button @click="converging = true; setTimeout(() => window.location.href = '{{ route('admin.mikrotik.sync.index', ['router_id' => $selectedRouterId]) }}', 600)" 
                    class="flex items-center gap-3 px-6 h-10 bg-brand-indigo text-white rounded-xl border border-brand-indigo shadow-glow-indigo text-[10px] font-headings font-black uppercase tracking-widest hover:scale-105 active:scale-95 transition-all group/conv overflow-hidden relative cursor-pointer">
                <span class="relative z-10 flex items-center gap-3">
                    <i data-lucide="zap" class="w-4 h-4 fill-current group-hover/conv:animate-pulse"></i>
                    Buka_Migration_Hub
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 -translate-x-full group-hover/conv:translate-x-full transition-transform duration-1000"></div>
            </button>

            <div class="flex flex-col items-end gap-1 px-4 py-1.5 bg-success-emerald/5 text-success-emerald rounded-xl border border-success-emerald/10">
                <div class="flex items-center gap-2 text-[9px] font-headings font-black uppercase tracking-widest">
                    <span class="w-1.5 h-1.5 bg-success-emerald rounded-full animate-pulse shadow-sm"></span>
                    LINKED_ACTIVE
                </div>
                <span class="text-[8px] font-bold opacity-40 uppercase tracking-tighter">Sync: {{ $stats['last_sync'] ?? 'Just now' }}</span>
            </div>
        @else
            <a href="{{ route('admin.settings.mikrotik') }}" class="flex items-center gap-2 px-4 py-1.5 bg-danger-rose/5 text-danger-rose rounded-xl border border-danger-rose/10 text-[9px] font-headings font-black uppercase tracking-widest shadow-glow-danger">
                <i data-lucide="shield-alert" class="w-3.5 h-3.5"></i> FAIL
            </a>
        @endif
        
        <button @click="loading = true; location.reload()" class="w-9 h-9 flex items-center justify-center bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl transition-all shadow-sm cursor-pointer" title="FORCE_SYNC">
            <i data-lucide="refresh-cw" class="w-4 h-4"></i>
        </button>
    </div>
@endsection

@section('content')
<div class="space-y-12 p-8" x-data="{ activeTab: 'pppoe', converging: false, loading: false }" @nav-loading.window="loading = true">
    
    {{-- ATOMIC LOADING OVERLAY (v24.146) --}}
    <div x-show="loading" 
         class="fixed inset-0 z-[110] flex flex-col items-center justify-center bg-slate-900/60 backdrop-blur-md" x-cloak>
        <div class="relative">
            <div class="w-20 h-20 border-4 border-brand-indigo/20 border-t-brand-indigo rounded-full animate-spin"></div>
            <i data-lucide="zap" class="w-8 h-8 text-brand-indigo absolute inset-0 m-auto animate-pulse"></i>
        </div>
        <h3 class="mt-6 text-xl font-headings font-black text-white uppercase tracking-tighter">FETCHING_SHADOW_DATA...</h3>
        <p class="text-[10px] font-bold text-white/40 uppercase tracking-[0.2em] mt-2">Refining 200+ Subscriber Nodes</p>
    </div>
    
    {{-- CONVERGENCE OVERLAY --}}
    <div x-show="converging" 
         x-transition:enter="transition ease-out duration-500"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-slate-900/40 backdrop-blur-xl" x-cloak>
        <div class="w-24 h-24 bg-white border border-slate-200 rounded-[2rem] flex items-center justify-center text-brand-indigo shadow-layered-indigo relative overflow-hidden group">
            <i data-lucide="zap" class="w-10 h-10 fill-current animate-bounce"></i>
        </div>
        <div class="mt-8 text-center space-y-2">
            <h3 class="text-xl font-headings font-black text-white uppercase tracking-tighter">Memuat_Hub...</h3>
            <p class="text-[9px] font-bold text-white/40 uppercase tracking-[0.2em]">Menyiapkan lingkungan migrasi</p>
        </div>
    </div>

    <div x-show="!converging" 
         x-transition:leave="transition ease-in duration-500"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-12"
         class="space-y-12">

    @if(!($connected ?? false))
    <div class="p-16 bg-white border border-slate-200 rounded-[3rem] relative overflow-hidden shadow-sm">
        <div class="flex flex-col md:flex-row items-center justify-between gap-12 relative z-10">
            <div class="flex items-center gap-10">
                <div class="w-20 h-20 bg-danger-rose/5 border border-danger-rose/10 rounded-[2rem] flex items-center justify-center text-danger-rose shadow-sm">
                    <i data-lucide="zap-off" class="w-8 h-8"></i>
                </div>
                <div class="space-y-3">
                    <h3 class="text-3xl font-headings font-black text-saas-text-heading uppercase tracking-tighter leading-none">CORE_IO_FAULT</h3>
                    <p class="text-[11px] font-headings font-bold text-danger-rose/60 uppercase tracking-widest leading-none">Unable to establish secure handshake with NAS: <span class="text-danger-rose">{{ $routerName ?? 'Default' }}</span></p>
                </div>
            </div>
            <x-enterprise.button :route="route('admin.settings.mikrotik')" variant="secondary" size="lg" class="px-10 py-4 h-14 uppercase tracking-widest text-[10px] font-black border-slate-200">
                <i data-lucide="key" class="w-4 h-4 mr-3"></i> REPAIR HANDSHAKE
            </x-enterprise.button>
        </div>
        <i data-lucide="alert-triangle" class="absolute -right-12 -bottom-12 w-64 h-64 text-danger-rose opacity-[0.02] pointer-events-none rotate-12"></i>
    </div>
    @else
    <!-- Tabs Hub -->
    <div class="bg-white border border-slate-200 rounded-[2.5rem] shadow-sm overflow-hidden">
        <div class="p-3 border-b border-slate-100 bg-slate-50/40">
            <nav class="flex gap-2">
                <button @click="activeTab = 'pppoe'" :class="activeTab === 'pppoe' ? 'bg-white text-brand-indigo shadow-sm border border-slate-200' : 'text-slate-400 hover:text-saas-text-heading'" class="px-8 py-4 rounded-2xl text-[10px] font-headings font-black uppercase tracking-widest transition-all flex items-center gap-3 cursor-pointer">
                    <i data-lucide="ethernet" class="w-4 h-4"></i> PPPOE_ACTIVE ({{ count($pppoeActive ?? []) }})
                </button>
                <button @click="activeTab = 'hotspot'" :class="activeTab === 'hotspot' ? 'bg-white text-brand-indigo shadow-sm border border-slate-200' : 'text-slate-400 hover:text-saas-text-heading'" class="px-8 py-4 rounded-2xl text-[10px] font-headings font-black uppercase tracking-widest transition-all flex items-center gap-3 cursor-pointer">
                    <i data-lucide="wifi" class="w-4 h-4"></i> HOTSPOT_ACTIVE ({{ count($hotspotActive ?? []) }})
                </button>
                <button @click="activeTab = 'system'" :class="activeTab === 'system' ? 'bg-white text-brand-indigo shadow-sm border border-slate-200' : 'text-slate-400 hover:text-saas-text-heading'" class="px-8 py-4 rounded-2xl text-[10px] font-headings font-black uppercase tracking-widest transition-all flex items-center gap-3 cursor-pointer">
                    <i data-lucide="settings" class="w-4 h-4"></i> HARDWARE_METRICS
                </button>
            </nav>
        </div>

        <!-- PPPoE Content -->
        <div x-show="activeTab === 'pppoe'" class="pb-10 animate-in fade-in duration-700">
            <x-enterprise.data-table density="compact" sticky="true">
                 <thead class="bg-slate-50/80 border-b border-slate-200/60 sticky top-0 z-10 backdrop-blur-md">
                    <tr>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Customer (Real Name)</th>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Username (Node)</th>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">IP Address</th>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Package Tier</th>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Uptime</th>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Pulse</th>
                        <th class="px-8 py-4 text-right pr-12 text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Gov</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($pppoeActive ?? [] as $session)
                <tr class="group hover:bg-slate-50 transition-all duration-300 cursor-pointer">
                    <td class="px-8 py-4">
                        <div class="flex items-center gap-4">
                            <span class="w-3 h-3 rounded-full bg-success-emerald shadow-[0_0_8px_rgba(16,185,129,0.4)] animate-pulse"></span>
                            <span class="text-[13px] font-headings font-extrabold text-saas-text-heading group-hover:text-brand-indigo transition-colors uppercase leading-none">{{ $session['customer_name'] }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-4">
                        <span class="text-[12px] font-geist-mono font-bold text-slate-700 leading-none">{{ $session['name'] }}</span>
                    </td>
                    <td class="px-8 py-4">
                        <span class="text-[11px] font-geist-mono font-bold text-slate-500 tabular-nums leading-none">{{ $session['address'] ?? 'DYNAMIC' }}</span>
                    </td>
                    <td class="px-8 py-4">
                        <span class="text-[9px] font-bold text-brand-indigo/60 uppercase tracking-widest leading-none">{{ $session['package_name'] }}</span>
                    </td>
                    <td class="px-8 py-4">
                        <span class="text-[11px] font-geist-mono font-black text-slate-600 tracking-tighter tabular-nums uppercase leading-none">{{ $session['uptime'] ?? '--:--:--' }}</span>
                    </td>
                    <td class="px-8 py-4" id="pulse-{{ $session['name'] }}">
                        <button onclick="pingUser('{{ $session['name'] }}')" class="flex items-center gap-2 px-3 py-1 bg-slate-100 text-slate-400 hover:bg-brand-indigo/10 hover:text-brand-indigo rounded-lg text-[9px] font-headings font-black uppercase tracking-widest transition-all">
                            <i data-lucide="activity" class="w-3 h-3"></i> PING
                        </button>
                    </td>
                    <td class="px-8 py-4 pr-12 text-right">
                        <button onclick="disconnectUser('{{ $session['name'] }}', 'pppoe')" class="w-8 h-8 bg-white border border-slate-200 text-slate-400 hover:text-danger-rose hover:border-danger-rose/30 rounded-lg flex items-center justify-center transition-all shadow-sm cursor-pointer" title="TERMINATE">
                            <i data-lucide="power" class="w-3.5 h-3.5"></i>
                        </button>
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-10 py-32 text-center bg-white">
                            <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-6">
                                <i data-lucide="ghost" class="w-8 h-8 text-slate-200"></i>
                            </div>
                            <p class="text-[9px] font-headings font-bold text-slate-300 uppercase tracking-widest">Financial Ledger Sync-Locked</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </x-enterprise.data-table>
        </div>

        <!-- Hotspot Content (v24.147) -->
        <div x-show="activeTab === 'hotspot'" class="pb-10 animate-in fade-in duration-700" style="display: none;">
            <x-enterprise.data-table density="compact" sticky="true">
                 <thead class="bg-slate-50/80 border-b border-slate-200/60 sticky top-0 z-10 backdrop-blur-md">
                    <tr>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Customer (Real Name)</th>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Login / Node</th>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">IP Address</th>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Compliance</th>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Uptime</th>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Pulse</th>
                        <th class="px-8 py-4 text-right pr-12 text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Gov</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($hotspotActive ?? [] as $session)
                <tr class="group hover:bg-slate-50 transition-all duration-300 cursor-pointer">
                    <td class="px-8 py-4">
                        <div class="flex items-center gap-4">
                            <span class="w-3 h-3 rounded-full bg-success-emerald shadow-[0_0_8px_rgba(16,185,129,0.4)] animate-pulse"></span>
                            <span class="text-[13px] font-headings font-extrabold text-saas-text-heading group-hover:text-brand-indigo transition-colors uppercase leading-none">{{ $session['customer_name'] }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-4">
                        <span class="text-[12px] font-geist-mono font-bold text-slate-700 leading-none">{{ $session['user'] }}</span>
                    </td>
                    <td class="px-8 py-4">
                        <span class="text-[11px] font-geist-mono font-bold text-slate-500 tabular-nums leading-none">{{ $session['address'] ?? 'DYNAMIC' }}</span>
                    </td>
                    <td class="px-8 py-4">
                         <span class="text-[10px] font-geist-mono font-bold text-slate-600 uppercase tracking-widest leading-none">{{ $session['mac_address'] ?? 'NULL' }}</span>
                    </td>
                    <td class="px-8 py-4">
                        <span class="text-[11px] font-geist-mono font-black text-slate-600 tracking-tighter tabular-nums uppercase leading-none">{{ $session['uptime'] ?? '--:--:--' }}</span>
                    </td>
                    <td class="px-8 py-4" id="pulse-{{ $session['user'] }}">
                        <button onclick="pingUser('{{ $session['user'] }}')" class="flex items-center gap-2 px-3 py-1 bg-slate-100 text-slate-400 hover:bg-brand-indigo/10 hover:text-brand-indigo rounded-lg text-[9px] font-headings font-black uppercase tracking-widest transition-all">
                            <i data-lucide="activity" class="w-3 h-3"></i> PING
                        </button>
                    </td>
                    <td class="px-8 py-4 pr-12 text-right">
                        <button onclick="disconnectUser('{{ $session['user'] }}', 'hotspot')" class="w-8 h-8 bg-white border border-slate-200 text-slate-400 hover:text-danger-rose hover:border-danger-rose/30 rounded-lg flex items-center justify-center transition-all shadow-sm cursor-pointer" title="TERMINATE">
                            <i data-lucide="power" class="w-3.5 h-3.5"></i>
                        </button>
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-10 py-32 text-center bg-white">
                            <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-6">
                                <i data-lucide="ghost" class="w-8 h-8 text-slate-200"></i>
                            </div>
                            <p class="text-[9px] font-headings font-bold text-slate-300 uppercase tracking-widest">Ghost Town: No Hotspot Nodes Detected</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </x-enterprise.data-table>
        </div>

        <!-- Hardware System Metrics -->
        <div x-show="activeTab === 'system'" class="p-12 animate-in fade-in duration-700 grid grid-cols-1 md:grid-cols-2 gap-8 bg-white" style="display: none;">
            <div class="bg-slate-100/30 border border-slate-200/60 rounded-3xl p-10 space-y-8">
                <h3 class="text-sm font-sora font-black text-saas-text-heading uppercase tracking-widest flex items-center gap-3">
                    <i data-lucide="cpu" class="w-4 h-4 text-brand-indigo"></i> Core Hardwares
                </h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center bg-white/50 p-4 rounded-2xl border border-white">
                        <span class="text-[10px] font-headings font-bold text-slate-400 uppercase tracking-widest leading-none">BOARD_NAME</span>
                        <span class="text-[11px] font-headings font-black text-saas-text-heading uppercase leading-none">{{ $systemResource['board-name'] ?? 'RECONFIGURATION' }}</span>
                    </div>
                    <div class="flex justify-between items-center bg-white/50 p-4 rounded-2xl border border-white">
                        <span class="text-[10px] font-headings font-bold text-slate-400 uppercase tracking-widest leading-none">OS_VERSION</span>
                        <span class="text-[12px] font-geist-mono font-black text-brand-indigo uppercase tracking-tighter">v{{ $systemResource['version'] ?? '--' }}</span>
                    </div>
                    <div class="flex justify-between items-center bg-white/50 p-4 rounded-2xl border border-white">
                        <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest">Density Controls</span>
                        <span class="text-[12px] font-geist-mono font-black text-success-emerald uppercase tracking-tighter">{{ $systemResource['uptime'] ?? '--' }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-slate-100/30 border border-slate-200/60 rounded-3xl p-10 space-y-8">
                <h3 class="text-sm font-sora font-black text-saas-text-heading uppercase tracking-widest flex items-center gap-3">
                    <i data-lucide="activity" class="w-4 h-4 text-success-emerald"></i> Resource Pulse
                </h3>
                <div class="space-y-8">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-[10px] font-headings font-bold text-slate-400 uppercase tracking-widest leading-none">CPU Utilization</span>
                            <span class="text-sm font-geist-mono font-black text-saas-text-heading leading-none">{{ $stats['cpu_load'] ?? 0 }}%</span>
                        </div>
                        <div class="w-full bg-slate-200/60 h-2 rounded-full overflow-hidden">
                            <div class="bg-brand-indigo h-full transition-all duration-1000 shadow-[0_0_10px_rgba(79,70,229,0.3)]" style="width: {{ $stats['cpu_load'] ?? 0 }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-[10px] font-headings font-bold text-slate-400 uppercase tracking-widest leading-none">Memory Committed</span>
                            <span class="text-sm font-geist-mono font-black text-saas-text-heading leading-none">{{ $stats['memory_usage'] ?? 0 }}%</span>
                        </div>
                        <div class="w-full bg-slate-200/60 h-2 rounded-full overflow-hidden">
                            <div class="bg-success-emerald h-full transition-all duration-1000 shadow-[0_0_10px_rgba(16,185,129,0.3)]" style="width: {{ $stats['memory_usage'] ?? 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function pingUser(username) {
    const container = document.getElementById(`pulse-${username}`);
    const originalContent = container.innerHTML;
    
    container.innerHTML = `<div class="flex items-center gap-2 text-brand-indigo animate-pulse"><i data-lucide="loader-2" class="w-3 h-3 animate-spin"></i><span class="text-[9px] font-black">PROBING...</span></div>`;
    lucide.createIcons();

    fetch('{{ route("admin.mikrotik.ping") }}?username=' + username + '&router_id={{ $selectedRouterId }}')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                container.innerHTML = `<span class="px-3 py-1 bg-success-emerald/10 text-success-emerald rounded-lg text-[10px] font-geist-mono font-black tabular-nums">${data.latency}</span>`;
            } else {
                container.innerHTML = `<span class="px-3 py-1 bg-danger-rose/10 text-danger-rose rounded-lg text-[10px] font-geist-mono font-black tabular-nums">${data.latency}</span>`;
            }
        })
        .catch(err => {
            container.innerHTML = originalContent;
            lucide.createIcons();
        });
}

function disconnectUser(username, type) {
    Swal.fire({
        title: 'TERMINATE_SESSION?',
        text: `Disconnect ${username} from core?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f43f5e',
        cancelButtonColor: '#1e293b',
        confirmButtonText: 'YES_TERMINATE',
        cancelButtonText: 'ABORT',
        background: '#ffffff',
        color: '#1e293b',
        customClass: {
            title: 'font-headings font-black uppercase text-lg',
            popup: 'rounded-[1.5rem] border border-slate-200',
            confirmButton: 'rounded-xl px-10 py-3 font-black text-[10px]',
            cancelButton: 'rounded-xl px-10 py-3 font-black text-[10px]'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('{{ route("admin.mikrotik.disconnect") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ username: username, type: type })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Session Terminated Successfully', type: 'success' } }));
                    setTimeout(() => location.reload(), 800);
                } else {
                    window.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Termination Failed', type: 'error' } }));
                }
            });
        }
    });
}
</script>
@endpush
