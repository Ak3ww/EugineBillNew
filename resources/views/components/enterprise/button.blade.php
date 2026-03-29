@props([
    'variant' => 'primary', // primary, secondary, outline, danger, ghost, success
    'size' => 'md', // sm, md, lg
    'icon' => null,
    'type' => 'button',
    'loading' => false,
    'href' => null,
    'route' => null,
])

@php
    // If route is already a URL, use it directly as href. Otherwise, use route() helper.
    $href = ($route && !\Illuminate\Support\Str::startsWith($route, ['http://', 'https://', '/'])) ? route($route) : ($route ?? $href);
    $tag = $href ? 'a' : 'button';
    
    $baseClasses = "inline-flex items-center justify-center gap-2 font-outfit font-semibold transition-all duration-200 active:scale-[0.97] disabled:opacity-50 disabled:pointer-events-none rounded-xl relative overflow-hidden whitespace-nowrap text-center";
    
    $variants = [
        'primary' => "bg-brand-indigo text-white hover:bg-brand-indigo/90 shadow-sm shadow-brand-indigo/20 ring-1 ring-brand-indigo/10",
        'brand' => "bg-brand-indigo text-white hover:bg-brand-indigo/90 shadow-sm shadow-brand-indigo/20 ring-1 ring-brand-indigo/10",
        'secondary' => "bg-slate-100 text-saas-text-heading hover:bg-slate-200 border border-slate-200",
        'outline' => "bg-white border border-slate-200 text-saas-text-body hover:bg-slate-50 hover:text-saas-text-heading hover:border-brand-indigo/30",
        'success' => "bg-success-emerald text-white hover:bg-emerald-600 shadow-sm shadow-emerald-500/20",
        'danger' => "bg-danger-rose text-white hover:bg-rose-600 shadow-sm shadow-rose-500/20",
        'ghost' => "bg-transparent text-saas-text-body hover:text-saas-text-heading hover:bg-slate-100",
    ];

    $sizes = [
        'sm' => "px-3.5 py-2 text-xs",
        'md' => "px-5 py-2.5 text-[13px]",
        'lg' => "px-8 py-3.5 text-base",
    ];

    $classes = $baseClasses . " " . ($variants[$variant] ?? $variants['primary']) . " " . ($sizes[$size] ?? $sizes['md']);
@endphp

<{{ $tag }} {{ $attributes->merge(['type' => $tag === 'button' ? $type : null, 'href' => $href, 'class' => $classes]) }} 
        @if($loading && $tag === 'button') disabled @endif
        x-data="{ loadingState: @js($loading) }"
        :disabled="loadingState"
>
    <!-- Loading Spinner -->
    <div x-show="loadingState" class="absolute inset-0 flex items-center justify-center bg-inherit">
        <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i>
    </div>

    <!-- Icon & Content -->
    <div :class="loadingState ? 'opacity-0' : 'opacity-100'" class="flex items-center gap-2 transition-opacity duration-200">
        @if($icon)
            <i data-lucide="{{ $icon }}" class="w-4 h-4 shrink-0"></i>
        @endif
        
        <span>{{ $slot }}</span>
    </div>
</{{ $tag }}>
