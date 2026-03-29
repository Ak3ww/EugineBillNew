@props(['name', 'label' => null, 'value' => '', 'rows' => 3, 'placeholder' => ''])

<div class="space-y-2">
    @if($label)
        <label for="{{ $name }}" class="text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic flex items-center gap-2">
            {{ $label }}
        </label>
    @endif
    
    <div class="relative group">
        <textarea 
            id="{{ $name }}" 
            name="{{ $name }}" 
            rows="{{ $rows }}"
            placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['class' => 'w-full bg-slate-50 border border-slate-200 rounded-[2rem] px-6 py-5 text-[13px] font-geist font-medium text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/5 focus:border-brand-indigo outline-none transition-all resize-none shadow-sm/soft']) }}
        >{{ $value }}</textarea>
        
        <div class="absolute right-6 bottom-6 opacity-0 group-focus-within:opacity-100 transition-opacity pointer-events-none">
            <i data-lucide="edit-3" class="w-3.5 h-3.5 text-brand-indigo/30"></i>
        </div>
    </div>

    @error($name)
        <p class="text-[10px] font-outfit font-bold text-danger-rose uppercase tracking-widest mt-1 italic animate-in fade-in slide-in-from-top-1">
            {{ $message }}
        </p>
    @enderror
</div>
