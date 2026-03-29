@extends('layouts.enterprise.admin')

@section('title', 'Hotspot Voucher Management')
@section('page-title', 'Voucher Status')

@section('content')
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24" x-data="{ selectedVouchers: [] }">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Voucher List</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Hotspot<br><span class="text-brand-indigo">Vouchers</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Monitor and manage your active hotspot vouchers.
            </p>
        </div>
        <div class="flex items-center gap-4">
            <x-enterprise.button :route="route('admin.vouchers.index')" variant="secondary" size="lg" class="px-8 py-5 shadow-sm/soft italic">
                <i data-lucide="arrow-left" class="w-5 h-5 mr-3"></i> {{ __('messages.back') }}
            </x-enterprise.button>
            <x-enterprise.button :route="route('admin.vouchers.generate', ['type' => 'hotspot'])" variant="brand" size="lg" class="px-10 py-5 shadow-layered-indigo italic">
                <i data-lucide="zap" class="w-5 h-5 mr-3"></i> {{ __('messages.voucher_generate') }}
            </x-enterprise.button>
        </div>
    </div>

    <!-- Infrastructure Link Orbit -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-10 relative overflow-hidden group">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 relative z-10">
            <div class="flex items-center gap-8">
                @if($mikrotikConnected)
                <div class="w-20 h-20 bg-success-emerald/5 border border-success-emerald/10 rounded-[2rem] flex items-center justify-center text-success-emerald shadow-inner group-hover:scale-110 transition-all">
                    <i data-lucide="link" class="w-10 h-10"></i>
                </div>
                <div>
                    <div class="flex items-center gap-4 mb-2">
                        <h3 class="text-2xl font-outfit font-black text-saas-text-heading italic uppercase tracking-tight">System Connected</h3>
                        <span class="relative flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-success-emerald opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-success-emerald"></span>
                        </span>
                    </div>
                    <p class="text-[10px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] italic leading-none">Connection Stable</p>
                </div>
                @else
                <div class="w-20 h-20 bg-danger-rose/5 border border-danger-rose/10 rounded-[2rem] flex items-center justify-center text-danger-rose shadow-inner group-hover:animate-pulse transition-all">
                    <i data-lucide="link-2-off" class="w-10 h-10"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-outfit font-black text-danger-rose italic uppercase tracking-tight mb-2">Connection Lost</h3>
                    <p class="text-[10px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] italic leading-none">Action Required: <a href="{{ route('admin.settings.mikrotik') }}" class="text-brand-indigo hover:opacity-70 transition-all underline decoration-brand-indigo/30 underline-offset-4">Check Connection</a></p>
                </div>
                @endif
            </div>

            <form action="{{ route('admin.vouchers.hotspot.sync.do') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="direction" value="pull">
                <input type="hidden" name="type" value="voucher">
                <button type="submit" class="px-12 py-6 bg-brand-indigo text-white font-outfit font-black text-[10px] uppercase tracking-widest rounded-[2rem] shadow-layered-indigo hover:scale-105 transition-all flex items-center gap-4 italic active:scale-95 group">
                    <i data-lucide="download-cloud" class="w-6 h-6 transition-transform group-hover:-translate-y-1"></i> Sync from Router
                </button>
            </form>
        </div>
        <i data-lucide="blocks" class="absolute -right-12 -top-12 w-64 h-64 text-brand-indigo opacity-[0.02] pointer-events-none rotate-12"></i>
    </x-enterprise.premium-card>

    <!-- Surveillance Filter Matrix -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-2">
        <form method="GET" action="{{ route('admin.vouchers.hotspot') }}" class="flex flex-col lg:flex-row gap-6">
            <div class="flex-1 relative group">
                <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-indigo transition-colors">
                    <i data-lucide="search" class="w-5 h-5" style="stroke-width: 2.5"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="w-full pl-16 pr-8 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[13px] font-geist font-bold text-saas-text-heading placeholder:text-slate-400 focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all shadow-sm/soft italic"
                    placeholder="Search by username or voucher ID...">
            </div>
            
            <div class="flex flex-wrap items-center gap-4">
                <div class="relative">
                    <select name="profile_id" class="appearance-none pl-6 pr-12 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all cursor-pointer shadow-sm/soft italic">
                        <option value="">All Profiles</option>
                        @foreach($profiles as $profile)
                        <option value="{{ $profile->id }}" {{ request('profile_id') == $profile->id ? 'selected' : '' }}>{{ strtoupper($profile->name) }}</option>
                        @endforeach
                    </select>
                    <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                </div>

                <div class="relative">
                    <select name="status" class="appearance-none pl-6 pr-12 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all cursor-pointer shadow-sm/soft italic">
                        <option value="">All Status</option>
                        <option value="unused" {{ request('status') == 'unused' ? 'selected' : '' }}>Available</option>
                        <option value="used" {{ request('status') == 'used' ? 'selected' : '' }}>In Use</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                    <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                </div>
                <button type="submit" class="px-10 py-5 bg-brand-indigo text-white rounded-[2rem] text-[10px] font-outfit font-black uppercase tracking-widest hover:shadow-layered-indigo transition-all active:scale-95 italic text-center">
                    {{ __('messages.filter') }}
                </button>
            </div>
        </form>
    </x-enterprise.premium-card>

    <!-- Global Asset Matrix -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden p-0">
        <div class="px-10 py-7 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo">
                    <i data-lucide="database" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Voucher Inventory</h3>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none opacity-60">Records synced with router.</p>
                </div>
            </div>
            
            <form action="{{ route('admin.vouchers.hotspot.vouchers.print') }}" method="POST" id="printForm" class="flex items-center gap-4 animate-in slide-in-from-right-4 duration-500" x-show="selectedVouchers.length > 0">
                @csrf
                <span class="text-[10px] font-outfit font-black text-brand-indigo uppercase italic select-none"><span x-text="selectedVouchers.length"></span> vouchers selected</span>
                <button type="submit" class="px-8 py-3.5 bg-brand-indigo text-white font-outfit font-black text-[9px] uppercase tracking-widest rounded-xl shadow-layered-indigo hover:scale-105 transition-all italic">
                    <i data-lucide="printer" class="w-4 h-4 mr-2 inline-block"></i> Print Vouchers
                </button>
            </form>
        </div>

        <x-enterprise.data-table>
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-10 py-5 w-10">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" @change="selectedVouchers = $event.target.checked ? [{{ $vouchers->pluck('id')->join(',') }}] : []" class="sr-only peer">
                            <div class="w-5 h-5 bg-white border border-slate-200 rounded-md peer-checked:bg-brand-indigo peer-checked:border-brand-indigo transition-all shadow-inner relative after:content-[''] after:absolute after:top-0.5 after:left-1.5 after:w-1.5 after:h-2.5 after:border-r-2 after:border-b-2 after:border-white after:rotate-45 after:opacity-0 peer-checked:after:opacity-100"></div>
                        </label>
                    </th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Login Details</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Profile</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Duration</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Status</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Sync</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($vouchers as $voucher)
                <tr class="group hover:bg-slate-50/50 transition-all duration-300" :class="selectedVouchers.includes({{ $voucher->id }}) && 'bg-brand-indigo/[0.02]'">
                    <td class="px-10 py-6">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="ids[]" form="printForm" value="{{ $voucher->id }}" 
                                   x-model="selectedVouchers" :value="{{ $voucher->id }}" class="sr-only peer">
                            <div class="w-5 h-5 bg-white border border-slate-200 rounded-md peer-checked:bg-brand-indigo peer-checked:border-brand-indigo transition-all shadow-inner relative after:content-[''] after:absolute after:top-0.5 after:left-1.5 after:w-1.5 after:h-2.5 after:border-r-2 after:border-b-2 after:border-white after:rotate-45 after:opacity-0 peer-checked:after:opacity-100 group-hover:border-brand-indigo/30 transition-all"></div>
                        </label>
                    </td>
                    <td class="px-10 py-6">
                        <div class="flex flex-col gap-1">
                            <span class="text-[13px] font-geist font-black text-saas-text-heading italic uppercase tracking-tighter leading-none group-hover:text-brand-indigo transition-colors">{{ $voucher->username }}</span>
                            <span class="text-[9px] font-geist font-bold text-slate-300 uppercase italic opacity-60 tracking-widest">{{ $voucher->password }}</span>
                        </div>
                    </td>
                    <td class="px-10 py-6">
                        <div class="px-3 py-1 bg-slate-50 border border-slate-100 rounded-lg w-fit group-hover:border-brand-indigo/10 transition-all">
                            <span class="text-[10px] font-outfit font-black text-saas-text-heading uppercase italic tracking-widest">{{ strtoupper($voucher->profile_name) }}</span>
                        </div>
                    </td>
                    <td class="px-10 py-6">
                        <span class="text-[12px] font-geist font-black text-saas-text-muted italic opacity-80 tabular-nums">{{ $voucher->limit_uptime ?: 'Unlimited' }}</span>
                    </td>
                    <td class="px-10 py-6">
                        @php
                            $statusVariant = match($voucher->status) {
                                'unused' => 'success',
                                'used' => 'brand',
                                'expired' => 'danger',
                                default => 'neutral'
                            };
                            $statusLabel = match($voucher->status) {
                                'unused' => 'Unused',
                                'used' => 'Active',
                                'expired' => 'Expired',
                                default => $voucher->status
                            };
                        @endphp
                        <x-enterprise.badge :variant="$statusVariant" size="sm" class="italic font-black px-4 uppercase tracking-[0.1em] shadow-sm">
                            {{ $statusLabel }}
                        </x-enterprise.badge>
                    </td>
                    <td class="px-10 py-6">
                        @if($voucher->synced)
                        <div class="flex items-center gap-2 text-success-emerald opacity-70 group-hover:opacity-100 transition-opacity">
                            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                            <span class="text-[9px] font-outfit font-black uppercase italic tracking-widest">Synced</span>
                        </div>
                        @else
                        <div class="flex items-center gap-2 text-warning-amber opacity-90 animate-pulse">
                            <i data-lucide="alert-circle" class="w-4 h-4"></i>
                            <span class="text-[9px] font-outfit font-black uppercase italic tracking-widest">Out of Sync</span>
                        </div>
                        @endif
                    </td>
                    <td class="px-10 py-6 text-right">
                        <div class="flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-all translate-x-4 group-hover:translate-x-0">
                            <form action="{{ route('admin.vouchers.hotspot.vouchers.delete', $voucher) }}" method="POST" class="inline" id="delete-voucher-{{ $voucher->id }}">
                                @csrf @method('DELETE')
                                <button type="button" @click="$dispatch('open-confirm', { 
                                    title: 'Delete Voucher?', 
                                    message: 'Voucher {{ $voucher->username }} will be removed from the system.',
                                    variant: 'danger',
                                    confirmText: '{{ __('messages.delete') }}',
                                    onConfirm: () => {
                                        document.getElementById('delete-voucher-{{ $voucher->id }}').submit();
                                    }
                                })" class="w-10 h-10 bg-white border border-slate-200 text-slate-300 hover:text-danger-rose hover:border-danger-rose/30 rounded-xl flex items-center justify-center transition-all shadow-sm">
                                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-10 py-32 text-center grayscale opacity-40">
                         <div class="w-20 h-20 bg-slate-50 border border-slate-100 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 shadow-inner/soft">
                            <i data-lucide="ticket" class="w-10 h-10 text-slate-200"></i>
                        </div>
                         <h5 class="text-[13px] font-outfit font-black uppercase tracking-widest italic leading-none">No Vouchers Found</h5>
                        <p class="text-[10px] font-outfit font-bold text-saas-text-muted mt-2 italic leading-relaxed">No vouchers match your current filters.</p>
                        <a href="{{ route('admin.vouchers.generate') }}?type=hotspot" class="mt-8 inline-flex items-center gap-2 px-8 py-4 bg-brand-indigo text-white font-outfit font-black text-[9px] uppercase tracking-widest rounded-xl shadow-layered-indigo hover:scale-105 transition-all italic decoration-brand-indigo/30 underline-offset-4 underline">{{ __('messages.voucher_generate') }}</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </x-enterprise.data-table>
        
        @if($vouchers->hasPages())
        <div class="p-8 border-t border-slate-100 bg-slate-50/30">
            {{ $vouchers->withQueryString()->links('vendor.pagination.enterprise') }}
        </div>
        @endif
    </x-enterprise.premium-card>
</div>
@endsection
