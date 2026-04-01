<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id', 
    'title' => 'Modal Title', 
    'maxWidth' => 'md', 
    'icon' => null, // e.g. 'fas fa-info-circle text-blue-500'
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
    'maxWidth' => 'md', 
    'icon' => null, // e.g. 'fas fa-info-circle text-blue-500'
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $maxWidthClass = [
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
    ][$maxWidth] ?? 'sm:max-w-md';
?>

<div x-data="{ open: false }"
     x-on:open-modal.window="if ($event.detail === '<?php echo e($id); ?>') { open = true; document.body.classList.add('overflow-hidden'); }"
     x-on:close-modal.window="if ($event.detail === '<?php echo e($id); ?>') { open = false; document.body.classList.remove('overflow-hidden'); }"
     x-on:keydown.escape.window="open = false; document.body.classList.remove('overflow-hidden');"
     class="fixed inset-0 z-50 overflow-y-auto"
     aria-labelledby="modal-title" role="dialog" aria-modal="true"
     x-show="open" style="display: none;">

    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm"
             aria-hidden="true" x-show="open"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <!-- Modal panel -->
        <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle <?php echo e($maxWidthClass); ?> w-full"
             x-show="open"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             @click.away="open = false; document.body.classList.remove('overflow-hidden');">
            
            <!-- Modal Header -->
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <?php if($icon): ?>
                        <i class="<?php echo e($icon); ?> text-xl"></i>
                    <?php endif; ?>
                    <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title">
                        <?php echo e($title); ?>

                    </h3>
                </div>
                <button type="button" class="text-gray-400 hover:text-gray-600 transition" @click="open = false; document.body.classList.remove('overflow-hidden');">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="px-6 py-5">
                <?php echo e($slot); ?>

            </div>
            
            <!-- Modal Footer (Optional) -->
            <?php if(isset($footer)): ?>
                <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3 rounded-b-xl border-t border-gray-100">
                    <?php echo e($footer); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH /var/www/resources/views/components/modal.blade.php ENDPATH**/ ?>