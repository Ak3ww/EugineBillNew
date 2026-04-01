<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'icon' => 'search-x',
    'title' => __('messages.no_data'),
    'subtitle' => null,
    'action' => null, // ['label' => 'Add New', 'route' => '...', 'icon' => 'plus']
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
    'icon' => 'search-x',
    'title' => __('messages.no_data'),
    'subtitle' => null,
    'action' => null, // ['label' => 'Add New', 'route' => '...', 'icon' => 'plus']
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div <?php echo e($attributes->merge(['class' => "flex flex-col items-center justify-center p-12 text-center bg-white border-2 border-dashed border-slate-200 rounded-[3rem]"])); ?>>
    <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-300 mb-6 shadow-sm border border-slate-100">
        <i data-lucide="<?php echo e($icon); ?>" class="w-8 h-8"></i>
    </div>
    <h3 class="text-lg font-headings font-black text-saas-text-heading tracking-tight uppercase"><?php echo e($title); ?></h3>
    <?php if($subtitle): ?>
        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mt-2 max-w-xs leading-relaxed"><?php echo e($subtitle); ?></p>
    <?php endif; ?>

    <?php if($action): ?>
        <div class="mt-8">
            <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => $action['route'] ?? null,'href' => $action['href'] ?? null,'variant' => 'primary','size' => 'sm','class' => 'shadow-glow-indigo px-6','onclick' => ''.e($action['onclick'] ?? '').'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($action['route'] ?? null),'href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($action['href'] ?? null),'variant' => 'primary','size' => 'sm','class' => 'shadow-glow-indigo px-6','onclick' => ''.e($action['onclick'] ?? '').'']); ?>
                <?php if($action['icon'] ?? null): ?>
                    <i data-lucide="<?php echo e($action['icon']); ?>" class="w-4 h-4 mr-2"></i>
                <?php endif; ?>
                <?php echo e($action['label']); ?>

             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f)): ?>
<?php $attributes = $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f; ?>
<?php unset($__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f)): ?>
<?php $component = $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f; ?>
<?php unset($__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f); ?>
<?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH /var/www/resources/views/components/enterprise/empty-state.blade.php ENDPATH**/ ?>