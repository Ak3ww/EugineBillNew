<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id', 
    'title' => 'Modal Title', 
    'subtitle' => null, 
    'icon' => 'shield', 
    'maxWidth' => 'sm',
    'onClose' => null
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
    'id', 
    'title' => 'Modal Title', 
    'subtitle' => null, 
    'icon' => 'shield', 
    'maxWidth' => 'sm',
    'onClose' => null
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div id="<?php echo e($id); ?>" 
     x-data="{ show: false }" 
     x-show="show"
     x-on:open-modal-<?php echo e(str_replace('_', '-', $id)); ?>.window="show = true"
     x-on:close-modal-<?php echo e(str_replace('_', '-', $id)); ?>.window="show = false; <?php echo e($onClose); ?>"
     class="fixed inset-0 z-[9999] flex items-center justify-center p-6"
     x-cloak>
    
    <!-- Backdrop (Premium Glass) -->
    <div x-show="show" 
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="show = false; <?php echo e($onClose); ?>"
         class="absolute inset-0 bg-slate-900/80 backdrop-blur-xl"></div>

    <!-- Modal Container -->
    <div x-show="show"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         class="relative w-full <?php echo e($maxWidth === 'lg' ? 'max-w-lg' : ($maxWidth === 'md' ? 'max-w-md' : 'max-w-sm')); ?> bg-white rounded-3xl shadow-layered border border-slate-200 overflow-y-auto max-h-[95vh] custom-scrollbar mb-4">
        
        <div class="p-5 space-y-4">
            <!-- Header Section -->
            <div class="text-center space-y-1">
                <div class="w-12 h-12 bg-brand-indigo/5 text-brand-indigo rounded-2xl flex items-center justify-center mx-auto mb-2 border border-brand-indigo/10 shadow-sm">
                    <i data-lucide="<?php echo e($icon); ?>" class="w-6 h-6"></i>
                </div>
                <h3 class="text-base font-headings font-black text-saas-text-heading uppercase tracking-tighter italic leading-none"><?php echo e($title); ?></h3>
                <?php if($subtitle): ?>
                    <p class="text-[9px] font-headings font-bold text-slate-400 uppercase tracking-widest truncate px-4 mt-1"><?php echo e($subtitle); ?></p>
                <?php endif; ?>
                <?php echo e($header ?? ''); ?>

            </div>

            <!-- Body Content -->
            <div class="space-y-3">
                <?php echo e($slot); ?>

            </div>

            <!-- Footer Actions -->
            <div class="space-y-2 pt-2 border-t border-slate-100/60">
                <?php echo e($footer ?? ''); ?>

                <button @click="show = false; <?php echo e($onClose); ?>" class="w-full py-3 text-slate-400 hover:text-saas-text-heading text-[10px] font-headings font-black uppercase tracking-widest transition-all">
                    <?php echo e(__('messages.close')); ?>

                </button>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /var/www/resources/views/components/enterprise/tactical-modal.blade.php ENDPATH**/ ?>