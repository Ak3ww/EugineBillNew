<?php $__env->startSection('title', 'Daily Intelligence Trace'); ?>
<?php $__env->startSection('page-title-prefix', 'Financial'); ?>
<?php $__env->startSection('page-title-suffix', 'Daily Report'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <div class="flex items-center gap-3">
        <form method="GET" class="flex items-center gap-2">
            <div class="relative group">
                <i data-lucide="calendar" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 group-focus-within:text-brand-indigo transition-colors" style="stroke-width: 2.5"></i>
                <input type="date" name="date" value="<?php echo e($date); ?>" 
                       class="pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-[11px] font-plus-jakarta font-black text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all uppercase tracking-wider">
            </div>
            <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['type' => 'submit','variant' => 'brand','size' => 'sm','class' => 'h-10 px-6 shadow-layered-indigo']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','variant' => 'brand','size' => 'sm','class' => 'h-10 px-6 shadow-layered-indigo']); ?>
                <i data-lucide="search" class="w-3.5 h-3.5 mr-2"></i> SEARCH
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
        <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['variant' => 'secondary','size' => 'sm','class' => 'h-10 px-4 border-slate-200 text-slate-600 hover:text-brand-indigo','onclick' => 'window.print()']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'secondary','size' => 'sm','class' => 'h-10 px-4 border-slate-200 text-slate-600 hover:text-brand-indigo','onclick' => 'window.print()']); ?>
            <i data-lucide="printer" class="w-4 h-4 mr-2"></i> PRINT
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
    
    <!-- Report Context Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 px-2">
        <div class="space-y-1">
            <h2 class="text-3xl font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase leading-none">
                <span class="text-brand-indigo">Ledger</span> Snapshot
            </h2>
            <p class="text-[11px] font-montserrat font-bold text-saas-text-muted uppercase tracking-[0.2em]">
                System Log for: <?php echo e(\Carbon\Carbon::parse($date)->translatedFormat('l, d F Y')); ?>

            </p>
        </div>
        
        <div class="flex items-center gap-4 bg-white/50 backdrop-blur-sm border border-slate-100 p-2 rounded-2xl">
            <a href="<?php echo e(route('admin.reports.daily', ['date' => \Carbon\Carbon::parse($date)->subDay()->toDateString()])); ?>" 
               class="p-3 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 transition-all shadow-sm">
                <i data-lucide="chevron-left" class="w-5 h-5"></i>
            </a>
            <div class="px-4 text-center min-w-[120px]">
                <p class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none">Temporal Navigation</p>
            </div>
            <a href="<?php echo e(route('admin.reports.daily', ['date' => \Carbon\Carbon::parse($date)->addDay()->toDateString()])); ?>" 
               class="p-3 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 transition-all shadow-sm">
                <i data-lucide="chevron-right" class="w-5 h-5"></i>
            </a>
        </div>
    </div>

    <!-- Summary Matrix -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Revenue Card -->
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
                    <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mb-1">Total Revenue Trace</p>
                    <div class="flex items-end gap-1">
                        <span class="text-3xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter tabular-nums">Rp<?php echo e(number_format($revenue, 0, ',', '.')); ?></span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-success-emerald/5 border border-success-emerald/10 rounded-xl flex items-center justify-center text-success-emerald group-hover:bg-success-emerald/10 transition-all">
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

        <!-- Invoices Card -->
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
                    <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mb-1">Clearing Completed</p>
                    <h3 class="text-3xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter tabular-nums"><?php echo e($invoicesPaid); ?> <span class="text-sm text-slate-400 font-montserrat">INVOICES</span></h3>
                </div>
                <div class="w-12 h-12 bg-brand-indigo/5 border border-brand-indigo/10 rounded-xl flex items-center justify-center text-brand-indigo group-hover:bg-brand-indigo/10 transition-all">
                    <i data-lucide="file-check" class="w-5 h-5"></i>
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

        <!-- New Customers Card -->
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
                    <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mb-1">Node Activations</p>
                    <h3 class="text-3xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter tabular-nums"><?php echo e($newCustomers); ?> <span class="text-sm text-slate-400 font-montserrat">NEW USERS</span></h3>
                </div>
                <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:bg-brand-indigo/5 group-hover:text-brand-indigo transition-all">
                    <i data-lucide="user-plus" class="w-5 h-5"></i>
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

    <!-- Payment Stream Ledger -->
    <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'border-slate-200 shadow-sm p-0 overflow-hidden']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-slate-200 shadow-sm p-0 overflow-hidden']); ?>
        <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/30">
            <div>
                 <h4 class="text-[12px] font-montserrat font-black text-saas-text-heading uppercase tracking-widest leading-none">Financial Stream: Log</h4>
                 <p class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest mt-2">Verified transaction entries for this temporal window</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-8 py-4 text-left text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Temporal</th>
                        <th class="px-8 py-4 text-left text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Trace ID</th>
                        <th class="px-8 py-4 text-left text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Subscriber Node</th>
                        <th class="px-8 py-4 text-left text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Package Tier</th>
                        <th class="px-8 py-4 text-left text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Value Transfer</th>
                        <th class="px-8 py-4 text-right text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Modality</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50 transition-colors group">
                        <td class="px-8 py-5">
                            <span class="text-[11px] font-plus-jakarta font-black text-slate-400 group-hover:text-brand-indigo transition-colors uppercase tabular-nums">
                                <?php echo e($payment->paid_date?->format('H:i') ?? '--:--'); ?>

                            </span>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-[11px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight">
                                <?php echo e($payment->invoice_number); ?>

                            </span>
                        </td>
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg border border-slate-200 bg-slate-100 flex items-center justify-center text-slate-400 group-hover:text-brand-indigo transition-all">
                                    <i data-lucide="user" class="w-4 h-4"></i>
                                </div>
                                <span class="text-[12px] font-montserrat font-extrabold text-saas-text-heading uppercase group-hover:text-brand-indigo transition-colors">
                                    <?php echo e(Str::limit($payment->customer?->name ?? 'UNKNOWN_NODE', 25)); ?>

                                </span>
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-[10px] font-montserrat font-bold text-slate-500 uppercase tracking-wide">
                                <?php echo e($payment->package?->name ?? 'LEGACY_PLAN'); ?>

                            </span>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-[12px] font-plus-jakarta font-black text-success-emerald tabular-nums">
                                Rp<?php echo e(number_format($payment->amount, 0, ',', '.')); ?>

                            </span>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'secondary','size' => 'sm','class' => 'px-3 py-1 font-black uppercase tracking-widest text-[8px] bg-slate-100 border-slate-200']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'secondary','size' => 'sm','class' => 'px-3 py-1 font-black uppercase tracking-widest text-[8px] bg-slate-100 border-slate-200']); ?>
                                <?php echo e(strtoupper($payment->payment_method ?? 'CASH')); ?>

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
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-8 py-24 text-center">
                            <i data-lucide="inbox" class="w-12 h-12 text-slate-200 mx-auto mb-4"></i>
                            <p class="text-[11px] font-montserrat font-black text-slate-400 uppercase tracking-[0.2em]">Zero Data Flux Detected</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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
<?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/reports/daily.blade.php ENDPATH**/ ?>