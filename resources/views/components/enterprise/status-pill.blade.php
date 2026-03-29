@props([
    'status' => 'active', // active, inactive, pending, warning, danger
    'label' => null,
    'pulse' => false,
])

@php
    $variants = [
        'active' => 'bg-success-emerald/10 text-success-emerald border-success-emerald/20',
        'success' => 'bg-success-emerald/10 text-success-emerald border-success-emerald/20',
        'inactive' => 'bg-slate-100 text-slate-400 border-slate-200',
        'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
        'warning' => 'bg-amber-50 text-amber-600 border-amber-100',
        'danger' => 'bg-danger-rose/10 text-danger-rose border-danger-rose/20',
    ];

    $dotColors = [
        'active' => 'bg-success-emerald',
        'success' => 'bg-success-emerald',
        'inactive' => 'bg-slate-400',
        'pending' => 'bg-amber-500',
        'warning' => 'bg-amber-500',
        'danger' => 'bg-danger-rose',
    ];

    $variantClass = $variants[$status] ?? $variants['inactive'];
    $dotColor = $dotColors[$status] ?? $dotColors['inactive'];
@endphp

<span {{ $attributes->merge(['class' => "px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest border flex items-center gap-1.5 leading-none " . $variantClass]) }}>
    <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }} {{ $pulse ? 'animate-pulse' : '' }}"></span>
    {{ $label ?? strtoupper($status) }}
</span>
