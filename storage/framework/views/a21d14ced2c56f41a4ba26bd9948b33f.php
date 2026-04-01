<?php $__env->startSection('title', 'Assurance Matrix — Eugine Light'); ?>
<?php $__env->startSection('page-title', 'Engineering_Gateway'); ?>

<?php $__env->startSection('customer-content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Matrix -->
    <div class="px-2 space-y-4">
        <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
            <span class="text-[10px] font-montserrat font-black text-brand-indigo uppercase tracking-[0.2em]">Operational Support Layer Active</span>
        </div>
        <h1 class="text-4xl font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase leading-none">Assurance<br><span class="text-brand-indigo">& Engineering Hub</span></h1>
        <p class="text-[11px] font-montserrat font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 leading-none">Real-time technical intervention and mission-critical support nodes</p>
    </div>

    <!-- Rapid Response Channels -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white border border-slate-200/60 p-10 rounded-[3.5rem] shadow-premium group cursor-pointer hover:border-success-emerald/20 transition-all transition-transform hover:-translate-y-2 duration-500" onclick="window.open('https://wa.me/<?php echo e(companyPhone()); ?>', '_blank')">
            <div class="flex items-center gap-10 relative overflow-hidden">
                <div class="w-20 h-20 bg-success-emerald/5 text-success-emerald rounded-3xl flex items-center justify-center border border-success-emerald/10 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500 shadow-sm">
                    <i data-lucide="message-circle" class="w-10 h-10"></i>
                </div>
                <div class="relative z-10">
                    <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-[0.4em] mb-3 leading-none">WHATSAPP_ADMIN_NODE</p>
                    <p class="text-2xl font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase tabular-nums leading-none"><?php echo e(companyPhone()); ?></p>
                    <div class="flex items-center gap-3 mt-5">
                        <span class="w-2.5 h-2.5 bg-success-emerald rounded-full animate-pulse shadow-glow-emerald"></span>
                        <p class="text-[9px] text-success-emerald font-montserrat font-black uppercase tracking-widest leading-none">NODE_SYNCHRONIZED_ONLINE</p>
                    </div>
                </div>
                <i data-lucide="message-circle" class="absolute -right-12 -bottom-12 w-40 h-40 text-success-emerald opacity-[0.02] pointer-events-none"></i>
            </div>
        </div>

        <div class="bg-white border border-slate-200/60 p-10 rounded-[3.5rem] shadow-premium group cursor-pointer hover:border-brand-indigo/20 transition-all transition-transform hover:-translate-y-2 duration-500" onclick="window.location.href='tel:<?php echo e(companyPhone()); ?>'">
            <div class="flex items-center gap-10 relative overflow-hidden">
                <div class="w-20 h-20 bg-brand-indigo/5 text-brand-indigo rounded-3xl flex items-center justify-center border border-brand-indigo/10 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500 shadow-sm">
                    <i data-lucide="phone-forwarded" class="w-10 h-10"></i>
                </div>
                <div class="relative z-10">
                    <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-[0.4em] mb-3 leading-none">CALL_CENTER_UPLINK</p>
                    <p class="text-2xl font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase leading-none">EMERGENCY_SUPPORT</p>
                    <p class="text-[9px] text-slate-400 font-montserrat font-black uppercase tracking-widest mt-5 leading-none">24/7 MISSION_CRITICAL_ONLY</p>
                </div>
                <i data-lucide="phone" class="absolute -right-12 -bottom-12 w-40 h-40 text-brand-indigo opacity-[0.02] pointer-events-none"></i>
            </div>
        </div>
    </div>

    <!-- Assurance Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- Ticket Injection Interface -->
        <div class="lg:col-span-2 space-y-8 animate-in" style="animation-delay: 0.1s">
            <div class="bg-white border border-slate-200/60 rounded-[3.5rem] p-10 lg:p-14 shadow-premium group relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-48 h-48 bg-brand-indigo/5 rounded-full blur-3xl group-hover:bg-brand-indigo/10 transition-all duration-700"></div>

                <div class="flex items-center gap-6 mb-12">
                    <div class="w-12 h-12 bg-brand-indigo/5 border border-brand-indigo/10 text-brand-indigo rounded-2xl flex items-center justify-center shadow-inner/soft group-hover:rotate-12 transition-transform duration-500">
                        <i data-lucide="send" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight">Inject_Support_Packet</h3>
                        <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-1.5 leading-none">Report technical anomalies or provisioning disputes</p>
                    </div>
                </div>

                <form action="<?php echo e(route('customer.support.submit')); ?>" method="POST" class="space-y-12 relative z-10">
                    <?php echo csrf_field(); ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'ANOMALY_SUBJECT','icon' => 'alert-circle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'ANOMALY_SUBJECT','icon' => 'alert-circle']); ?>
                            <input type="text" name="subject" required
                                class="w-full px-8 py-5 bg-slate-50 border border-slate-200 rounded-2xl focus:border-brand-indigo/50 transition-all font-plus-jakarta font-black text-saas-text-heading placeholder:text-slate-300 text-sm uppercase outline-none"
                                placeholder="E.G. THROUGHPUT_DEGRADATION">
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'TRIAGE_CATEGORY','icon' => 'layers']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'TRIAGE_CATEGORY','icon' => 'layers']); ?>
                            <select name="category" required
                                class="w-full px-8 py-5 bg-slate-50 border border-slate-200 rounded-2xl focus:border-brand-indigo/50 transition-all font-plus-jakarta font-black text-saas-text-heading text-sm appearance-none outline-none uppercase cursor-pointer">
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
                        <textarea name="message" rows="6" required
                            class="w-full px-8 py-5 bg-slate-50 border border-slate-200 rounded-[2.5rem] focus:border-brand-indigo/50 transition-all font-plus-jakarta font-black text-saas-text-heading placeholder:text-slate-300 text-sm uppercase outline-none resize-none"
                            placeholder="Describe the service anomaly in detail for our engineers..."></textarea>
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
                        DISPATCH_TO_ENGINEERING <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-3 transition-transform duration-300"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Intelligence Hub (FAQ) -->
        <div class="space-y-8 animate-in" style="animation-delay: 0.2s">
            <div class="bg-white border border-slate-200/60 rounded-[3rem] p-10 shadow-premium group overflow-hidden relative">
                <div class="flex items-center gap-5 mb-10 relative z-10">
                    <div class="w-12 h-12 bg-warning-amber/5 border border-warning-amber/10 text-warning-amber rounded-2xl flex items-center justify-center shadow-inner/soft group-hover:rotate-12 transition-transform duration-500">
                        <i data-lucide="help-circle" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-[12px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-widest leading-none">Rapid_SOP Hub</h3>
                </div>

                <div class="space-y-6 relative z-10" x-data="{ open: 1 }">
                    <!-- Q1 -->
                    <div class="border-b border-slate-100 pb-6 group/item">
                        <button @click="open = open === 1 ? null : 1" class="w-full flex items-center justify-between text-left group">
                            <span class="text-[11px] font-plus-jakarta font-black text-saas-text-muted group-hover:text-brand-indigo transition-colors uppercase tracking-tight leading-relaxed">Financial_Settlement_Protocol?</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-300 transition-transform duration-300" :class="open === 1 ? 'rotate-180' : ''"></i>
                        </button>
                        <div x-show="open === 1" x-collapse>
                            <p class="mt-6 text-[10px] text-slate-400 font-montserrat font-bold leading-relaxed uppercase tracking-widest opacity-80">
                                Navigate to <span class="text-brand-indigo font-black">Billing_Ledger</span>, access your pending packet, and select a settlement gateway (QRIS/VA) for atomic provisioning activation.
                            </p>
                        </div>
                    </div>

                    <!-- Q2 -->
                    <div class="border-b border-slate-100 pb-6 group/item" style="border-bottom: none">
                        <button @click="open = open === 2 ? null : 2" class="w-full flex items-center justify-between text-left group">
                            <span class="text-[11px] font-plus-jakarta font-black text-saas-text-muted group-hover:text-brand-indigo transition-colors uppercase tracking-tight leading-relaxed">Anomalous_Throughput?</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-300 transition-transform duration-300" :class="open === 2 ? 'rotate-180' : ''"></i>
                        </button>
                        <div x-show="open === 2" x-collapse>
                            <p class="mt-6 text-[10px] text-slate-400 font-montserrat font-bold leading-relaxed uppercase tracking-widest opacity-80">
                                Execute a <span class="text-brand-indigo font-black">HARD_POWER_CYCLE</span> on your ONT/CPE node. If latency persists, inject a technical support packet via the hub on the left.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mean Time to Response Directive -->
            <div class="bg-slate-50 border border-slate-200/60 p-12 rounded-[3rem] text-center shadow-inner/soft group overflow-hidden relative">
                <div class="relative z-10 w-16 h-16 bg-white border border-slate-200 rounded-2xl flex items-center justify-center mx-auto mb-6 text-brand-indigo shadow-sm group-hover:scale-110 transition-transform duration-500">
                    <i data-lucide="clock" class="w-8 h-8"></i>
                </div>
                <div class="relative z-10 space-y-3">
                    <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none">
                        Mean_Intervention_Time (MIT):
                    </p>
                    <p class="text-[20px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-widest leading-none">15 - 30 MINUTES</p>
                </div>
                <i data-lucide="activity" class="absolute -right-12 -bottom-12 w-48 h-48 text-brand-indigo opacity-[0.03] pointer-events-none rotate-12 transition-transform duration-700"></i>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.customer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/customer/support.blade.php ENDPATH**/ ?>