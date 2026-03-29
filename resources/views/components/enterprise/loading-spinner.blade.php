@props([
    'size' => 'md', // sm, md, lg, xl
    'color' => 'brand-indigo',
    'class' => '',
])

@php
    $sizes = [
        'sm' => 'w-4 h-4 border-2',
        'md' => 'w-8 h-8 border-3',
        'lg' => 'w-12 h-12 border-[4px]',
        'xl' => 'w-16 h-16 border-[5px]',
    ];

    $colors = [
        'brand-indigo' => 'border-brand-indigo/20 border-t-brand-indigo',
        'white' => 'border-white/20 border-t-white',
        'slate' => 'border-slate-200 border-t-slate-500',
    ];

    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $colorClass = $colors[$color] ?? $colors['brand-indigo'];
@endphp

<div {{ $attributes->merge(['class' => "flex items-center justify-center " . $class]) }}>
    <div class="{{ $sizeClass }} {{ $colorClass }} rounded-full animate-spin"></div>
</div>
