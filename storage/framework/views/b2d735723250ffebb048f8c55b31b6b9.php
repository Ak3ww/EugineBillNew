<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => null,
    'subtitle' => null,
    'footer' => null,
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
    'title' => null,
    'subtitle' => null,
    'footer' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div <?php echo e($attributes->merge(['class' => 'w-full max-w-md mx-auto animate-in fade-in slide-in-from-bottom-6 duration-700'])); ?>>
    <!-- Brand Logo Area -->
    <div class="mb-8 text-center flex flex-col items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-brand-indigo flex items-center justify-center shadow-glow-indigo">
            <i data-lucide="shield-check" class="w-7 h-7 text-white"></i>
        </div>
        <div class="space-y-1">
            <h1 class="text-xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic">
                Eugine<span class="text-brand-indigo">Bill</span>
            </h1>
            <p class="text-[10px] font-bold text-saas-text-muted uppercase tracking-[0.2em]">SaaS Infrastructure</p>
        </div>
    </div>

    <!-- Main Card container -->
    <div class="bg-white border border-slate-200 shadow-layered rounded-2xl overflow-hidden">
        <!-- Card Header -->
        <div class="px-8 pt-8 pb-4 text-center space-y-1.5">
            <?php if($title): ?>
                <h2 class="text-2xl font-outfit font-bold text-saas-text-heading tracking-tight"><?php echo e($title); ?></h2>
            <?php endif; ?>
            <?php if($subtitle): ?>
                <p class="text-slate-500 text-[13px] font-medium leading-relaxed"><?php echo e($subtitle); ?></p>
            <?php endif; ?>
        </div>

        <!-- Card Body -->
        <div class="p-8 pt-4 space-y-5">
            <?php echo e($slot); ?>

        </div>

        <!-- Card Footer -->
        <?php if($footer): ?>
            <div class="px-8 py-5 bg-slate-50/50 border-t border-slate-100 text-center">
                <?php echo e($footer); ?>

            </div>
        <?php endif; ?>
    </div>

    <!-- PWA Bottom Hint (Optional but premium) -->
    <div class="mt-8 text-center">
        <p class="text-[10px] font-medium text-slate-400 uppercase tracking-widest">
            &copy; <?php echo e(date('Y')); ?> EugineBill &bull; Versi 2.4.0
        </p>
    </div>
</div>
<?php /**PATH /var/www/resources/views/components/enterprise/auth-card.blade.php ENDPATH**/ ?>