<?php $__env->startSection('page-title-prefix', 'Service Intelligence'); ?>
<?php $__env->startSection('page-title-suffix', 'Performance Performance Profile'); ?>
<?php $__env->startSection('title', 'PKG_ANALYTICS: ' . $package->name); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <div class="flex items-center gap-4">
        <?php if (isset($component)) { $__componentOriginale5ca541831c72a09f823693a4ea64b1e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5ca541831c72a09f823693a4ea64b1e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.back-button','data' => ['route' => route('admin.packages.index')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.back-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.packages.index'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5ca541831c72a09f823693a4ea64b1e)): ?>
<?php $attributes = $__attributesOriginale5ca541831c72a09f823693a4ea64b1e; ?>
<?php unset($__attributesOriginale5ca541831c72a09f823693a4ea64b1e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5ca541831c72a09f823693a4ea64b1e)): ?>
<?php $component = $__componentOriginale5ca541831c72a09f823693a4ea64b1e; ?>
<?php unset($__componentOriginale5ca541831c72a09f823693a4ea64b1e); ?>
<?php endif; ?>
        <div class="h-4 w-px bg-slate-200"></div>
        <div class="flex flex-col">
            <h1 class="text-[12px] font-headings font-black text-saas-text-heading uppercase tracking-tight leading-none"><?php echo e($package->name); ?></h1>
            <p class="text-[8px] font-headings font-bold text-slate-400 uppercase tracking-widest mt-1">Service Performance Registry</p>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <div class="flex items-center gap-3">
        <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $package->is_active ? 'success' : 'danger','size' => 'sm','class' => 'px-4 py-1.5 font-black uppercase tracking-widest text-[9px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($package->is_active ? 'success' : 'danger'),'size' => 'sm','class' => 'px-4 py-1.5 font-black uppercase tracking-widest text-[9px]']); ?>
            <?php echo e($package->is_active ? 'PROVISION_ACTIVE' : 'LIFECYCLE_SUSPENDED'); ?>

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
        <div class="h-4 w-px bg-slate-200 mx-1"></div>
        <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.packages.edit', $package),'variant' => 'primary','size' => 'sm','class' => 'h-9 px-6 shadow-glow-indigo font-black uppercase tracking-widest text-[9px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.packages.edit', $package)),'variant' => 'primary','size' => 'sm','class' => 'h-9 px-6 shadow-glow-indigo font-black uppercase tracking-widest text-[9px]']); ?>
            <i data-lucide="settings-2" class="w-3.5 h-3.5 mr-2"></i> RECALIBRATE_UNIT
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-1000 pb-24">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Main Analytics Layer (Left) -->
        <div class="lg:col-span-8 space-y-8">
            <!-- Global Specifications Matrix -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered overflow-hidden relative']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered overflow-hidden relative']); ?>
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-indigo via-brand-indigo/30 to-transparent"></div>
                
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic mb-10 flex items-center gap-3">
                    <i data-lucide="cpu" class="w-4 h-4 text-brand-indigo"></i> Infrastructure Configuration
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="p-6 bg-slate-50/50 rounded-3xl border border-slate-100 flex items-center gap-5 group hover:border-brand-indigo/20 transition-all">
                        <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm border border-slate-100 group-hover:scale-110 transition-transform">
                            <i data-lucide="zap" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest leading-none mb-2 italic">Throughput_Limit</p>
                            <p class="text-xl font-geist font-black text-saas-text-heading tabular-nums italic"><?php echo e($package->speed); ?> MBPS</p>
                        </div>
                    </div>

                    <div class="p-6 bg-slate-50/50 rounded-3xl border border-slate-100 flex items-center gap-5 group hover:border-success-emerald/20 transition-all">
                        <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-success-emerald shadow-sm border border-slate-100 group-hover:scale-110 transition-transform">
                            <i data-lucide="banknote" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest leading-none mb-2 italic">Unit_Base_Settlement</p>
                            <p class="text-xl font-geist font-black text-saas-text-heading tabular-nums italic">Rp<?php echo e(number_format($package->price, 0, ',', '.')); ?></p>
                        </div>
                    </div>

                    <div class="p-6 bg-slate-50/50 rounded-3xl border border-slate-100 flex items-center gap-5 group hover:border-warning-amber/20 transition-all">
                        <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-warning-amber shadow-sm border border-slate-100 group-hover:scale-110 transition-transform">
                            <i data-lucide="percent" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest leading-none mb-2 italic">Fiscal_Levy_Rate</p>
                            <p class="text-xl font-geist font-black text-saas-text-heading tabular-nums italic"><?php echo e($package->tax_rate ?? 0); ?>%</p>
                        </div>
                    </div>

                    <div class="p-6 bg-slate-50/50 rounded-3xl border border-slate-100 flex items-center gap-5 group hover:border-slate-300 transition-all">
                        <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-slate-400 shadow-sm border border-slate-100 group-hover:scale-110 transition-transform">
                            <i data-lucide="binary" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest leading-none mb-2 italic">MikroTik_Queue_Profile</p>
                            <p class="text-[13px] font-geist font-black text-saas-text-heading uppercase italic truncate max-w-[150px]"><?php echo e($package->pppoe_profile ?? 'PROTO_UNDEFINED'); ?></p>
                        </div>
                    </div>
                </div>

                <div class="mt-10 p-8 bg-slate-50 rounded-[2.5rem] border border-slate-100">
                    <p class="text-[9px] font-outfit font-black text-slate-400 uppercase tracking-widest leading-none mb-4 italic">Metadata_Description</p>
                    <p class="text-[12px] font-geist font-medium text-saas-text-muted italic leading-relaxed">
                        "<?php echo e($package->description ?? 'No infrastructure metadata archived for this service profile.'); ?>"
                    </p>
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

            <!-- Tenant Surveillance Hub -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered overflow-hidden relative']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered overflow-hidden relative']); ?>
                <div class="flex items-center justify-between mb-8 px-2">
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic flex items-center gap-3">
                        <i data-lucide="users" class="w-4 h-4 text-brand-indigo"></i> Tenant Surveillance Matrix
                    </h3>
                    <span class="px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full text-[9px] font-outfit font-black text-brand-indigo uppercase tracking-widest italic">
                        <?php echo e($package->customers->count()); ?> ACTIVE_TENANTS
                    </span>
                </div>

                <div class="overflow-x-auto -mx-10">
                    <table class="w-full">
                        <thead class="bg-slate-50/50 border-y border-slate-100">
                            <tr>
                                <th class="px-10 py-4 text-left text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Node Identity</th>
                                <th class="px-10 py-4 text-left text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Signal State</th>
                                <th class="px-10 py-4 text-left text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Provision_Date</th>
                                <th class="px-10 py-4 text-right text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Drill_Down</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php $__empty_1 = true; $__currentLoopData = $package->customers->take(15); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                                <td class="px-10 py-5">
                                    <div class="flex flex-col">
                                        <span class="text-[13px] font-outfit font-extrabold text-saas-text-heading uppercase italic tracking-tight group-hover:text-brand-indigo transition-colors"><?php echo e($customer->name); ?></span>
                                        <span class="text-[9px] font-geist font-bold text-slate-300 tabular-nums"><?php echo e($customer->phone ?? 'no-telemetry'); ?></span>
                                    </div>
                                </td>
                                <td class="px-10 py-5">
                                    <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $customer->status === 'active' ? 'success' : 'danger','size' => 'xs','class' => 'italic flex items-center gap-2 w-fit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($customer->status === 'active' ? 'success' : 'danger'),'size' => 'xs','class' => 'italic flex items-center gap-2 w-fit']); ?>
                                        <span class="w-1 h-1 bg-current rounded-full <?php echo e($customer->status === 'active' ? 'animate-pulse shadow-glow' : ''); ?>"></span>
                                        <?php echo e($customer->status === 'active' ? 'SIGNAL_LIVE' : 'ISOLATED'); ?>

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
                                </td>
                                <td class="px-10 py-5">
                                    <span class="text-[11px] font-geist font-bold text-saas-text-muted tabular-nums italic"><?php echo e($customer->join_date ? $customer->join_date->format('d/m/Y') : 'PROTO_UNDATED'); ?></span>
                                </td>
                                <td class="px-10 py-5 text-right">
                                    <a href="<?php echo e(route('admin.customers.show', $customer)); ?>" class="w-9 h-9 inline-flex bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl items-center justify-center transition-all shadow-sm group/btn">
                                        <i data-lucide="external-link" class="w-4 h-4" style="stroke-width: 2"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="px-10 py-20 text-center">
                                    <p class="text-[10px] font-outfit font-bold text-slate-300 uppercase tracking-[0.2em] italic">No active nodes provisioned for this SKU registry.</p>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if($package->customers->count() > 15): ?>
                <div class="mt-8 pt-8 border-t border-slate-50 text-center">
                    <p class="text-[9px] font-outfit font-black text-slate-400 uppercase tracking-widest italic leading-none truncate">
                        Visualizing first 15 protocols. Total infrastructure load: <?php echo e($package->customers->count()); ?> nodes.
                    </p>
                </div>
                <?php endif; ?>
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

        <!-- Yield Intelligence (Right) -->
        <div class="lg:col-span-4 space-y-8">
            <!-- Performance HUD -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-brand-indigo/[0.02] border-brand-indigo/10 shadow-layered p-10 relative overflow-hidden group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-brand-indigo/[0.02] border-brand-indigo/10 shadow-layered p-10 relative overflow-hidden group']); ?>
                <i data-lucide="bar-chart-3" class="absolute -right-6 -top-6 w-32 h-32 text-brand-indigo opacity-[0.03] group-hover:opacity-[0.05] transition-opacity"></i>
                
                <h3 class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.3em] italic leading-none mb-10 relative z-10">Yield Intelligence</h3>
                
                <div class="space-y-8 relative z-10">
                    <div class="flex items-center justify-between group/stat">
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-2 bg-brand-indigo rounded-full group-hover/stat:scale-150 transition-transform"></div>
                            <span class="text-[10px] font-outfit font-black text-slate-500 uppercase tracking-widest italic">Global_Tenants</span>
                        </div>
                        <span class="text-2xl font-geist font-black text-saas-text-heading tabular-nums italic"><?php echo e($package->customers->count()); ?></span>
                    </div>

                    <div class="flex items-center justify-between group/stat">
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-2 bg-success-emerald rounded-full group-hover/stat:scale-150 transition-transform"></div>
                            <span class="text-[10px] font-outfit font-black text-slate-500 uppercase tracking-widest italic">Active_Signals</span>
                        </div>
                        <span class="text-2xl font-geist font-black text-success-emerald tabular-nums italic"><?php echo e($package->customers->where('status', 'active')->count()); ?></span>
                    </div>

                    <div class="mt-10 p-8 bg-white border border-brand-indigo/10 rounded-[2.5rem] shadow-sm group/revenue relative overflow-hidden">
                        <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-success-emerald/5 rounded-full blur-3xl group-hover/revenue:scale-150 transition-transform duration-700"></div>
                        <p class="text-[9px] font-outfit font-black text-slate-400 uppercase tracking-widest block mb-3 relative z-10 italic">Monthly_Unit_GTV</p>
                        <p class="text-3xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums relative z-10">
                            Rp<span class="tabular-nums"><?php echo e(number_format($package->price * $package->customers->where('status', 'active')->count(), 0, ',', '.')); ?></span>
                        </p>
                    </div>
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

            <!-- Operational Advisory -->
            <div class="bg-white border border-slate-200/60 shadow-layered p-10 rounded-[3rem] space-y-6">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-slate-300">
                        <i data-lucide="info" class="w-5 h-5"></i>
                    </div>
                    <h4 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic">System Advisory</h4>
                </div>
                <p class="text-[10px] font-outfit font-medium text-saas-text-muted leading-relaxed italic opacity-80">
                    This SKU is currently optimized for high-bandwidth telemetry. Modification to pricing will propagate to the next settlement window for all linked nodes.
                </p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/packages/show.blade.php ENDPATH**/ ?>