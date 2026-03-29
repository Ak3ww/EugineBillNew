@props([
    'icon',
    'label',
    'active' => false,
])

<a {{ $attributes->merge(['class' => 'flex flex-col items-center gap-1 flex-1 ' . ($active ? 'text-signal-blue' : 'text-slate-500')]) }}>
    <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
    <span class="text-[10px] font-bold uppercase tracking-widest">{{ $label }}</span>
</a>
