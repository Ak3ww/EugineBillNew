<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'type' => 'button',
    'color' => 'blue', // default color
    'icon' => null, // e.g. 'fas fa-plus'
    'href' => null, // If passed, renders an anchor tag
    'size' => 'md', // sm, md, lg
    'outlined' => false,
]));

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

foreach (array_filter(([
    'type' => 'button',
    'color' => 'blue', // default color
    'icon' => null, // e.g. 'fas fa-plus'
    'href' => null, // If passed, renders an anchor tag
    'size' => 'md', // sm, md, lg
    'outlined' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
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
?>

<?php if($href): ?>
    <a href="<?php echo e($href); ?>" <?php echo e($attributes->merge(['class' => $classes])); ?>>
        <?php if($icon): ?> <i class="<?php echo e($icon); ?> <?php echo e($slot->isEmpty() ? '' : 'mr-2'); ?>"></i> <?php endif; ?>
        <?php echo e($slot); ?>

    </a>
<?php else: ?>
    <button type="<?php echo e($type); ?>" <?php echo e($attributes->merge(['class' => $classes])); ?>>
        <?php if($icon): ?> <i class="<?php echo e($icon); ?> <?php echo e($slot->isEmpty() ? '' : 'mr-2'); ?>"></i> <?php endif; ?>
        <?php echo e($slot); ?>

    </button>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/components/button.blade.php ENDPATH**/ ?>