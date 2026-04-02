@props([
    'route' => null,
    'href' => null,
    'label' => __('messages.back'),
    'variant' => 'secondary', // ghost, secondary, outline
    'size' => 'sm'
])

@php
    // If route is already a URL, use it directly as href. Otherwise, use route() helper.
    $finalHref = ($route && !\Illuminate\Support\Str::startsWith($route, ['http://', 'https://', '/'])) 
        ? route($route) 
        : ($route ?? ($href ?? 'javascript:history.back()'));
@endphp

<x-enterprise.button :href="$finalHref" :variant="$variant" :size="$size" {{ $attributes->merge(['class' => 'group']) }}>
    <i data-lucide="chevron-left" class="w-4 h-4 mr-1 transition-transform group-hover:-translate-x-1"></i>
    <span>{{ $label }}</span>
</x-enterprise.button>
