<?php $__env->startSection('title', 'Business Intelligence Matrix'); ?>
<?php $__env->startSection('page-title-prefix', 'Business'); ?>
<?php $__env->startSection('page-title-suffix', 'Analytics'); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <div class="flex items-center gap-6">
        <div class="flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-indigo shadow-sm"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Revenue:</span>
            <span class="text-[11px] font-mono font-bold text-saas-text-heading leading-none">Rp<?php echo e(number_format($totalRevenue ?? 0, 0, ',', '.')); ?></span>
        </div>
        <div class="h-4 w-px bg-slate-200"></div>
        <div class="flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-success-emerald"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Active:</span>
            <span class="text-[11px] font-mono font-bold text-saas-text-heading leading-none"><?php echo e(number_format($activeCustomers ?? 0)); ?></span>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <div class="flex items-center gap-3">
        <div class="flex items-center bg-white border border-slate-200 rounded-xl p-0.5 shadow-sm">
            <select id="period" class="bg-transparent border-none text-saas-text-heading font-headings font-black text-[9px] uppercase tracking-widest py-2 px-4 outline-none cursor-pointer hover:bg-slate-50 rounded-lg transition-all">
                <option value="today">Today</option>
                <option value="week">This Week</option>
                <option value="month" selected>This Month</option>
                <option value="year">This Year</option>
            </select>
        </div>
        <div class="w-px h-6 bg-slate-200 mx-1"></div>
        <a href="<?php echo e(route('admin.reports.daily')); ?>" class="px-4 py-2 bg-white border border-slate-200 text-slate-400 rounded-xl text-[9px] font-headings font-black uppercase tracking-widest hover:text-brand-indigo transition-all shadow-sm">Daily</a>
        <a href="<?php echo e(route('admin.reports.monthly')); ?>" class="px-4 py-2 bg-brand-indigo text-white rounded-xl text-[9px] font-headings font-black uppercase tracking-widest shadow-glow-indigo hover:scale-105 transition-all">Monthly</a>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">

    <!-- Executive Summary Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'group']); ?>
            <div class="flex justify-between items-start mb-6">
                <span class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none">Total Revenue</span>
                <div class="w-8 h-8 bg-success-emerald/5 rounded-lg flex items-center justify-center text-success-emerald group-hover:rotate-12 transition-transform">
                    <i data-lucide="trending-up" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="space-y-1">
                <span class="text-2xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter tabular-nums leading-none">Rp <?php echo e(number_format($totalRevenue ?? 0, 0, ',', '.')); ?></span>
                <p class="text-[9px] font-plus-jakarta font-extrabold <?php echo e(($revenueGrowth ?? 0) >= 0 ? 'text-success-emerald' : 'text-danger-rose'); ?> uppercase tracking-widest leading-none pt-2">
                    <?php echo e(($revenueGrowth ?? 0) >= 0 ? '+' : ''); ?><?php echo e($revenueGrowth ?? 0); ?>% vs last period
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

        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'group']); ?>
            <div class="flex justify-between items-start mb-6">
                <span class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none">Active Subscribers</span>
                <div class="w-8 h-8 bg-brand-indigo/5 rounded-lg flex items-center justify-center text-brand-indigo group-hover:rotate-12 transition-transform">
                    <i data-lucide="users" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="space-y-1">
                <span class="text-2xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter tabular-nums leading-none"><?php echo e(number_format($activeCustomers ?? 0)); ?></span>
                <p class="text-[9px] font-plus-jakarta font-extrabold text-brand-indigo uppercase tracking-widest leading-none pt-2">
                    <?php echo e(($customerGrowth ?? 0) >= 0 ? '+' : ''); ?><?php echo e($customerGrowth ?? 0); ?>% net growth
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

        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'group']); ?>
            <div class="flex justify-between items-start mb-6">
                <span class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none">Settled Invoices</span>
                <div class="w-8 h-8 bg-success-emerald/5 rounded-lg flex items-center justify-center text-success-emerald group-hover:rotate-12 transition-transform">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="space-y-1">
                <span class="text-2xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter tabular-nums leading-none"><?php echo e(number_format($paidInvoices ?? 0)); ?></span>
                <p class="text-[9px] font-plus-jakarta font-extrabold text-slate-400 uppercase tracking-widest leading-none pt-2">
                    OF <?php echo e(number_format($totalInvoices ?? 0)); ?> total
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

        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'group']); ?>
            <div class="flex justify-between items-start mb-6">
                <span class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none">Voucher Liquidity</span>
                <div class="w-8 h-8 bg-warning-amber/5 rounded-lg flex items-center justify-center text-warning-amber group-hover:rotate-12 transition-transform">
                    <i data-lucide="ticket" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="space-y-1">
                <span class="text-2xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter tabular-nums leading-none">Rp <?php echo e(number_format($voucherRevenue ?? 0, 0, ',', '.')); ?></span>
                <p class="text-[9px] font-plus-jakarta font-extrabold text-warning-amber uppercase tracking-widest leading-none pt-2">
                    <?php echo e(number_format($voucherSales ?? 0)); ?> vouchers sold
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
    </div>

    <!-- Intelligence Matrix -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        <!-- Revenue Intelligence -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-10 border-slate-200/60 shadow-layered-indigo/5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-10 border-slate-200/60 shadow-layered-indigo/5']); ?>
            <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase mb-10 flex items-center gap-3">
                <i data-lucide="activity" class="w-5 h-5 text-brand-indigo"></i> Revenue Trends
            </h3>
            <div class="h-[350px] relative">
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

        <!-- Growth Analytics -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-10 border-slate-200/60 shadow-layered-indigo/5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-10 border-slate-200/60 shadow-layered-indigo/5']); ?>
            <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase mb-10 flex items-center gap-3">
                <i data-lucide="users" class="w-5 h-5 text-success-emerald"></i> Subscriber Growth
            </h3>
            <div class="h-[350px] relative">
                <canvas id="customerChart"></canvas>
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

    <!-- Asset Allocation & Yield -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-10 border-slate-200/60 shadow-sm/soft']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-10 border-slate-200/60 shadow-sm/soft']); ?>
            <h3 class="text-[11px] font-montserrat font-black text-saas-text-muted tracking-widest uppercase mb-8">Plan Distribution</h3>
            <div class="h-[220px] relative">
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

        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-10 border-slate-200/60 shadow-sm/soft']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-10 border-slate-200/60 shadow-sm/soft']); ?>
            <h3 class="text-[11px] font-montserrat font-black text-saas-text-muted tracking-widest uppercase mb-8">Payment Methods</h3>
            <div class="h-[220px] relative">
                <canvas id="paymentChart"></canvas>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-10 border-slate-200/60 shadow-sm/soft']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-10 border-slate-200/60 shadow-sm/soft']); ?>
            <h3 class="text-[11px] font-montserrat font-black text-saas-text-muted tracking-widest uppercase mb-8">Invoice Status</h3>
            <div class="h-[220px] relative">
                <canvas id="invoiceChart"></canvas>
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

    <!-- Performance Ledger -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 pb-20">
        <!-- High Yield Packages -->
        <div class="bg-white border border-slate-200/60 rounded-[3.5rem] overflow-hidden shadow-layered-indigo/5">
            <div class="p-10 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase">Top Performing Plans</h3>
                <i data-lucide="layout-grid" class="w-5 h-5 text-slate-300"></i>
            </div>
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
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-10 py-5 text-left text-[10px] font-montserrat font-black text-saas-text-muted uppercase tracking-[0.2em]">Plan Name</th>
                        <th class="px-10 py-5 text-left text-[10px] font-montserrat font-black text-saas-text-muted uppercase tracking-[0.2em]">Subscribers</th>
                        <th class="px-10 py-5 text-left text-[10px] font-montserrat font-black text-saas-text-muted uppercase tracking-[0.2em] text-right">Total Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <?php $__empty_1 = true; $__currentLoopData = $topPackages ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                        <td class="px-10 py-6">
                            <div class="flex flex-col">
                                <span class="text-[13px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight"><?php echo e($package->name); ?></span>
                                <span class="text-[9px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-1"><?php echo e($package->speed); ?></span>
                            </div>
                        </td>
                        <td class="px-10 py-6">
                            <span class="text-[12px] font-plus-jakarta font-black text-slate-400 tabular-nums"><?php echo e(number_format($package->customers_count)); ?></span>
                        </td>
                        <td class="px-10 py-6 text-right">
                            <span class="text-[13px] font-plus-jakarta font-black text-success-emerald tabular-nums">Rp <?php echo e(number_format($package->revenue, 0, ',', '.')); ?></span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="3" class="px-10 py-20 text-center text-[10px] font-montserrat font-bold text-slate-300 uppercase">VOID_DATA</td></tr>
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

        <!-- Elite Collectors -->
        <div class="bg-white border border-slate-200/60 rounded-[3.5rem] overflow-hidden shadow-layered-indigo/5">
            <div class="p-10 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase">Top Collectors</h3>
                <i data-lucide="shield-check" class="w-5 h-5 text-success-emerald"></i>
            </div>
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
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-10 py-5 text-left text-[10px] font-montserrat font-black text-saas-text-muted uppercase tracking-[0.2em]">Collector Name</th>
                        <th class="px-10 py-5 text-left text-[10px] font-montserrat font-black text-saas-text-muted uppercase tracking-[0.2em]">Transactions</th>
                        <th class="px-10 py-5 text-left text-[10px] font-montserrat font-black text-saas-text-muted uppercase tracking-[0.2em] text-right">Total Collected</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <?php $__empty_1 = true; $__currentLoopData = $topCollectors ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $collector): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                        <td class="px-10 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-brand-indigo shadow-sm transition-all group-hover:bg-brand-indigo group-hover:text-white group-hover:border-brand-indigo">
                                    <i data-lucide="user" class="w-4 h-4"></i>
                                </div>
                                <span class="text-[13px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight"><?php echo e($collector->name); ?></span>
                            </div>
                        </td>
                        <td class="px-10 py-6">
                            <span class="text-[12px] font-plus-jakarta font-black text-slate-400 tabular-nums"><?php echo e(number_format($collector->collections_count)); ?></span>
                        </td>
                        <td class="px-10 py-6 text-right">
                            <span class="text-[13px] font-plus-jakarta font-black text-success-emerald tabular-nums">Rp <?php echo e(number_format($collector->total_collected, 0, ',', '.')); ?></span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="3" class="px-10 py-20 text-center text-[10px] font-montserrat font-bold text-slate-300 uppercase">VOID_DATA</td></tr>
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
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Chart Globals for Eugine Light Theme
Chart.defaults.color = '#94a3b8';
Chart.defaults.font.family = "'Plus Jakarta Sans', 'Montserrat', sans-serif";
Chart.defaults.font.weight = '700';
Chart.defaults.elements.line.tension = 0.45;

const chartColors = {
    indigo: '#4f46e5',
    emerald: '#10b981',
    rose: '#f43f5e',
    amber: '#f59e0b',
    purple: '#8b5cf6',
    slate: '#f8fafc'
};

// Revenue Intelligence
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const revenueGradient = revenueCtx.createLinearGradient(0, 0, 0, 400);
revenueGradient.addColorStop(0, 'rgba(79, 70, 229, 0.1)');
revenueGradient.addColorStop(1, 'rgba(79, 70, 229, 0)');

new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($revenueLabels ?? ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun']); ?>,
        datasets: [{
            label: 'Revenue',
            data: <?php echo json_encode($revenueData ?? [0, 0, 0, 0, 0, 0]); ?>,
            borderColor: chartColors.indigo,
            backgroundColor: revenueGradient,
            fill: true,
            borderWidth: 4,
            pointRadius: 6,
            pointBackgroundColor: '#ffffff',
            pointBorderColor: chartColors.indigo,
            pointBorderWidth: 3,
            pointHoverRadius: 8,
            pointHoverBackgroundColor: chartColors.indigo,
            pointHoverBorderColor: '#ffffff'
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { 
                grid: { display: false },
                ticks: { padding: 15, font: { size: 10 } }
            },
            y: {
                grid: { color: 'rgba(0, 0, 0, 0.03)', drawBorder: false },
                ticks: {
                    padding: 15,
                    font: { size: 10 },
                    callback: v => 'Rp' + (v >= 1000000 ? (v / 1000000).toFixed(1) + 'M' : (v / 1000).toFixed(0) + 'K')
                }
            }
        }
    }
});

// Node Adoption
const customerCtx = document.getElementById('customerChart').getContext('2d');
new Chart(customerCtx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($customerLabels ?? ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun']); ?>,
        datasets: [{
            label: 'New Subscribers',
            data: <?php echo json_encode($customerData ?? [0, 0, 0, 0, 0, 0]); ?>,
            backgroundColor: chartColors.emerald,
            borderRadius: 12,
            hoverBackgroundColor: chartColors.indigo
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { 
                grid: { display: false },
                ticks: { padding: 15, font: { size: 10 } }
            },
            y: { 
                grid: { color: 'rgba(0, 0, 0, 0.03)', drawBorder: false },
                ticks: { padding: 15, font: { size: 10 } }
            }
        }
    }
});

// Doughnut Charts Minimalist
const doughnutOptions = {
    maintainAspectRatio: false,
    cutout: '82%',
    plugins: {
        legend: { 
            position: 'bottom', 
            labels: { 
                usePointStyle: true,
                boxWidth: 6, 
                padding: 25, 
                font: { size: 10, weight: '800' },
                color: '#475569'
            } 
        }
    }
};

new Chart(document.getElementById('packageChart').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($packageLabels ?? []); ?>,
        datasets: [{
            data: <?php echo json_encode($packageData ?? []); ?>,
            backgroundColor: [chartColors.indigo, chartColors.emerald, chartColors.purple, chartColors.amber, '#94a3b8'],
            borderWidth: 0,
            hoverOffset: 12
        }]
    },
    options: doughnutOptions
});

new Chart(document.getElementById('paymentChart').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($paymentLabels ?? []); ?>,
        datasets: [{
            data: <?php echo json_encode($paymentData ?? []); ?>,
            backgroundColor: [chartColors.emerald, chartColors.indigo, chartColors.purple, chartColors.amber],
            borderWidth: 0,
            hoverOffset: 12
        }]
    },
    options: doughnutOptions
});

new Chart(document.getElementById('invoiceChart').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['SETTLED', 'PENDING', 'OVERDUE'],
        datasets: [{
            data: <?php echo json_encode($invoiceStatusData ?? []); ?>,
            backgroundColor: [chartColors.emerald, chartColors.amber, chartColors.rose],
            borderWidth: 0,
            hoverOffset: 12
        }]
    },
    options: doughnutOptions
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/reports/index.blade.php ENDPATH**/ ?>