@props([
    'variant' => 'info', // success, warning, danger, info, brand, secondary
    'dot' => true,
])

@php
    $variants = [
        'brand' => "bg-brand-indigo/10 text-brand-indigo border-brand-indigo/10",
        'success' => "bg-success-emerald/10 text-success-emerald border-success-emerald/10",
        'warning' => "bg-warning-amber/10 text-warning-amber border-warning-amber/10",
        'danger' => "bg-danger-rose/10 text-danger-rose border-danger-rose/10",
        'info' => "bg-brand-blue/10 text-brand-blue border-brand-blue/10",
        'secondary' => "bg-slate-100 text-slate-600 border-slate-200",
    ];

    $dots = [
        'brand' => "bg-brand-indigo",
        'success' => "bg-success-emerald",
        'warning' => "bg-warning-amber",
        'danger' => "bg-danger-rose",
        'info' => "bg-brand-blue",
        'secondary' => "bg-slate-400",
    ];

    $class = "inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-outfit font-semibold border " . ($variants[$variant] ?? $variants['info']);
@endphp

<span {{ $attributes->merge(['class' => $class]) }}>
    @if($dot)
        <span class="w-1 h-1 rounded-full {{ $dots[$variant] ?? $dots['info'] }}"></span>
    @endif
    <span class="leading-none">{{ $slot }}</span>
</span>
