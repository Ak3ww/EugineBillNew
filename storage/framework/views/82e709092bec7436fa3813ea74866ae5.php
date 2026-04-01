<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['icon', 'label', 'route', 'active' => false, 'collapsed' => 'sidebarCollapsed']));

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

foreach (array_filter((['icon', 'label', 'route', 'active' => false, 'collapsed' => 'sidebarCollapsed']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<a href="<?php echo e(Route::has($route) ? route($route) : '#'); ?>" 
   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-300 group relative <?php echo e($active ? 'bg-brand-indigo/5 text-brand-indigo shadow-sm ring-1 ring-brand-indigo/10' : 'text-saas-text-muted hover:bg-slate-50 hover:text-saas-text-heading'); ?>">
    
    <!-- Active Indicator Dot (Left) -->
    <?php if($active): ?>
        <div class="absolute left-0 w-1 h-5 bg-brand-indigo rounded-r-full shadow-glow-indigo"></div>
    <?php endif; ?>

    <div class="shrink-0 transition-transform duration-300 <?php echo e($active ? 'scale-110' : 'group-hover:scale-110'); ?>">
        <i data-lucide="<?php echo e($icon); ?>" class="w-4.5 h-4.5 <?php echo e($active ? 'stroke-[2px]' : 'stroke-[1.5px]'); ?>"></i>
    </div>

    <!-- Label with Alpine Sidebar Support -->
    <span x-cloak
          x-show="!<?php echo e($collapsed); ?>"
          x-transition:enter="transition ease-out duration-200"
          x-transition:enter-start="opacity-0 -translate-x-2"
          x-transition:enter-end="opacity-100 translate-x-0"
          class="text-[13px] font-outfit font-semibold whitespace-nowrap">
        <?php echo e($label); ?>

    </span>

    <!-- Tooltip (Optional, for collapsed state) -->
    <div x-show="<?php echo e($collapsed); ?>" class="absolute left-full ml-4 px-2 py-1 bg-saas-text-heading text-white text-[10px] rounded font-outfit opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 whitespace-nowrap">
        <?php echo e($label); ?>

    </div>
</a>
<?php /**PATH /var/www/resources/views/components/enterprise/nav-item.blade.php ENDPATH**/ ?>