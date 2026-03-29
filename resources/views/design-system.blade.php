@extends('layouts.enterprise.base')

@section('title', 'Design System Preview | Eugine Media Group')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-20 space-y-20 animate-in">
    <!-- Header -->
    <header class="text-center space-y-4">
        <h1 class="text-5xl font-bold tracking-tight">Design System <span class="text-gradient">Foundation</span></h1>
        <p class="text-slate-400 text-lg max-w-2xl mx-auto">Standard arsitektur visual untuk ekosistem EugineBill Enterprise.</p>
    </header>

    <!-- Colors Section -->
    <section class="space-y-8">
        <h2 class="text-2xl font-semibold flex items-center gap-2">
            <i data-lucide="palette" class="w-6 h-6 text-signal-blue"></i>
            Color Palette
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="space-y-2">
                <div class="h-24 rounded-xl bg-obsidian border border-white/10 flex items-end p-3">
                    <span class="text-xs font-mono opacity-50 uppercase">#020617</span>
                </div>
                <p class="text-sm font-medium">Obsidian Dark</p>
            </div>
            <div class="space-y-2">
                <div class="h-24 rounded-xl bg-surface-deep border border-white/10 flex items-end p-3">
                    <span class="text-xs font-mono opacity-50 uppercase">#0F172A</span>
                </div>
                <p class="text-sm font-medium">Surface Deep</p>
            </div>
            <div class="space-y-2">
                <div class="h-24 rounded-xl bg-signal-blue flex items-end p-3">
                    <span class="text-xs font-mono text-obsidian font-bold uppercase">#38BDF8</span>
                </div>
                <p class="text-sm font-medium">Signal Blue</p>
            </div>
            <div class="space-y-2">
                <div class="h-24 rounded-xl bg-success-emerald flex items-end p-3">
                    <span class="text-xs font-mono text-obsidian font-bold uppercase">#10B981</span>
                </div>
                <p class="text-sm font-medium">Success Emerald</p>
            </div>
        </div>
    </section>

    <!-- Components Section -->
    <section class="space-y-8">
        <h2 class="text-2xl font-semibold flex items-center gap-2">
            <i data-lucide="layers" class="w-6 h-6 text-signal-blue"></i>
            Atomic Components
        </h2>
        
        <!-- Buttons & Badges -->
        <div class="grid md:grid-cols-2 gap-8">
            <div class="premium-card space-y-6">
                <h3 class="text-sm font-bold uppercase tracking-widest text-slate-500">Buttons</h3>
                <div class="flex flex-wrap gap-4">
                    <x-enterprise.button variant="primary">Primary Action</x-enterprise.button>
                    <x-enterprise.button variant="secondary">Secondary</x-enterprise.button>
                    <x-enterprise.button variant="outline" icon="shield">Outline Icon</x-enterprise.button>
                    <x-enterprise.button variant="danger" size="sm">Small Danger</x-enterprise.button>
                </div>
            </div>
            
            <div class="premium-card space-y-6">
                <h3 class="text-sm font-bold uppercase tracking-widest text-slate-500">Status Badges</h3>
                <div class="flex flex-wrap gap-4">
                    <x-enterprise.badge variant="success">Pelanggan Aktif</x-enterprise.badge>
                    <x-enterprise.badge variant="danger">Layanan Terisolir</x-enterprise.badge>
                    <x-enterprise.badge variant="warning">Menunggu Verifikasi</x-enterprise.badge>
                    <x-enterprise.badge variant="info">Sedang Diproses</x-enterprise.badge>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="space-y-4">
            <h3 class="text-sm font-bold uppercase tracking-widest text-slate-500 px-1">Enterprise Data Table</h3>
            <x-enterprise.data-table :headers="['PELANGGAN', 'PAKET', 'STATUS', 'AKSI']">
                <tr>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="font-bold">Ahmad Syahrul</span>
                            <span class="text-[10px] text-slate-500 font-mono">UID: CUST-001</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm font-mono text-signal-blue">Fiber Ultra 100Mbps</td>
                    <td class="px-6 py-4">
                        <x-enterprise.badge variant="success">Aktif</x-enterprise.badge>
                    </td>
                    <td class="px-6 py-4">
                        <x-enterprise.button variant="ghost" size="sm" icon="external-link">Detail</x-enterprise.button>
                    </td>
                </tr>
                <tr>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="font-bold">Budi Santoso</span>
                            <span class="text-[10px] text-slate-500 font-mono">UID: CUST-002</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm font-mono text-signal-blue">Home Lite 20Mbps</td>
                    <td class="px-6 py-4">
                        <x-enterprise.badge variant="danger">Isolir</x-enterprise.badge>
                    </td>
                    <td class="px-6 py-4">
                        <x-enterprise.button variant="ghost" size="sm" icon="external-link">Detail</x-enterprise.button>
                    </td>
                </tr>
            </x-enterprise.data-table>
        </div>
    </section>
</div>
@endsection
