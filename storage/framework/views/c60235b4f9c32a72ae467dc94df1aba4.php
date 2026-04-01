<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status', 'color' => null, 'label' => null]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['status', 'color' => null, 'label' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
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
?>

<span <?php echo e($attributes->merge(['class' => "px-2.5 py-1 inline-flex items-center text-[10px] uppercase leading-4 font-bold rounded-md border $statusClass"])); ?>>
    <span class="w-1.5 h-1.5 rounded-full mr-1.5 <?php echo e($dotClass); ?>"></span>
    <?php echo e($label ?? strtoupper($resolvedStatus)); ?>

</span>
<?php /**PATH /var/www/resources/views/components/status-badge.blade.php ENDPATH**/ ?>