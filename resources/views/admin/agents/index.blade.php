@extends('layouts.enterprise.admin')

@section('title', 'Sales Distribution Matrix')
@section('page-title', 'Growth Analytics & Agent Governance')

@section('admin-content')
<div class="space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Distribution Network Command</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Sales Distribution<br><span class="text-brand-indigo">Matrix</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Strategic management of voucher sales agents and high-velocity growth nodes
            </p>
        </div>
        <div class="flex items-center gap-3">
            <x-enterprise.button :route="route('admin.agents.create')" variant="brand" size="lg" class="px-10 py-5 shadow-layered-indigo italic">
                <i data-lucide="user-plus" class="w-5 h-5 mr-3 transition-transform group-hover:scale-110" style="stroke-width: 2"></i>
                ENLIST AGENT
            </x-enterprise.button>
        </div>
    </div>

    <!-- Growth Analytics Pulse -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-8 group overflow-hidden relative">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-brand-indigo/5 rounded-full blur-2xl"></div>
            <div class="flex justify-between items-start relative">
                <div class="space-y-1">
                    <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Distribution Nodes</p>
                    <h3 class="text-4xl font-geist font-black text-saas-text-heading italic tabular-nums">{{ $agents->where('status', 'active')->count() }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo group-hover:rotate-12 transition-all">
                    <i data-lucide="network" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2">
                <span class="text-[9px] font-outfit font-bold text-brand-indigo uppercase italic leading-none">Active Market Presence</span>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-8 group overflow-hidden relative">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-success-emerald/5 rounded-full blur-2xl"></div>
            <div class="flex justify-between items-start relative">
                <div class="space-y-1">
                    <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Network Liquidity</p>
                    <h3 class="text-3xl font-geist font-black text-saas-text-heading italic tabular-nums">Rp {{ number_format($agents->sum('balance'), 0, ',', '.') }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-success-emerald/5 border border-success-emerald/10 flex items-center justify-center text-success-emerald group-hover:scale-110 transition-all">
                    <i data-lucide="wallet" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2">
                <span class="text-[9px] font-outfit font-bold text-success-emerald uppercase italic leading-none">Total Floating Balance</span>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-8 group overflow-hidden relative">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-warning-amber/5 rounded-full blur-2xl"></div>
            <div class="flex justify-between items-start relative">
                <div class="space-y-1">
                    <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Acquisition Rate</p>
                    <h3 class="text-4xl font-geist font-black text-saas-text-heading italic tabular-nums">HIGH</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-warning-amber/5 border border-warning-amber/10 flex items-center justify-center text-warning-amber group-hover:-translate-y-1 transition-all">
                    <i data-lucide="trending-up" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2">
                <span class="text-[9px] font-outfit font-bold text-warning-amber uppercase italic leading-none">Velocity Calibration: Optimal</span>
            </div>
        </x-enterprise.premium-card>
    </div>

    <!-- Strategic Search & Filtering -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-2">
        <form method="GET" action="{{ route('admin.agents.index') }}" class="flex flex-col lg:flex-row gap-6">
            <div class="flex-1 relative group">
                <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-indigo transition-colors">
                    <i data-lucide="search" class="w-5 h-5" style="stroke-width: 2"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="w-full pl-16 pr-8 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[13px] font-geist font-bold text-saas-text-heading placeholder:text-slate-400 focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all shadow-sm/soft"
                    placeholder="Search by Agent Identity, Phone, or Financial ID...">
            </div>
            
            <div class="flex flex-wrap items-center gap-4">
                <div class="relative">
                    <select name="status" class="appearance-none pl-6 pr-12 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all cursor-pointer shadow-sm/soft italic">
                        <option value="">ALL PROTOCOLS</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>ACTIVE_NODE</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>INACTIVE_IDLE</option>
                        <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>SUSPENDED_NULL</option>
                    </select>
                    <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                </div>

                <button type="submit" class="px-10 py-5 bg-brand-indigo text-white rounded-[2rem] text-[10px] font-outfit font-black uppercase tracking-widest hover:shadow-layered-indigo transition-all active:scale-95 italic">
                    EXECUTE FILTER
                </button>
            </div>
        </form>
    </x-enterprise.premium-card>

    <!-- Distribution Hierarchy (The Matrix) -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden p-0">
        <x-enterprise.data-table>
            <thead class="bg-slate-50/50 border-y border-slate-200/60 text-left">
                <tr>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Distribution Agent</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Contact Dynamics</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Financial Standing</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Pulse Status</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($agents as $agent)
                <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-[1.25rem] bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 text-lg font-black italic shadow-inner group-hover:bg-brand-indigo group-hover:text-white group-hover:border-brand-indigo transition-all duration-500">
                                {{ strtoupper(substr($agent->name, 0, 1)) }}
                            </div>
                            <div class="space-y-0.5">
                                <p class="text-[13px] font-outfit font-black text-saas-text-heading uppercase tracking-tight italic leading-none group-hover:text-brand-indigo transition-colors">{{ $agent->name }}</p>
                                <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic tracking-widest leading-none opacity-60">Enlisted {{ $agent->created_at->format('M Y') }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="space-y-1">
                            <p class="text-[11px] font-geist font-bold text-saas-text-heading tabular-nums italic leading-none">{{ $agent->phone ?? '- UNSPECIFIED -' }}</p>
                            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic tracking-tight leading-none opacity-60">{{ $agent->email ?? 'NO_COMM_CHANNEL' }}</p>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-3">
                            <div class="h-10 px-4 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center gap-2 group-hover:border-success-emerald/20 transition-all">
                                <span class="text-[13px] font-geist font-black text-saas-text-heading tabular-nums italic">Rp {{ number_format($agent->balance, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <x-enterprise.badge 
                            :variant="$agent->status === 'active' ? 'success' : ($agent->status === 'suspended' ? 'danger' : 'neutral')"
                            size="sm"
                            class="italic font-extrabold leading-none px-4 uppercase">
                            {{ $agent->status }}
                        </x-enterprise.badge>
                    </td>
                    <td class="px-8 py-6 text-right">
                        <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-all translate-x-4 group-hover:translate-x-0">
                            <!-- Quick Topup Protocol -->
                            <form id="topup-agent-{{ $agent->id }}" action="{{ route('admin.agents.topup', $agent) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="amount" value="100000">
                                <button type="button" @click="$dispatch('open-confirm', { 
                                    title: 'Liquidate Agent Node?', 
                                    message: 'Initialize quick liquidity injection of Rp 100.000 for agent {{ $agent->name }}?',
                                    variant: 'brand',
                                    confirmText: 'Execute Topup',
                                    onConfirm: () => {
                                        document.getElementById('topup-agent-{{ $agent->id }}').submit();
                                    }
                                })" class="w-9 h-9 bg-white border border-slate-200 text-success-emerald hover:border-success-emerald/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Quick Liquidity">
                                    <i data-lucide="plus-circle" class="w-4 h-4" style="stroke-width: 2.5"></i>
                                </button>
                            </form>
                            
                            <a href="{{ route('admin.agents.show', $agent) }}" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Agent Intelligence">
                                <i data-lucide="eye" class="w-4 h-4" style="stroke-width: 1.5"></i>
                            </a>
                            <a href="{{ route('admin.agents.edit', $agent) }}" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-warning-amber hover:border-warning-amber/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Calibrate Agent">
                                <i data-lucide="edit-3" class="w-4 h-4" style="stroke-width: 1.5"></i>
                            </a>
                            <button @click="$dispatch('open-confirm', { 
                                title: 'Terminate Distribution Node?', 
                                message: 'Are you sure you want to remove agent {{ $agent->name }}? Distribution access will be revoked immediately.',
                                variant: 'danger',
                                confirmText: 'Revoke Access',
                                onConfirm: () => {
                                    document.getElementById('delete-agent-{{ $agent->id }}').submit();
                                }
                            })" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-danger-rose hover:border-danger-rose/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Terminate Agent">
                                <i data-lucide="trash-2" class="w-4 h-4" style="stroke-width: 1.5"></i>
                            </button>
                            <form id="delete-agent-{{ $agent->id }}" action="{{ route('admin.agents.destroy', $agent) }}" method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-32 text-center">
                         <div class="w-20 h-20 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 border border-slate-100 grayscale opacity-40">
                            <i data-lucide="user-tie" class="w-10 h-10 text-slate-400"></i>
                        </div>
                        <h5 class="text-lg font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic leading-none">Distribution Nodes Null</h3>
                        <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.2em] mt-3 italic opacity-60 leading-none">No sales agents localized in the matrix registry.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </x-enterprise.data-table>

        @if($agents->hasPages())
        <div class="p-8 border-t border-slate-100">
            {{ $agents->withQueryString()->links('vendor.pagination.enterprise') }}
        </div>
        @endif
    </x-enterprise.premium-card>
</div>
@endsection
