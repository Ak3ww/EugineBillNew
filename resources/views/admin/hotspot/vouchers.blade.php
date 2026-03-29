@extends('layouts.enterprise.admin')

@section('title', 'Network Assets: Hotspot Vouchers')
@section('page-title', 'Protocol Inventory')

@section('content')
<div class="space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Network Access Layer</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Access<br><span class="text-brand-indigo">Vouchers</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] italic leading-none">
                Managing {{ $vouchers->total() }} Authenticated Session Tokens
            </p>
        </div>
        <div class="flex items-center gap-3">
            <form action="{{ route('admin.hotspot.sync.do') }}" method="POST" id="syncForm">
                @csrf
                <input type="hidden" name="direction" value="pull">
                <input type="hidden" name="type" value="voucher">
                <x-enterprise.button type="button" variant="secondary" size="lg" class="px-8 shadow-sm" onclick="this.disabled=true; document.getElementById('syncForm').submit();">
                    <i data-lucide="refresh-cw" class="w-4 h-4 mr-2" style="stroke-width: 2"></i> PULL FROM EDGE
                </x-enterprise.button>
            </form>
            <x-enterprise.button :route="route('admin.hotspot.vouchers.generate')" variant="brand" size="lg" class="px-10 py-5 shadow-layered-indigo">
                <i data-lucide="plus-circle" class="w-5 h-5 mr-3 transition-transform group-hover:rotate-90" style="stroke-width: 2"></i>
                GENERATE TOKENS
            </x-enterprise.button>
        </div>
    </div>

    <!-- Intelligence Filters -->
    <x-enterprise.premium-card>
        <form action="" method="GET" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Global Search -->
                <div class="space-y-2">
                    <label class="text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic flex items-center gap-2">
                        <i data-lucide="search" class="w-3.5 h-3.5 text-brand-indigo" style="stroke-width: 2"></i> Identity Search
                    </label>
                    <x-enterprise.input name="search" :value="request('search')" placeholder="PROTOCOL_TOKEN_ID..." class="font-mono tabular-nums" />
                </div>

                <!-- Profile Filter -->
                <div class="space-y-2">
                    <label class="text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic flex items-center gap-2">
                        <i data-lucide="layers" class="w-3.5 h-3.5 text-slate-400" style="stroke-width: 2"></i> Service Profile
                    </label>
                    <div class="relative">
                        <select name="profile_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-2 focus:ring-brand-indigo/20 outline-none appearance-none transition-all cursor-pointer">
                            <option value="">ALL PROFILES</option>
                            @foreach($profiles as $profile)
                                <option value="{{ $profile->id }}" {{ request('profile_id') == $profile->id ? 'selected' : '' }}>{{ strtoupper($profile->name) }}</option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down" class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                    </div>
                </div>

                <!-- Status Filter -->
                <div class="space-y-2">
                    <label class="text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic flex items-center gap-2">
                        <i data-lucide="activity" class="w-3.5 h-3.5 text-success-emerald" style="stroke-width: 2"></i> Session State
                    </label>
                    <div class="relative">
                        <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-2 focus:ring-brand-indigo/20 outline-none appearance-none transition-all cursor-pointer">
                            <option value="">ALL STATES</option>
                            <option value="unused" {{ request('status') == 'unused' ? 'selected' : '' }}>PENDING_USAGE</option>
                            <option value="used" {{ request('status') == 'used' ? 'selected' : '' }}>SESSION_ACTIVE</option>
                            <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>LIFECYCLE_ENDED</option>
                        </select>
                        <i data-lucide="chevron-down" class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                    </div>
                </div>

                <!-- Execution Control -->
                <div class="flex items-end gap-3">
                    <x-enterprise.button type="submit" variant="secondary" class="flex-1 py-3 text-[10px] font-bold tracking-widest">
                        EXECUTE FILTER
                    </x-enterprise.button>
                    <x-enterprise.button :route="route('admin.hotspot.vouchers')" variant="secondary" class="aspect-square p-3 opacity-60 hover:opacity-100" title="Reset Control">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    </x-enterprise.button>
                </div>
            </div>
        </form>
    </x-enterprise.premium-card>

    <!-- Asset Registry Table -->
    <x-enterprise.data-table>
        <thead class="bg-slate-50/80 border-b border-slate-200/60 sticky top-0 z-10 backdrop-blur-md">
            <tr>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Identity Token</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Security Secret</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Assigned Profile</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Quota/Limit</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Operational State</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">Control</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($vouchers as $voucher)
            <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                <td class="px-8 py-6">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-brand-indigo group-hover:shadow-sm transition-all">
                            <i data-lucide="ticket" class="w-4.5 h-4.5" style="stroke-width: 1.5"></i>
                        </div>
                        <span class="text-[13px] font-geist font-black text-saas-text-heading group-hover:text-brand-indigo transition-colors tabular-nums tracking-tighter">{{ $voucher->username }}</span>
                    </div>
                </td>
                <td class="px-8 py-6">
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-slate-100 border border-slate-200 rounded-xl w-fit group-hover:bg-white transition-all shadow-inner/soft">
                        <span class="text-[11px] font-geist font-bold text-slate-400 tabular-nums italic">{{ $voucher->password }}</span>
                    </div>
                </td>
                <td class="px-8 py-6">
                    <div class="flex flex-col">
                        <span class="text-[11px] font-outfit font-bold text-saas-text-heading uppercase italic tracking-tight leading-none">{{ $voucher->profile_name }}</span>
                        <span class="text-[8px] font-outfit font-extrabold text-slate-300 uppercase italic tracking-widest mt-1">SERVICE_IDENTITY</span>
                    </div>
                </td>
                <td class="px-8 py-6">
                    <div class="flex items-baseline gap-1">
                        <span class="text-[13px] font-geist font-black text-saas-text-heading tabular-nums italic">{{ $voucher->formatted_limit }}</span>
                    </div>
                </td>
                <td class="px-8 py-6">
                    @php
                        $variant = match($voucher->status) {
                            'used' => 'success',
                            'expired' => 'danger',
                            default => 'warning'
                        };
                        $statusText = match($voucher->status) {
                            'used' => 'SESSION_ACTIVE',
                            'expired' => 'EXPIRED_ARCHIVE',
                            default => 'PROVISIONED_READY'
                        };
                    @endphp
                    <x-enterprise.badge :variant="$variant" size="sm" class="italic italic">
                        {{ $statusText }}
                    </x-enterprise.badge>
                </td>
                <td class="px-8 py-6">
                    <div class="flex items-center justify-end gap-2.5">
                        <form action="{{ route('admin.hotspot.vouchers.delete', $voucher) }}" method="POST" class="inline" id="delete-voucher-{{ $voucher->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" @click="$dispatch('open-confirm', { 
                                    title: 'Void Voucher?', 
                                    message: 'Apakah Anda yakin ingin menghapus token {{ $voucher->username }}? Tindakan ini permanen di cloud dan edge.',
                                    variant: 'danger',
                                    confirmText: 'Void Token',
                                    onConfirm: () => document.getElementById('delete-voucher-{{ $voucher->id }}').submit() 
                                })" 
                                    class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-danger-rose hover:border-danger-rose/30 rounded-xl flex items-center justify-center transition-all shadow-sm">
                                <i data-lucide="trash-2" class="w-4 h-4" style="stroke-width: 1.5"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-8 py-32 text-center">
                    <div class="w-20 h-20 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 border border-slate-100 grayscale opacity-40">
                        <i data-lucide="ticket-slash" class="w-10 h-10 text-slate-400"></i>
                    </div>
                    <h5 class="text-lg font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic leading-none">Vault Empty</h5>
                    <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.2em] mt-3 italic opacity-60 leading-none">No access tokens detected in active inventory.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </x-enterprise.data-table>

    <!-- Pagination Strategy -->
    @if($vouchers->hasPages())
    <div class="px-4">
        {{ $vouchers->links() }}
    </div>
    @endif
</div>
@endsection

