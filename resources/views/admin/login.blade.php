@extends('layouts.enterprise.auth')

@section('title', 'Admin Otorisasi — EugineBill Enterprise')

@section('auth-content')
<div x-data="{ loading: false }">
    <x-enterprise.auth-card 
        title="Command Center" 
        subtitle="Otorisasi identitas untuk akses infrastruktur ISP."
        class="!max-w-none !mx-0 !space-y-6 !animate-none" {{-- Bersihkan redundant classes dari layout --}}
    >
        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-6" @submit="loading = true">
            @csrf

            @if ($errors->any())
                <div class="bg-danger-rose/10 border border-danger-rose/20 rounded-2xl p-4 animate-in">
                    <div class="flex gap-4 items-center">
                        <div class="w-8 h-8 rounded-full bg-danger-rose/20 flex items-center justify-center shrink-0">
                            <i data-lucide="shield-alert" class="text-danger-rose w-4 h-4"></i>
                        </div>
                        <p class="text-[10px] font-black text-danger-rose uppercase tracking-widest leading-tight">
                            {{ $errors->first() }}
                        </p>
                    </div>
                </div>
            @endif

            <x-enterprise.input 
                label="Identity Email" 
                icon="mail" 
                type="email" 
                name="email" 
                id="email" 
                placeholder="admin@euginebill.com" 
                value="{{ old('email', 'admin@euginebill.com') }}" 
                required 
                autofocus 
            />

            <div class="space-y-2">
                <x-enterprise.input 
                    label="Access Key" 
                    icon="lock" 
                    type="password" 
                    name="password" 
                    id="password" 
                    placeholder="••••••••" 
                    required 
                />
                <div class="flex justify-end pt-1">
                    <a href="#" class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-600 hover:text-signal-blue transition-all">Recovery Password</a>
                </div>
            </div>

            <div class="flex items-center gap-4 group cursor-pointer w-fit p-1 select-none">
                <div class="relative w-6 h-6 shrink-0">
                    <input type="checkbox" name="remember" id="remember" class="peer appearance-none w-full h-full border-2 border-white/5 bg-white/5 rounded-xl checked:bg-signal-blue checked:border-signal-blue transition-all cursor-pointer">
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-obsidian"></i>
                    </div>
                </div>
                <label for="remember" class="text-[10px] font-black uppercase tracking-widest text-slate-500 group-hover:text-slate-300 transition-colors cursor-pointer">Trusted Device</label>
            </div>

            <div class="pt-2">
                <x-enterprise.button type="submit" class="w-full" icon="shield-check" size="lg">
                    MEMULAI SESI
                </x-enterprise.button>
            </div>
        </form>

        <x-slot name="footer">
            <div class="flex flex-col items-center gap-4">
                <div class="flex items-center gap-2 text-[9px] font-black text-slate-600 uppercase tracking-widest">
                    <span class="w-2 h-2 rounded-full bg-success-emerald animate-pulse"></span>
                    Security Protocol v4.0 Active
                </div>
            </div>
        </x-slot>
    </x-enterprise.auth-card>
</div>
@endsection
