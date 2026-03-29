@extends('layouts.enterprise.admin')

@section('title', 'Access Ledger: ' . $username)
@section('page-title', 'Security Logic Trace')

@section('admin-content')
<div class="space-y-10 animate-in pb-20">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-1">
            <h1 class="text-3xl font-extrabold text-white tracking-tighter uppercase italic">{{ $username }}</h1>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.4em] italic">Session History & Connectivity Pulse</p>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('admin.radius.index', ['tab' => 'users']) }}" class="px-6 py-4 bg-white/5 border border-white/10 text-slate-400 rounded-2xl text-[9px] font-black uppercase tracking-widest hover:border-signal-blue hover:text-signal-blue transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4 inline-block mr-2"></i> RETURN TO REGISTRY
            </a>
        </div>
    </div>

    <!-- Stats Matrix -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <x-enterprise.premium-card>
            <p class="text-[8px] font-black text-slate-600 uppercase tracking-widest mb-1">TOTAL SESSIONS</p>
            <p class="text-3xl font-black text-white font-mono tracking-tighter">{{ $history->count() }}</p>
        </x-enterprise.premium-card>
        
        <x-enterprise.premium-card>
            <p class="text-[8px] font-black text-slate-600 uppercase tracking-widest mb-1">AGGREGATE DURATION</p>
            <p class="text-xl font-black text-signal-blue font-mono tracking-tighter uppercase">CALCULATING...</p>
        </x-enterprise.premium-card>
    </div>

    <!-- History Table -->
    <x-enterprise.data-table :headers="['Chronology', 'Temporal Scope', 'Duration', 'Payload (IN/OUT)', 'Exit Status']">
        @forelse($history as $session)
        <tr class="group hover:bg-white/5 transition-colors border-b border-white/5 last:border-0">
            <td class="px-8 py-6">
                <div class="flex items-center gap-4">
                    <div class="w-2 h-2 rounded-full {{ $session->acctstoptime ? 'bg-slate-700' : 'bg-success-emerald animate-pulse' }}"></div>
                    <span class="text-[10px] font-black text-white font-mono">{{ $session->acctstarttime }}</span>
                </div>
            </td>
            <td class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-tighter">
                {{ $session->acctstoptime ?? 'LIVE_SESSION' }}
            </td>
            <td class="px-8 py-6">
                <span class="px-3 py-1 bg-obsidian border border-white/5 rounded-lg text-[10px] font-black text-slate-400 font-mono italic">
                    {{ gmdate('H:i:s', $session->acctsessiontime ?? 0) }}
                </span>
            </td>
            <td class="px-8 py-6">
                <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-2">
                        <i data-lucide="arrow-down" class="w-3 h-3 text-success-emerald"></i>
                        <span class="text-[10px] font-black text-white font-mono">{{ number_format(($session->acctinputoctets ?? 0) / 1048576, 2) }} MB</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i data-lucide="arrow-up" class="w-3 h-3 text-signal-blue"></i>
                        <span class="text-[10px] font-black text-white font-mono">{{ number_format(($session->acctoutputoctets ?? 0) / 1048576, 2) }} MB</span>
                    </div>
                </div>
            </td>
            <td class="px-8 py-6">
                @if($session->acctterminatecause)
                <span class="text-[9px] font-black text-slate-600 uppercase tracking-widest bg-white/5 px-3 py-1 rounded-lg">
                    {{ $session->acctterminatecause }}
                </span>
                @else
                <span class="text-[9px] font-black text-success-emerald uppercase tracking-widest animate-pulse">
                    ESTABLISHED
                </span>
                @endif
            </td>
        </tr>
        @empty
        <!-- Empty handled by component -->
        @endforelse
    </x-enterprise.data-table>

    <div class="mt-8">
        {{ $history->links() }}
    </div>
</div>
@endsection
