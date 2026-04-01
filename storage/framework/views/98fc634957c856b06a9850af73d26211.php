<?php $__env->startSection('title', 'Technician Login — EugineBill Enterprise'); ?>

<?php $__env->startSection('auth-content'); ?>
<?php if (isset($component)) { $__componentOriginald3f7db882a8582239da99093f56c3f05 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald3f7db882a8582239da99093f56c3f05 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.auth-card','data' => ['title' => 'Technician Portal','subtitle' => 'Akses pusat kendali teknis untuk instalasi dan pemeliharaan.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.auth-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Technician Portal','subtitle' => 'Akses pusat kendali teknis untuk instalasi dan pemeliharaan.']); ?>
    <form action="<?php echo e(route('technician.login.post')); ?>" method="POST" class="space-y-6">
        <?php echo csrf_field(); ?>

        <?php if(session('error')): ?>
            <div class="bg-danger-rose/10 border border-danger-rose/20 rounded-xl p-4 animate-in">
                <div class="flex gap-3 items-center">
                    <i data-lucide="alert-circle" class="text-danger-rose w-4 h-4"></i>
                    <p class="text-xs font-bold text-danger-rose uppercase tracking-wider"><?php echo e(session('error')); ?></p>
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['label' => 'Technician Username','icon' => 'wrench','type' => 'text','name' => 'username','id' => 'username','placeholder' => 'TECH-ID','value' => ''.e(old('username')).'','required' => true,'autofocus' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Technician Username','icon' => 'wrench','type' => 'text','name' => 'username','id' => 'username','placeholder' => 'TECH-ID','value' => ''.e(old('username')).'','required' => true,'autofocus' => true]); ?>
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

        <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['label' => 'Password','icon' => 'lock','type' => 'password','name' => 'password','id' => 'password','placeholder' => '••••••••','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Password','icon' => 'lock','type' => 'password','name' => 'password','id' => 'password','placeholder' => '••••••••','required' => true]); ?>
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

        <div class="flex items-center gap-3 group cursor-pointer w-fit px-1">
            <div class="relative">
                <input type="checkbox" name="remember" id="remember" class="peer appearance-none w-5 h-5 border-2 border-white/10 rounded-lg checked:bg-signal-blue checked:border-signal-blue transition-all cursor-pointer">
                <i data-lucide="check" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-3 h-3 text-obsidian opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none"></i>
            </div>
            <label for="remember" class="text-[10px] font-black uppercase tracking-widest text-slate-500 group-hover:text-white transition-colors cursor-pointer">Ingat saya</label>
        </div>

        <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['type' => 'submit','class' => 'w-full','icon' => 'settings']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','class' => 'w-full','icon' => 'settings']); ?>
            Masuk ke Sistem Teknis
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
    </form>

     <?php $__env->slot('footer', null, []); ?> 
        <a href="/" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 hover:text-white transition-colors flex items-center justify-center gap-2">
            <i data-lucide="arrow-left" class="w-3 h-3 text-slate-500"></i> Kembali ke Beranda
        </a>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/technician/login.blade.php ENDPATH**/ ?>