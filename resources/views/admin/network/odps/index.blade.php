@extends('layouts.enterprise.admin')

@section('title', 'Manajemen ODP (Optical Distribution Point)')

@section('topbar-stats')
    <div class="flex items-center gap-3 overflow-x-auto no-scrollbar py-1">
        <div class="flex items-center gap-2 shrink-0">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-indigo animate-pulse"></span>
            <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest leading-none">Infrastruktur Pasif Terdeteksi</span>
        </div>
    </div>
@endsection

@section('content')
<div class="pt-0 -mt-2 md:-mt-6 pb-12 animate-in fade-in slide-in-from-bottom-3 duration-700">
    <div class="max-w-7xl mx-auto px-4 md:px-6 space-y-4 md:space-y-6">
        
        <!-- Indigo Styled Header (Universal Responsive) -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 p-5 md:p-10 bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-[2rem] md:rounded-[2.5rem] relative overflow-hidden group shadow-sm transition-all">
            <div class="absolute -right-12 -top-12 w-64 h-64 bg-brand-indigo/5 rounded-full blur-3xl pointer-events-none group-hover:scale-110 transition-transform duration-1000"></div>
            
            <div class="space-y-3 relative z-10 w-full">
                <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/10 border border-brand-indigo/20 rounded-full">
                    <span class="text-[8px] md:text-[9px] font-headings font-black text-brand-indigo uppercase tracking-[0.3em] leading-none">Topology Management Hub</span>
                </div>
                <div class="space-y-1">
                    <h1 class="text-2xl md:text-5xl font-headings font-black text-saas-text-heading tracking-tight uppercase leading-none">
                        {{ __('messages.odp_management') ?? 'ODP Management' }}
                    </h1>
                    <p class="text-slate-400 text-[10px] md:text-[11px] font-bold uppercase tracking-widest mt-2 opacity-80 leading-relaxed max-w-2xl">
                        Monitor dan kelola kapasitas port {{ $odps->total() }} titik distribusi fiber optik di seluruh jaringan.
                    </p>
                </div>
            </div>
            
            <div class="flex items-center gap-3 relative z-10 w-full md:w-auto">
                <x-enterprise.button :route="route('admin.network.map')" variant="secondary" size="lg" class="flex-1 md:flex-none !rounded-2xl !py-4 shadow-sm">
                    <i data-lucide="map" class="w-4 h-4 mr-2"></i> Peta Jaringan
                </x-enterprise.button>
                <x-enterprise.button :route="route('admin.network.odps.create')" variant="brand" size="lg" class="flex-1 md:flex-none !rounded-2xl !py-4 shadow-layered-indigo">
                    <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah ODP
                </x-enterprise.button>
            </div>
        </div>

        <!-- Intelligence Stats (Mobile-First Stacking) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
            <x-enterprise.premium-card class="group hover:border-brand-indigo/20 transition-all !rounded-3xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 bg-brand-indigo/[0.04] rounded-xl flex items-center justify-center text-brand-indigo border border-brand-indigo/10">
                        <i data-lucide="box" class="w-5 h-5"></i>
                    </div>
                </div>
                <div class="space-y-1">
                    <p class="text-3xl font-geist font-black text-saas-text-heading tracking-tighter tabular-nums">{{ $odps->total() }}</p>
                    <span class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest">Total Box ODP</span>
                </div>
            </x-enterprise.premium-card>

            @php
                $totalPorts = $odps->sum('capacity');
                $usedPorts = $totalPorts - $odps->sum('available_ports');
                $saturation = $totalPorts > 0 ? ($usedPorts / $totalPorts) * 100 : 0;
            @endphp
            <x-enterprise.premium-card class="group hover:border-warning-amber/20 transition-all !rounded-3xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 bg-warning-amber/5 rounded-xl flex items-center justify-center text-warning-amber border border-warning-amber/10">
                        <i data-lucide="activity" class="w-5 h-5"></i>
                    </div>
                </div>
                <div class="space-y-1">
                    <p class="text-3xl font-geist font-black text-warning-amber tracking-tighter tabular-nums">{{ number_format($saturation, 1) }}%</p>
                    <span class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest">Saturasi Kapasitas</span>
                </div>
            </x-enterprise.premium-card>
            
            <div class="hidden lg:block lg:col-span-2"></div>
        </div>

        <!-- Search & Filter Console -->
        <x-enterprise.premium-card class="!bg-white !border-slate-100 !py-2 !rounded-[2rem] shadow-sm">
            <form method="GET" action="{{ route('admin.network.odps.index') }}" class="flex flex-col md:flex-row gap-3 items-center px-1">
                <div class="relative group w-full flex-1">
                    <i data-lucide="search" class="absolute left-5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 group-focus-within:text-brand-indigo transition-colors"></i>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari Nama, Kode, atau Lokasi ODP..." 
                           class="w-full bg-slate-50/50 border border-slate-200 rounded-2xl pl-12 pr-6 py-4 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all placeholder:text-slate-300">
                </div>
                <x-enterprise.button type="submit" variant="secondary" size="lg" class="w-full md:w-auto !py-4 !px-8 !rounded-2xl text-[10px] font-black uppercase tracking-widest">
                    Cari Data <i data-lucide="filter" class="w-3.5 h-3.5 ml-2"></i>
                </x-enterprise.button>
            </form>
        </x-enterprise.premium-card>

        <!-- ODP Registry Table (Universal Responsive) -->
        <x-enterprise.data-table class="!rounded-[2rem] overflow-hidden">
            <thead class="bg-white border-b border-slate-100 sticky top-0 z-10">
                <tr>
                    <th class="px-8 py-6 text-[10px] font-headings font-black text-slate-400 uppercase tracking-[0.2em]">Identitas Node</th>
                    <th class="px-8 py-6 text-[10px] font-headings font-black text-slate-400 uppercase tracking-[0.2em]">Kode Unik</th>
                    <th class="px-8 py-6 text-[10px] font-headings font-black text-slate-400 uppercase tracking-[0.2em] hidden sm:table-cell">Area Lokasi</th>
                    <th class="px-8 py-6 text-[10px] font-headings font-black text-slate-400 uppercase tracking-[0.2em] text-center">Kapasitas</th>
                    <th class="px-8 py-6 text-[10px] font-headings font-black text-slate-400 uppercase tracking-[0.2em]">Status</th>
                    <th class="px-8 py-6 text-[10px] font-headings font-black text-slate-400 uppercase tracking-[0.2em] text-right">Opsi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 bg-white">
                @forelse($odps as $odp)
                    <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 group-hover:text-brand-indigo group-hover:border-brand-indigo/30 transition-all shadow-sm">
                                    <i data-lucide="box" class="w-5 h-5"></i>
                                </div>
                                <div class="space-y-1">
                                    <span class="text-[13px] font-headings font-black text-saas-text-heading uppercase tracking-tight leading-none">{{ $odp->name }}</span>
                                    <p class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest opacity-60 leading-none">Fiber_Node</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1 bg-slate-100 border border-slate-200 rounded-lg text-[11px] font-geist font-black text-brand-indigo tabular-nums group-hover:bg-brand-indigo/5 transition-colors">
                                {{ $odp->code }}
                            </span>
                        </td>
                        <td class="px-8 py-6 hidden sm:table-cell">
                            <div class="flex items-center gap-2 text-slate-400 group-hover:text-saas-text-heading transition-colors">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                                <span class="text-[12px] font-geist font-medium truncate max-w-[180px]">{{ $odp->location_name ?? 'Unknown Site' }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex flex-col items-center gap-2">
                                <div class="flex justify-between w-32 mb-1">
                                    <span class="text-[10px] font-geist font-black text-saas-text-heading tabular-nums">{{ $odp->capacity - $odp->available_ports }}/{{ $odp->capacity }}</span>
                                    <span class="text-[9px] font-headings font-black text-slate-300 uppercase">PORT</span>
                                </div>
                                <div class="w-32 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    @php $pct = ($odp->capacity > 0) ? (($odp->capacity - $odp->available_ports) / $odp->capacity) * 100 : 0; @endphp
                                    <div class="h-full {{ $pct > 85 ? 'bg-danger-rose' : 'bg-brand-indigo' }} transition-all duration-1000" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <x-enterprise.badge 
                                 :variant="$odp->status === 'active' ? 'success' : ($odp->status === 'full' ? 'danger' : 'warning')" 
                                 size="sm" 
                                 class="font-black uppercase tracking-widest text-[9px]">
                                {{ $odp->status }}
                            </x-enterprise.badge>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.network.odps.show', $odp) }}" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm">
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('admin.network.odps.edit', $odp) }}" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-warning-amber hover:border-warning-amber/30 rounded-xl flex items-center justify-center transition-all shadow-sm">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </a>
                                <form id="delete-odp-{{ $odp->id }}" action="{{ route('admin.network.odps.destroy', $odp) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" @click="$dispatch('open-confirm', { 
                                            title: 'Hapus Titik ODP?', 
                                            message: 'Apakah Anda yakin ingin menghapus terminal ODP {{ $odp->name }}? Penghapusan akan memutus relasi fisik pada peta.',
                                            variant: 'danger',
                                            confirmText: 'Ya, Hapus ODP',
                                            onConfirm: () => document.getElementById('delete-odp-{{ $odp->id }}').submit() 
                                        })" 
                                            class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-danger-rose hover:border-danger-rose/30 rounded-xl flex items-center justify-center transition-all shadow-sm">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-8 py-32 text-center">
                            <div class="w-20 h-20 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 border border-slate-100 opacity-40">
                                <i data-lucide="box" class="w-10 h-10 text-slate-400"></i>
                            </div>
                            <h5 class="text-lg font-headings font-black text-saas-text-heading uppercase tracking-widest leading-none">No ODP Found</h5>
                            <p class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest mt-3 opacity-60 leading-none">Database topologi jaringan masih kosong.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </x-enterprise.data-table>

        <!-- Dynamic Pagination -->
        <div class="px-2 pb-12">
            {{ $odps->links() }}
        </div>
    </div>
</div>
@endsection
