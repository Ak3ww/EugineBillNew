<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label' => null,
    'icon' => null,
    'error' => null,
    'type' => 'text',
    'placeholder' => null,
    'value' => null,
    'help' => null,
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
    'type' => 'text',
    'placeholder' => null,
    'value' => null,
    'help' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="space-y-1.5 w-full">
    <?php if($label): ?>
        <label class="block text-[11px] font-outfit font-semibold text-saas-text-muted uppercase tracking-wider px-0.5">
            <?php echo e($label); ?>

        </label>
    <?php endif; ?>

    <div class="relative group">
        <?php if($icon): ?>
            <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-brand-indigo transition-colors duration-200">
                <i data-lucide="<?php echo e($icon); ?>" class="w-4 h-4"></i>
            </div>
        <?php endif; ?>

        <input 
            type="<?php echo e($type); ?>" 
            placeholder="<?php echo e($placeholder); ?>"
            value="<?php echo e($value); ?>"
            <?php echo e($attributes->merge([
                'class' => "w-full bg-white border border-slate-200 text-saas-text-heading rounded-xl py-2.5 transition-all duration-200 focus:border-brand-indigo/50 focus:ring-4 focus:ring-brand-indigo/5 outline-none placeholder:text-slate-400 font-geist text-sm " . ($icon ? 'pl-10 pr-4' : 'px-4') . ($error ? ' border-danger-rose/50 bg-rose-50/30' : ' hover:border-slate-300')
            ])); ?>

        >
    </div>

    <?php if($error): ?>
        <p class="text-[10px] text-danger-rose font-medium px-0.5 flex items-center gap-1.5 animate-in fade-in slide-in-from-top-1">
            <i data-lucide="alert-circle" class="w-3 h-3"></i>
            <?php echo e($error); ?>

        </p>
    <?php elseif($help): ?>
        <p class="text-[10px] text-slate-400 font-medium px-0.5">
            <?php echo e($help); ?>

        </p>
    <?php endif; ?>
</div>
<?php /**PATH /var/www/resources/views/components/enterprise/input.blade.php ENDPATH**/ ?>