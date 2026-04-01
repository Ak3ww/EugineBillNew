<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['label' => null, 'icon' => null, 'error' => null]));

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

foreach (array_filter((['label' => null, 'icon' => null, 'error' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="space-y-2 w-full">
    <?php if($label): ?>
        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-eugine-silver ml-1">
            <?php echo e($label); ?>

        </label>
    <?php endif; ?>
    
    <div class="relative group">
        <?php if($icon): ?>
            <div class="absolute left-5 top-1/2 -translate-y-1/2 text-eugine-silver group-focus-within:text-eugine-signal transition-colors">
                <i data-lucide="<?php echo e($icon); ?>" class="w-4 h-4"></i>
            </div>
        <?php endif; ?>
        
        <input 
            <?php echo e($attributes->merge(['class' => 'w-full bg-eugine-obsidian/50 border border-white/10 ' . ($icon ? 'pl-14' : 'px-6') . ' py-4 rounded-2xl text-white font-medium placeholder:text-eugine-silver/30 focus:border-eugine-signal focus:ring-4 focus:ring-eugine-signal/5 transition-all outline-none'])); ?>

        >
    </div>

    <?php if($error): ?>
        <p class="text-[10px] font-bold text-rose-500 ml-1 mt-1 uppercase tracking-wider"><?php echo e($error); ?></p>
    <?php endif; ?>
</div>
<?php /**PATH /var/www/resources/views/components/atoms/input.blade.php ENDPATH**/ ?>