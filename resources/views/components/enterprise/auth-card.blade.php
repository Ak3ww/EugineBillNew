@props([
    'title' => null,
    'subtitle' => null,
    'footer' => null,
])

<div {{ $attributes->merge(['class' => 'w-full max-w-md mx-auto animate-in fade-in slide-in-from-bottom-6 duration-700']) }}>
    <!-- Brand Logo Area -->
    <div class="mb-8 text-center flex flex-col items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-brand-indigo flex items-center justify-center shadow-glow-indigo">
            <i data-lucide="shield-check" class="w-7 h-7 text-white"></i>
        </div>
        <div class="space-y-1">
            <h1 class="text-xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic">
                Eugine<span class="text-brand-indigo">Bill</span>
            </h1>
            <p class="text-[10px] font-bold text-saas-text-muted uppercase tracking-[0.2em]">SaaS Infrastructure</p>
        </div>
    </div>

    <!-- Main Card container -->
    <div class="bg-white border border-slate-200 shadow-layered rounded-2xl overflow-hidden">
        <!-- Card Header -->
        <div class="px-8 pt-8 pb-4 text-center space-y-1.5">
            @if($title)
                <h2 class="text-2xl font-outfit font-bold text-saas-text-heading tracking-tight">{{ $title }}</h2>
            @endif
            @if($subtitle)
                <p class="text-slate-500 text-[13px] font-medium leading-relaxed">{{ $subtitle }}</p>
            @endif
        </div>

        <!-- Card Body -->
        <div class="p-8 pt-4 space-y-5">
            {{ $slot }}
        </div>

        <!-- Card Footer -->
        @if($footer)
            <div class="px-8 py-5 bg-slate-50/50 border-t border-slate-100 text-center">
                {{ $footer }}
            </div>
        @endif
    </div>

    <!-- PWA Bottom Hint (Optional but premium) -->
    <div class="mt-8 text-center">
        <p class="text-[10px] font-medium text-slate-400 uppercase tracking-widest">
            &copy; {{ date('Y') }} EugineBill &bull; Versi 2.4.0
        </p>
    </div>
</div>
