<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'info', // success, warning, danger, info, brand, secondary
    'dot' => true,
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
    'variant' => 'info', // success, warning, danger, info, brand, secondary
    'dot' => true,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $variants = [
        'brand' => "bg-brand-indigo/10 text-brand-indigo border-brand-indigo/10",
        'success' => "bg-success-emerald/10 text-success-emerald border-success-emerald/10",
        'warning' => "bg-warning-amber/10 text-warning-amber border-warning-amber/10",
        'danger' => "bg-danger-rose/10 text-danger-rose border-danger-rose/10",
        'info' => "bg-brand-blue/10 text-brand-blue border-brand-blue/10",
        'secondary' => "bg-slate-100 text-slate-600 border-slate-200",
    ];

    $dots = [
        'brand' => "bg-brand-indigo",
        'success' => "bg-success-emerald",
        'warning' => "bg-warning-amber",
        'danger' => "bg-danger-rose",
        'info' => "bg-brand-blue",
        'secondary' => "bg-slate-400",
    ];

    $class = "inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-outfit font-semibold border " . ($variants[$variant] ?? $variants['info']);
?>

<span <?php echo e($attributes->merge(['class' => $class])); ?>>
    <?php if($dot): ?>
        <span class="w-1 h-1 rounded-full <?php echo e($dots[$variant] ?? $dots['info']); ?>"></span>
    <?php endif; ?>
    <span class="leading-none"><?php echo e($slot); ?></span>
</span>
<?php /**PATH /var/www/resources/views/components/enterprise/badge.blade.php ENDPATH**/ ?>