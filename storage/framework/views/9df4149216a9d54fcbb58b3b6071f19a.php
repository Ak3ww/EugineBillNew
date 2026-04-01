<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name',
    'id' => null,
    'value' => '1',
    'checked' => false,
    'label' => null,
    'description' => null,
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
    'name',
    'id' => null,
    'value' => '1',
    'checked' => false,
    'label' => null,
    'description' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<label <?php echo e($attributes->merge(['class' => "flex items-center gap-4 p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:bg-white hover:border-brand-indigo/30 transition-all group shadow-sm"])); ?>>
    <div class="relative">
        <input type="checkbox" name="<?php echo e($name); ?>" id="<?php echo e($id ?? $name); ?>" value="<?php echo e($value); ?>" <?php echo e($checked ? 'checked' : ''); ?> class="peer sr-only">
        <div class="w-12 h-7 bg-slate-200 border border-slate-300 rounded-full peer-checked:bg-success-emerald transition-all duration-300"></div>
        <div class="absolute top-1 left-1 w-5 h-5 bg-white rounded-full peer-checked:translate-x-5 transition-all duration-300 shadow-sm"></div>
    </div>
    <?php if($label || $description): ?>
    <div>
        <?php if($label): ?>
            <span class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-tight block group-hover:text-brand-indigo transition-colors"><?php echo e($label); ?></span>
        <?php endif; ?>
        <?php if($description): ?>
            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block mt-0.5"><?php echo e($description); ?></span>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</label>
<?php /**PATH /var/www/resources/views/components/enterprise/toggle.blade.php ENDPATH**/ ?>