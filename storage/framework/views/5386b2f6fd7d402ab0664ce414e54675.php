<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'size' => 'md', // sm, md, lg, xl
    'color' => 'brand-indigo',
    'class' => '',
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
    'size' => 'md', // sm, md, lg, xl
    'color' => 'brand-indigo',
    'class' => '',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $sizes = [
        'sm' => 'w-4 h-4 border-2',
        'md' => 'w-8 h-8 border-3',
        'lg' => 'w-12 h-12 border-[4px]',
        'xl' => 'w-16 h-16 border-[5px]',
    ];

    $colors = [
        'brand-indigo' => 'border-brand-indigo/20 border-t-brand-indigo',
        'white' => 'border-white/20 border-t-white',
        'slate' => 'border-slate-200 border-t-slate-500',
    ];

    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $colorClass = $colors[$color] ?? $colors['brand-indigo'];
?>

<div <?php echo e($attributes->merge(['class' => "flex items-center justify-center " . $class])); ?>>
    <div class="<?php echo e($sizeClass); ?> <?php echo e($colorClass); ?> rounded-full animate-spin"></div>
</div>
<?php /**PATH /var/www/resources/views/components/enterprise/loading-spinner.blade.php ENDPATH**/ ?>