<?php $__env->startSection('title', 'Internet Plans'); ?>
<?php $__env->startSection('page-title-prefix', 'Plan'); ?>
<?php $__env->startSection('page-title-suffix', 'Management'); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <div class="flex items-center gap-6">
        <div class="flex items-center gap-2">
            <span class="w-1.5 h-1.5 bg-brand-indigo rounded-full shadow-sm"></span>
            <span class="text-[10px] font-sora font-black text-slate-500 uppercase tracking-widest">Total Plans:</span>
            <span class="text-[11px] font-geist-mono font-bold text-brand-indigo"><?php echo e($packages->count()); ?></span>
        </div>
        <div class="flex items-center gap-2 border-l border-slate-200 pl-6 h-4">
            <span class="w-1.5 h-1.5 bg-success-emerald rounded-full shadow-sm"></span>
            <span class="text-[10px] font-sora font-black text-slate-500 uppercase tracking-widest">Subscribers:</span>
            <span class="text-[11px] font-geist-mono font-bold text-success-emerald"><?php echo e($packages->sum('customers_count')); ?></span>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => 'admin.packages.create','variant' => 'primary','size' => 'sm','class' => 'shadow-glow-indigo px-6 py-2 h-9']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'admin.packages.create','variant' => 'primary','size' => 'sm','class' => 'shadow-glow-indigo px-6 py-2 h-9']); ?>
        <i data-lucide="plus-square" class="w-3.5 h-3.5 mr-2"></i> Create New Plan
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('admin-content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24 p-8">
    
    <!-- Registry Matrix -->
    <div class="flex flex-col gap-6">
        <?php if (isset($component)) { $__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.data-table','data' => ['density' => 'compact','sticky' => 'true']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['density' => 'compact','sticky' => 'true']); ?>
            <thead class="bg-slate-50/80 border-b border-slate-200/60 sticky top-0 z-10 backdrop-blur-md">
                <tr>
                    <th class="px-10 py-4 text-left text-[10px] font-sora font-black text-slate-500 uppercase tracking-[0.2em]">Plan Name</th>
                    <th class="px-10 py-4 text-left text-[10px] font-sora font-black text-slate-500 uppercase tracking-[0.2em]">Speed</th>
                    <th class="px-10 py-4 text-left text-[10px] font-sora font-black text-slate-500 uppercase tracking-[0.2em]">Price</th>
                    <th class="px-10 py-4 text-left text-[10px] font-sora font-black text-slate-500 uppercase tracking-[0.2em]">Subscribers</th>
                    <th class="px-10 py-4 text-left text-[10px] font-sora font-black text-slate-500 uppercase tracking-[0.2em]">Status</th>
                    <th class="px-10 py-4 text-right text-[10px] font-sora font-black text-slate-500 uppercase tracking-[0.2em] pr-12">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                <?php $__empty_1 = true; $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="group hover:bg-slate-50 transition-all duration-300">
                    <td class="px-10 py-5">
                        <div class="flex items-center gap-5">
                            <div class="w-10 h-10 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-slate-300 group-hover:bg-brand-indigo group-hover:text-white group-hover:border-brand-indigo transition-all shadow-sm">
                                <i data-lucide="wifi" class="w-5 h-5"></i>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <span class="text-[13px] font-manrope font-extrabold text-saas-text-heading uppercase tracking-tight leading-none group-hover:text-brand-indigo transition-colors"><?php echo e($package->name); ?></span>
                                <span class="text-[9px] font-sora font-black text-slate-400 uppercase tracking-widest leading-none mt-1 truncate max-w-[200px]"><?php echo e($package->description ?? 'No description'); ?></span>
                            </div>
                        </div>
                    </td>
                    <td class="px-10 py-5">
                        <div class="flex items-center gap-2.5 px-3 py-1 bg-brand-indigo/5 border border-brand-indigo/10 rounded-lg w-fit">
                            <i data-lucide="zap" class="w-3.5 h-3.5 text-brand-indigo"></i>
                            <span class="text-[11px] font-geist-mono font-bold text-saas-text-heading tabular-nums leading-none"><?php echo e($package->speed); ?> Mbps</span>
                        </div>
                    </td>
                    <td class="px-10 py-5">
                        <div class="flex flex-col">
                            <span class="text-[12px] font-geist-mono font-black text-saas-text-heading tabular-nums leading-none">Rp<?php echo e(number_format($package->price, 0, ',', '.')); ?></span>
                            <span class="text-[8px] font-sora font-black text-slate-400 uppercase tracking-widest mt-0.5 leading-none">Monthly fee</span>
                        </div>
                    </td>
                    <td class="px-10 py-5">
                        <div class="flex items-center gap-3">
                            <div class="flex -space-x-2">
                                 <?php for($i=0; $i<min(3, $package->customers_count ?? 0); $i++): ?>
                                    <div class="w-6 h-6 rounded-lg border-2 border-white bg-slate-100 flex items-center justify-center text-[8px] font-black text-slate-400 uppercase">U<?php echo e($i+1); ?></div>
                                 <?php endfor; ?>
                            </div>
                            <span class="text-[10px] font-geist-mono font-bold text-saas-text-muted tabular-nums uppercase"><?php echo e($package->customers_count ?? 0); ?> USERS</span>
                        </div>
                    </td>
                    <td class="px-10 py-5">
                        <?php if($package->is_active): ?>
                        <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'success','size' => 'sm','class' => 'font-black uppercase tracking-widest text-[9px] px-2 py-0.5 border-slate-200']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'success','size' => 'sm','class' => 'font-black uppercase tracking-widest text-[9px] px-2 py-0.5 border-slate-200']); ?>
                             PROVISION OK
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
                        <?php else: ?>
                        <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'danger','size' => 'sm','class' => 'font-black uppercase tracking-widest text-[9px] px-2 py-0.5 border-slate-200']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'danger','size' => 'sm','class' => 'font-black uppercase tracking-widest text-[9px] px-2 py-0.5 border-slate-200']); ?>SUSPENDED <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $attributes = $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $component = $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
                        <?php endif; ?>
                    </td>
                    <td class="px-10 py-5 pr-12 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="<?php echo e(route('admin.packages.edit', $package)); ?>" class="w-8 h-8 bg-white border border-slate-200 text-slate-500 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-lg flex items-center justify-center transition-all shadow-sm" title="RECONFIGURE">
                                <i data-lucide="settings-2" class="w-3.5 h-3.5"></i>
                            </a>
                            <a href="<?php echo e(route('admin.packages.show', $package)); ?>" class="w-8 h-8 bg-white border border-slate-200 text-slate-500 hover:text-success-emerald hover:border-success-emerald/30 rounded-lg flex items-center justify-center transition-all shadow-sm" title="ANALYTICS">
                                <i data-lucide="bar-chart-3" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="px-10 py-32 text-center bg-white">
                        <div class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <i data-lucide="package-x" class="w-8 h-8 text-slate-300"></i>
                        </div>
                        <h5 class="text-[13px] font-sora font-black text-saas-text-heading uppercase tracking-widest">NO PLANS FOUND</h5>
                        <p class="text-[10px] font-sora font-bold text-slate-500 mt-2">Create a new internet plan to start.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0)): ?>
<?php $attributes = $__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0; ?>
<?php unset($__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0)): ?>
<?php $component = $__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0; ?>
<?php unset($__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0); ?>
<?php endif; ?>
    </div>

    <!-- Technical Directive Box -->
    <div class="p-10 bg-brand-indigo/5 border border-brand-indigo/10 rounded-[2.5rem] flex items-center justify-between group overflow-hidden relative shadow-sm">
        <div class="flex items-center gap-8 relative z-10">
            <div class="w-14 h-14 bg-white border border-brand-indigo/10 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm">
                <i data-lucide="shield-check" class="w-7 h-7"></i>
            </div>
            <div>
                <h4 class="text-[14px] font-sora font-black text-saas-text-heading uppercase tracking-tight leading-none mb-2">Service Management Information</h4>
                <p class="text-[11px] font-manrope font-bold text-slate-600 leading-relaxed opacity-80">Changes to plan details will apply instantly. Active users will be updated automatically via the network sync system.</p>
            </div>
        </div>
        <i data-lucide="zap" class="absolute -right-12 -bottom-12 w-48 h-48 text-brand-indigo opacity-[0.03] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/packages/index.blade.php ENDPATH**/ ?>