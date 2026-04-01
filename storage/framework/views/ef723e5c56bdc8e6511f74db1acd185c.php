<?php $__env->startSection('title', 'Financial Collection Matrix'); ?>
<?php $__env->startSection('page-title', 'Revenue Recovery Governance'); ?>

<?php $__env->startSection('admin-content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Revenue Collection Layer</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Collection<br><span class="text-brand-indigo">Matrix Hub</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Governance of Field Revenue Officers and Payment Recovery Nodes
            </p>
        </div>
        <div class="flex items-center gap-4">
            <a href="<?php echo e(route('admin.collectors.create')); ?>" class="px-10 py-5 bg-brand-indigo text-white rounded-[2rem] text-[10px] font-outfit font-black uppercase tracking-widest shadow-layered-indigo hover:scale-105 transition-all flex items-center gap-3 italic">
                <i data-lucide="user-plus" class="w-5 h-5"></i> ENLIST_COLLECTOR
            </a>
        </div>
    </div>

    <!-- Intelligence Pulse (Metric Hub) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 group']); ?>
            <div class="flex justify-between items-start">
                <div class="space-y-2">
                    <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Active Officers</p>
                    <h3 class="text-4xl font-geist font-black text-saas-text-heading italic tabular-nums leading-none"><?php echo e($collectors->where('status', 'active')->count()); ?></h3>
                </div>
                <div class="w-12 h-12 bg-success-emerald/5 border border-success-emerald/10 rounded-2xl flex items-center justify-center text-success-emerald group-hover:scale-110 transition-transform">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="mt-6 flex items-center gap-2">
                <span class="text-[9px] font-outfit font-bold text-success-emerald uppercase italic leading-none">Operational Capacity: 100%</span>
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

        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 group']); ?>
            <div class="flex justify-between items-start">
                <div class="space-y-2">
                    <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Mean Commission</p>
                    <h3 class="text-4xl font-geist font-black text-saas-text-heading italic tabular-nums leading-none"><?php echo e(number_format($collectors->avg('commission_rate'), 1)); ?>%</h3>
                </div>
                <div class="w-12 h-12 bg-brand-indigo/5 border border-brand-indigo/10 rounded-2xl flex items-center justify-center text-brand-indigo group-hover:scale-110 transition-transform">
                    <i data-lucide="percent" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="mt-6 flex items-center gap-2">
                <span class="text-[9px] font-outfit font-bold text-brand-indigo uppercase italic leading-none">Revenue Retention Index: HIGH</span>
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

        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 group house-glow-amber']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 group house-glow-amber']); ?>
            <div class="flex justify-between items-start">
                <div class="space-y-2">
                    <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Recovery Velocity</p>
                    <h3 class="text-4xl font-geist font-black text-saas-text-heading italic tabular-nums tracking-tighter uppercase leading-none">Optimal</h3>
                </div>
                <div class="w-12 h-12 bg-warning-amber/5 border border-warning-amber/10 rounded-2xl flex items-center justify-center text-warning-amber group-hover:scale-110 transition-transform">
                    <i data-lucide="trending-up" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="mt-6 flex items-center gap-2">
                <span class="text-[9px] font-outfit font-bold text-warning-amber uppercase italic leading-none">End-to-End Asset Visibility</span>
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
    </div>

    <!-- Filter Control Area -->
    <div class="bg-white border border-slate-200/60 p-4 rounded-[2.5rem] shadow-sm/soft">
        <form method="GET" class="flex flex-col lg:flex-row gap-4">
            <div class="flex-1 relative group">
                <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-indigo transition-colors">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </div>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" 
                    class="w-full pl-16 pr-8 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[12px] font-outfit font-bold text-saas-text-heading placeholder:text-slate-400 focus:border-brand-indigo transition-all outline-none italic"
                    placeholder="Search by Officer Identity, Phone, or Email Trace...">
            </div>
            
            <div class="flex gap-4">
                <select name="status" class="px-8 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest focus:border-brand-indigo outline-none transition-all cursor-pointer italic">
                    <option value="">ALL_STATES</option>
                    <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>ACTIVE_FLIGHT</option>
                    <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>INACTIVE_GROUND</option>
                </select>

                <button type="submit" class="px-10 py-5 bg-brand-indigo text-white rounded-[2rem] text-[10px] font-outfit font-black uppercase tracking-widest hover:shadow-layered-indigo transition-all active:scale-95 italic">
                    EXEC_TRIAGE
                </button>
            </div>
        </form>
    </div>

    <!-- Collection Matrix (Data Table) -->
    <?php if (isset($component)) { $__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.data-table','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
        <thead class="bg-slate-50/80 border-b border-slate-200/60 sticky top-0 z-10 backdrop-blur-md">
            <tr>
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Officer Identity</th>
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Contact Dynamics</th>
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Yield Rate</th>
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Pulse Status</th>
                <th class="px-10 py-5 text-right text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Control matrix</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 bg-white">
            <?php $__empty_1 = true; $__currentLoopData = $collectors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $collector): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                <td class="px-10 py-7">
                    <div class="flex items-center gap-5">
                        <div class="w-12 h-12 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-center text-slate-300 group-hover:bg-brand-indigo group-hover:text-white transition-all shadow-inner">
                            <span class="text-xl font-black italic"><?php echo e(strtoupper(substr($collector->name, 0, 1))); ?></span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[14px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tight"><?php echo e($collector->name); ?></span>
                            <span class="text-[9px] font-outfit font-bold text-slate-300 uppercase italic tracking-widest mt-1">ID_TRACE_<?php echo e($collector->id); ?></span>
                        </div>
                    </div>
                </td>
                <td class="px-10 py-7">
                    <div class="flex flex-col">
                        <span class="text-[12px] font-geist font-black text-saas-text-heading tabular-nums italic"><?php echo e($collector->phone ?? '-- SILENCED --'); ?></span>
                        <span class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic tracking-widest mt-1"><?php echo e($collector->email ?? 'NO_COMM_LINK'); ?></span>
                    </div>
                </td>
                <td class="px-10 py-7">
                    <div class="flex items-center gap-2.5 px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-xl w-fit">
                        <i data-lucide="percent" class="w-3.5 h-3.5 text-brand-indigo"></i>
                        <span class="text-[11px] font-geist font-black text-saas-text-heading tabular-nums italic"><?php echo e($collector->commission_rate); ?>%_COMM</span>
                    </div>
                </td>
                <td class="px-10 py-7">
                    <?php if($collector->status === 'active'): ?>
                    <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'success','size' => 'sm','class' => 'italic flex items-center gap-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'success','size' => 'sm','class' => 'italic flex items-center gap-2']); ?>
                        <span class="w-1 h-1 bg-current rounded-full animate-pulse shadow-[0_0_8px_currentColor]"></span> OPERATIONAL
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'danger','size' => 'sm','class' => 'italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'danger','size' => 'sm','class' => 'italic']); ?>OFF_DUTY <?php echo $__env->renderComponent(); ?>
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
                <td class="px-10 py-7">
                    <div class="flex items-center justify-end gap-3">
                        <a href="<?php echo e(route('admin.collectors.show', $collector)); ?>" class="w-11 h-11 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-2xl flex items-center justify-center transition-all shadow-sm" title="RECOVERY_INTEL">
                            <i data-lucide="eye" class="w-5 h-5"></i>
                        </a>
                        <a href="<?php echo e(route('admin.collectors.edit', $collector)); ?>" class="w-11 h-11 bg-white border border-slate-200 text-slate-400 hover:text-warning-amber hover:border-warning-amber/30 rounded-2xl flex items-center justify-center transition-all shadow-sm" title="CALIBRATE_OFFICER">
                            <i data-lucide="edit-3" class="w-5 h-5"></i>
                        </a>
                        <?php if (isset($component)) { $__componentOriginalec2502b834f860c8e30d229aa8f280e2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalec2502b834f860c8e30d229aa8f280e2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.delete-button','data' => ['action' => route('admin.collectors.destroy', $collector),'itemName' => $collector->name]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('delete-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.collectors.destroy', $collector)),'itemName' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($collector->name)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalec2502b834f860c8e30d229aa8f280e2)): ?>
<?php $attributes = $__attributesOriginalec2502b834f860c8e30d229aa8f280e2; ?>
<?php unset($__attributesOriginalec2502b834f860c8e30d229aa8f280e2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalec2502b834f860c8e30d229aa8f280e2)): ?>
<?php $component = $__componentOriginalec2502b834f860c8e30d229aa8f280e2; ?>
<?php unset($__componentOriginalec2502b834f860c8e30d229aa8f280e2); ?>
<?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" class="px-10 py-32 text-center grayscale opacity-60">
                    <div class="w-20 h-20 bg-slate-50 border border-slate-100 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 shadow-inner/soft">
                        <i data-lucide="user-x" class="w-10 h-10 text-slate-200"></i>
                    </div>
                    <h5 class="text-[13px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic">VOID_COLLECTION_LEDGER</h5>
                    <p class="text-[10px] font-outfit font-bold text-saas-text-muted mt-2 italic">Infrastructure is currently devoid of field collection officers.</p>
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

    <!-- Technical Directive Box -->
    <div class="p-10 bg-slate-50 border border-slate-200 rounded-[3rem] flex items-center justify-between group overflow-hidden relative">
        <div class="flex items-center gap-8 relative z-10">
            <div class="w-14 h-14 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-slate-300 shadow-sm/soft">
                <i data-lucide="info" class="w-7 h-7"></i>
            </div>
            <div>
                <h4 class="text-[14px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tight italic leading-none mb-2">Revenue Governance Directive</h4>
                <p class="text-[11px] font-outfit font-bold text-saas-text-muted italic leading-relaxed opacity-80">Collection metrics are synchronized in real-time with the financial ledger. Officers listed here have granular access to customer debt profiles via the field collector mobile interface.</p>
            </div>
        </div>
        <i data-lucide="banknote" class="absolute -right-12 -bottom-12 w-48 h-48 text-slate-200 opacity-[0.03] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/collectors/index.blade.php ENDPATH**/ ?>