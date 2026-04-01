<?php $__env->startSection('title', 'Subscriber Gateway — Eugine Light'); ?>

<?php $__env->startSection('auth-content'); ?>
<?php if (isset($component)) { $__componentOriginald3f7db882a8582239da99093f56c3f05 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald3f7db882a8582239da99093f56c3f05 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.auth-card','data' => ['title' => 'Subscriber Gateway','subtitle' => 'Atomic access to your connectivity node and financial ledger.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.auth-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Subscriber Gateway','subtitle' => 'Atomic access to your connectivity node and financial ledger.']); ?>
    <!-- Brand Pulse -->
    <div class="absolute -top-12 -right-12 w-32 h-32 bg-brand-indigo/5 rounded-full blur-2xl animate-pulse"></div>

    <form action="<?php echo e(route('customer.login.post')); ?>" method="POST" class="space-y-8 relative z-10">
        <?php echo csrf_field(); ?>

        <?php if(session('error')): ?>
            <div class="bg-danger-rose/5 border border-danger-rose/20 rounded-2xl p-5 animate-in fade-in slide-in-from-top-2 duration-500">
                <div class="flex gap-4 items-center">
                    <div class="w-8 h-8 rounded-lg bg-white border border-danger-rose/20 flex items-center justify-center shrink-0">
                        <i data-lucide="shield-alert" class="text-danger-rose w-4 h-4"></i>
                    </div>
                    <p class="text-[10px] font-montserrat font-black text-danger-rose uppercase tracking-widest leading-tight"><?php echo e(session('error')); ?></p>
                </div>
            </div>
        <?php endif; ?>

        <div class="space-y-6">
            <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['label' => 'SUBSCRIBER_IDENTITY (USERNAME)','icon' => 'user','type' => 'text','name' => 'username','id' => 'username','placeholder' => 'EUG-XXXXX','value' => ''.e(old('username')).'','required' => true,'autofocus' => true,'class' => '!rounded-2xl font-plus-jakarta font-bold tracking-widest']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'SUBSCRIBER_IDENTITY (USERNAME)','icon' => 'user','type' => 'text','name' => 'username','id' => 'username','placeholder' => 'EUG-XXXXX','value' => ''.e(old('username')).'','required' => true,'autofocus' => true,'class' => '!rounded-2xl font-plus-jakarta font-bold tracking-widest']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['label' => 'AUTHORIZATION_TOKEN (PASSWORD)','icon' => 'lock','type' => 'password','name' => 'password','id' => 'password','placeholder' => '••••••••','required' => true,'class' => '!rounded-2xl font-plus-jakarta font-bold tracking-[0.4em]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'AUTHORIZATION_TOKEN (PASSWORD)','icon' => 'lock','type' => 'password','name' => 'password','id' => 'password','placeholder' => '••••••••','required' => true,'class' => '!rounded-2xl font-plus-jakarta font-bold tracking-[0.4em]']); ?>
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
                <div class="flex justify-end px-2">
                    <a href="#" class="text-[9px] font-montserrat font-black uppercase tracking-widest text-slate-400 hover:text-brand-indigo transition-colors">RECOVER_ACCESS?</a>
                </div>
            </div>
        </div>

        <button type="submit" class="w-full py-6 bg-brand-indigo text-white rounded-2xl font-plus-jakarta font-black text-[11px] uppercase tracking-[0.4em] shadow-layered-indigo hover:scale-[1.02] transition-all flex items-center justify-center gap-4 group">
            ENGAGE_DASHBOARD <i data-lucide="zap" class="w-4 h-4 group-hover:fill-current transition-all duration-300"></i>
        </button>
    </form>

     <?php $__env->slot('footer', null, []); ?> 
        <div class="flex justify-center items-center gap-10 py-4">
            <a href="<?php echo e(url('/')); ?>" class="text-[10px] font-montserrat font-black uppercase tracking-[0.3em] text-slate-400 hover:text-brand-indigo transition-all flex items-center gap-3 group">
                <i data-lucide="home" class="w-4 h-4 group-hover:-translate-y-0.5 transition-transform duration-300"></i> ROOT_NODE
            </a>
            <div class="w-1.5 h-1.5 bg-slate-200 rounded-full"></div>
            <a href="<?php echo e(route('voucher.buy')); ?>" class="text-[10px] font-montserrat font-black uppercase tracking-[0.3em] text-slate-400 hover:text-success-emerald transition-all flex items-center gap-3 group">
                <i data-lucide="ticket" class="w-4 h-4 group-hover:rotate-12 transition-transform duration-300"></i> BUY_VOUCHER
            </a>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/customer/login.blade.php ENDPATH**/ ?>