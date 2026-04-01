<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id' => 'confirm-dialog',
    'title' => 'Konfirmasi Tindakan',
    'message' => 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
    'confirmText' => 'Ya, Lanjutkan',
    'cancelText' => 'Batalkan',
    'variant' => 'danger', // danger, info, success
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
    'id' => 'confirm-dialog',
    'title' => 'Konfirmasi Tindakan',
    'message' => 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
    'confirmText' => 'Ya, Lanjutkan',
    'cancelText' => 'Batalkan',
    'variant' => 'danger', // danger, info, success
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
        confirmCallback: null,
        title: '<?php echo e($title); ?>',
        message: '<?php echo e($message); ?>',
        variant: '<?php echo e($variant); ?>',
        confirmText: '<?php echo e($confirmText); ?>',
        
        open(options = {}) {
            this.title = options.title || '<?php echo e($title); ?>';
            this.message = options.message || '<?php echo e($message); ?>';
            this.variant = options.variant || '<?php echo e($variant); ?>';
            this.confirmText = options.confirmText || '<?php echo e($confirmText); ?>';
            this.confirmCallback = options.onConfirm;
            this.show = true;
        },
        close() { this.show = false; },
        confirm() {
            if (this.confirmCallback) this.confirmCallback();
            this.close();
        }
    }"
    x-on:open-confirm.window="open($event.detail)"
    x-show="show"
    class="fixed inset-0 z-[10000] overflow-y-auto"
    style="display: none;"
>
    <!-- Backdrop -->
    <div x-show="show" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity"
         @click="close()"
    ></div>

    <!-- Dialog Container -->
    <div class="flex min-h-screen items-center justify-center p-4 text-center">
        <div x-show="show" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
             class="relative w-full max-w-md transform overflow-hidden rounded-2xl bg-white p-8 text-left shadow-layered transition-all"
        >
            <!-- Close Button -->
            <button @click="close()" class="absolute top-4 right-4 text-slate-400 hover:text-saas-text-heading transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>

            <!-- Icon & Content -->
            <div class="flex flex-col items-center text-center gap-5">
                <div :class="{
                    'bg-danger-rose/10 text-danger-rose': variant === 'danger',
                    'bg-brand-indigo/10 text-brand-indigo': variant === 'info',
                    'bg-success-emerald/10 text-success-emerald': variant === 'success'
                }" class="w-14 h-14 rounded-2xl flex items-center justify-center">
                    <template x-if="variant === 'danger'"><i data-lucide="alert-triangle" class="w-7 h-7"></i></template>
                    <template x-if="variant === 'info'"><i data-lucide="info" class="w-7 h-7"></i></template>
                    <template x-if="variant === 'success'"><i data-lucide="check-circle-2" class="w-7 h-7"></i></template>
                </div>

                <div class="space-y-2">
                    <h3 x-text="title" class="text-lg font-outfit font-bold text-saas-text-heading"></h3>
                    <p x-text="message" class="text-sm font-medium text-saas-text-muted leading-relaxed"></p>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-3 w-full mt-2">
                    <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['variant' => 'secondary','class' => 'w-full sm:flex-1','@click' => 'close()']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'secondary','class' => 'w-full sm:flex-1','@click' => 'close()']); ?>
                        <?php echo e($cancelText); ?>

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
                    
                    <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['variant' => $variant,'class' => 'w-full sm:flex-1','@click' => 'confirm()']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($variant),'class' => 'w-full sm:flex-1','@click' => 'confirm()']); ?>
                        <span x-text="confirmText"></span>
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
            </div>
        </div>
    </div>
</div>
<?php /**PATH /var/www/resources/views/components/enterprise/confirm-dialog.blade.php ENDPATH**/ ?>