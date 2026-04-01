<?php $__env->startSection('title', __('messages.dash_title')); ?>
<?php $__env->startSection('page-title-prefix', __('messages.dash_subtitle')); ?>
<?php $__env->startSection('page-title-suffix', ''); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <div class="flex items-center gap-6">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-success-emerald shadow-[0_0_8px_rgba(16,185,129,0.4)]"></span>
            <span class="text-[10px] font-sora font-black text-slate-500 uppercase tracking-widest leading-none"><?php echo e(__('messages.stat_active_nodes')); ?>:</span>
            <span class="text-[11px] font-geist-mono font-bold text-blue-600 leading-none"><?php echo e($stats['active_customers']); ?>/<?php echo e($stats['total_customers']); ?></span>
        </div>
        <div class="flex items-center gap-2 border-l border-slate-200 pl-6 h-4">
            <span class="w-2 h-2 rounded-full bg-blue-600 shadow-[0_0_8px_rgba(37,99,235,0.4)]"></span>
            <span class="text-[10px] font-sora font-black text-slate-500 uppercase tracking-widest leading-none">Revenue:</span>
            <span class="text-[11px] font-geist-mono font-bold text-success-emerald leading-none">Rp<?php echo e(number_format($stats['total_revenue'] / 1000000, 1, ',', '.')); ?>M</span>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <div class="flex items-center gap-3">
        <div class="hidden xl:flex items-center gap-2 px-4 py-2 bg-slate-100 rounded-xl border border-slate-200">
            <i data-lucide="calendar" class="w-3.5 h-3.5 text-brand-indigo"></i>
            <span class="text-[10px] font-sora font-black text-slate-500 uppercase tracking-widest"><?php echo e(now()->format('d M Y')); ?></span>
        </div>
        <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['variant' => 'secondary','size' => 'sm','class' => 'h-9 px-6 bg-white border-slate-200 text-slate-600 hover:text-brand-indigo hover:border-brand-indigo/30 shadow-sm font-black uppercase tracking-widest text-[9px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'secondary','size' => 'sm','class' => 'h-9 px-6 bg-white border-slate-200 text-slate-600 hover:text-brand-indigo hover:border-brand-indigo/30 shadow-sm font-black uppercase tracking-widest text-[9px]']); ?>
            <i data-lucide="download" class="w-3.5 h-3.5 mr-2"></i> <?php echo e(__('messages.all_status')); ?>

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
<div class="space-y-8 animate-in fade-in duration-700 p-8">
    
    <!-- Stats Matrix -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Customers -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'border-slate-200 shadow-sm group hover:border-brand-indigo/30 transition-all']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-slate-200 shadow-sm group hover:border-brand-indigo/30 transition-all']); ?>
            <div class="flex justify-between items-start">
                <div class="space-y-3">
                    <p class="text-[10px] font-sora font-bold text-slate-400 uppercase tracking-widest mb-1"><?php echo e(__('messages.stat_total_subscribers')); ?></p>
                    <h3 class="text-4xl font-geist-mono font-black text-saas-text-heading tracking-tighter tabular-nums group-hover:text-brand-indigo transition-colors"><?php echo e($stats['total_customers']); ?></h3>
                    <div class="flex items-center gap-2">
                         <span class="w-1.5 h-1.5 rounded-full bg-success-emerald animate-pulse"></span>
                         <span class="text-[10px] font-sora font-black text-success-emerald uppercase tracking-widest"><?php echo e($stats['active_customers']); ?> <?php echo e(__('messages.stat_active_nodes')); ?></span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:bg-brand-indigo/5 group-hover:text-brand-indigo group-hover:border-brand-indigo/10 transition-all">
                    <i data-lucide="users" class="w-5 h-5"></i>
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

        <!-- Revenue -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'border-slate-200 shadow-sm group hover:border-success-emerald/30 transition-all']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-slate-200 shadow-sm group hover:border-success-emerald/30 transition-all']); ?>
            <div class="flex justify-between items-start">
                <div class="space-y-3">
                    <p class="text-[10px] font-sora font-bold text-slate-400 uppercase tracking-widest mb-1"><?php echo e(__('messages.stat_gross_revenue')); ?></p>
                    <div class="flex items-end gap-1">
                        <span class="text-3xl font-geist-mono font-black text-saas-text-heading tracking-tighter tabular-nums">Rp<?php echo e(number_format($stats['total_revenue'] / 1000000, 1, ',', '.')); ?></span>
                        <span class="text-xs font-black text-slate-400 mb-1 uppercase font-sora">M</span>
                    </div>
                    <div class="flex items-center gap-2">
                         <i data-lucide="trending-up" class="w-3.5 h-3.5 text-success-emerald"></i>
                         <span class="text-[10px] font-sora font-black text-slate-500 uppercase tracking-widest"><?php echo e(__('messages.stat_monthly_stretch')); ?></span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:bg-success-emerald/5 group-hover:text-success-emerald group-hover:border-success-emerald/10 transition-all">
                    <i data-lucide="banknote" class="w-5 h-5"></i>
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

        <!-- Arrears -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'border-slate-200 shadow-sm group hover:border-danger-rose/30 transition-all']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-slate-200 shadow-sm group hover:border-danger-rose/30 transition-all']); ?>
            <div class="flex justify-between items-start">
                <div class="space-y-3">
                    <p class="text-[10px] font-sora font-bold text-slate-400 uppercase tracking-widest mb-1"><?php echo e(__('messages.stat_receivables')); ?></p>
                    <div class="flex items-end gap-1">
                        <span class="text-3xl font-geist-mono font-black text-saas-text-heading tracking-tighter tabular-nums">Rp<?php echo e(number_format($stats['pending_revenue'] / 1000000, 1, ',', '.')); ?></span>
                        <span class="text-xs font-black text-slate-400 mb-1 uppercase font-sora">M</span>
                    </div>
                    <div class="flex items-center gap-2">
                         <i data-lucide="alert-circle" class="w-3.5 h-3.5 text-danger-rose"></i>
                         <span class="text-[10px] font-sora font-black text-danger-rose uppercase tracking-widest"><?php echo e($stats['unpaid_invoices']); ?> <?php echo e(__('messages.stat_pending_invoices')); ?></span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:bg-danger-rose/5 group-hover:text-danger-rose group-hover:border-danger-rose/10 transition-all">
                    <i data-lucide="clock" class="w-5 h-5"></i>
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

        <!-- Service Profiles -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'border-slate-200 shadow-sm group hover:border-brand-indigo/30 transition-all']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-slate-200 shadow-sm group hover:border-brand-indigo/30 transition-all']); ?>
            <div class="flex justify-between items-start">
                <div class="space-y-3">
                    <p class="text-[10px] font-sora font-bold text-slate-400 uppercase tracking-widest mb-1"><?php echo e(__('messages.stat_service_mix')); ?></p>
                    <h3 class="text-4xl font-geist-mono font-black text-saas-text-heading tracking-tighter tabular-nums group-hover:text-brand-indigo transition-colors"><?php echo e($stats['total_packages']); ?></h3>
                    <div class="flex items-center gap-2">
                         <i data-lucide="layers" class="w-3.5 h-3.5 text-slate-400"></i>
                         <span class="text-[10px] font-sora font-black text-slate-400 uppercase tracking-widest"><?php echo e(__('messages.stat_active_portfolio')); ?></span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:bg-brand-indigo/5 group-hover:text-brand-indigo group-hover:border-brand-indigo/10 transition-all">
                    <i data-lucide="package" class="w-5 h-5"></i>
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
    </div>

    <!-- Analytics Architecture -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Revenue Intelligence -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'lg:col-span-2 border-slate-200 shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'lg:col-span-2 border-slate-200 shadow-sm']); ?>
            <div class="flex items-center justify-between mb-10">
                <div>
                     <h4 class="text-[15px] font-sora font-black text-saas-text-heading uppercase tracking-tight"><?php echo e(__('messages.chart_revenue_trace')); ?></h4>
                     <p class="text-[10px] font-sora font-bold text-slate-400 uppercase tracking-widest mt-1"><?php echo e(__('messages.chart_trajectory')); ?></p>
                </div>
                <div class="flex items-center gap-4">
                     <div class="flex items-center gap-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-brand-indigo"></div>
                        <span class="text-[10px] font-sora font-black text-slate-500 uppercase tracking-widest">Gross Revenue</span>
                     </div>
                </div>
            </div>
            <div class="h-[350px]">
                <canvas id="revenueChart"></canvas>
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

        <!-- Package Mix -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'lg:col-span-1 flex flex-col border-slate-200 shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'lg:col-span-1 flex flex-col border-slate-200 shadow-sm']); ?>
            <div class="mb-10 text-center">
                 <h4 class="text-[15px] font-sora font-black text-saas-text-heading uppercase tracking-tight"><?php echo e(__('messages.chart_network_mix')); ?></h4>
                 <p class="text-[10px] font-sora font-bold text-slate-400 uppercase tracking-widest mt-1"><?php echo e(__('messages.stat_service_mix')); ?></p>
            </div>
            <div class="flex-1 min-h-[300px] flex items-center justify-center">
                <canvas id="packageChart"></canvas>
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

    <!-- Dynamic Activity Feed -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
        <!-- Recent Intelligence -->
        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden flex flex-col">
            <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/30">
                <div>
                     <h4 class="text-[12px] font-sora font-black text-saas-text-heading uppercase tracking-widest leading-none"><?php echo e(__('messages.list_recent_cashflow')); ?></h4>
                     <p class="text-[9px] font-sora font-black text-slate-400 uppercase tracking-widest mt-2"><?php echo e(__('messages.list_ledger_entries')); ?></p>
                </div>
            </div>
            <div class="divide-y divide-slate-100 overflow-y-auto no-scrollbar" style="max-height: 480px;">
                <?php $__empty_1 = true; $__currentLoopData = $recent_invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="px-8 py-5 flex items-center justify-between hover:bg-slate-50 transition-all group cursor-pointer border-b border-slate-50 last:border-0" onclick="window.location='<?php echo e(route('admin.invoices.show', $invoice)); ?>'">
                        <div class="flex items-center gap-5">
                            <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 border transition-all shadow-sm <?php echo e($invoice->status === 'paid' ? 'bg-success-emerald/5 text-success-emerald border-success-emerald/10' : 'bg-warning-amber/5 text-warning-amber border-warning-amber/10'); ?> group-hover:scale-105">
                                <i data-lucide="<?php echo e($invoice->status === 'paid' ? 'shield-check' : 'activity'); ?>" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="font-manrope font-extrabold text-[13px] text-saas-text-heading uppercase tracking-tight group-hover:text-brand-indigo transition-colors"><?php echo e(Str::limit($invoice->customer->name, 20)); ?></p>
                                <p class="text-[9px] text-slate-400 font-geist-mono font-bold uppercase tracking-widest mt-1"><?php echo e($invoice->invoice_number); ?></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-geist-mono font-black text-[13px] text-saas-text-heading tracking-tight tabular-nums">Rp<?php echo e(number_format($invoice->amount, 0, ',', '.')); ?></p>
                            <div class="mt-1.5 flex justify-end">
                                <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $invoice->status === 'paid' ? 'success' : 'warning','size' => 'sm','class' => 'font-black uppercase tracking-widest text-[8px] px-2 py-0.5 border-slate-200']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($invoice->status === 'paid' ? 'success' : 'warning'),'size' => 'sm','class' => 'font-black uppercase tracking-widest text-[8px] px-2 py-0.5 border-slate-200']); ?>
                                    <?php echo e(strtoupper($invoice->status)); ?>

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
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="py-20 text-center">
                         <i data-lucide="inbox" class="w-10 h-10 text-slate-200 mx-auto mb-4"></i>
                         <p class="text-[10px] font-sora font-black text-slate-400 uppercase tracking-widest"><?php echo e(__('messages.no_data')); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- New Deployments -->
        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden flex flex-col">
            <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/30">
                <div>
                     <h4 class="text-[12px] font-sora font-black text-saas-text-heading uppercase tracking-widest leading-none"><?php echo e(__('messages.list_activation_logs')); ?></h4>
                     <p class="text-[9px] font-sora font-black text-slate-400 uppercase tracking-widest mt-2"><?php echo e(__('messages.list_new_deployments')); ?></p>
                </div>
            </div>
            <div class="divide-y divide-slate-100 overflow-y-auto no-scrollbar" style="max-height: 480px;">
                <?php $__empty_1 = true; $__currentLoopData = $recent_customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="px-8 py-5 flex items-center justify-between hover:bg-slate-50 transition-all group cursor-pointer border-b border-slate-50 last:border-0" onclick="window.location='<?php echo e(route('admin.customers.show', $customer)); ?>'">
                        <div class="flex items-center gap-5">
                            <div class="h-11 w-11 rounded-xl flex items-center justify-center border border-slate-200 shadow-sm overflow-hidden group-hover:scale-105 transition-transform bg-slate-100">
                                <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($customer->name)); ?>&background=f1f5f9&color=4f46e5&size=100&bold=true" class="w-full h-full object-cover rounded-lg">
                            </div>
                            <div>
                                <p class="font-manrope font-extrabold text-[13px] text-saas-text-heading uppercase tracking-tight group-hover:text-brand-indigo transition-colors"><?php echo e(Str::limit($customer->name, 20)); ?></p>
                                <p class="text-[9px] text-slate-400 font-geist-mono font-bold tracking-widest mt-1 uppercase"><?php echo e($customer->phone); ?></p>
                            </div>
                        </div>
                        <div class="text-right">
                             <div class="flex items-center gap-2 justify-end mb-1.5">
                                <span class="text-[9px] font-sora font-black text-brand-indigo uppercase tracking-widest leading-none"><?php echo e(Str::limit($customer->package->name ?? 'BASE_PLAN', 12)); ?></span>
                             </div>
                             <div class="flex justify-end">
                                <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $customer->status === 'active' ? 'success' : 'secondary','size' => 'sm','class' => 'font-black uppercase tracking-widest text-[8px] px-2 py-0.5 border-slate-200']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($customer->status === 'active' ? 'success' : 'secondary'),'size' => 'sm','class' => 'font-black uppercase tracking-widest text-[8px] px-2 py-0.5 border-slate-200']); ?>
                                    <?php echo e(strtoupper($customer->status)); ?>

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
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="py-20 text-center">
                         <i data-lucide="users-2" class="w-10 h-10 text-slate-200 mx-auto mb-4"></i>
                         <p class="text-[10px] font-sora font-black text-slate-400 uppercase tracking-widest"><?php echo e(__('messages.no_data')); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    const CHART_PALETTE = {
        primary: '#4f46e5',
        primaryLite: 'rgba(79, 70, 229, 0.1)',
        primaryFaint: 'rgba(79, 70, 229, 0.02)',
        success: '#10b981',
        danger: '#f43f5e',
        muted: '#94a3b8',
        border: '#f1f5f9'
    };

    Chart.defaults.font.family = "'Manrope', 'Sora', sans-serif";
    Chart.defaults.font.size = 10;
    Chart.defaults.color = '#64748b';
    Chart.defaults.plugins.tooltip.backgroundColor = '#1e293b';
    Chart.defaults.plugins.tooltip.titleFont = { size: 12, weight: '800' };
    Chart.defaults.plugins.tooltip.padding = 16;
    Chart.defaults.plugins.tooltip.cornerRadius = 12;

    // 1. Revenue Stream Trajectory
    const revCtx = document.getElementById('revenueChart').getContext('2d');
    const revGrad = revCtx.createLinearGradient(0, 0, 0, 350);
    revGrad.addColorStop(0, CHART_PALETTE.primaryLite);
    revGrad.addColorStop(1, 'rgba(255, 255, 255, 0)');

    new Chart(revCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($months, 15, 512) ?>,
            datasets: [{
                label: 'Gross Revenue',
                data: <?php echo json_encode($revenueData, 15, 512) ?>,
                borderColor: CHART_PALETTE.primary,
                backgroundColor: revGrad,
                borderWidth: 4,
                tension: 0.4,
                fill: true,
                pointRadius: 0,
                pointHoverRadius: 6,
                pointHoverBackgroundColor: CHART_PALETTE.primary,
                pointHoverBorderColor: '#fff',
                pointHoverBorderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            interaction: { intersect: false, mode: 'index' },
            scales: {
                y: { 
                    grid: { color: CHART_PALETTE.border, drawBorder: false }, 
                    border: { display: false },
                    ticks: { callback: v => 'Rp' + (v/1000000).toFixed(1) + 'M', padding: 12, font: { family: 'Geist Mono', weight: '700' } } 
                },
                x: { grid: { display: false }, border: { display: false }, ticks: { padding: 12, font: { weight: '800' } } }
            }
        }
    });

    // 2. Package Distribution Mix
    new Chart(document.getElementById('packageChart'), {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($packageStats->pluck('name'), 15, 512) ?>,
            datasets: [{
                data: <?php echo json_encode($packageStats->pluck('customers_count'), 15, 512) ?>,
                backgroundColor: [CHART_PALETTE.primary, '#6366f1', '#818cf8', '#a5b4fc', '#c7d2fe', '#e2e8f0'],
                borderWidth: 0,
                hoverOffset: 20
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '80%',
            plugins: { 
                legend: { 
                    position: 'bottom', 
                    labels: { boxWidth: 6, boxHeight: 6, padding: 30, usePointStyle: true, font: { weight: '800', size: 9 } } 
                } 
            }
        }
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>