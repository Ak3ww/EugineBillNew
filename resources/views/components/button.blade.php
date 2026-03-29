@props([
    'type' => 'button',
    'color' => 'blue', // default color
    'icon' => null, // e.g. 'fas fa-plus'
    'href' => null, // If passed, renders an anchor tag
    'size' => 'md', // sm, md, lg
    'outlined' => false,
])

@php
    $baseStyles = "inline-flex items-center justify-center font-semibold rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2";
    
    $sizeStyles = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-6 py-3 text-base',
    ][$size] ?? $sizeStyles['md'];

    if ($outlined) {
        $colorStyles = "border-2 border-{$color}-600 text-{$color}-600 hover:bg-{$color}-50 focus:ring-{$color}-500";
    } else {
        $colorStyles = "bg-{$color}-600 text-white hover:bg-{$color}-700 shadow-sm hover:shadow focus:ring-{$color}-500";
    }

    $classes = "$baseStyles $sizeStyles $colorStyles " . $attributes->get('class');
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon) <i class="{{ $icon }} {{ $slot->isEmpty() ? '' : 'mr-2' }}"></i> @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon) <i class="{{ $icon }} {{ $slot->isEmpty() ? '' : 'mr-2' }}"></i> @endif
        {{ $slot }}
    </button>
@endif
