<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['uid']));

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

foreach (array_filter((['uid']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div <?php echo e($attributes->merge(['class' => 'inline-flex items-center space-x-1.5 px-2.5 py-1 bg-eugine-navy/5 border border-eugine-navy/10 rounded-lg text-xs font-semibold text-eugine-navy tracking-wide shadow-sm'])); ?>>
    <i class="fas fa-fingerprint opacity-70"></i>
    <span><?php echo e($uid ?? 'UID-000000'); ?></span>
</div>
<?php /**PATH /var/www/resources/views/components/uid-badge.blade.php ENDPATH**/ ?>