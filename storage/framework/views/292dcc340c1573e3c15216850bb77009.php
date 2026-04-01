<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'status' => 'active', // active, inactive, pending, warning, danger
    'label' => null,
    'pulse' => false,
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
    'status' => 'active', // active, inactive, pending, warning, danger
    'label' => null,
    'pulse' => false,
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
        'active' => 'bg-success-emerald/10 text-success-emerald border-success-emerald/20',
        'success' => 'bg-success-emerald/10 text-success-emerald border-success-emerald/20',
        'inactive' => 'bg-slate-100 text-slate-400 border-slate-200',
        'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
        'warning' => 'bg-amber-50 text-amber-600 border-amber-100',
        'danger' => 'bg-danger-rose/10 text-danger-rose border-danger-rose/20',
    ];

    $dotColors = [
        'active' => 'bg-success-emerald',
        'success' => 'bg-success-emerald',
        'inactive' => 'bg-slate-400',
        'pending' => 'bg-amber-500',
        'warning' => 'bg-amber-500',
        'danger' => 'bg-danger-rose',
    ];

    $variantClass = $variants[$status] ?? $variants['inactive'];
    $dotColor = $dotColors[$status] ?? $dotColors['inactive'];
?>

<span <?php echo e($attributes->merge(['class' => "px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest border flex items-center gap-1.5 leading-none " . $variantClass])); ?>>
    <span class="w-1.5 h-1.5 rounded-full <?php echo e($dotColor); ?> <?php echo e($pulse ? 'animate-pulse' : ''); ?>"></span>
    <?php echo e($label ?? strtoupper($status)); ?>

</span>
<?php /**PATH /var/www/resources/views/components/enterprise/status-pill.blade.php ENDPATH**/ ?>