@extends('layouts.enterprise.admin')

@section('title', 'Hotspot Profiles')
@section('page-title', 'Profile Settings')

@section('content')
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Service Profiles</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Profile<br><span class="text-brand-indigo">Hub</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Manage user profiles and connection speed limits.
            </p>
        </div>
        <div class="flex items-center gap-4">
            <x-enterprise.button :route="route('admin.vouchers.index')" variant="secondary" size="lg" class="px-8 py-5 shadow-sm/soft italic">
                <i data-lucide="arrow-left" class="w-5 h-5 mr-3"></i> {{ __('messages.back') }}
            </x-enterprise.button>
            <x-enterprise.button :route="route('admin.vouchers.hotspot.profiles.create')" variant="brand" size="lg" class="px-10 py-5 shadow-layered-indigo italic">
                <i data-lucide="plus" class="w-5 h-5 mr-3"></i> Create Profile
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
                        <h3 class="text-2xl font-outfit font-black text-saas-text-heading italic uppercase tracking-tight">Router Connected</h3>
                        <span class="relative flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-success-emerald opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-success-emerald"></span>
                        </span>
                    </div>
                    <p class="text-[10px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] italic leading-none">Status: Secure | Sync Active</p>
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
                <input type="hidden" name="type" value="profile">
                <button type="submit" class="px-12 py-6 bg-brand-indigo text-white font-outfit font-black text-[10px] uppercase tracking-widest rounded-[2rem] shadow-layered-indigo hover:scale-105 transition-all flex items-center gap-4 italic active:scale-95 group">
                    <i data-lucide="refresh-cw" class="w-6 h-6 transition-transform group-hover:rotate-180 duration-1000"></i> Sync from Router
                </button>
            </form>
        </div>
        <i data-lucide="layers" class="absolute -right-12 -top-12 w-64 h-64 text-brand-indigo opacity-[0.02] pointer-events-none rotate-12"></i>
    </x-enterprise.premium-card>

    <!-- Profile List -->
    <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden p-0">
        <div class="px-10 py-7 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo">
                    <i data-lucide="code" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Profile List</h3>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none opacity-60">Configured Speed Limits</p>
                </div>
            </div>
            <div class="text-[10px] font-outfit font-black text-brand-indigo uppercase italic select-none">
                {{ $profiles->count() }} Profiles Found
            </div>
        </div>

        <x-enterprise.data-table>
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Profile Name</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Bandwidth Limit</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Session Timeout</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Price</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">User Count</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Sync Status</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($profiles as $profile)
                <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                    <td class="px-10 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 group-hover:bg-brand-indigo group-hover:text-white transition-all shadow-inner">
                                <i data-lucide="layers-2" class="w-4 h-4"></i>
                            </div>
                            <span class="text-[13px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tight italic leading-none group-hover:text-brand-indigo transition-colors">{{ $profile->name }}</span>
                        </div>
                    </td>
                    <td class="px-10 py-6">
                        <div class="px-3 py-1 bg-slate-50 border border-slate-100 rounded-lg w-fit group-hover:border-success-emerald/10 transition-all">
                            <span class="text-[10px] font-geist font-black text-saas-text-heading uppercase italic tracking-widest tabular-nums">{{ $profile->rate_limit ?: 'Unlimited' }}</span>
                        </div>
                    </td>
                    <td class="px-10 py-6">
                        <span class="text-[12px] font-geist font-black text-saas-text-muted italic opacity-80 tabular-nums">{{ $profile->session_timeout ?: 'Persistent' }}</span>
                    </td>
                    <td class="px-10 py-6">
                        @if($profile->price > 0)
                        <span class="text-[13px] font-geist font-black text-brand-indigo tabular-nums italic tracking-tighter">Rp {{ number_format($profile->price, 0, ',', '.') }}</span>
                        @else
                        <span class="text-[10px] font-outfit font-black text-slate-300 uppercase italic">Free</span>
                        @endif
                    </td>
                    <td class="px-10 py-6">
                        <div class="flex items-center gap-2">
                             <span class="text-[13px] font-geist font-black text-saas-text-heading tabular-nums italic tracking-tighter">{{ $profile->vouchers_count }}</span>
                             <span class="text-[8px] font-outfit font-bold text-slate-300 uppercase italic">Users</span>
                        </div>
                    </td>
                    <td class="px-10 py-6">
                        @if($profile->synced)
                        <x-enterprise.badge variant="success" size="sm" class="italic font-black px-4 uppercase tracking-[0.1em]">Synced</x-enterprise.badge>
                        @else
                        <x-enterprise.badge variant="warning" size="sm" class="italic font-black px-4 uppercase tracking-[0.1em] animate-pulse">Out of Sync</x-enterprise.badge>
                        @endif
                        @if(!$profile->is_active)
                        <x-enterprise.badge variant="neutral" size="sm" class="italic font-black px-4 uppercase tracking-[0.1em] ml-2">Inactive</x-enterprise.badge>
                        @endif
                    </td>
                    <td class="px-10 py-6 text-right">
                        <div class="flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-all translate-x-4 group-hover:translate-x-0">
                            <a href="{{ route('admin.vouchers.hotspot.profiles.edit', $profile) }}" class="w-10 h-10 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm">
                                <i data-lucide="edit-3" class="w-5 h-5"></i>
                            </a>
                            <form action="{{ route('admin.vouchers.hotspot.profiles.delete', $profile) }}" method="POST" class="inline" id="delete-profile-{{ $profile->id }}">
                                @csrf @method('DELETE')
                                <button type="button" @click="$dispatch('open-confirm', { 
                                    title: 'Delete Profile?', 
                                    message: 'Profile {{ $profile->name }} will be deleted. Existing vouchers using this profile may be disconnected.',
                                    variant: 'danger',
                                    confirmText: '{{ __('messages.delete') }}',
                                    onConfirm: () => {
                                        document.getElementById('delete-profile-{{ $profile->id }}').submit();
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
                            <i data-lucide="layers" class="w-10 h-10 text-slate-200"></i>
                        </div>
                        <h5 class="text-[13px] font-outfit font-black uppercase tracking-widest italic leading-none">No Profiles Found</h5>
                        <p class="text-[10px] font-outfit font-bold text-saas-text-muted mt-2 italic">No bandwidth profiles found in the system.</p>
                        <a href="{{ route('admin.vouchers.hotspot.profiles.create') }}" class="mt-8 inline-flex items-center gap-2 px-8 py-4 bg-brand-indigo text-white font-outfit font-black text-[9px] uppercase tracking-widest rounded-xl shadow-layered-indigo hover:scale-105 transition-all italic underline decoration-brand-indigo/30 underline-offset-4">Create New Profile</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </x-enterprise.data-table>
        
        @if($profiles->hasPages())
        <div class="p-8 border-t border-slate-100 bg-slate-50/30">
            {{ $profiles->links('vendor.pagination.enterprise') }}
        </div>
        @endif
    </x-enterprise.premium-card>
</div>
@endsection
