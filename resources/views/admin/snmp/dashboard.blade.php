@extends('layouts.enterprise.admin')

@section('title', 'Network Monitor')
@section('page-title', 'Network Health')

@section('admin-content')
<div class="space-y-12 animate-in pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8">
        <div>
            <h1 class="text-4xl font-extrabold text-white tracking-tighter uppercase italic leading-none">Network Dashboard</h1>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.4em] mt-2 italic font-mono">Live status of all network devices.</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.snmp.index') }}" class="px-10 py-5 bg-white text-obsidian rounded-[2rem] text-[10px] font-black uppercase tracking-[0.3em] hover:bg-slate-200 transition-all active:scale-95 flex items-center gap-3 shadow-glow-white-sm">
                <i data-lucide="settings" class="w-5 h-5"></i> Manage Devices
            </a>
        </div>
    </div>

    @if(!$enabled)
    <div class="p-8 bg-warning-amber/10 border border-warning-amber/20 rounded-[3rem] flex items-center gap-8 backdrop-blur-3xl">
        <div class="w-16 h-16 bg-warning-amber/20 rounded-[1.5rem] flex items-center justify-center text-warning-amber shadow-glow-amber-sm">
            <i data-lucide="alert-triangle" class="w-8 h-8"></i>
        </div>
        <div>
            <span class="text-[10px] font-black text-warning-amber uppercase tracking-[0.4em] block italic mb-1">Monitoring Disabled</span>
            <p class="text-xs font-bold text-white uppercase italic tracking-tight">System is awaiting environment activation (SNMP_ENABLED=true).</p>
        </div>
    </div>
    @else

    <!-- Summary Pulse -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <x-enterprise.premium-card>
            <div class="flex flex-col items-center text-center gap-4 py-4">
                <div class="w-14 h-14 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center text-signal-blue group-hover:shadow-glow-blue-sm transition-all duration-700">
                    <i data-lucide="server" class="w-7 h-7"></i>
                </div>
                <div>
                    <span class="text-[8px] font-black text-slate-500 uppercase tracking-widest block mb-1">Total Devices</span>
                    <span class="text-3xl font-black text-white font-mono tracking-tighter">{{ count($devices) }}</span>
                </div>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card>
            <div class="flex flex-col items-center text-center gap-4 py-4">
                <div class="w-14 h-14 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center text-success-emerald group-hover:shadow-glow-emerald-sm transition-all duration-700">
                    <i data-lucide="shield-check" class="w-7 h-7"></i>
                </div>
                <div>
                    <span class="text-[8px] font-black text-slate-500 uppercase tracking-widest block mb-1">Online</span>
                    <span class="text-3xl font-black text-success-emerald font-mono tracking-tighter">{{ collect($devices)->where('online', true)->count() }}</span>
                </div>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card>
            <div class="flex flex-col items-center text-center gap-4 py-4">
                <div class="w-14 h-14 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center text-danger-rose group-hover:shadow-glow-rose-sm transition-all duration-700">
                    <i data-lucide="zap-off" class="w-7 h-7"></i>
                </div>
                <div>
                    <span class="text-[8px] font-black text-slate-500 uppercase tracking-widest block mb-1">Offline</span>
                    <span class="text-3xl font-black text-danger-rose font-mono tracking-tighter">{{ collect($devices)->where('online', false)->count() }}</span>
                </div>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card>
            <div class="flex flex-col items-center text-center gap-4 py-4">
                <div class="w-14 h-14 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center text-white/40">
                    <i data-lucide="clock-4" class="w-7 h-7"></i>
                </div>
                <div>
                    <span class="text-[8px] font-black text-slate-500 uppercase tracking-widest block mb-1">Last Check</span>
                    <span class="text-2xl font-black text-white font-mono tracking-tighter">{{ now()->format('H:i:s') }}</span>
                </div>
            </div>
        </x-enterprise.premium-card>
    </div>

    <!-- Live Status Grid -->
    <div class="bg-surface-deep/30 border border-white/10 rounded-[4rem] p-12 backdrop-blur-3xl shadow-2xl relative overflow-hidden">
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-signal-blue/5 rounded-full blur-[100px] pointer-events-none"></div>
        
        <h3 class="text-xl font-black text-white tracking-tighter uppercase italic mb-10 flex items-center gap-4">
            <span class="w-2 h-8 bg-signal-blue rounded-full"></span> Device Status List
        </h3>

        <div class="overflow-hidden bg-obsidian/20 border border-white/5 rounded-[3rem]">
            <x-enterprise.data-table :headers="['Device Name', 'IP Address', 'Status', 'Uptime', 'Action']">
                @forelse($devices as $item)
                <tr class="group hover:bg-white/5 transition-all border-b border-white/5 last:border-0">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-white/5 rounded-xl border border-white/10 flex items-center justify-center text-white/50 group-hover:text-signal-blue group-hover:border-signal-blue/50 transition-all">
                                <i data-lucide="cpu" class="w-5 h-5"></i>
                            </div>
                            <span class="text-[11px] font-black text-white uppercase italic tracking-tight">{{ $item['device']['name'] }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="text-[10px] font-black text-slate-500 font-mono tracking-widest italic uppercase">{{ $item['device']['host'] }}</span>
                    </td>
                    <td class="px-8 py-6">
                        @if($item['online'])
                        <span class="px-3 py-1 bg-success-emerald/10 text-success-emerald rounded-full text-[7px] font-black uppercase tracking-widest italic flex items-center gap-1.5 w-fit shadow-glow-emerald-sm">
                            <span class="w-1 h-1 bg-success-emerald rounded-full animate-pulse"></span>
                            Online
                        </span>
                        @else
                        <span class="px-3 py-1 bg-danger-rose/10 text-danger-rose rounded-full text-[7px] font-black uppercase tracking-widest italic flex items-center gap-1.5 w-fit shadow-glow-rose-sm">
                            <span class="w-1 h-1 bg-danger-rose rounded-full"></span>
                            Offline
                        </span>
                        @endif
                    </td>
                    <td class="px-8 py-6">
                        <span class="text-[10px] font-black text-slate-400 font-mono italic">{{ $item['system']['uptime'] ?? '---' }}</span>
                    </td>
                    <td class="px-8 py-6">
                        <a href="{{ route('admin.snmp.device', $item['device']['host']) }}" class="px-6 py-2.5 bg-white/5 border border-white/10 hover:border-signal-blue hover:text-signal-blue rounded-xl text-[8px] font-black uppercase tracking-widest transition-all">
                            Details
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-20 text-center italic opacity-30">
                        <span class="text-[9px] font-black uppercase tracking-[0.5em]">No devices found in the network monitoring list.</span>
                    </td>
                </tr>
                @endforelse
            </x-enterprise.data-table>
        </div>
    </div>
    @endif
</div>
@endsection


            @if(!$enabled)
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg">
                <p class="text-yellow-700">SNMP tidak aktif. Aktifkan di file .env</p>
            </div>
            @else

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg"><i class="fas fa-server text-blue-600 text-xl"></i></div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Total Devices</p>
                            <p class="text-2xl font-bold">{{ count($devices) }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-lg"><i class="fas fa-check-circle text-green-600 text-xl"></i></div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Online</p>
                            <p class="text-2xl font-bold text-green-600">{{ collect($devices)->where('online', true)->count() }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-red-100 rounded-lg"><i class="fas fa-times-circle text-red-600 text-xl"></i></div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Offline</p>
                            <p class="text-2xl font-bold text-red-600">{{ collect($devices)->where('online', false)->count() }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-lg"><i class="fas fa-clock text-purple-600 text-xl"></i></div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Last Check</p>
                            <p class="text-lg font-bold">{{ now()->format('H:i:s') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Devices Status -->
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="px-6 py-4 border-b"><h2 class="text-lg font-semibold">Device Status</h2></div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Device</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IP</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Uptime</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($devices as $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap font-medium">{{ $item['device']['name'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item['device']['host'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full {{ $item['online'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $item['online'] ? 'Online' : 'Offline' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $item['system']['uptime'] ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('admin.snmp.device', $item['device']['host']) }}" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No devices configured</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
