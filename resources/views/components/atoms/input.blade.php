@props(['label' => null, 'icon' => null, 'error' => null])

<div class="space-y-2 w-full">
    @if($label)
        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-eugine-silver ml-1">
            {{ $label }}
        </label>
    @endif
    
    <div class="relative group">
        @if($icon)
            <div class="absolute left-5 top-1/2 -translate-y-1/2 text-eugine-silver group-focus-within:text-eugine-signal transition-colors">
                <i data-lucide="{{ $icon }}" class="w-4 h-4"></i>
            </div>
        @endif
        
        <input 
            {{ $attributes->merge(['class' => 'w-full bg-eugine-obsidian/50 border border-white/10 ' . ($icon ? 'pl-14' : 'px-6') . ' py-4 rounded-2xl text-white font-medium placeholder:text-eugine-silver/30 focus:border-eugine-signal focus:ring-4 focus:ring-eugine-signal/5 transition-all outline-none']) }}
        >
    </div>

    @if($error)
        <p class="text-[10px] font-bold text-rose-500 ml-1 mt-1 uppercase tracking-wider">{{ $error }}</p>
    @endif
</div>
