<?php $__env->startSection('title', 'Admin Otorisasi — EugineBill Enterprise'); ?>

<?php $__env->startSection('auth-content'); ?>
<div x-data="{ loading: false }">
    <?php if (isset($component)) { $__componentOriginald3f7db882a8582239da99093f56c3f05 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald3f7db882a8582239da99093f56c3f05 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.auth-card','data' => ['title' => 'Command Center','subtitle' => 'Otorisasi identitas untuk akses infrastruktur ISP.','class' => '!max-w-none !mx-0 !space-y-6 !animate-none']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.auth-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Command Center','subtitle' => 'Otorisasi identitas untuk akses infrastruktur ISP.','class' => '!max-w-none !mx-0 !space-y-6 !animate-none']); ?>
        <form action="<?php echo e(route('admin.login.post')); ?>" method="POST" class="space-y-6" @submit="loading = true">
            <?php echo csrf_field(); ?>

            <?php if($errors->any()): ?>
                <div class="bg-danger-rose/10 border border-danger-rose/20 rounded-2xl p-4 animate-in">
                    <div class="flex gap-4 items-center">
                        <div class="w-8 h-8 rounded-full bg-danger-rose/20 flex items-center justify-center shrink-0">
                            <i data-lucide="shield-alert" class="text-danger-rose w-4 h-4"></i>
                        </div>
                        <p class="text-[10px] font-black text-danger-rose uppercase tracking-widest leading-tight">
                            <?php echo e($errors->first()); ?>

                        </p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['label' => 'Identity Email','icon' => 'mail','type' => 'email','name' => 'email','id' => 'email','placeholder' => 'admin@euginebill.com','value' => ''.e(old('email', 'admin@euginebill.com')).'','required' => true,'autofocus' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Identity Email','icon' => 'mail','type' => 'email','name' => 'email','id' => 'email','placeholder' => 'admin@euginebill.com','value' => ''.e(old('email', 'admin@euginebill.com')).'','required' => true,'autofocus' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal945b594ada8772decca2dba05a7d1c4c)): ?>
<?php $attributes = $__attributesOriginal945b594ada8772decca2dba05a7d1c4c; ?>
<?php unset($__attributesOriginal945b594ada8772decca2dba05a7d1c4c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal945b594ada8772decca2dba05a7d1c4c)): ?>
<?php $component = $__componentOriginal945b594ada8772decca2dba05a7d1c4c; ?>
<?php unset($__componentOriginal945b594ada8772decca2dba05a7d1c4c); ?>
<?php endif; ?>

            <div class="space-y-2">
                <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['label' => 'Access Key','icon' => 'lock','type' => 'password','name' => 'password','id' => 'password','placeholder' => '••••••••','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Access Key','icon' => 'lock','type' => 'password','name' => 'password','id' => 'password','placeholder' => '••••••••','required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal945b594ada8772decca2dba05a7d1c4c)): ?>
<?php $attributes = $__attributesOriginal945b594ada8772decca2dba05a7d1c4c; ?>
<?php unset($__attributesOriginal945b594ada8772decca2dba05a7d1c4c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal945b594ada8772decca2dba05a7d1c4c)): ?>
<?php $component = $__componentOriginal945b594ada8772decca2dba05a7d1c4c; ?>
<?php unset($__componentOriginal945b594ada8772decca2dba05a7d1c4c); ?>
<?php endif; ?>
                <div class="flex justify-end pt-1">
                    <a href="#" class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-600 hover:text-signal-blue transition-all">Recovery Password</a>
                </div>
            </div>

            <div class="flex items-center gap-4 group cursor-pointer w-fit p-1 select-none">
                <div class="relative w-6 h-6 shrink-0">
                    <input type="checkbox" name="remember" id="remember" class="peer appearance-none w-full h-full border-2 border-white/5 bg-white/5 rounded-xl checked:bg-signal-blue checked:border-signal-blue transition-all cursor-pointer">
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-obsidian"></i>
                    </div>
                </div>
                <label for="remember" class="text-[10px] font-black uppercase tracking-widest text-slate-500 group-hover:text-slate-300 transition-colors cursor-pointer">Trusted Device</label>
            </div>

            <div class="pt-2">
                <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['type' => 'submit','class' => 'w-full','icon' => 'shield-check','size' => 'lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','class' => 'w-full','icon' => 'shield-check','size' => 'lg']); ?>
                    MEMULAI SESI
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
        </form>

         <?php $__env->slot('footer', null, []); ?> 
            <div class="flex flex-col items-center gap-4">
                <div class="flex items-center gap-2 text-[9px] font-black text-slate-600 uppercase tracking-widest">
                    <span class="w-2 h-2 rounded-full bg-success-emerald animate-pulse"></span>
                    Security Protocol v4.0 Active
                </div>
            </div>
         <?php $__env->endSlot(); ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald3f7db882a8582239da99093f56c3f05)): ?>
<?php $attributes = $__attributesOriginald3f7db882a8582239da99093f56c3f05; ?>
<?php unset($__attributesOriginald3f7db882a8582239da99093f56c3f05); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald3f7db882a8582239da99093f56c3f05)): ?>
<?php $component = $__componentOriginald3f7db882a8582239da99093f56c3f05; ?>
<?php unset($__componentOriginald3f7db882a8582239da99093f56c3f05); ?>
<?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/login.blade.php ENDPATH**/ ?>