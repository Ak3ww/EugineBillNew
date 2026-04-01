<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'icon',
    'label',
    'active' => false,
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
    'icon',
    'label',
    'active' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<a <?php echo e($attributes->merge(['class' => 'flex flex-col items-center gap-1 flex-1 ' . ($active ? 'text-signal-blue' : 'text-slate-500')])); ?>>
    <i data-lucide="<?php echo e($icon); ?>" class="w-5 h-5"></i>
    <span class="text-[10px] font-bold uppercase tracking-widest"><?php echo e($label); ?></span>
</a>
<?php /**PATH /var/www/resources/views/components/mobile-nav-item.blade.php ENDPATH**/ ?>