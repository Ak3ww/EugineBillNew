@props([
    'label' => null,
    'icon' => null,
    'error' => null,
    'type' => 'text',
    'placeholder' => null,
    'value' => null,
    'help' => null,
])

<div class="space-y-1.5 w-full">
    @if($label)
        <label class="block text-[11px] font-outfit font-semibold text-saas-text-muted uppercase tracking-wider px-0.5">
            {{ $label }}
        </label>
    @endif

    <div class="relative group">
        @if($icon)
            <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-brand-indigo transition-colors duration-200">
                <i data-lucide="{{ $icon }}" class="w-4 h-4"></i>
            </div>
        @endif

        <input 
            type="{{ $type }}" 
            placeholder="{{ $placeholder }}"
            value="{{ $value }}"
            {{ $attributes->merge([
                'class' => "w-full bg-white border border-slate-200 text-saas-text-heading rounded-xl py-2.5 transition-all duration-200 focus:border-brand-indigo/50 focus:ring-4 focus:ring-brand-indigo/5 outline-none placeholder:text-slate-400 font-geist text-sm " . ($icon ? 'pl-10 pr-4' : 'px-4') . ($error ? ' border-danger-rose/50 bg-rose-50/30' : ' hover:border-slate-300')
            ]) }}
        >
    </div>

    @if($error)
        <p class="text-[10px] text-danger-rose font-medium px-0.5 flex items-center gap-1.5 animate-in fade-in slide-in-from-top-1">
            <i data-lucide="alert-circle" class="w-3 h-3"></i>
            {{ $error }}
        </p>
    @elseif($help)
        <p class="text-[10px] text-slate-400 font-medium px-0.5">
            {{ $help }}
        </p>
    @endif
</div>
