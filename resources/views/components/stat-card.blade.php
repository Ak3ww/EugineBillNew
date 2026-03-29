@props([
    'icon',
    'label',
    'value',
    'subvalue' => null,
    'variant' => 'info', // success, info, warning, brand
])

@php
    $variants = [
        'success' => 'bg-success-emerald/5 text-success-emerald border-success-emerald/10',
        'info' => 'bg-brand-indigo/5 text-brand-indigo border-brand-indigo/10',
        'warning' => 'bg-warning-amber/5 text-warning-amber border-warning-amber/10',
        'brand' => 'bg-brand-indigo/5 text-brand-indigo border-brand-indigo/10',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'bg-white border border-slate-200/60 p-8 rounded-[2.5rem] space-y-6 hover:border-brand-indigo/30 transition-all duration-500 group shadow-sm/soft']) }}>
    <div class="w-14 h-14 rounded-2xl flex items-center justify-center transition-all duration-500 {{ $variants[$variant] ?? $variants['info'] }} group-hover:scale-110 border shadow-sm/soft">
        <i data-lucide="{{ $icon }}" class="w-7 h-7" style="stroke-width: 2.22"></i>
    </div>
    <div class="space-y-2">
        <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none">{{ $label }}</p>
        <p class="text-2xl font-plus-jakarta font-black text-saas-text-heading tracking-tight leading-tight">{{ $value }}</p>
        @if($subvalue)
            <p class="text-[10px] font-montserrat font-bold text-slate-400 leading-none opacity-80 mt-2">{{ $subvalue }}</p>
        @endif
    </div>
</div>
