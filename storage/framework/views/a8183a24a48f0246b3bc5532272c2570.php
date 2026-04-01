<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name',
    'id' => null,
    'value' => null,
    'options' => [], // ['value' => 'label']
    'placeholder' => null,
    'required' => false,
    'class' => '',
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
    'value' => null,
    'options' => [], // ['value' => 'label']
    'placeholder' => null,
    'required' => false,
    'class' => '',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="relative group">
    <select 
        name="<?php echo e($name); ?>" 
        id="<?php echo e($id ?? $name); ?>" 
        <?php echo e($required ? 'required' : ''); ?>

        <?php echo e($attributes->merge(['class' => "w-full bg-slate-100/60 border border-slate-200/80 rounded-xl px-4 py-2.5 text-[11px] font-headings font-black text-saas-text-heading focus:bg-white focus:border-brand-indigo transition-all outline-none appearance-none cursor-pointer uppercase tracking-tighter " . $class])); ?>

    >
        <?php if($placeholder): ?>
            <option value="" disabled <?php echo e($value === null ? 'selected' : ''); ?>><?php echo e($placeholder); ?></option>
        <?php endif; ?>
        
        <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($val); ?>" <?php echo e((string)$value === (string)$val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        
        <?php echo e($slot); ?>

    </select>
    <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400 group-hover:text-brand-indigo transition-colors mt-0.5">
        <i data-lucide="chevron-down" class="w-4 h-4"></i>
    </div>
</div>
<?php /**PATH /var/www/resources/views/components/enterprise/select.blade.php ENDPATH**/ ?>