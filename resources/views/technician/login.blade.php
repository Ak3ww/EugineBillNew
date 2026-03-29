@extends('layouts.enterprise.auth')

@section('title', 'Technician Login — EugineBill Enterprise')

@section('auth-content')
<x-enterprise.auth-card 
    title="Technician Portal" 
    subtitle="Akses pusat kendali teknis untuk instalasi dan pemeliharaan."
>
    <form action="{{ route('technician.login.post') }}" method="POST" class="space-y-6">
        @csrf

        @if(session('error'))
            <div class="bg-danger-rose/10 border border-danger-rose/20 rounded-xl p-4 animate-in">
                <div class="flex gap-3 items-center">
                    <i data-lucide="alert-circle" class="text-danger-rose w-4 h-4"></i>
                    <p class="text-xs font-bold text-danger-rose uppercase tracking-wider">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <x-enterprise.input 
            label="Technician Username" 
            icon="wrench" 
            type="text" 
            name="username" 
            id="username" 
            placeholder="TECH-ID" 
            value="{{ old('username') }}" 
            required 
            autofocus 
        />

        <x-enterprise.input 
            label="Password" 
            icon="lock" 
            type="password" 
            name="password" 
            id="password" 
            placeholder="••••••••" 
            required 
        />

        <div class="flex items-center gap-3 group cursor-pointer w-fit px-1">
            <div class="relative">
                <input type="checkbox" name="remember" id="remember" class="peer appearance-none w-5 h-5 border-2 border-white/10 rounded-lg checked:bg-signal-blue checked:border-signal-blue transition-all cursor-pointer">
                <i data-lucide="check" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-3 h-3 text-obsidian opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none"></i>
            </div>
            <label for="remember" class="text-[10px] font-black uppercase tracking-widest text-slate-500 group-hover:text-white transition-colors cursor-pointer">Ingat saya</label>
        </div>

        <x-enterprise.button type="submit" class="w-full" icon="settings">
            Masuk ke Sistem Teknis
        </x-enterprise.button>
    </form>

    <x-slot name="footer">
        <a href="/" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 hover:text-white transition-colors flex items-center justify-center gap-2">
            <i data-lucide="arrow-left" class="w-3 h-3 text-slate-500"></i> Kembali ke Beranda
        </a>
    </x-slot>
</x-enterprise.auth-card>
@endsection
