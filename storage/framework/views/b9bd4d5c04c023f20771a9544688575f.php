<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'icon',
    'label',
    'value',
    'subvalue' => null,
    'variant' => 'info', // success, info, warning, brand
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
    'value',
    'subvalue' => null,
    'variant' => 'info', // success, info, warning, brand
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $variants = [
        'success' => 'bg-success-emerald/5 text-success-emerald border-success-emerald/10',
        'info' => 'bg-brand-indigo/5 text-brand-indigo border-brand-indigo/10',
        'warning' => 'bg-warning-amber/5 text-warning-amber border-warning-amber/10',
        'brand' => 'bg-brand-indigo/5 text-brand-indigo border-brand-indigo/10',
    ];
?>

<div <?php echo e($attributes->merge(['class' => 'bg-white border border-slate-200/60 p-8 rounded-[2.5rem] space-y-6 hover:border-brand-indigo/30 transition-all duration-500 group shadow-sm/soft'])); ?>>
    <div class="w-14 h-14 rounded-2xl flex items-center justify-center transition-all duration-500 <?php echo e($variants[$variant] ?? $variants['info']); ?> group-hover:scale-110 border shadow-sm/soft">
        <i data-lucide="<?php echo e($icon); ?>" class="w-7 h-7" style="stroke-width: 2.22"></i>
    </div>
    <div class="space-y-2">
        <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none"><?php echo e($label); ?></p>
        <p class="text-2xl font-plus-jakarta font-black text-saas-text-heading tracking-tight leading-tight"><?php echo e($value); ?></p>
        <?php if($subvalue): ?>
            <p class="text-[10px] font-montserrat font-bold text-slate-400 leading-none opacity-80 mt-2"><?php echo e($subvalue); ?></p>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH /var/www/resources/views/components/stat-card.blade.php ENDPATH**/ ?>