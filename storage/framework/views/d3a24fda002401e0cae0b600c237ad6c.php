<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id' => 'slide-over',
    'title' => 'Details',
    'subtitle' => null,
    'width' => 'max-w-md',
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
    'id' => 'slide-over',
    'title' => 'Details',
    'subtitle' => null,
    'width' => 'max-w-md',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div x-data="{ 
        show: false,
        open() { this.show = true; },
        close() { this.show = false; }
    }"
    x-on:open-slide-over-<?php echo e($id); ?>.window="open()"
    x-on:close-slide-over-<?php echo e($id); ?>.window="close()"
    x-show="show"
    class="fixed inset-0 z-[10000] overflow-hidden"
    style="display: none;"
>
    <!-- Backdrop -->
    <div x-show="show" 
         x-transition:enter="ease-in-out duration-500"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in-out duration-500"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity"
         @click="close()"
    ></div>

    <div class="fixed inset-y-0 right-0 flex pl-10">
        <!-- Panel -->
        <div x-show="show" 
             x-transition:enter="transform transition ease-in-out duration-500 sm:duration-700"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transform transition ease-in-out duration-500 sm:duration-700"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full"
             class="relative w-screen <?php echo e($width); ?>"
        >
            <div class="flex h-full flex-col bg-white shadow-layered rounded-l-3xl overflow-hidden">
                <!-- Header -->
                <div class="px-6 py-8 border-b border-slate-100 bg-slate-50/50">
                    <div class="flex items-start justify-between">
                        <div class="space-y-1">
                            <h2 class="text-xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic">
                                <?php echo e($title); ?>

                            </h2>
                            <?php if($subtitle): ?>
                                <p class="text-[11px] font-bold text-saas-text-muted uppercase tracking-[0.2em]">
                                    <?php echo e($subtitle); ?>

                                </p>
                            <?php endif; ?>
                        </div>
                        <div class="ml-3 flex h-7 items-center">
                            <button @click="close()" class="rounded-lg bg-white p-2 text-slate-400 hover:text-saas-text-heading ring-1 ring-slate-200 shadow-sm transition-all hover:scale-110 active:scale-95">
                                <i data-lucide="x" class="w-5 h-5"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Body -->
                <div class="relative flex-1 p-6 overflow-y-auto custom-scrollbar">
                    <?php echo e($slot); ?>

                </div>

                <!-- Footer (Optional) -->
                <?php if(isset($footer)): ?>
                    <div class="px-6 py-6 border-t border-slate-100 bg-slate-50/30">
                        <?php echo e($footer); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
</style>
<?php /**PATH /var/www/resources/views/components/enterprise/slide-over.blade.php ENDPATH**/ ?>