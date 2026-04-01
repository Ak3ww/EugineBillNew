<?php $__env->startSection('title', 'Support Matrix — Eugine Light'); ?>
<?php $__env->startSection('page-title', 'Support_Hub'); ?>

<?php $__env->startSection('customer-content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Matrix -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-montserrat font-black text-brand-indigo uppercase tracking-[0.2em]">Engineering Assurance Engaged</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase leading-none">Support<br><span class="text-brand-indigo">Ticket Matrix</span></h1>
            <p class="text-[11px] font-montserrat font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 leading-none">
                Direct communication nodes with our mission-critical engineering fleet
            </p>
        </div>
        <button onclick="document.getElementById('createTicketModal').classList.remove('hidden')" 
            class="px-12 py-6 bg-brand-indigo text-white rounded-[2.5rem] font-montserrat font-black text-[10px] uppercase tracking-widest shadow-layered-indigo transition-all flex items-center gap-4 hover:scale-105 active:scale-95">
            <i data-lucide="plus" class="w-5 h-5"></i>
            <span>OPEN_NEW_TICKET</span>
        </button>
    </div>

    <!-- Ticket Records Hub -->
    <div class="bg-white border border-slate-200/60 rounded-[3.5rem] overflow-hidden shadow-premium">
        <div class="divide-y divide-slate-100">
            <?php $__empty_1 = true; $__currentLoopData = $tickets ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="p-10 flex flex-col md:flex-row md:items-center justify-between hover:bg-slate-50/50 transition-all group relative overflow-hidden">
                <div class="flex items-start md:items-center gap-10 relative z-10">
                    <div class="w-16 h-16 bg-white border border-slate-200 rounded-[2rem] flex items-center justify-center shrink-0 group-hover:bg-brand-indigo group-hover:text-white group-hover:rotate-6 transition-all duration-500 shadow-sm">
                        <i data-lucide="ticket" class="w-8 h-8"></i>
                    </div>
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center gap-5">
                            <span class="text-[10px] font-plus-jakarta font-black text-slate-400 uppercase tracking-widest leading-none">TRACE_#<?php echo e($ticket->ticket_number); ?></span>
                            <?php
                                $statusVariant = match($ticket->status) {
                                    'open' => 'warning',
                                    'in_progress' => 'brand',
                                    'resolved' => 'success',
                                    'closed' => 'neutral',
                                    default => 'neutral'
                                };
                            ?>
                            <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $statusVariant,'size' => 'sm','class' => 'px-5 !rounded-lg !tracking-widest uppercase']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($statusVariant),'size' => 'sm','class' => 'px-5 !rounded-lg !tracking-widest uppercase']); ?>
                                <?php echo e(str_replace('_', ' ', $ticket->status)); ?>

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
                        <h3 class="text-xl font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase leading-none group-hover:text-brand-indigo transition-colors"><?php echo e($ticket->subject); ?></h3>
                        <div class="flex items-center gap-5 pt-1">
                             <div class="flex items-center gap-2">
                                <i data-lucide="calendar" class="w-4 h-4 text-slate-300"></i>
                                <span class="text-[10px] font-plus-jakarta font-bold text-slate-400 uppercase tracking-widest tabular-nums"><?php echo e($ticket->created_at->format('d M Y')); ?></span>
                             </div>
                             <?php if($ticket->priority == 'high'): ?>
                                <span class="text-[9px] font-montserrat font-black text-danger-rose uppercase tracking-widest flex items-center gap-1.5"><i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i> MISSION_CRITICAL</span>
                             <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="mt-8 md:mt-0 flex items-center justify-end gap-5 relative z-10">
                    <a href="<?php echo e(route('customer.tickets.show', $ticket->id)); ?>" class="px-8 py-4 bg-white border border-slate-200 text-slate-400 font-montserrat font-black text-[9px] uppercase tracking-widest rounded-xl hover:text-brand-indigo hover:border-brand-indigo/30 transition-all shadow-sm">
                        VIEW_TRACE
                    </a>
                </div>
                <i data-lucide="message-square" class="absolute -right-8 -bottom-8 w-40 h-40 text-brand-indigo opacity-[0.02] pointer-events-none group-hover:rotate-0 rotate-12 transition-transform duration-1000"></i>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="py-56 text-center space-y-10 grayscale opacity-60">
                <div class="w-28 h-28 bg-slate-50 rounded-[3rem] flex items-center justify-center mx-auto text-slate-200 border border-slate-100 shadow-inner/soft">
                    <i data-lucide="inbox" class="w-14 h-14"></i>
                </div>
                <div>
                    <h5 class="text-[16px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-widest leading-none">Matrix_Empty</h5>
                    <p class="text-[10px] font-montserrat font-bold text-saas-text-muted mt-3 uppercase tracking-widest">Zero unresolved support packets localized in the registry.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Paginator -->
    <?php if(isset($tickets) && $tickets->hasPages()): ?>
    <div class="pt-8 text-center">
        <?php echo e($tickets->links()); ?>

    </div>
    <?php endif; ?>
</div>

<!-- Rapid Ticket Modal Protocol -->
<div id="createTicketModal" class="hidden fixed inset-0 z-[100] animate-in fade-in duration-500">
    <div class="absolute inset-0 bg-white/60 backdrop-blur-md" onclick="document.getElementById('createTicketModal').classList.add('hidden')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-xl p-8">
        <div class="bg-white rounded-[4rem] shadow-premium p-14 space-y-14 relative overflow-hidden border border-slate-200/60">
            <!-- Brand Accent -->
            <div class="absolute -top-10 -right-10 w-64 h-64 bg-brand-indigo/5 rounded-full blur-3xl"></div>

            <div class="relative z-10 flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter uppercase leading-none">Open_Ticket</h3>
                    <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-2.5 leading-none">Engineering Assurance Pipeline • 24/7</p>
                </div>
                <button onclick="document.getElementById('createTicketModal').classList.add('hidden')" class="w-14 h-14 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-center text-slate-400 hover:text-danger-rose transition-all shadow-sm">
                    <i data-lucide="x" class="w-7 h-7"></i>
                </button>
            </div>

            <form action="<?php echo e(route('customer.support.submit')); ?>" method="POST" class="space-y-10 relative z-10">
                <?php echo csrf_field(); ?>
                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'ISSUE_SUBJECT_TRACE','icon' => 'tag']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'ISSUE_SUBJECT_TRACE','icon' => 'tag']); ?>
                    <input type="text" name="subject" required 
                        class="w-full px-8 py-5 bg-slate-50 border border-slate-200 rounded-2xl focus:border-brand-indigo/50 transition-all font-plus-jakarta font-black text-saas-text-heading placeholder:text-slate-300 text-sm uppercase outline-none"
                        placeholder="SUMMARIZE KENDALA ANDA...">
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

                <div class="grid grid-cols-2 gap-8">
                    <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'DOMAIN_CATEGORY','icon' => 'layers']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'DOMAIN_CATEGORY','icon' => 'layers']); ?>
                        <select name="category" required 
                            class="w-full px-8 py-5 bg-slate-50 border border-slate-200 rounded-2xl focus:border-brand-indigo/50 transition-all font-plus-jakarta font-black text-saas-text-heading text-sm appearance-none uppercase outline-none cursor-pointer">
                            <option value="technical">TECHNICAL_ENGINEERING</option>
                            <option value="billing">FINANCIAL_LEDGER</option>
                            <option value="other">GENERIC_QUERY</option>
                        </select>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'PRIORITY_LEVEL','icon' => 'zap']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'PRIORITY_LEVEL','icon' => 'zap']); ?>
                        <select name="priority" 
                            class="w-full px-8 py-5 bg-slate-50 border border-slate-200 rounded-2xl focus:border-brand-indigo/50 transition-all font-plus-jakarta font-black text-saas-text-heading text-sm appearance-none uppercase outline-none cursor-pointer">
                            <option value="low">LOW_IMPACT</option>
                            <option value="medium" selected>STANDARD_PRIORITY</option>
                            <option value="high">MISSION_CRITICAL</option>
                        </select>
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
                </div>

                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'DETAILED_LOG_MESSAGE','icon' => 'message-square']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'DETAILED_LOG_MESSAGE','icon' => 'message-square']); ?>
                    <textarea name="message" rows="5" required 
                        class="w-full px-8 py-5 bg-slate-50 border border-slate-200 rounded-[2.5rem] focus:border-brand-indigo/50 transition-all font-plus-jakarta font-black text-saas-text-heading placeholder:text-slate-300 text-sm uppercase outline-none resize-none"
                        placeholder="DESCRIBE THE ANOMALY IN DETAIL..."></textarea>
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

                <button type="submit" class="w-full py-8 bg-brand-indigo text-white rounded-[2rem] font-plus-jakarta font-black text-xs uppercase tracking-[0.4em] shadow-layered-indigo transition-all hover:scale-[1.01] active:scale-95 flex items-center justify-center gap-4 group">
                    DISPATCH_TICKET_TRACE <i data-lucide="send" class="w-5 h-5 group-hover:translate-x-2 transition-transform duration-300"></i>
                </button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.customer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/customer/tickets.blade.php ENDPATH**/ ?>