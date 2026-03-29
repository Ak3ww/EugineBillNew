@props(['type' => 'button', 'variant' => 'primary'])

@php
    $baseClasses = "w-full py-4 rounded-2xl font-black uppercase tracking-widest text-[11px] transition-all duration-300 active:scale-95 flex items-center justify-center gap-3 disabled:opacity-50 disabled:cursor-not-allowed";
    $variants = [
        'primary' => "bg-eugine-signal text-eugine-obsidian hover:bg-white hover:shadow-[0_0_30px_rgba(56,189,248,0.3)] shadow-xl shadow-eugine-signal/10",
        'secondary' => "bg-white/5 border border-white/10 text-white hover:bg-white/10",
        'outline' => "bg-transparent border-2 border-white/10 text-white hover:border-eugine-signal hover:text-eugine-signal"
    ];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => "{$baseClasses} {$variants[$variant]}"]) }}>
    {{ $slot }}
</button>
