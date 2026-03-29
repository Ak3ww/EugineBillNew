@props([
    'prefix' => null, // Icon name or text
    'suffix' => null, // Icon name or text
    'prefixIcon' => true,
    'suffixIcon' => true,
])

<div {{ $attributes->merge(['class' => "relative group flex items-center"]) }}>
    @if($prefix)
    <div class="absolute left-4 z-10 text-slate-400 group-focus-within:text-brand-indigo transition-colors flex items-center justify-center">
        @if($prefixIcon)
            <i data-lucide="{{ $prefix }}" class="w-4 h-4"></i>
        @else
            <span class="text-[10px] font-headings font-black uppercase tracking-widest">{{ $prefix }}</span>
        @endif
    </div>
    @endif

    <div class="flex-1">
        {{ $slot }}
    </div>

    @if($suffix)
    <div class="absolute right-4 z-10 text-slate-400 group-focus-within:text-brand-indigo transition-colors flex items-center justify-center">
        @if($suffixIcon)
            <i data-lucide="{{ $suffix }}" class="w-4 h-4"></i>
        @else
            <span class="text-[10px] font-headings font-black uppercase tracking-widest">{{ $suffix }}</span>
        @endif
    </div>
    @endif
</div>
