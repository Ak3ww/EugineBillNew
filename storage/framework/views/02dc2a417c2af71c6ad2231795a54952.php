<?php $__env->startSection('title', 'Financial Governance: Ledger'); ?>
<?php $__env->startSection('page-title-prefix', 'Billing'); ?>
<?php $__env->startSection('page-title-suffix', 'Ledger'); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <div class="flex items-center gap-6">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-success-emerald shadow-[0_0_8px_rgba(16,185,129,0.4)]"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Settled:</span>
            <span class="text-[11px] font-geist-mono font-bold text-blue-600 leading-none">Rp<?php echo e(number_format($stats['paid_amount'] ?? 0, 0, ',', '.')); ?></span>
        </div>
        <div class="flex items-center gap-2 border-l border-slate-200 pl-6 h-4">
            <span class="w-2 h-2 rounded-full bg-warning-amber shadow-[0_0_8px_rgba(245,158,11,0.4)]"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Awaiting:</span>
            <span class="text-[11px] font-geist-mono font-bold text-danger-rose leading-none">Rp<?php echo e(number_format($stats['unpaid_amount'] ?? 0, 0, ',', '.')); ?></span>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => 'admin.invoices.create','variant' => 'primary','size' => 'sm','class' => 'shadow-glow-indigo px-6 h-9']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'admin.invoices.create','variant' => 'primary','size' => 'sm','class' => 'shadow-glow-indigo px-6 h-9']); ?>
        <i data-lucide="plus-circle" class="w-3.5 h-3.5 mr-2"></i> NEW INVOICE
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

<?php $__env->startSection('content'); ?>
<div class="space-y-6 animate-in fade-in duration-700 p-8">
    
    <!-- 1. Intelligence Filters -->
    <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'border-slate-200 shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-slate-200 shadow-sm']); ?>
        <form method="GET" action="<?php echo e(route('admin.invoices.index')); ?>" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6">
                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Lifecycle Status','name' => 'status']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Lifecycle Status','name' => 'status']); ?>
                    <div class="relative">
                        <select name="status" class="w-full bg-slate-100/60 border border-slate-200/80 rounded-2xl px-5 py-3 text-[13px] font-geist font-bold text-saas-text-heading focus:bg-white focus:border-brand-indigo transition-all outline-none appearance-none">
                            <option value="">ALL PROTOCOLS</option>
                            <option value="paid" <?php echo e(request('status') == 'paid' ? 'selected' : ''); ?>>SETTLED (LUNAS)</option>
                            <option value="unpaid" <?php echo e(request('status') == 'unpaid' ? 'selected' : ''); ?>>PENDING (BELUM BAYAR)</option>
                        </select>
                        <i data-lucide="shield-check" class="absolute right-5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                    </div>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $attributes = $__attributesOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__attributesOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $component = $__componentOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__componentOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Start Horizon','name' => 'date_from']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Start Horizon','name' => 'date_from']); ?>
                    <input type="date" name="date_from" value="<?php echo e(request('date_from')); ?>" class="w-full bg-slate-100/60 border border-slate-200/80 rounded-2xl px-5 py-3 text-[13px] font-geist font-bold text-saas-text-heading focus:bg-white focus:border-brand-indigo transition-all outline-none">
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $attributes = $__attributesOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__attributesOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $component = $__componentOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__componentOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'End Horizon','name' => 'date_to']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'End Horizon','name' => 'date_to']); ?>
                    <input type="date" name="date_to" value="<?php echo e(request('date_to')); ?>" class="w-full bg-slate-100/60 border border-slate-200/80 rounded-2xl px-5 py-3 text-[13px] font-geist font-bold text-saas-text-heading focus:bg-white focus:border-brand-indigo transition-all outline-none">
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $attributes = $__attributesOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__attributesOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $component = $__componentOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__componentOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>

                <div class="flex items-end gap-3 lg:col-span-2">
                    <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['type' => 'submit','variant' => 'primary','class' => 'flex-1 h-12 uppercase tracking-widest text-[10px] font-black']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','variant' => 'primary','class' => 'flex-1 h-12 uppercase tracking-widest text-[10px] font-black']); ?>
                        EXECUTE PROTOCOL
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
                    <a href="<?php echo e(route('admin.invoices.index')); ?>" class="h-12 px-6 bg-slate-100 hover:bg-slate-200 text-slate-500 rounded-2xl flex items-center justify-center transition-all uppercase text-[10px] font-black tracking-widest">
                        RESET
                    </a>
                </div>
            </div>
            
            <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest">Density Controls</span>
                        <select name="per_page" onchange="this.form.submit()" class="bg-transparent border-none text-[11px] font-geist-mono font-black text-brand-indigo focus:ring-0 cursor-pointer p-0">
                            <option value="20" <?php echo e(request('per_page', 20) == 20 ? 'selected' : ''); ?>>20 RECORDS</option>
                            <option value="50" <?php echo e(request('per_page') == 50 ? 'selected' : ''); ?>>50 RECORDS</option>
                            <option value="100" <?php echo e(request('per_page') == 100 ? 'selected' : ''); ?>>100 RECORDS</option>
                        </select>
                    </div>
                </div>
                <p class="text-[9px] font-headings font-bold text-slate-300 uppercase tracking-widest">Financial Ledger Sync-Locked</p>
            </div>
        </form>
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

    <!-- 2. Global Financial Ledger Table -->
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
                <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Lifecycle ID</th>
                <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Subscriber Node</th>
                <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Service Tier</th>
                <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Amount (IDR)</th>
                <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Compliance</th>
                <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Timestamp</th>
                <th class="px-8 py-4 text-right pr-12 text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Governance</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 bg-white">
            <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="group hover:bg-slate-50 transition-all duration-300 border-b border-slate-100/80 last:border-0 hover:shadow-xs">
                <td class="px-8 py-4">
                    <span class="font-geist-mono font-bold text-[13px] text-saas-text-heading group-hover:text-brand-indigo transition-colors uppercase leading-none"><?php echo e($invoice->invoice_number); ?></span>
                </td>
                <td class="px-8 py-4">
                    <div class="flex flex-col gap-0.5">
                        <span class="text-[12px] font-headings font-extrabold text-saas-text-heading group-hover:text-brand-indigo transition-colors uppercase leading-none"><?php echo e($invoice->customer->name); ?></span>
                        <span class="text-[9px] font-geist-mono font-bold text-slate-500 uppercase leading-none mt-1"><?php echo e($invoice->customer->phone); ?></span>
                    </div>
                </td>
                <td class="px-8 py-4">
                    <span class="text-[11px] font-headings font-black text-saas-text-heading uppercase leading-none"><?php echo e($invoice->package->name ?? 'RECONFIGURATION'); ?></span>
                </td>
                <td class="px-8 py-4">
                    <span class="text-[13px] font-geist-mono font-black text-saas-text-heading tracking-tighter leading-none">Rp<?php echo e(number_format($invoice->amount, 0, ',', '.')); ?></span>
                </td>
                <td class="px-8 py-4">
                    <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $invoice->status === 'paid' ? 'success' : 'warning','size' => 'sm','class' => 'font-black uppercase tracking-widest text-[9px] px-2.5 py-1 border-slate-200']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($invoice->status === 'paid' ? 'success' : 'warning'),'size' => 'sm','class' => 'font-black uppercase tracking-widest text-[9px] px-2.5 py-1 border-slate-200']); ?>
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
                </td>
                <td class="px-8 py-4">
                     <span class="text-[11px] font-geist-mono font-bold text-slate-600 leading-none"><?php echo e($invoice->created_at->format('d/m/Y')); ?></span>
                </td>
                <td class="px-8 py-4 pr-12 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="<?php echo e(route('admin.invoices.show', $invoice)); ?>" class="w-8 h-8 bg-white hover:bg-brand-indigo text-slate-400 hover:text-white rounded-lg flex items-center justify-center transition-all border border-slate-200 hover:border-brand-indigo shadow-sm" title="Inspect Ledger">
                            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                        </a>
                        <a href="<?php echo e(route('admin.invoices.print', $invoice)); ?>" target="_blank" class="w-8 h-8 bg-white hover:bg-slate-900 text-slate-400 hover:text-white rounded-lg flex items-center justify-center transition-all border border-slate-200 hover:border-slate-900 shadow-sm" title="Physical Print">
                            <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="px-10 py-32 text-center bg-white">
                        <div class="w-20 h-20 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <i data-lucide="file-x" class="w-10 h-10 text-slate-200"></i>
                        </div>
                        <h3 class="text-sm font-headings font-black text-slate-600 uppercase tracking-widest">No Financial Records Detected</h3>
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

    <!-- 3. Pagination Hub -->
    <?php if($invoices->hasPages()): ?>
    <div class="px-4 pb-12">
        <?php echo e($invoices->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/invoices/index.blade.php ENDPATH**/ ?>