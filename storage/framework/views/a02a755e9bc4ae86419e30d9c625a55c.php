<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'default', // default, brand, outline, ghost
    'title' => null,
    'subtitle' => null,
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
    'variant' => 'default', // default, brand, outline, ghost
    'title' => null,
    'subtitle' => null,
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
        'default' => "bg-white border-slate-200 shadow-layered",
        'brand' => "bg-white border-brand-indigo/30 shadow-glow-indigo border-t-4 border-t-brand-indigo",
        'outline' => "bg-transparent border-slate-200 border-dashed",
        'ghost' => "bg-slate-50/50 border-transparent shadow-none",
    ];

    $classes = "relative rounded-2xl border transition-all duration-300 " . ($variants[$variant] ?? $variants['default']);
?>

<div <?php echo e($attributes->merge(['class' => $classes])); ?>>
    <?php if($title || $subtitle): ?>
        <div class="px-6 py-5 border-b border-slate-100/80 flex flex-col gap-0.5">
            <?php if($title): ?>
                <h3 class="text-sm font-outfit font-bold text-saas-text-heading"><?php echo e($title); ?></h3>
            <?php endif; ?>
            <?php if($subtitle): ?>
                <p class="text-[11px] font-medium text-saas-text-muted"><?php echo e($subtitle); ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="p-6">
        <?php echo e($slot); ?>

    </div>

    <!-- Sub-Border Accent for Brand variant -->
    <?php if($variant === 'brand'): ?>
        <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-brand-indigo to-brand-blue opacity-10"></div>
    <?php endif; ?>
</div>
<?php /**PATH /var/www/resources/views/components/enterprise/premium-card.blade.php ENDPATH**/ ?>