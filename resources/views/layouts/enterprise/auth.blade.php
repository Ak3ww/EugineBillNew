@extends('layouts.enterprise.base')

@section('content')
<div class="min-h-screen flex items-center justify-center p-8 bg-slate-50 font-plus-jakarta">
    <div class="w-full max-w-md space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700">
        <!-- Auth Card Container -->
        <div class="w-full">
            @yield('auth-content')
        </div>

        <!-- System Footer -->
        <div class="text-center space-y-4">
            <p class="text-[10px] text-slate-400 font-montserrat font-black uppercase tracking-widest leading-none">
                &copy; {{ date('Y') }} Eugine Media Group. Premium Service Infrastructure.
            </p>
            <div class="flex items-center justify-center gap-4 opacity-30">
                <div class="h-px w-8 bg-slate-300"></div>
                <i data-lucide="shield-check" class="w-4 h-4 text-slate-400"></i>
                <div class="h-px w-8 bg-slate-300"></div>
            </div>
        </div>
    </div>
</div>

<x-enterprise.toast />
@endsection
