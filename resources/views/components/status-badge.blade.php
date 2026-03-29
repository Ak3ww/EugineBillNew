@props(['status', 'color' => null, 'label' => null])

@php
    $resolvedStatus = strtolower($status ?? 'unknown');
    
    // Map default standard colors if not explicitly provided
    $classMapping = [
        'active' => 'green',
        'inactive' => 'gray',
        'suspended' => 'red',
        'paid' => 'green',
        'unpaid' => 'yellow',
        'pending' => 'yellow',
        'confirmed' => 'blue',
        'scheduled' => 'cyan',
        'installing' => 'cyan',
        'completed' => 'green',
        'cancelled' => 'red',
        'up' => 'green',
        'down' => 'red',
    ];

    $colorName = $color ?? ($classMapping[$resolvedStatus] ?? 'gray');
    
    $statusClass = "bg-{$colorName}-100 text-{$colorName}-800 border-{$colorName}-200";
    
    // Pulse animation logic
    $isPulsing = in_array($resolvedStatus, ['active', 'up', 'installing']);
    $dotClass = "bg-{$colorName}-500" . ($isPulsing ? ' animate-pulse' : '');
@endphp

<span {{ $attributes->merge(['class' => "px-2.5 py-1 inline-flex items-center text-[10px] uppercase leading-4 font-bold rounded-md border $statusClass"]) }}>
    <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $dotClass }}"></span>
    {{ $label ?? strtoupper($resolvedStatus) }}
</span>
