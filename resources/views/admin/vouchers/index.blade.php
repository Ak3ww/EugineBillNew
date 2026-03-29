@extends('layouts.enterprise.admin')

@section('title', __('messages.vouchers_title'))
@section('page-title', __('messages.vouchers_subtitle'))

@section('content')
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24" x-data="{ activeTab: 'online' }">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">{{ __('messages.vouchers_title') }}</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Voucher<br><span class="text-brand-indigo">Management</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                {{ __('messages.vouchers_subtitle') }}
            </p>
        </div>
        <div class="flex items-center gap-4">
            <x-enterprise.button :route="route('admin.vouchers.pricing')" variant="secondary" size="lg" class="px-8 py-5 shadow-sm/soft italic">
                <i data-lucide="tags" class="w-5 h-5 mr-3"></i> {{ __('messages.voucher_price') }}
            </x-enterprise.button>
            <x-enterprise.button :route="route('admin.vouchers.generate')" variant="brand" size="lg" class="px-10 py-5 shadow-layered-indigo italic">
                <i data-lucide="zap" class="w-5 h-5 mr-3"></i> {{ __('messages.voucher_generate') }}
            </x-enterprise.button>
        </div>
    </div>

    <!-- Strategy Tabs -->
    <div class="flex items-center gap-8 border-b border-slate-200/60 px-2">
        <button @click="activeTab = 'online'" :class="activeTab === 'online' ? 'text-brand-indigo border-brand-indigo' : 'text-slate-400 border-transparent hover:text-saas-text-heading'" class="pb-6 border-b-2 transition-all group relative">
            <div class="flex items-center gap-3">
                <i data-lucide="shopping-cart" class="w-5 h-5" :class="activeTab === 'online' ? 'stroke-[2.5]' : 'stroke-[1.5]'"></i>
                <span class="text-[11px] font-outfit font-black uppercase tracking-widest italic pt-0.5">Online Sales</span>
            </div>
        </button>
        <button @click="activeTab = 'hotspot'" :class="activeTab === 'hotspot' ? 'text-brand-indigo border-brand-indigo' : 'text-slate-400 border-transparent hover:text-saas-text-heading'" class="pb-6 border-b-2 transition-all group relative">
            <div class="flex items-center gap-3">
                <i data-lucide="wifi" class="w-5 h-5" :class="activeTab === 'hotspot' ? 'stroke-[2.5]' : 'stroke-[1.5]'"></i>
                <span class="text-[11px] font-outfit font-black uppercase tracking-widest italic pt-0.5">Hotspot System</span>
                @if($stats['hotspot_unsynced'] > 0)
                <span class="px-2 py-0.5 bg-danger-rose text-white text-[8px] font-black rounded-lg animate-pulse uppercase italic tracking-tighter">{{ $stats['hotspot_unsynced'] }} UNSYNC</span>
                @endif
            </div>
        </button>
    </div>

    <!-- Online Sales -->
    <div x-show="activeTab === 'online'" x-cloak class="space-y-10 animate-in fade-in duration-500">
        <!-- Sales Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <x-enterprise.premium-card class="p-8 group overflow-hidden relative">
                <div class="flex justify-between items-start relative z-10">
                    <div class="space-y-2">
                        <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Total Revenue</p>
                        <h3 class="text-3xl font-geist font-black text-saas-text-heading italic tabular-nums leading-none">Rp {{ number_format($stats['total_sales'], 0, ',', '.') }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-success-emerald/5 border border-success-emerald/10 rounded-2xl flex items-center justify-center text-success-emerald group-hover:scale-110 transition-transform shadow-inner">
                        <i data-lucide="banknote" class="w-6 h-6"></i>
                    </div>
                </div>
                <div class="mt-6 flex items-center gap-2 relative z-10">
                    <span class="text-[9px] font-outfit font-bold text-success-emerald uppercase italic leading-none">Overall sales collection.</span>
                </div>
            </x-enterprise.premium-card>

            <x-enterprise.premium-card class="p-8 group overflow-hidden relative">
                <div class="flex justify-between items-start relative z-10">
                    <div class="space-y-2">
                        <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Vouchers Issued</p>
                        <h3 class="text-3xl font-geist font-black text-saas-text-heading italic tabular-nums leading-none">{{ number_format($stats['total_vouchers']) }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-brand-indigo/5 border border-brand-indigo/10 rounded-2xl flex items-center justify-center text-brand-indigo group-hover:rotate-12 transition-transform shadow-inner">
                        <i data-lucide="ticket" class="w-6 h-6"></i>
                    </div>
                </div>
                <div class="mt-6 flex items-center gap-2 relative z-10">
                    <span class="text-[9px] font-outfit font-bold text-brand-indigo uppercase italic leading-none">Total vouchers purchased.</span>
                </div>
            </x-enterprise.premium-card>

            <x-enterprise.premium-card class="p-8 group overflow-hidden relative h-glow-indigo">
                <div class="flex justify-between items-start relative z-10">
                    <div class="space-y-2">
                        <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Active Plans</p>
                        <h3 class="text-3xl font-geist font-black text-saas-text-heading italic tabular-nums leading-none">{{ $stats['active_pricing'] }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-warning-amber/5 border border-warning-amber/10 rounded-2xl flex items-center justify-center text-warning-amber group-hover:scale-110 transition-transform shadow-inner">
                        <i data-lucide="box" class="w-6 h-6"></i>
                    </div>
                </div>
                <div class="mt-6 flex items-center gap-2 relative z-10">
                    <span class="text-[9px] font-outfit font-bold text-warning-amber uppercase italic leading-none">Active Packages</span>
                </div>
            </x-enterprise.premium-card>
        </div>

        <!-- Latest Sales -->
        <x-enterprise.premium-card class="overflow-hidden p-0 border-slate-200/60 shadow-layered">
            <div class="px-10 py-7 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo">
                        <i data-lucide="history" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Latest Sales</h3>
                        <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none opacity-60">Recent Activity</p>
                    </div>
                </div>
                <x-enterprise.button :route="route('admin.vouchers.purchases')" variant="secondary" size="sm" class="px-6 py-2.5 rounded-xl italic">
                    {{ __('messages.history_ledger') }}
                </x-enterprise.button>
            </div>
            <x-enterprise.data-table>
                <thead class="bg-white border-b border-slate-100">
                    <tr>
                        <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Date</th>
                        <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">ID</th>
                        <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Product</th>
                        <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Amount</th>
                        <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($recent_purchases as $purchase)
                    <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                        <td class="px-10 py-6">
                            <span class="text-[11px] font-geist font-black text-slate-400 tracking-widest uppercase italic tabular-nums leading-none">{{ $purchase->created_at->format('d/m • H:i') }}</span>
                        </td>
                        <td class="px-10 py-6">
                            <span class="text-[13px] font-geist font-black text-saas-text-heading italic tracking-tighter leading-none">{{ $purchase->phone_number }}</span>
                        </td>
                        <td class="px-10 py-6">
                            <div class="px-3 py-1 bg-slate-50 border border-slate-100 rounded-lg w-fit group-hover:border-brand-indigo/10 transition-all">
                                <span class="text-[10px] font-outfit font-black text-saas-text-heading uppercase italic tracking-widest">{{ $purchase->pricing->package_name ?? 'Unknown' }}</span>
                            </div>
                        </td>
                        <td class="px-10 py-6">
                            <span class="text-[13px] font-geist font-black text-saas-text-heading italic tabular-nums tracking-tighter">Rp {{ number_format($purchase->price, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-10 py-6 text-right">
                            <x-enterprise.badge 
                                :variant="$purchase->status === 'success' ? 'success' : ($purchase->status === 'pending' ? 'warning' : 'danger')" 
                                size="sm" 
                                class="italic font-black px-4 uppercase tracking-[0.1em]">
                                {{ $purchase->status }}
                            </x-enterprise.badge>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-10 py-20 text-center grayscale opacity-40">
                             <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100 shadow-inner">
                                <i data-lucide="shopping-cart" class="w-8 h-8 text-slate-300"></i>
                            </div>
                            <h5 class="text-[11px] font-outfit font-black uppercase tracking-widest italic leading-none">No Sales Data</h5>
                            <p class="text-[9px] font-outfit font-bold text-slate-400 mt-2 italic">No transactions found in this period.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </x-enterprise.data-table>
        </x-enterprise.premium-card>
    </div>

    <!-- Hotspot Management -->
    <div x-show="activeTab === 'hotspot'" x-cloak class="space-y-10 animate-in fade-in duration-500">
        <!-- Router Connection -->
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
                        <p class="text-[10px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] italic leading-none">
                            Action Required: <a href="{{ route('admin.settings.mikrotik') }}" class="text-brand-indigo hover:opacity-70 transition-all underline decoration-brand-indigo/30 underline-offset-4">Check Settings</a>
                        </p>
                    </div>
                    @endif
                </div>
                <x-enterprise.button :route="route('admin.vouchers.hotspot.sync')" variant="brand" size="lg" class="px-12 py-6 shadow-layered-indigo italic">
                    <i data-lucide="refresh-cw" class="w-5 h-5 mr-3 transition-transform group-hover:rotate-180 duration-700"></i> Sync Now
                </x-enterprise.button>
            </div>
            <i data-lucide="router" class="absolute -right-12 -top-12 w-64 h-64 text-brand-indigo opacity-[0.02] pointer-events-none rotate-45 group-hover:rotate-12 transition-transform duration-1000"></i>
        </x-enterprise.premium-card>

        <!-- Hotspot Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <x-enterprise.premium-card class="p-8 group h-glow-indigo">
                <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-3 italic leading-none">{{ __('messages.voucher_profiles') }}</p>
                <div class="flex items-center justify-between">
                    <h3 class="text-3xl font-geist font-black text-saas-text-heading italic tabular-nums leading-none">{{ $stats['hotspot_profiles'] }}</h3>
                    <a href="{{ route('admin.vouchers.hotspot.profiles') }}" class="w-9 h-9 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-300 hover:text-brand-indigo hover:border-brand-indigo/30 transition-all">
                        <i data-lucide="settings" class="w-4 h-4"></i>
                    </a>
                </div>
            </x-enterprise.premium-card>

            <x-enterprise.premium-card class="p-8 group">
                <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-3 italic leading-none">Total Vouchers</p>
                <div class="flex items-center justify-between">
                    <h3 class="text-3xl font-geist font-black text-saas-text-heading italic tabular-nums leading-none">{{ $stats['hotspot_vouchers'] }}</h3>
                    <a href="{{ route('admin.vouchers.hotspot') }}" class="w-9 h-9 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-300 hover:text-brand-indigo hover:border-brand-indigo/30 transition-all">
                        <i data-lucide="database" class="w-4 h-4"></i>
                    </a>
                </div>
            </x-enterprise.premium-card>

            <x-enterprise.premium-card class="p-8 group group-hover:bg-slate-50/50 transition-all">
                <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-3 italic leading-none">Available</p>
                <div class="flex items-center justify-between">
                    <h3 class="text-3xl font-geist font-black text-success-emerald italic tabular-nums leading-none">{{ $stats['hotspot_unused'] }}</h3>
                    <div class="w-3 h-3 bg-success-emerald rounded-full opacity-20"></div>
                </div>
            </x-enterprise.premium-card>

            <x-enterprise.premium-card class="p-8 group bg-{{ $stats['hotspot_unsynced'] > 0 ? 'danger-rose' : 'slate-50' }}/5 border-{{ $stats['hotspot_unsynced'] > 0 ? 'danger-rose' : 'slate-200' }}/20">
                <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-3 italic leading-none">Sync Status</p>
                <div class="flex items-center justify-between">
                    <h3 class="text-3xl font-geist font-black text-{{ $stats['hotspot_unsynced'] > 0 ? 'danger-rose' : 'saas-text-muted' }} italic tabular-nums leading-none">{{ $stats['hotspot_unsynced'] }}</h3>
                    <p class="text-[8px] font-outfit font-extrabold text-slate-300 uppercase italic opacity-60">Unsynced</p>
                </div>
            </x-enterprise.premium-card>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <a href="{{ route('admin.vouchers.generate') }}?type=hotspot" class="group relative p-10 bg-gradient-to-br from-brand-indigo to-indigo-700 rounded-[3.5rem] shadow-layered-indigo overflow-hidden hover:scale-[1.02] transition-all">
                <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-[0.03] transition-opacity"></div>
                <div class="relative z-10 flex items-center gap-6">
                    <div class="w-16 h-16 bg-white/10 border border-white/20 rounded-2xl flex items-center justify-center text-white shadow-xl backdrop-blur-md group-hover:rotate-12 transition-transform">
                        <i data-lucide="plus" class="w-8 h-8"></i>
                    </div>
                    <div class="space-y-1">
                        <h4 class="text-xl font-outfit font-black text-white italic uppercase tracking-tight">{{ __('messages.voucher_generate') }}</h4>
                        <p class="text-[10px] font-outfit font-bold text-white/50 uppercase tracking-[0.2em] italic">Create New Vouchers</p>
                    </div>
                </div>
                <i data-lucide="zap" class="absolute -right-10 -bottom-10 w-48 h-48 text-white opacity-[0.05] pointer-events-none rotate-12"></i>
            </a>

            <a href="{{ route('admin.vouchers.hotspot.profiles') }}" class="group relative p-10 bg-gradient-to-br from-pink-600 to-purple-700 rounded-[3.5rem] shadow-layered-purple overflow-hidden hover:scale-[1.02] transition-all">
                <div class="relative z-10 flex items-center gap-6">
                    <div class="w-16 h-16 bg-white/10 border border-white/20 rounded-2xl flex items-center justify-center text-white shadow-xl backdrop-blur-md group-hover:-translate-y-1 transition-transform">
                        <i data-lucide="layers" class="w-8 h-8"></i>
                    </div>
                    <div class="space-y-1">
                        <h4 class="text-xl font-outfit font-black text-white italic uppercase tracking-tight">{{ __('messages.voucher_profiles') }}</h4>
                        <p class="text-[10px] font-outfit font-bold text-white/50 uppercase tracking-[0.2em] italic">Manage Service Plans</p>
                    </div>
                </div>
                <i data-lucide="sliders" class="absolute -right-10 -bottom-10 w-48 h-48 text-white opacity-[0.05] pointer-events-none -rotate-12"></i>
            </a>

            <a href="{{ route('admin.vouchers.hotspot') }}" class="group relative p-10 bg-gradient-to-br from-success-emerald to-emerald-700 rounded-[3.5rem] shadow-layered-success overflow-hidden hover:scale-[1.02] transition-all">
                <div class="relative z-10 flex items-center gap-6">
                    <div class="w-16 h-16 bg-white/10 border border-white/20 rounded-2xl flex items-center justify-center text-white shadow-xl backdrop-blur-md group-hover:scale-110 transition-transform">
                        <i data-lucide="eye" class="w-8 h-8"></i>
                    </div>
                    <div class="space-y-1">
                        <h4 class="text-xl font-outfit font-black text-white italic uppercase tracking-tight">View Vouchers</h4>
                        <p class="text-[10px] font-outfit font-bold text-white/50 uppercase tracking-[0.2em] italic">Browse All Vouchers</p>
                    </div>
                </div>
                <i data-lucide="shield" class="absolute -right-10 -bottom-10 w-48 h-48 text-white opacity-[0.05] pointer-events-none"></i>
            </a>
        </div>
    </div>
</div>
@endsection
