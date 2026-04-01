<?php $__env->startSection('page-title', 'Billing Intelligence'); ?>
<?php $__env->startSection('title', 'Fiscal Identity: ' . $invoice->invoice_number); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <div class="flex items-center gap-4">
        <a href="<?php echo e(route('admin.invoices.index')); ?>" class="w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 transition-all shadow-sm group">
            <i data-lucide="chevron-left" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"></i>
        </a>
        <div class="h-4 w-px bg-slate-200"></div>
        <div class="flex flex-col">
            <h1 class="text-[12px] font-headings font-black text-saas-text-heading uppercase tracking-tight leading-none"><?php echo e($invoice->invoice_number); ?></h1>
            <p class="text-[8px] font-headings font-bold text-slate-400 uppercase tracking-widest mt-1">Official Node Settlement</p>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <div class="flex items-center gap-3">
        <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $invoice->status === 'paid' ? 'success' : 'warning','size' => 'sm','class' => 'px-4 py-1.5 font-black uppercase tracking-widest text-[9px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($invoice->status === 'paid' ? 'success' : 'warning'),'size' => 'sm','class' => 'px-4 py-1.5 font-black uppercase tracking-widest text-[9px]']); ?>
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
        <div class="h-4 w-px bg-slate-200 mx-1"></div>
        <a href="<?php echo e(route('admin.invoices.print', $invoice)); ?>" target="_blank" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-saas-text-heading hover:border-slate-400 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Print Invoice">
            <i data-lucide="printer" class="w-4 h-4"></i>
        </a>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-20">
    

    <!-- Main Fiscal Architecture -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Content Nucleus (Left) -->
        <div class="lg:col-span-2 space-y-8">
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
                <!-- Branding Header -->
                <div class="flex justify-between items-start border-b border-slate-100 pb-10 mb-10 px-4 pt-4">
                    <div class="space-y-5">
                        <div class="w-16 h-16 bg-brand-indigo rounded-2xl flex items-center justify-center shadow-layered-indigo">
                             <i data-lucide="zap" class="w-8 h-8 text-white fill-current"></i>
                        </div>
                        <div class="space-y-1">
                            <h2 class="text-2xl font-outfit font-extrabold text-saas-text-heading uppercase italic tracking-tighter leading-none"><?php echo e(companyName()); ?></h2>
                            <p class="text-[10px] font-outfit font-bold text-brand-indigo uppercase tracking-[0.2em] italic opacity-80 leading-none">Enterprise Backbone Protocol</p>
                        </div>
                    </div>
                    <div class="text-right space-y-2">
                        <p class="text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic leading-none">Timestamp Generated</p>
                        <p class="text-lg font-geist font-black text-saas-text-heading tracking-tighter tabular-nums leading-none"><?php echo e($invoice->created_at->format('d M Y')); ?></p>
                    </div>
                </div>

                <!-- Entity Information Matrix -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-12 px-4">
                    <div class="space-y-6">
                        <div class="flex items-center gap-2 border-b border-slate-100 pb-2">
                            <span class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-[0.2em] italic">Debtor Identification</span>
                        </div>
                        <div class="space-y-3">
                            <div class="space-y-0.5">
                                <p class="text-[11px] font-outfit font-bold text-slate-400 uppercase tracking-widest leading-none mb-1">Full Entity Name</p>
                                <p class="text-xl font-outfit font-extrabold text-saas-text-heading uppercase tracking-tight"><?php echo e($invoice->customer->name); ?></p>
                            </div>
                            <div class="flex flex-col gap-1.5 pt-2">
                                <div class="flex items-center gap-2 text-slate-400">
                                    <i data-lucide="smartphone" class="w-3.5 h-3.5" style="stroke-width: 1.5"></i>
                                    <span class="text-[12px] font-geist font-bold text-saas-text-heading tabular-nums"><?php echo e($invoice->customer->phone ?? 'NO_TELEMETRY'); ?></span>
                                </div>
                                <div class="flex items-center gap-2 text-slate-400">
                                    <i data-lucide="mail" class="w-3.5 h-3.5" style="stroke-width: 1.5"></i>
                                    <span class="text-[12px] font-geist font-medium text-saas-text-muted italic truncate leading-none"><?php echo e($invoice->customer->email ?? 'no-email@system.local'); ?></span>
                                </div>
                            </div>
                            <div class="pt-4 mt-4 border-t border-slate-50">
                                <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest leading-none mb-2 italic">Physical Node Address</p>
                                <p class="text-[11px] font-geist font-medium text-saas-text-heading leading-relaxed"><?php echo e($invoice->customer->address); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-6 text-right">
                        <div class="flex items-center justify-end gap-2 border-b border-slate-100 pb-2">
                            <span class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-[0.2em] italic">Fiscal Horizon</span>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <p class="text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest leading-none mb-2">Settlement Boundary</p>
                                <p class="text-2xl font-geist font-black text-warning-amber tabular-nums italic leading-none"><?php echo e($invoice->due_date ? $invoice->due_date->format('d M Y') : 'UNSET'); ?></p>
                            </div>
                            <?php if($invoice->paid_date): ?>
                            <div class="animate-in fade-in slide-in-from-right-2 duration-700">
                                <p class="text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest leading-none mb-2">Confimation Pulse</p>
                                <p class="text-2xl font-geist font-black text-success-emerald tabular-nums italic leading-none"><?php echo e($invoice->paid_date->format('d M Y')); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Ledger Line Items -->
                <div class="bg-slate-50/50 rounded-[2rem] border border-slate-100 overflow-hidden mx-2 mb-2">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-100/50 border-b border-slate-200/60">
                            <tr>
                                <th class="px-8 py-5 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Provisioning Element</th>
                                <th class="px-8 py-5 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">Element Value</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/40">
                            <tr class="group hover:bg-white transition-colors">
                                <td class="px-8 py-10">
                                    <div class="space-y-1.5">
                                        <p class="text-lg font-outfit font-extrabold text-saas-text-heading uppercase tracking-tight leading-none"><?php echo e($invoice->package->name ?? 'RECONFIGURATION'); ?></p>
                                        <div class="flex items-center gap-2">
                                            <span class="px-2 py-0.5 bg-brand-indigo/5 text-brand-indigo text-[9px] font-outfit font-black uppercase tracking-widest rounded-md border border-brand-indigo/10 italic"><?php echo e(ucfirst($invoice->invoice_type)); ?> Tier</span>
                                            <span class="text-[11px] font-geist font-medium text-saas-text-muted italic opacity-60">— <?php echo e($invoice->description ?? 'Recurring network cycle automated provision.'); ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-10 text-right">
                                    <p class="text-xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums leading-none">Rp <?php echo e(number_format($invoice->amount, 0, ',', '.')); ?></p>
                                </td>
                            </tr>
                            <?php if($invoice->tax_amount > 0): ?>
                            <tr class="bg-slate-50/30">
                                <td class="px-8 py-5 text-right text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Governmental Surcharge (Tax)</td>
                                <td class="px-8 py-5 text-right">
                                    <p class="text-[13px] font-geist font-bold text-slate-500 tabular-nums italic">Rp <?php echo e(number_format($invoice->tax_amount, 0, ',', '.')); ?></p>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="bg-brand-indigo/[0.03] border-t border-brand-indigo/10">
                            <tr>
                                <td class="px-8 py-8 text-right">
                                    <span class="text-[11px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.4em] italic leading-none">Gross Node Liability</span>
                                </td>
                                <td class="px-8 py-8 text-right">
                                    <p class="text-3xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums leading-none">Rp <?php echo e(number_format($invoice->total_amount, 0, ',', '.')); ?></p>
                                </td>
                            </tr>
                        </tfoot>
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

        <!-- System Hub Sidebar (Right) -->
        <div class="space-y-8">
            <?php if($invoice->status === 'unpaid'): ?>
            <div class="bg-white border-2 border-brand-indigo/10 p-10 rounded-[2.5rem] shadow-layered text-center group relative overflow-hidden transition-all hover:border-brand-indigo/30">
                <!-- Highlight Ripple -->
                <div class="absolute -right-8 -top-8 w-32 h-32 bg-brand-indigo/[0.03] rounded-full blur-2xl group-hover:bg-brand-indigo/[0.06] transition-all"></div>
                
                <div class="relative space-y-8">
                    <div class="w-16 h-16 bg-brand-indigo/5 text-brand-indigo rounded-3xl flex items-center justify-center mx-auto border border-brand-indigo/10 shadow-sm">
                        <i data-lucide="receipt-text" class="w-8 h-8" style="stroke-width: 1.5"></i>
                    </div>
                    <div class="space-y-3">
                        <h3 class="text-xl font-outfit font-extrabold text-saas-text-heading uppercase tracking-tighter italic leading-none">Pending Receipt</h3>
                        <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-widest leading-relaxed italic opacity-70">Infrastructure is awaiting verification of incoming financial payload.</p>
                    </div>
                    
                    <?php $duitkuEnabled = \App\Models\AppSetting::getValue('duitku_enabled', 'false') === 'true'; ?>
                    <div class="space-y-4 pt-4">
                        <?php if($duitkuEnabled): ?>
                        <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['type' => 'button','@click' => 'openPaymentModal()','variant' => 'brand','size' => 'lg','class' => 'w-full py-5 shadow-layered-indigo']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','@click' => 'openPaymentModal()','variant' => 'brand','size' => 'lg','class' => 'w-full py-5 shadow-layered-indigo']); ?>
                            EXECUTE GATEWAY <i data-lucide="zap" class="w-4 h-4 ml-2" style="stroke-width: 2"></i>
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
                        <?php endif; ?>
                        
                        <form id="pay-invoice-form" action="<?php echo e(route('admin.invoices.pay', $invoice)); ?>" method="POST" class="w-full">
                            <?php echo csrf_field(); ?>
                            <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['type' => 'button','variant' => 'secondary','size' => 'lg','class' => 'w-full py-5 text-[10px] font-bold','@click' => '$dispatch(\'open-confirm\', { 
                                    title: \'Manual Settle?\', 
                                    message: \'Apakah Anda yakin ingin menandai invoice ini sebagai Lunas secara manual? Node status akan segera diperbarui.\',
                                    variant: \'success\',
                                    confirmText: \'Settle Protocol\',
                                    onConfirm: () => document.getElementById(\'pay-invoice-form\').submit() 
                                })']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'secondary','size' => 'lg','class' => 'w-full py-5 text-[10px] font-bold','@click' => '$dispatch(\'open-confirm\', { 
                                    title: \'Manual Settle?\', 
                                    message: \'Apakah Anda yakin ingin menandai invoice ini sebagai Lunas secara manual? Node status akan segera diperbarui.\',
                                    variant: \'success\',
                                    confirmText: \'Settle Protocol\',
                                    onConfirm: () => document.getElementById(\'pay-invoice-form\').submit() 
                                })']); ?>
                                MARK AS SETTLED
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
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Stream Intelligence -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic leading-none">Fiscal Stream</h3>
                    <i data-lucide="activity" class="w-4 h-4 text-slate-300"></i>
                </div>
                
                <div class="space-y-8 relative pl-6">
                    <!-- Line -->
                    <div class="absolute left-[7px] top-2 bottom-2 w-0.5 bg-slate-100"></div>
                    
                    <div class="relative">
                        <div class="absolute -left-[23px] top-1 w-4 h-4 rounded-full bg-white border-4 border-brand-indigo shadow-sm shadow-brand-indigo/30"></div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic leading-none">Node Provisioned</p>
                            <p class="text-[13px] font-geist font-bold text-saas-text-heading tabular-nums leading-none"><?php echo e($invoice->created_at->format('d M Y, H:i')); ?></p>
                        </div>
                    </div>
                    
                    <?php if($invoice->paid_date): ?>
                    <div class="relative animate-in slide-in-from-top-2 duration-500">
                        <div class="absolute -left-[23px] top-1 w-4 h-4 rounded-full bg-white border-4 border-success-emerald shadow-sm shadow-success-emerald/30"></div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic leading-none">Settlement Confirmed</p>
                            <p class="text-[13px] font-geist font-bold text-success-emerald tabular-nums leading-none"><?php echo e($invoice->paid_date->format('d M Y, H:i')); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($invoice->due_date && !$invoice->paid_date): ?>
                    <div class="relative opacity-50 grayscale">
                        <div class="absolute -left-[23px] top-1 w-4 h-4 rounded-full bg-white border-2 border-slate-200"></div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Awaiting Settle Boundary</p>
                            <p class="text-[13px] font-geist font-bold text-slate-400 tabular-nums leading-none"><?php echo e($invoice->due_date->format('d M Y')); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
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

            <!-- Dangerous Zone Protocol -->
            <div class="flex flex-col gap-3">
                <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.invoices.edit', $invoice),'variant' => 'secondary','class' => 'w-full py-4 uppercase text-[10px] tracking-widest font-bold opacity-70 hover:opacity-100 border-dashed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.invoices.edit', $invoice)),'variant' => 'secondary','class' => 'w-full py-4 uppercase text-[10px] tracking-widest font-bold opacity-70 hover:opacity-100 border-dashed']); ?>
                    <i data-lucide="settings-2" class="w-4 h-4 mr-2" style="stroke-width: 1.5"></i> MODIFY PROTOCOL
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
                
               <?php if($invoice->status === 'unpaid'): ?>
                <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['variant' => 'secondary','size' => 'lg','class' => 'w-full py-4 uppercase text-[10px] tracking-widest font-bold opacity-40 hover:opacity-100 text-danger-rose/60 hover:text-danger-rose border-transparent','@click' => '$dispatch(\'open-confirm\', { 
                                    title: \'Void Transaction?\', 
                                    message: \'Apakah Anda yakin ingin membatalkan/menghapus invoice #'.e($invoice->invoice_number).'? Tindakan ini tidak dapat dibatalkan.\',
                                    variant: \'danger\',
                                    confirmText: \'Confirm Void\',
                                    onConfirm: () => {
                                        let form = document.createElement(\'form\');
                                        form.method = \'POST\';
                                        form.action = \''.e(route('admin.invoices.destroy', $invoice)).'\';
                                        form.innerHTML = \'@csrf @method(\'DELETE\')\';
                                        document.body.appendChild(form);
                                        form.submit();
                                    }
                                })']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'secondary','size' => 'lg','class' => 'w-full py-4 uppercase text-[10px] tracking-widest font-bold opacity-40 hover:opacity-100 text-danger-rose/60 hover:text-danger-rose border-transparent','@click' => '$dispatch(\'open-confirm\', { 
                                    title: \'Void Transaction?\', 
                                    message: \'Apakah Anda yakin ingin membatalkan/menghapus invoice #'.e($invoice->invoice_number).'? Tindakan ini tidak dapat dibatalkan.\',
                                    variant: \'danger\',
                                    confirmText: \'Confirm Void\',
                                    onConfirm: () => {
                                        let form = document.createElement(\'form\');
                                        form.method = \'POST\';
                                        form.action = \''.e(route('admin.invoices.destroy', $invoice)).'\';
                                        form.innerHTML = \'@csrf @method(\'DELETE\')\';
                                        document.body.appendChild(form);
                                        form.submit();
                                    }
                                })']); ?>
                    <i data-lucide="trash-2" class="w-4 h-4 mr-2" style="stroke-width: 1.5"></i> VOID TRANSACTION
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
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ================= PREMIUM PAYMENT INTERFACE (DUITKU) ================= -->
<?php if($invoice->status === 'unpaid'): ?>
<div id="paymentModal" 
     class="fixed inset-0 z-[100] flex items-center justify-center p-6 hidden group/modal" 
     x-data="{ active: false }" 
     x-show="active" 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 scale-95"
     x-transition:enter-end="opacity-100 scale-100">
    
    <!-- Light Glass Backdrop -->
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-md" @click="closePaymentModal()"></div>
    
    <div class="relative w-full max-w-2xl bg-white rounded-[3rem] border border-slate-200/60 shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-500">
        <!-- Close Control -->
        <button @click="closePaymentModal()" class="absolute top-8 right-8 w-11 h-11 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-center text-slate-400 hover:text-saas-text-heading transition-all z-10 shadow-sm group/close">
            <i data-lucide="x" class="w-5 h-5 group-hover:rotate-90 transition-transform"></i>
        </button>

        <div class="grid grid-cols-1 md:grid-cols-2">
            <!-- Payload Configuration (Left) -->
            <div class="p-10 bg-slate-50 border-r border-slate-200 flex flex-col justify-between overflow-hidden relative">
                <!-- Decorative BG -->
                <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-brand-indigo/[0.03] rounded-full blur-3xl"></div>
                
                <div class="space-y-10 relative z-10">
                    <div class="w-20 h-20 bg-brand-indigo text-white rounded-[2rem] flex items-center justify-center shadow-layered-indigo">
                         <i data-lucide="wallet" class="w-10 h-10" style="stroke-width: 1.5"></i>
                    </div>
                    <div class="space-y-2">
                        <h3 class="text-3xl font-outfit font-extrabold text-saas-text-heading italic tracking-tighter uppercase leading-[0.9]">Gateway<br>Coupling</h3>
                        <p class="text-[11px] font-outfit font-bold text-brand-indigo uppercase tracking-[0.3em] mt-3 italic leading-none opacity-80">Secure Fiscal Interface</p>
                    </div>
                </div>

                <div class="space-y-8 relative z-10 pt-10">
                    <div class="p-8 bg-white/80 backdrop-blur-md rounded-[2.5rem] border border-slate-200 shadow-sm relative group/val overflow-hidden">
                        <p class="text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest mb-2 italic">Settlement Payload</p>
                        <p class="text-3xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums leading-none">Rp <?php echo e(number_format($invoice->total_amount, 0, ',', '.')); ?></p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-1.5 h-1.5 rounded-full bg-success-emerald animate-pulse"></div>
                        <p class="text-[10px] font-outfit font-bold text-saas-text-muted uppercase tracking-widest leading-relaxed italic">Encryption Protocol: AES-256</p>
                    </div>
                </div>
            </div>

            <!-- Protocol Implementation (Right) -->
            <div class="p-10 h-[640px] overflow-y-auto custom-scrollbar bg-white">
                <div id="paymentMethods" class="space-y-12">
                    <!-- Global E-Wallet -->
                    <div class="space-y-5">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <h4 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic flex items-center gap-2">
                                <i data-lucide="qr-code" class="w-4 h-4 text-brand-indigo"></i> Universal E-Channel
                            </h4>
                            <span class="text-[9px] font-outfit font-bold text-slate-300 uppercase tracking-widest italic font-tabular">AUTO_CONFIRM</span>
                        </div>
                        <button onclick="selectPayment('SP')" class="w-full flex items-center p-6 bg-slate-50 border border-slate-100 rounded-[2.5rem] hover:border-brand-indigo/30 hover:bg-white hover:shadow-layered transition-all group/opt">
                            <div class="w-14 h-14 bg-white shadow-sm border border-slate-100 text-brand-indigo rounded-2xl flex items-center justify-center mr-6 group-hover/opt:bg-brand-indigo group-hover/opt:text-white transition-all">
                                <i data-lucide="scan" class="w-7 h-7" style="stroke-width: 1.5"></i>
                            </div>
                            <div class="text-left flex-1">
                                <p class="text-[14px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-tight leading-none">QRIS PROTOCOL</p>
                                <p class="text-[10px] font-geist font-medium text-saas-text-muted mt-2 italic leading-none">GOPAY, OVO, DANA, BCA</p>
                            </div>
                            <i data-lucide="chevron-right" class="w-5 h-5 text-slate-200 group-hover/opt:text-brand-indigo group-hover/opt:translate-x-1 transition-all"></i>
                        </button>
                    </div>

                    <!-- Virtual Channels -->
                    <div class="space-y-5">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <h4 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic flex items-center gap-2">
                                <i data-lucide="network" class="w-4 h-4 text-brand-indigo"></i> Virtual Node Transfer
                            </h4>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <?php $__currentLoopData = [['BC', 'BCA'], ['M2', 'MANDIRI'], ['I1', 'BNI'], ['BR', 'BRI'], ['BT', 'PERMATA'], ['B1', 'CIMB']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button onclick="selectPayment('<?php echo e($bank[0]); ?>')" class="flex flex-col items-center p-6 bg-slate-50 border border-slate-100 rounded-[2rem] hover:border-brand-indigo/30 hover:bg-white hover:shadow-layered transition-all group/bank">
                                <span class="text-[14px] font-outfit font-black text-saas-text-heading group-hover/bank:text-brand-indigo transition-colors leading-none"><?php echo e($bank[1]); ?></span>
                                <span class="text-[9px] font-outfit font-extrabold text-slate-300 uppercase mt-3 italic leading-none tracking-widest">S_VA CHANNEL</span>
                            </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <!-- Physical Terminal -->
                    <div class="space-y-5 pb-10">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <h4 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic flex items-center gap-2">
                                <i data-lucide="shopping-basket" class="w-4 h-4 text-brand-indigo"></i> Physical Outlet Hubs
                            </h4>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <button onclick="selectPayment('IR')" class="flex flex-col items-center gap-3 p-6 bg-slate-50 border border-slate-100 rounded-[2rem] hover:border-brand-indigo/30 hover:bg-white hover:shadow-layered transition-all group/retail">
                                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-slate-400 group-hover/retail:text-red-500 transition-colors shadow-sm"><i data-lucide="store" class="w-5 h-5"></i></div>
                                <span class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase italic leading-none">Indomaret</span>
                            </button>
                            <button onclick="selectPayment('A1')" class="flex flex-col items-center gap-3 p-6 bg-slate-50 border border-slate-100 rounded-[2rem] hover:border-brand-indigo/30 hover:bg-white hover:shadow-layered transition-all group/retail">
                                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-slate-400 group-hover/retail:text-blue-500 transition-colors shadow-sm"><i data-lucide="shopping-cart" class="w-5 h-5"></i></div>
                                <span class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase italic leading-none">Alfamart</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Active Link Handshaking -->
                <div id="paymentLoading" class="hidden h-full flex flex-col items-center justify-center space-y-8 animate-in zoom-in duration-500">
                    <div class="relative">
                        <div class="w-24 h-24 border-4 border-slate-50 border-t-brand-indigo rounded-full animate-spin"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i data-lucide="globe" class="w-10 h-10 text-brand-indigo animate-pulse"></i>
                        </div>
                    </div>
                    <div class="text-center space-y-3">
                        <h4 class="text-2xl font-outfit font-extrabold text-saas-text-heading uppercase tracking-tighter italic leading-none">Protocol Coupling</h4>
                        <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] italic opacity-60">Initializing encrypted payment stream...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php $__env->startPush('scripts'); ?>
<script>
function openPaymentModal() {
    const modal = document.getElementById('paymentModal');
    modal.classList.remove('hidden');
    // Ensure lucide icons are rendered in modal
    if (typeof lucide !== 'undefined') lucide.createIcons();
}

function closePaymentModal() {
    document.getElementById('paymentModal').classList.add('hidden');
}

function selectPayment(method) {
    const methods = document.getElementById('paymentMethods');
    const loading = document.getElementById('paymentLoading');
    
    methods.classList.add('hidden');
    loading.classList.remove('hidden');
    
    if (typeof lucide !== 'undefined') lucide.createIcons();

    fetch('<?php echo e(route("admin.duitku.create-payment", $invoice->id)); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
        },
        body: JSON.stringify({
            payment_method: method
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.payment_url) {
            window.location.href = data.payment_url;
        } else {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: { message: 'Protocol Error: ' + (data.message || 'Gateway Timeout'), type: 'danger' }
            }));
            methods.classList.remove('hidden');
            loading.classList.add('hidden');
        }
    })
    .catch(error => {
        console.error('Transmission Error:', error);
        window.dispatchEvent(new CustomEvent('toast', {
            detail: { message: 'Connection Error: Linked Handshake Failed', type: 'danger' }
        }));
        methods.classList.remove('hidden');
        loading.classList.add('hidden');
    });
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closePaymentModal();
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/invoices/show.blade.php ENDPATH**/ ?>