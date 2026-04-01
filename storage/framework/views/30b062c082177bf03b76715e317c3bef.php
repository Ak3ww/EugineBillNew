<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['type' => 'button', 'variant' => 'primary']));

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

foreach (array_filter((['type' => 'button', 'variant' => 'primary']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $baseClasses = "w-full py-4 rounded-2xl font-black uppercase tracking-widest text-[11px] transition-all duration-300 active:scale-95 flex items-center justify-center gap-3 disabled:opacity-50 disabled:cursor-not-allowed";
    $variants = [
        'primary' => "bg-eugine-signal text-eugine-obsidian hover:bg-white hover:shadow-[0_0_30px_rgba(56,189,248,0.3)] shadow-xl shadow-eugine-signal/10",
        'secondary' => "bg-white/5 border border-white/10 text-white hover:bg-white/10",
        'outline' => "bg-transparent border-2 border-white/10 text-white hover:border-eugine-signal hover:text-eugine-signal"
    ];
?>

<button type="<?php echo e($type); ?>" <?php echo e($attributes->merge(['class' => "{$baseClasses} {$variants[$variant]}"])); ?>>
    <?php echo e($slot); ?>

</button>
<?php /**PATH /var/www/resources/views/components/atoms/button.blade.php ENDPATH**/ ?>