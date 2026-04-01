<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label' => null,
    'icon' => null,
    'error' => null,
    'helper' => null,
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
    'label' => null,
    'icon' => null,
    'error' => null,
    'helper' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="space-y-1.5">
    <?php if($label): ?>
    <div class="flex items-center gap-2 mb-1 px-1 text-[11px] font-outfit font-semibold text-saas-text-muted uppercase tracking-wider">
        <?php if($icon): ?>
            <i data-lucide="<?php echo e($icon); ?>" class="w-3.5 h-3.5"></i>
        <?php endif; ?>
        <?php echo e($label); ?>

    </div>
    <?php endif; ?>

    <div class="relative group">
        <?php echo e($slot); ?>

    </div>

    <?php if($error): ?>
    <p class="text-[10px] font-medium text-danger-rose mt-1.5 ml-1 flex items-center gap-1.5 animate-in fade-in slide-in-from-top-1">
        <i data-lucide="alert-circle" class="w-3 h-3"></i>
        <?php echo e($error); ?>

    </p>
    <?php endif; ?>

    <?php if($helper): ?>
    <p class="text-[10px] font-medium text-slate-400 mt-1 ml-1 leading-relaxed px-1">
        <?php echo e($helper); ?>

    </p>
    <?php endif; ?>
</div>
<?php /**PATH /var/www/resources/views/components/enterprise/form-group.blade.php ENDPATH**/ ?>