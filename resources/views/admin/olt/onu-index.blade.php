@extends('layouts.enterprise.admin')

@section('page-title-prefix', 'Network')
@section('page-title-suffix', 'Edge Asset Registry')
@section('title', 'ONU Management')

@section('topbar-stats')
    <div class="flex items-center gap-4">
        <x-enterprise.back-button :route="route('admin.olt.index')" />
        <div class="h-4 w-px bg-slate-200"></div>
        <div class="flex flex-col">
            <h1 class="text-[12px] font-headings font-black text-saas-text-heading uppercase tracking-tight leading-none">ONU_REGISTRY</h1>
            <p class="text-[8px] font-headings font-bold text-slate-400 uppercase tracking-widest mt-1">Distributed Subscriber Edge</p>
        </div>
    </div>
@endsection

@section('topbar-actions')
    <div class="flex items-center gap-3">
        <x-enterprise.button :route="route('admin.olt.index')" variant="secondary" size="sm" class="h-9 px-6 font-black uppercase tracking-widest text-[9px] shadow-sm">
            <i data-lucide="server" class="w-3.5 h-3.5 mr-2"></i> OLT_MATRIX
        </x-enterprise.button>
        <x-enterprise.button :route="route('admin.olt.onu.create')" variant="primary" size="sm" class="h-9 px-6 shadow-glow-indigo font-black uppercase tracking-widest text-[9px]">
            <i data-lucide="plus-circle" class="w-3.5 h-3.5 mr-2"></i> PROVISION_ONU
        </x-enterprise.button>
    </div>
@endsection

@section('content')
<div class="space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-1000 pb-24">

    <!-- Intelligent Search & Filter (Intelligence Hub) -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-2">
        <form action="" method="GET" class="flex flex-col lg:flex-row gap-6">
            <div class="flex-1 relative group">
                <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-indigo transition-colors">
                    <i data-lucide="search" class="w-5 h-5" style="stroke-width: 2"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="w-full pl-16 pr-8 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[13px] font-geist font-bold text-saas-text-heading placeholder:text-slate-400 focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all shadow-sm/soft"
                    placeholder="Search by SN, MAC, Name, or Customer...">
            </div>
            
            <div class="flex flex-wrap items-center gap-4">
                <div class="relative">
                    <select name="status" class="appearance-none pl-6 pr-12 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all cursor-pointer shadow-sm/soft italic">
                        <option value="">ALL STATUS</option>
                        <option value="online" {{ request('status') == 'online' ? 'selected' : '' }}>ONLINE</option>
                        <option value="offline" {{ request('status') == 'offline' ? 'selected' : '' }}>OFFLINE</option>
                        <option value="los" {{ request('status') == 'los' ? 'selected' : '' }}>LOS</option>
                        <option value="dyinggasp" {{ request('status') == 'dyinggasp' ? 'selected' : '' }}>POWER LOSS</option>
                    </select>
                    <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                </div>

                <div class="relative">
                    <select name="olt_id" class="appearance-none pl-6 pr-12 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all cursor-pointer shadow-sm/soft italic">
                        <option value="">ALL INFRASTRUCTURE</option>
                        @foreach($olts as $olt)
                        <option value="{{ $olt->id }}" {{ request('olt_id') == $olt->id ? 'selected' : '' }}>{{ strtoupper($olt->name) }}</option>
                        @endforeach
                    </select>
                    <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                </div>

                <button type="submit" class="px-10 py-5 bg-brand-indigo text-white rounded-[2rem] text-[10px] font-outfit font-black uppercase tracking-widest hover:shadow-layered-indigo transition-all active:scale-95 italic">
                    Filter
                </button>
            </div>
        </form>
    </x-enterprise.premium-card>

    <!-- Asset Table (The Matrix) -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden p-0">
        <x-enterprise.data-table>
            <thead class="bg-slate-50/50 border-y border-slate-200/60">
                <tr>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Status</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Serial / MAC</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">OLT</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Customer</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-center">Signal</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Last Online</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($onus as $onu)
                <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                    <td class="px-8 py-6">
                        <x-enterprise.badge 
                            :variant="$onu->status === 'online' ? 'success' : ($onu->status === 'los' ? 'danger' : ($onu->status === 'dyinggasp' ? 'warning' : 'neutral'))"
                            size="sm"
                            class="italic font-extrabold leading-none">
                            {{ strtoupper($onu->status) }}
                        </x-enterprise.badge>
                    </td>
                    <td class="px-8 py-6">
                        <div class="space-y-0.5">
                            <p class="text-[12px] font-geist font-bold text-saas-text-heading tracking-widest uppercase group-hover:text-brand-indigo transition-colors">{{ $onu->serial_number }}</p>
                            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic tracking-widest leading-none opacity-60">{{ $onu->name ?? 'No Name' }}</p>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <a href="{{ route('admin.olt.show', $onu->olt) }}" class="flex items-center gap-3 group/link max-w-xs">
                            <div class="w-8 h-8 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 group-hover/link:text-brand-indigo group-hover/link:border-brand-indigo/30 transition-all shadow-sm">
                                <i data-lucide="server" class="w-3.5 h-3.5"></i>
                            </div>
                            <span class="text-[11px] font-outfit font-extrabold text-saas-text-muted group-hover/link:text-saas-text-heading transition-all uppercase italic tracking-tight">{{ $onu->olt->name }}</span>
                        </a>
                    </td>
                    <td class="px-8 py-6">
                        @if($onu->customer)
                        <a href="{{ route('admin.customers.show', $onu->customer) }}" class="flex items-center gap-3 group/link max-w-xs">
                            <div class="w-8 h-8 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-[10px] font-black text-slate-400 group-hover/link:text-brand-indigo group-hover/link:border-brand-indigo/30 transition-all shadow-sm">
                                {{ substr($onu->customer->name, 0, 1) }}
                            </div>
                            <span class="text-[11px] font-outfit font-extrabold text-saas-text-muted group-hover/link:text-saas-text-heading transition-all uppercase italic tracking-tight block truncate">{{ $onu->customer->name }}</span>
                        </a>
                        @else
                        <div class="flex items-center gap-2 text-slate-300 opacity-60 italic">
                            <i data-lucide="user-minus" class="w-3.5 h-3.5"></i>
                            <span class="text-[9px] font-outfit font-bold uppercase tracking-widest">UNASSIGNED</span>
                        </div>
                        @endif
                    </td>
                    <td class="px-8 py-6">
                        @if($onu->rx_power)
                            <div class="flex flex-col items-center gap-2">
                                @php 
                                    $power = $onu->rx_power;
                                    $pColor = $power >= -25 ? 'bg-success-emerald' : ($power >= -28 ? 'bg-brand-indigo/60' : 'bg-danger-rose');
                                    $pText = $power >= -25 ? 'text-success-emerald' : ($power >= -28 ? 'text-brand-indigo' : 'text-danger-rose');
                                @endphp
                                <div class="flex justify-center items-center gap-2">
                                    <p class="text-[11px] font-geist font-black {{ $pText }} tabular-nums leading-none tracking-tight italic">{{ $power }} <small class="text-[9px] opacity-60 font-bold ml-0.5">dBm</small></p>
                                </div>
                                <div class="w-20 h-1.5 bg-slate-100 rounded-full overflow-hidden border border-slate-200/50">
                                    <div class="h-full {{ $pColor }} transition-all duration-1000" style="width: {{ min(100, max(5, ((-$power - 15) / 15) * 100)) }}%"></div>
                                </div>
                            </div>
                        @else
                            <div class="text-center">
                                <span class="text-[9px] font-outfit font-bold text-slate-200 tracking-widest italic opacity-40 uppercase">No Data</span>
                            </div>
                        @endif
                    </td>
                    <td class="px-8 py-6">
                        <p class="text-[10px] font-outfit font-bold text-slate-400 uppercase italic opacity-60 leading-none">{{ $onu->last_online ? $onu->last_online->diffForHumans() : 'Never' }}</p>
                    </td>
                    <td class="px-8 py-6 text-right">
                        <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-all translate-x-4 group-hover:translate-x-0">
                            <a href="{{ route('admin.olt.onu.show', $onu) }}" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="View Details">
                                <i data-lucide="eye" class="w-4 h-4" style="stroke-width: 1.5"></i>
                            </a>
                            <button onclick="rebootOnu({{ $onu->id }})" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-danger-rose hover:border-danger-rose/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Reboot">
                                <i data-lucide="refresh-cw" class="w-4 h-4" style="stroke-width: 1.5"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-8 py-32 text-center">
                        <div class="w-20 h-20 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 border border-slate-100 grayscale opacity-40">
                            <i data-lucide="layout-grid" class="w-10 h-10 text-slate-400"></i>
                        </div>
                        <h5 class="text-lg font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic leading-none">No ONU Found</h5>
                        <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.2em] mt-3 italic opacity-60 leading-none">No ONU devices registered yet.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </x-enterprise.data-table>

        @if($onus->hasPages())
        <div class="p-8 border-t border-slate-100">
            {{ $onus->withQueryString()->links('vendor.pagination.enterprise') }}
        </div>
        @endif
    </x-enterprise.premium-card>
</div>

<!-- Scripts -->
<script>
function rebootOnu(id) {
    if (!confirm('Reboot this ONU?')) return;
    
    fetch(`/admin/olt/onu/${id}/reboot`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        alert(data.message);
    });
}
</script>
@endsection
