<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex items-center justify-center p-8 bg-slate-50 font-plus-jakarta">
    <div class="w-full max-w-md space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700">
        <!-- Auth Card Container -->
        <div class="w-full">
            <?php echo $__env->yieldContent('auth-content'); ?>
        </div>

        <!-- System Footer -->
        <div class="text-center space-y-4">
            <p class="text-[10px] text-slate-400 font-montserrat font-black uppercase tracking-widest leading-none">
                &copy; <?php echo e(date('Y')); ?> Eugine Media Group. Premium Service Infrastructure.
            </p>
            <div class="flex items-center justify-center gap-4 opacity-30">
                <div class="h-px w-8 bg-slate-300"></div>
                <i data-lucide="shield-check" class="w-4 h-4 text-slate-400"></i>
                <div class="h-px w-8 bg-slate-300"></div>
            </div>
        </div>
    </div>
</div>

<?php if (isset($component)) { $__componentOriginald93cb11a72c045cdaddc9e448b1c9b44 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald93cb11a72c045cdaddc9e448b1c9b44 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.toast','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.toast'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald93cb11a72c045cdaddc9e448b1c9b44)): ?>
<?php $attributes = $__attributesOriginald93cb11a72c045cdaddc9e448b1c9b44; ?>
<?php unset($__attributesOriginald93cb11a72c045cdaddc9e448b1c9b44); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald93cb11a72c045cdaddc9e448b1c9b44)): ?>
<?php $component = $__componentOriginald93cb11a72c045cdaddc9e448b1c9b44; ?>
<?php unset($__componentOriginald93cb11a72c045cdaddc9e448b1c9b44); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/layouts/enterprise/auth.blade.php ENDPATH**/ ?>