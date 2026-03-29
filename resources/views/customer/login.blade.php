@extends('layouts.enterprise.auth')

@section('title', 'Subscriber Gateway — Eugine Light')

@section('auth-content')
<x-enterprise.auth-card 
    title="Subscriber Gateway" 
    subtitle="Atomic access to your connectivity node and financial ledger."
>
    <!-- Brand Pulse -->
    <div class="absolute -top-12 -right-12 w-32 h-32 bg-brand-indigo/5 rounded-full blur-2xl animate-pulse"></div>

    <form action="{{ route('customer.login.post') }}" method="POST" class="space-y-8 relative z-10">
        @csrf

        @if(session('error'))
            <div class="bg-danger-rose/5 border border-danger-rose/20 rounded-2xl p-5 animate-in fade-in slide-in-from-top-2 duration-500">
                <div class="flex gap-4 items-center">
                    <div class="w-8 h-8 rounded-lg bg-white border border-danger-rose/20 flex items-center justify-center shrink-0">
                        <i data-lucide="shield-alert" class="text-danger-rose w-4 h-4"></i>
                    </div>
                    <p class="text-[10px] font-montserrat font-black text-danger-rose uppercase tracking-widest leading-tight">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <div class="space-y-6">
            <x-enterprise.input 
                label="SUBSCRIBER_IDENTITY (USERNAME)" 
                icon="user" 
                type="text" 
                name="username" 
                id="username" 
                placeholder="EUG-XXXXX" 
                value="{{ old('username') }}" 
                required 
                autofocus 
                class="!rounded-2xl font-plus-jakarta font-bold tracking-widest"
            />

            <div class="space-y-2">
                <x-enterprise.input 
                    label="AUTHORIZATION_TOKEN (PASSWORD)" 
                    icon="lock" 
                    type="password" 
                    name="password" 
                    id="password" 
                    placeholder="••••••••" 
                    required 
                    class="!rounded-2xl font-plus-jakarta font-bold tracking-[0.4em]"
                />
                <div class="flex justify-end px-2">
                    <a href="#" class="text-[9px] font-montserrat font-black uppercase tracking-widest text-slate-400 hover:text-brand-indigo transition-colors">RECOVER_ACCESS?</a>
                </div>
            </div>
        </div>

        <button type="submit" class="w-full py-6 bg-brand-indigo text-white rounded-2xl font-plus-jakarta font-black text-[11px] uppercase tracking-[0.4em] shadow-layered-indigo hover:scale-[1.02] transition-all flex items-center justify-center gap-4 group">
            ENGAGE_DASHBOARD <i data-lucide="zap" class="w-4 h-4 group-hover:fill-current transition-all duration-300"></i>
        </button>
    </form>

    <x-slot name="footer">
        <div class="flex justify-center items-center gap-10 py-4">
            <a href="{{ url('/') }}" class="text-[10px] font-montserrat font-black uppercase tracking-[0.3em] text-slate-400 hover:text-brand-indigo transition-all flex items-center gap-3 group">
                <i data-lucide="home" class="w-4 h-4 group-hover:-translate-y-0.5 transition-transform duration-300"></i> ROOT_NODE
            </a>
            <div class="w-1.5 h-1.5 bg-slate-200 rounded-full"></div>
            <a href="{{ route('voucher.buy') }}" class="text-[10px] font-montserrat font-black uppercase tracking-[0.3em] text-slate-400 hover:text-success-emerald transition-all flex items-center gap-3 group">
                <i data-lucide="ticket" class="w-4 h-4 group-hover:rotate-12 transition-transform duration-300"></i> BUY_VOUCHER
            </a>
        </div>
    </x-slot>
</x-enterprise.auth-card>
@endsection
