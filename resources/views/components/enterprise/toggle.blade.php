@props([
    'name',
    'id' => null,
    'value' => '1',
    'checked' => false,
    'label' => null,
    'description' => null,
])

<label {{ $attributes->merge(['class' => "flex items-center gap-4 p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:bg-white hover:border-brand-indigo/30 transition-all group shadow-sm"]) }}>
    <div class="relative">
        <input type="checkbox" name="{{ $name }}" id="{{ $id ?? $name }}" value="{{ $value }}" {{ $checked ? 'checked' : '' }} class="peer sr-only">
        <div class="w-12 h-7 bg-slate-200 border border-slate-300 rounded-full peer-checked:bg-success-emerald transition-all duration-300"></div>
        <div class="absolute top-1 left-1 w-5 h-5 bg-white rounded-full peer-checked:translate-x-5 transition-all duration-300 shadow-sm"></div>
    </div>
    @if($label || $description)
    <div>
        @if($label)
            <span class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-tight block group-hover:text-brand-indigo transition-colors">{{ $label }}</span>
        @endif
        @if($description)
            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block mt-0.5">{{ $description }}</span>
        @endif
    </div>
    @endif
</label>
