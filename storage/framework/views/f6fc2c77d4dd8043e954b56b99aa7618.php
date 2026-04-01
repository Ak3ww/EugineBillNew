<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'icon',
    'active' => false,
    'label' => null,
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
    'active' => false,
    'label' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<a <?php echo e($attributes->merge(['class' => 'w-12 h-12 rounded-xl flex items-center justify-center transition-all duration-300 ' . ($active ? 'bg-signal-blue text-obsidian shadow-lg shadow-signal-blue/20' : 'text-slate-500 hover:text-white hover:bg-white/5')])); ?>>
    <i data-lucide="<?php echo e($icon); ?>" class="w-5 h-5"></i>
    <?php if($label): ?>
        <span class="sr-only"><?php echo e($label); ?></span>
    <?php endif; ?>
</a>
<?php /**PATH /var/www/resources/views/components/nav-item.blade.php ENDPATH**/ ?>