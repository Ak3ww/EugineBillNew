<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name', 'label' => null, 'value' => '', 'rows' => 3, 'placeholder' => '']));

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

foreach (array_filter((['name', 'label' => null, 'value' => '', 'rows' => 3, 'placeholder' => '']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="space-y-2">
    <?php if($label): ?>
        <label for="<?php echo e($name); ?>" class="text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic flex items-center gap-2">
            <?php echo e($label); ?>

        </label>
    <?php endif; ?>
    
    <div class="relative group">
        <textarea 
            id="<?php echo e($name); ?>" 
            name="<?php echo e($name); ?>" 
            rows="<?php echo e($rows); ?>"
            placeholder="<?php echo e($placeholder); ?>"
            <?php echo e($attributes->merge(['class' => 'w-full bg-slate-50 border border-slate-200 rounded-[2rem] px-6 py-5 text-[13px] font-geist font-medium text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/5 focus:border-brand-indigo outline-none transition-all resize-none shadow-sm/soft'])); ?>

        ><?php echo e($value); ?></textarea>
        
        <div class="absolute right-6 bottom-6 opacity-0 group-focus-within:opacity-100 transition-opacity pointer-events-none">
            <i data-lucide="edit-3" class="w-3.5 h-3.5 text-brand-indigo/30"></i>
        </div>
    </div>

    <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="text-[10px] font-outfit font-bold text-danger-rose uppercase tracking-widest mt-1 italic animate-in fade-in slide-in-from-top-1">
            <?php echo e($message); ?>

        </p>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<?php /**PATH /var/www/resources/views/components/enterprise/textarea.blade.php ENDPATH**/ ?>