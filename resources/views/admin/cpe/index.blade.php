@extends('layouts.enterprise.admin')

@section('title', 'Hardware Hub: CPE & ZTP Matrix')
@section('page-title', 'Global Asset Management')

@section('admin-content')
<div class="space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24" x-data="{ selectedDevices: [], activeTab: 'cpe' }">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Asset Intelligence layer</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Hardware<br><span class="text-brand-indigo">Inventory Hub</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                ZTP Provisioning and CPE TR-069 orchestration via GenieACS
            </p>
        </div>
        <div class="flex items-center gap-3">
            @if($connected ?? false)
                <div class="px-6 py-4 bg-success-emerald/5 border border-success-emerald/10 rounded-2xl flex items-center gap-3 shadow-sm/soft">
                    <span class="w-2.5 h-2.5 bg-success-emerald rounded-full animate-pulse shadow-[0_0_8px_currentColor]"></span>
                    <span class="text-[10px] font-outfit font-black text-success-emerald uppercase tracking-widest italic leading-none">GenieACS Connected</span>
                </div>
            @else
                <button onclick="document.getElementById('acsSettingsModal').classList.remove('hidden')" class="px-8 py-4 bg-danger-rose text-white rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-layered-rose hover:scale-[1.02] transition-all italic flex items-center gap-3">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                    FIX ACS CONNECTION
                </button>
            @endif
        </div>
    </div>

    <!-- Telemetry Pulse (Hardware Stats) -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <x-enterprise.premium-card class="py-6 group">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-brand-indigo/5 border border-brand-indigo/10 rounded-xl flex items-center justify-center text-brand-indigo group-hover:scale-110 transition-transform">
                    <i data-lucide="server" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic leading-none">Total Assets</p>
                    <p class="text-3xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums leading-none">{{ $stats['total'] ?? 0 }}</p>
                </div>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="py-6 border-success-emerald/20 shadow-sm/soft group">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-success-emerald/5 border border-success-emerald/10 rounded-xl flex items-center justify-center text-success-emerald group-hover:scale-110 transition-transform">
                    <i data-lucide="zap" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic leading-none">Online Nodes</p>
                    <p class="text-3xl font-geist font-black text-success-emerald italic tracking-tighter tabular-nums leading-none">{{ $stats['online'] ?? 0 }}</p>
                </div>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="py-6 border-danger-rose/20 shadow-sm/soft group">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-danger-rose/5 border border-danger-rose/10 rounded-xl flex items-center justify-center text-danger-rose group-hover:scale-110 transition-transform">
                    <i data-lucide="power-off" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic leading-none">Offline Nodes</p>
                    <p class="text-3xl font-geist font-black text-danger-rose italic tracking-tighter tabular-nums leading-none">{{ $stats['offline'] ?? 0 }}</p>
                </div>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="py-6 border-warning-amber/20 shadow-sm/soft group">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-warning-amber/5 border border-warning-amber/10 rounded-xl flex items-center justify-center text-warning-amber group-hover:scale-110 transition-transform">
                    <i data-lucide="sparkles" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic leading-none">ZTP Queue</p>
                    <p class="text-3xl font-geist font-black text-warning-amber italic tracking-tighter tabular-nums leading-none">{{ count($ztpCustomers ?? []) }}</p>
                </div>
            </div>
        </x-enterprise.premium-card>
    </div>

    <!-- Intelligence Navigation -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 bg-white p-2 border border-slate-200/60 rounded-[2rem] shadow-sm/soft">
        <div class="flex p-1.5 gap-2">
            <button @click="activeTab = 'cpe'" 
                :class="activeTab === 'cpe' ? 'bg-brand-indigo text-white shadow-layered-indigo' : 'bg-transparent text-slate-400 hover:text-saas-text-heading'"
                class="px-10 py-3.5 rounded-2xl text-[10px] font-outfit font-black uppercase tracking-widest transition-all italic flex items-center gap-2">
                <i data-lucide="server" class="w-3.5 h-3.5"></i> ACTIVE_CPE_MATRIX
            </button>
            <button @click="activeTab = 'ztp'" 
                :class="activeTab === 'ztp' ? 'bg-brand-indigo text-white shadow-layered-indigo' : 'bg-transparent text-slate-400 hover:text-saas-text-heading'"
                class="px-10 py-3.5 rounded-2xl text-[10px] font-outfit font-black uppercase tracking-widest transition-all italic flex items-center gap-2 relative">
                <i data-lucide="wand-2" class="w-3.5 h-3.5"></i> PROVISION_ZTP_HUB
                @if(count($ztpCustomers ?? []) > 0)
                    <span class="absolute -top-1 -right-1 flex h-4 w-4">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-danger-rose opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-4 w-4 bg-danger-rose text-[8px] font-black items-center justify-center text-white">{{ count($ztpCustomers) }}</span>
                    </span>
                @endif
            </button>
        </div>
        
        <div class="pr-6 flex items-center gap-6">
            <button onclick="document.getElementById('acsSettingsModal').classList.remove('hidden')" 
                    class="text-[10px] font-outfit font-black text-warning-amber uppercase tracking-widest flex items-center gap-2 hover:opacity-80 transition-opacity italic">
                <i data-lucide="settings" class="w-4 h-4"></i> ACS_INTEGRATION_CONFIG
            </button>
        </div>
    </div>

    <!-- Interaction Hub (Main Matrix) -->
    <div x-show="activeTab === 'cpe'" class="space-y-8 animate-in fade-in slide-in-from-top-4 duration-500">
        <!-- Search & Control -->
        <x-enterprise.premium-card class="bg-white/50 backdrop-blur-sm p-4">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <form method="GET" class="w-full md:w-96 relative group">
                    <input type="text" name="search" value="{{ request('search') }}" 
                        placeholder="SEARCH_BY_SERIAL_OR_ID..." 
                        class="w-full pl-14 pr-6 py-4 bg-white border border-slate-200 rounded-2xl text-[12px] font-geist font-bold text-saas-text-heading placeholder:text-slate-400 focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all shadow-sm/soft italic uppercase">
                    <i data-lucide="search" class="absolute left-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 transition-colors group-focus-within:text-brand-indigo"></i>
                </form>

                <div class="flex items-center gap-3" x-show="selectedDevices.length > 0">
                    <button onclick="bulkRefresh()" class="px-8 py-3.5 bg-brand-indigo text-white rounded-xl text-[9px] font-black uppercase tracking-widest shadow-sm hover:scale-105 transition-all italic">
                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5 mr-2 inline"></i> BULK_REFRESH
                    </button>
                    <button onclick="bulkReboot()" class="px-8 py-3.5 bg-warning-amber text-white rounded-xl text-[9px] font-black uppercase tracking-widest shadow-sm hover:scale-105 transition-all italic">
                        <i data-lucide="power" class="w-3.5 h-3.5 mr-2 inline"></i> BULK_REBOOT
                    </button>
                </div>
            </div>
        </x-enterprise.premium-card>

        <!-- Device Matrix Table -->
        <x-enterprise.data-table>
            <thead class="bg-slate-50/80 border-b border-slate-200/60 sticky top-0 z-10 backdrop-blur-md">
                <tr>
                    <th class="px-8 py-5 text-left w-12">
                        <input type="checkbox" @change="selectedDevices = $event.target.checked ? {{ json_encode($devices->pluck('id')) }} : []" class="w-4 h-4 rounded border-slate-300 text-brand-indigo focus:ring-brand-indigo/20">
                    </th>
                    <th class="px-8 py-5 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Unit Identity</th>
                    <th class="px-8 py-5 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Hardware Model</th>
                    <th class="px-8 py-5 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Telemetry Hub (IP)</th>
                    <th class="px-8 py-5 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Operational State</th>
                    <th class="px-8 py-5 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Last Heartbeat</th>
                    <th class="px-8 py-5 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">Command Hub</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($devices ?? [] as $device)
                <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                    <td class="px-8 py-5">
                        <input type="checkbox" :value="'{{ $device['id'] }}'" x-model="selectedDevices" class="w-4 h-4 rounded border-slate-300 text-brand-indigo focus:ring-brand-indigo/20">
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex flex-col">
                            <span class="text-[13px] font-outfit font-extrabold text-saas-text-heading group-hover:text-brand-indigo transition-colors uppercase italic">{{ $device['serial'] ?? 'UNKNOWN_NODE' }}</span>
                            <span class="text-[9px] font-geist font-bold text-slate-300 lowercase tabular-nums mt-0.5">{{ Str::limit($device['id'], 24) }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex flex-col">
                            <span class="text-[12px] font-outfit font-bold text-saas-text-heading uppercase italic">{{ $device['model'] ?? 'VIRTUAL_MODEL' }}</span>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-200"></span>
                                <span class="text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">{{ $device['manufacturer'] ?? 'OEM' }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <span class="inline-flex px-3 py-1 bg-slate-50 border border-slate-100 rounded-lg font-geist font-black text-[11px] text-brand-indigo tabular-nums italic shadow-inner/soft">{{ $device['ip_address'] ?? '0.0.0.0' }}</span>
                    </td>
                    <td class="px-8 py-5">
                        @if($device['status'] === 'online')
                            <x-enterprise.badge variant="success" size="sm" class="italic flex items-center gap-2">
                                <span class="w-1 h-1 bg-current rounded-full animate-pulse shadow-[0_0_8px_currentColor]"></span> ONLINE_PULSE
                            </x-enterprise.badge>
                        @else
                            <x-enterprise.badge variant="danger" size="sm" class="italic">OFFLINE_VOID</x-enterprise.badge>
                        @endif
                    </td>
                    <td class="px-8 py-5 text-[11px] font-geist font-bold text-saas-text-muted italic tabular-nums">
                        {{ $device['last_inform'] }}
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex items-center justify-end gap-2.5">
                            <a href="{{ route('admin.cpe.show', urlencode($device['id'])) }}" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="RECON_UNIT">
                                <i data-lucide="eye" class="w-3.5 h-3.5" style="stroke-width: 2.5"></i>
                            </a>
                            <button onclick="refreshDevice('{{ $device['id'] }}')" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-success-emerald hover:border-success-emerald/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="SYNC_TELEMETRY">
                                <i data-lucide="refresh-cw" class="w-3.5 h-3.5" style="stroke-width: 2.5"></i>
                            </button>
                            <button onclick="rebootDevice('{{ $device['id'] }}')" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-warning-amber hover:border-warning-amber/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="REBOOT_HARDWARE">
                                <i data-lucide="power" class="w-3.5 h-3.5" style="stroke-width: 2.5"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-8 py-32 text-center grayscale opacity-60">
                        <div class="w-20 h-20 bg-slate-50 border border-slate-100 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 shadow-inner/soft">
                            <i data-lucide="router" class="w-10 h-10 text-slate-300"></i>
                        </div>
                        <h5 class="text-[13px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic">VACUUM_DETECTED_IN_FLEET</h5>
                        <p class="text-[10px] font-outfit font-bold text-saas-text-muted mt-2 italic">GenieACS reported no active CPE devices in the orchestration matrix.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </x-enterprise.data-table>
    </div>

    <!-- ZTP Provisioning Hub (Secondary Hub) -->
    <div x-show="activeTab === 'ztp'" class="space-y-8 animate-in fade-in slide-in-from-top-4 duration-500" style="display: none;">
        <!-- Technical Directive -->
        <div class="bg-brand-indigo/5 border border-brand-indigo/10 p-8 rounded-[2.5rem] relative overflow-hidden group">
            <div class="absolute -right-10 -top-10 w-48 h-48 bg-brand-indigo/5 rounded-full blur-3xl opacity-50 transition-transform group-hover:scale-110"></div>
            <div class="flex items-start gap-6 relative">
                <div class="w-14 h-14 bg-white border border-brand-indigo/20 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm/soft shrink-0">
                    <i data-lucide="terminal" class="w-7 h-7"></i>
                </div>
                <div class="space-y-4">
                    <h3 class="text-[14px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-tight italic">Provisioning Protocol: TR-069 ZTP</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-[11px] font-outfit font-bold text-saas-text-muted leading-relaxed italic opacity-80">
                        <div class="space-y-1">
                            <p class="text-brand-indigo uppercase font-black">1. Remote Initialization</p>
                            <p>Access the technician portal or use 'Login Remote' to access the new customer node's local interface.</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-brand-indigo uppercase font-black">2. ACS Interconnect</p>
                            <p>Deploy the ACS URL and Credentials provided below into the hardware's TR-069 / WAN configuration layer.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ZTP Registry -->
        <x-enterprise.data-table>
            <thead class="bg-slate-50/80 border-b border-slate-200/60 sticky top-0 z-10 backdrop-blur-md">
                <tr>
                    <th class="px-8 py-5 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Subscriber Node</th>
                    <th class="px-8 py-5 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic bg-brand-indigo/[0.02]">ACS_AUTH :: USERNAME</th>
                    <th class="px-8 py-5 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic bg-brand-indigo/[0.02]">ACS_AUTH :: SECRET</th>
                    <th class="px-8 py-5 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic bg-brand-indigo/[0.02]">ACS_PROTOCOL :: URL</th>
                    <th class="px-8 py-5 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">Unit Remote</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse ($ztpCustomers ?? [] as $customer)
                <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-slate-300 text-[10px] font-black italic shadow-inner group-hover:bg-brand-indigo group-hover:text-white group-hover:border-brand-indigo transition-all">
                                {{ substr($customer->name, 0, 1) }}
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[13px] font-outfit font-extrabold text-saas-text-heading uppercase italic">{{ $customer->name }}</span>
                                <span class="text-[9px] font-geist font-black text-slate-300 uppercase italic tracking-widest mt-0.5">UID_{{ $customer->username }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-5 bg-brand-indigo/[0.01]">
                        <span class="text-xs font-geist font-black text-saas-text-heading font-mono select-all">{{ $customer->pppoe_username }}</span>
                    </td>
                    <td class="px-8 py-5 bg-brand-indigo/[0.01]">
                        <span class="text-xs font-geist font-bold text-saas-text-muted font-mono select-all">{{ $customer->pppoe_password }}</span>
                    </td>
                    <td class="px-8 py-5 bg-brand-indigo/[0.01]">
                        <span class="text-[10px] font-geist font-bold text-slate-400 font-mono select-all truncate max-w-[200px]">{{ $acsUrl }}</span>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex justify-end">
                            @if($customer->static_ip)
                                <a href="http://{{ $customer->static_ip }}" target="_blank" class="px-6 py-2.5 bg-brand-indigo text-white rounded-xl text-[9px] font-black uppercase tracking-widest shadow-layered-indigo hover:scale-105 transition-all italic flex items-center gap-2">
                                    <i data-lucide="monitor" class="w-3.5 h-3.5"></i> LOGIN_REMOTE
                                </a>
                            @else
                                <span class="text-[9px] font-outfit font-bold text-slate-300 uppercase italic">TELEMETRY_GHOST</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-20 text-center grayscale opacity-40">
                        <i data-lucide="satellite-dish" class="w-10 h-10 text-slate-300 mx-auto mb-4"></i>
                        <h5 class="text-[11px] font-outfit font-black text-saas-text-muted uppercase tracking-widest italic">Provisioning Queue Clear</h5>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </x-enterprise.data-table>
    </div>

    <!-- GENIEACS CONFIG MODAL (Integrated UI) -->
    <div id="acsSettingsModal" class="fixed inset-0 z-[100] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-saas-text-heading/60 backdrop-blur-md transition-opacity" aria-hidden="true" onclick="document.getElementById('acsSettingsModal').classList.add('hidden')"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-[3rem] text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full p-2 border border-slate-200">
                 <div class="bg-slate-50 p-8 rounded-[2.5rem] border border-slate-100">
                    <form action="{{ route('admin.settings.genieacs.save') }}" method="POST">
                        @csrf
                        <div class="flex items-center gap-4 mb-10">
                            <div class="w-12 h-12 bg-warning-amber rounded-2xl flex items-center justify-center text-white shadow-layered-orange">
                                <i data-lucide="shield-alert" class="w-6 h-6"></i>
                            </div>
                            <h3 class="text-xl font-outfit font-black text-saas-text-heading italic uppercase tracking-tight">ACS Configuration</h3>
                        </div>

                        <div class="space-y-8">
                            @php $modalAcsModel = \App\Models\IntegrationSetting::getByType('genieacs'); @endphp
                            
                            <x-enterprise.form-group label="GenieACS Primary UI URL" name="url">
                                <x-enterprise.input type="url" name="url" value="{{ $modalAcsModel?->getConfig('url') }}" placeholder="http://192.168.1.10:3000" class="italic" />
                            </x-enterprise.form-group>

                            <x-enterprise.form-group label="NBI Interface (API URL)" name="api_url">
                                <x-enterprise.input type="url" name="api_url" value="{{ $modalAcsModel?->getConfig('api_url') }}" placeholder="http://192.168.1.10:7557" class="italic" />
                            </x-enterprise.form-group>

                            <div class="grid grid-cols-2 gap-6">
                                <x-enterprise.form-group label="API_ACCESS_ID" name="username">
                                    <x-enterprise.input type="text" name="username" value="{{ $modalAcsModel?->getConfig('username') }}" class="font-mono" />
                                </x-enterprise.form-group>
                                <x-enterprise.form-group label="API_AUTH_SECRET" name="password">
                                    <x-enterprise.input type="password" name="password" value="{{ $modalAcsModel?->getConfig('password') }}" class="font-mono" />
                                </x-enterprise.form-group>
                            </div>

                            <label class="flex items-center gap-4 cursor-pointer group pt-4">
                                <div class="relative">
                                    <input type="checkbox" name="enabled" value="true" {{ $modalAcsModel?->enabled ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-success-emerald"></div>
                                </div>
                                <span class="text-[10px] font-outfit font-black text-saas-text-muted uppercase tracking-widest italic group-hover:text-saas-text-heading transition-colors">ACTIVATE_TR-069_INTERFACES</span>
                            </label>
                        </div>

                        <div class="flex items-center gap-4 mt-12">
                            <button type="button" @click="document.getElementById('acsSettingsModal').classList.add('hidden')" class="flex-1 py-4 bg-white border border-slate-200 text-slate-400 font-outfit font-black text-[10px] uppercase tracking-[0.2em] rounded-2xl hover:bg-slate-50 transition-all italic">ABORT_CHANGES</button>
                            <button type="submit" class="flex-1 py-4 bg-brand-indigo text-white font-outfit font-black text-[10px] uppercase tracking-[0.2em] rounded-2xl shadow-layered-indigo hover:scale-[1.02] active:scale-95 transition-all italic">SAVE_PROTOCOL</button>
                        </div>
                    </form>
                 </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function refreshDevice(deviceId) {
        _showConfirm({
            title: 'Initiate Synchronization?',
            message: 'Executing recursive parameter refresh for unit: ' + deviceId,
            variant: 'brand',
            onConfirm: () => {
                fetch(`/admin/cpe/${encodeURIComponent(deviceId)}/refresh`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                })
                .then(r => r.json())
                .then(d => d.success ? _showSuccessToast(d.message) : _showErrorToast(d.message));
            }
        });
    }

    function rebootDevice(deviceId) {
        _showConfirm({
            title: 'Cold Reboot Signal?',
            message: 'This will terminate active terminal connections on unit: ' + deviceId,
            variant: 'warning',
            onConfirm: () => {
                fetch(`/admin/cpe/${encodeURIComponent(deviceId)}/reboot`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                })
                .then(r => r.json())
                .then(d => d.success ? _showSuccessToast(d.message) : _showErrorToast(d.message));
            }
        });
    }

    function bulkRefresh() {
        const devices = Alpine.raw(Alpine.$data(document.querySelector('[x-data]')).selectedDevices);
        if (devices.length === 0) return;
        _showConfirm({
            title: 'Bulk Data Sync?',
            message: 'Dispatching refresh pulse to ' + devices.length + ' orchestrated nodes',
            onConfirm: () => {
                fetch('/admin/cpe/bulk-refresh', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ device_ids: devices })
                })
                .then(r => r.json())
                .then(d => { _showSuccessToast(d.message); setTimeout(() => location.reload(), 1500); });
            }
        });
    }

    function bulkReboot() {
        const devices = Alpine.raw(Alpine.$data(document.querySelector('[x-data]')).selectedDevices);
        if (devices.length === 0) return;
        _showConfirm({
            title: 'Mass Reboot Sequence?',
            message: 'Broadcasting cold-start command to ' + devices.length + ' field units',
            variant: 'danger',
            onConfirm: () => {
                fetch('/admin/cpe/bulk-reboot', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ device_ids: devices })
                })
                .then(r => r.json())
                .then(d => { _showSuccessToast(d.message); setTimeout(() => location.reload(), 1500); });
            }
        });
    }
</script>
@endpush
