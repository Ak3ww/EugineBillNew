@props([
    'label' => null,
    'icon' => null,
    'error' => null,
    'helper' => null,
])

<div class="space-y-1.5">
    @if($label)
    <div class="flex items-center gap-2 mb-1 px-1 text-[11px] font-outfit font-semibold text-saas-text-muted uppercase tracking-wider">
        @if($icon)
            <i data-lucide="{{ $icon }}" class="w-3.5 h-3.5"></i>
        @endif
        {{ $label }}
    </div>
    @endif

    <div class="relative group">
        {{ $slot }}
    </div>

    @if($error)
    <p class="text-[10px] font-medium text-danger-rose mt-1.5 ml-1 flex items-center gap-1.5 animate-in fade-in slide-in-from-top-1">
        <i data-lucide="alert-circle" class="w-3 h-3"></i>
        {{ $error }}
    </p>
    @endif

    @if($helper)
    <p class="text-[10px] font-medium text-slate-400 mt-1 ml-1 leading-relaxed px-1">
        {{ $helper }}
    </p>
    @endif
</div>
