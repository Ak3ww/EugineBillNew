<?php $__env->startSection('title', 'Price Settings'); ?>
<?php $__env->startSection('page-title', 'Voucher Prices'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Price List</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Pricing<br><span class="text-brand-indigo">Settings</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Configure your voucher prices and agent commissions.
            </p>
        </div>
        <div class="flex items-center gap-4">
            <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.vouchers.index'),'variant' => 'secondary','size' => 'lg','class' => 'px-8 py-5 shadow-sm/soft italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.vouchers.index')),'variant' => 'secondary','size' => 'lg','class' => 'px-8 py-5 shadow-sm/soft italic']); ?>
                <i data-lucide="arrow-left" class="w-5 h-5 mr-3"></i> <?php echo e(__('messages.back')); ?>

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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.vouchers.pricing.create'),'variant' => 'brand','size' => 'lg','class' => 'px-10 py-5 shadow-layered-indigo italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.vouchers.pricing.create')),'variant' => 'brand','size' => 'lg','class' => 'px-10 py-5 shadow-layered-indigo italic']); ?>
                <i data-lucide="plus" class="w-5 h-5 mr-3"></i> New Price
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

    <?php if($pricings->isEmpty()): ?>
    <!-- Strategic Empty State -->
    <div class="py-32 text-center bg-slate-50 border-2 border-dashed border-slate-200 rounded-[5rem] overflow-hidden relative group">
        <div class="w-24 h-24 bg-white border border-slate-100 rounded-[3rem] flex items-center justify-center mx-auto mb-8 shadow-inner/soft group-hover:scale-110 transition-transform duration-700">
            <i data-lucide="ticket" class="w-12 h-12 text-slate-200"></i>
        </div>
        <h3 class="text-xl font-outfit font-black text-saas-text-heading uppercase tracking-widest italic">No Prices Set</h3>
        <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.2em] mt-3 italic mb-10">No pricing settings found. Please add a new price.</p>
        
        <div class="flex justify-center items-center gap-6">
            <a href="<?php echo e(route('admin.vouchers.pricing.create')); ?>" class="px-12 py-5 bg-brand-indigo text-white font-outfit font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-layered-indigo hover:scale-105 transition-all italic">Add Manually</a>
            <form action="<?php echo e(route('admin.vouchers.pricing.seed')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="px-12 py-5 bg-success-emerald text-white font-outfit font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-layered-success hover:scale-105 transition-all italic underline decoration-success-emerald/30 underline-offset-4">Seed Sample Data</button>
            </form>
        </div>
        <i data-lucide="scan" class="absolute -right-20 -bottom-20 w-80 h-80 text-brand-indigo opacity-[0.03] pointer-events-none"></i>
    </div>
    <?php else: ?>
    <!-- Pricing Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        <?php $__currentLoopData = $pricings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pricing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered overflow-hidden p-0 group hover:border-brand-indigo/30 transition-all duration-500']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered overflow-hidden p-0 group hover:border-brand-indigo/30 transition-all duration-500']); ?>
            <div class="p-8">
                <!-- Package Details -->
                <div class="flex items-center justify-between mb-8">
                    <div class="space-y-1">
                        <h3 class="text-xl font-outfit font-black text-saas-text-heading italic uppercase tracking-tight leading-none group-hover:text-brand-indigo transition-colors"><?php echo e($pricing->package_name); ?></h3>
                        <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none"><?php echo e($pricing->duration); ?> Hours</p>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                        <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $pricing->is_active ? 'success' : 'neutral','size' => 'sm','class' => 'italic font-black px-3 uppercase tracking-tighter']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pricing->is_active ? 'success' : 'neutral'),'size' => 'sm','class' => 'italic font-black px-3 uppercase tracking-tighter']); ?>
                            <?php echo e($pricing->is_active ? 'Active' : 'Inactive'); ?>

                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $attributes = $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $component = $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
                    </div>
                </div>

                <!-- Price Summary -->
                <div class="space-y-4 mb-10">
                    <div class="p-4 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-between group/row">
                        <span class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic tracking-widest">Customer Price</span>
                        <span class="text-[14px] font-geist font-black text-saas-text-heading tabular-nums italic tracking-tighter">Rp <?php echo e(number_format($pricing->customer_price, 0, ',', '.')); ?></span>
                    </div>
                    <div class="p-4 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-between group/row">
                        <span class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic tracking-widest">Agent Price</span>
                        <span class="text-[14px] font-geist font-black text-brand-indigo tabular-nums italic tracking-tighter">Rp <?php echo e(number_format($pricing->agent_price, 0, ',', '.')); ?></span>
                    </div>
                    <div class="p-4 bg-success-emerald/[0.02] border border-success-emerald/5 rounded-2xl flex items-center justify-between group/row">
                        <span class="text-[9px] font-outfit font-bold text-success-emerald uppercase italic tracking-widest">Commission</span>
                        <span class="text-[14px] font-geist font-black text-success-emerald tabular-nums italic tracking-tighter">Rp <?php echo e(number_format($pricing->commission_amount, 0, ',', '.')); ?></span>
                    </div>
                </div>

                <!-- Edit Price -->
                <form action="<?php echo e(route('admin.vouchers.pricing.update')); ?>" method="POST" class="space-y-6 pt-6 border-t border-slate-100">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id" value="<?php echo e($pricing->id); ?>">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-[8px] font-outfit font-black text-slate-400 uppercase tracking-widest italic ml-1">Customer Price</label>
                            <input type="number" name="customer_price" value="<?php echo e($pricing->customer_price); ?>" class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-4 text-[13px] font-geist font-bold text-saas-text-heading outline-none focus:border-brand-indigo/30 transition-all tabular-nums italic">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[8px] font-outfit font-black text-slate-400 uppercase tracking-widest italic ml-1">Agent Price</label>
                            <input type="number" name="agent_price" value="<?php echo e($pricing->agent_price); ?>" class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-4 text-[13px] font-geist font-bold text-saas-text-heading outline-none focus:border-brand-indigo/30 transition-all tabular-nums italic">
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label class="text-[8px] font-outfit font-black text-slate-400 uppercase tracking-widest italic ml-1">Commission Amount</label>
                        <input type="number" name="commission_amount" value="<?php echo e($pricing->commission_amount); ?>" class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-4 text-[13px] font-geist font-bold text-saas-text-heading outline-none focus:border-brand-indigo/30 transition-all tabular-nums italic">
                    </div>

                    <div class="flex items-center justify-between pt-4">
                        <label class="relative flex items-center gap-2 cursor-pointer group/switch">
                            <input type="checkbox" name="is_active" value="1" <?php echo e($pricing->is_active ? 'checked' : ''); ?> class="sr-only peer">
                            <div class="w-10 h-5 bg-slate-100 rounded-full peer peer-checked:bg-success-emerald transition-all after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:after:translate-x-5 shadow-inner"></div>
                            <span class="text-[9px] font-outfit font-black text-slate-400 uppercase italic tracking-widest group-hover/switch:text-success-emerald transition-colors">Active</span>
                        </label>
                        
                        <button type="submit" class="px-6 py-2.5 bg-brand-indigo text-white font-outfit font-black text-[9px] uppercase tracking-widest rounded-xl shadow-layered-indigo hover:scale-105 transition-all italic active:scale-95">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
            <div class="absolute -right-4 -bottom-4 opacity-[0.02] pointer-events-none group-hover:rotate-12 transition-transform duration-1000">
                <i data-lucide="layers" class="w-32 h-32 text-brand-indigo"></i>
            </div>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8f189cc4b470011763d27e1a36454c3)): ?>
<?php $attributes = $__attributesOriginala8f189cc4b470011763d27e1a36454c3; ?>
<?php unset($__attributesOriginala8f189cc4b470011763d27e1a36454c3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8f189cc4b470011763d27e1a36454c3)): ?>
<?php $component = $__componentOriginala8f189cc4b470011763d27e1a36454c3; ?>
<?php unset($__componentOriginala8f189cc4b470011763d27e1a36454c3); ?>
<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/vouchers/pricing.blade.php ENDPATH**/ ?>