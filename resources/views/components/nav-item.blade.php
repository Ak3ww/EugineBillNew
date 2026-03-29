@props([
    'icon',
    'active' => false,
    'label' => null,
])

<a {{ $attributes->merge(['class' => 'w-12 h-12 rounded-xl flex items-center justify-center transition-all duration-300 ' . ($active ? 'bg-signal-blue text-obsidian shadow-lg shadow-signal-blue/20' : 'text-slate-500 hover:text-white hover:bg-white/5')]) }}>
    <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
    @if($label)
        <span class="sr-only">{{ $label }}</span>
    @endif
</a>
