@props([
    'variant' => 'default', // default, brand, outline, ghost
    'title' => null,
    'subtitle' => null,
])

@php
    $variants = [
        'default' => "bg-white border-slate-200 shadow-layered",
        'brand' => "bg-white border-brand-indigo/30 shadow-glow-indigo border-t-4 border-t-brand-indigo",
        'outline' => "bg-transparent border-slate-200 border-dashed",
        'ghost' => "bg-slate-50/50 border-transparent shadow-none",
    ];

    $classes = "relative rounded-2xl border transition-all duration-300 " . ($variants[$variant] ?? $variants['default']);
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    @if($title || $subtitle)
        <div class="px-6 py-5 border-b border-slate-100/80 flex flex-col gap-0.5">
            @if($title)
                <h3 class="text-sm font-outfit font-bold text-saas-text-heading">{{ $title }}</h3>
            @endif
            @if($subtitle)
                <p class="text-[11px] font-medium text-saas-text-muted">{{ $subtitle }}</p>
            @endif
        </div>
    @endif

    <div class="p-6">
        {{ $slot }}
    </div>

    <!-- Sub-Border Accent for Brand variant -->
    @if($variant === 'brand')
        <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-brand-indigo to-brand-blue opacity-10"></div>
    @endif
</div>
