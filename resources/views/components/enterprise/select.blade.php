@props([
    'name',
    'id' => null,
    'value' => null,
    'options' => [], // ['value' => 'label']
    'placeholder' => null,
    'required' => false,
    'class' => '',
])

<div class="relative group">
    <select 
        name="{{ $name }}" 
        id="{{ $id ?? $name }}" 
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => "w-full bg-slate-100/60 border border-slate-200/80 rounded-xl px-4 py-2.5 text-[11px] font-headings font-black text-saas-text-heading focus:bg-white focus:border-brand-indigo transition-all outline-none appearance-none cursor-pointer uppercase tracking-tighter " . $class]) }}
    >
        @if($placeholder)
            <option value="" disabled {{ $value === null ? 'selected' : '' }}>{{ $placeholder }}</option>
        @endif
        
        @foreach($options as $val => $label)
            <option value="{{ $val }}" {{ (string)$value === (string)$val ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
        
        {{ $slot }}
    </select>
    <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400 group-hover:text-brand-indigo transition-colors mt-0.5">
        <i data-lucide="chevron-down" class="w-4 h-4"></i>
    </div>
</div>
