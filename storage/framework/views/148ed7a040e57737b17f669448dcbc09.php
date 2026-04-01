<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'prefix' => null, // Icon name or text
    'suffix' => null, // Icon name or text
    'prefixIcon' => true,
    'suffixIcon' => true,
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
    'prefix' => null, // Icon name or text
    'suffix' => null, // Icon name or text
    'prefixIcon' => true,
    'suffixIcon' => true,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div <?php echo e($attributes->merge(['class' => "relative group flex items-center"])); ?>>
    <?php if($prefix): ?>
    <div class="absolute left-4 z-10 text-slate-400 group-focus-within:text-brand-indigo transition-colors flex items-center justify-center">
        <?php if($prefixIcon): ?>
            <i data-lucide="<?php echo e($prefix); ?>" class="w-4 h-4"></i>
        <?php else: ?>
            <span class="text-[10px] font-headings font-black uppercase tracking-widest"><?php echo e($prefix); ?></span>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <div class="flex-1">
        <?php echo e($slot); ?>

    </div>

    <?php if($suffix): ?>
    <div class="absolute right-4 z-10 text-slate-400 group-focus-within:text-brand-indigo transition-colors flex items-center justify-center">
        <?php if($suffixIcon): ?>
            <i data-lucide="<?php echo e($suffix); ?>" class="w-4 h-4"></i>
        <?php else: ?>
            <span class="text-[10px] font-headings font-black uppercase tracking-widest"><?php echo e($suffix); ?></span>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<?php /**PATH /var/www/resources/views/components/enterprise/input-group.blade.php ENDPATH**/ ?>