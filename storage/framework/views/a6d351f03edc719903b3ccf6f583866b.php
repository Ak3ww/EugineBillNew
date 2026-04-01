<?php $__env->startSection('title', 'Revenue Trace — Eugine Light'); ?>
<?php $__env->startSection('page-title', 'Revenue_Ledger'); ?>

<?php $__env->startSection('customer-content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Matrix -->
    <div class="px-2 space-y-4">
        <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
            <span class="text-[10px] font-montserrat font-black text-brand-indigo uppercase tracking-[0.2em]">Validated Transaction Registry Active</span>
        </div>
        <h1 class="text-4xl font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase leading-none">Revenue<br><span class="text-brand-indigo">Trace History</span></h1>
        <p class="text-[11px] font-montserrat font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 leading-none">Archive of settled service packets and financial synchronizations</p>
    </div>

    <!-- Payments Ledger Hub -->
    <div class="bg-white border border-slate-200/60 rounded-[3.5rem] overflow-hidden shadow-premium">
        <div class="divide-y divide-slate-100">
            <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="p-10 flex flex-col md:flex-row md:items-center justify-between hover:bg-slate-50/50 transition-all group relative overflow-hidden">
                <div class="flex items-center gap-10 relative z-10">
                    <div class="w-16 h-16 bg-success-emerald/5 text-success-emerald rounded-[2rem] border border-success-emerald/10 flex items-center justify-center shrink-0 shadow-inner group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                        <i data-lucide="check-circle" class="w-8 h-8"></i>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center gap-5">
                            <p class="text-[14px] font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase group-hover:text-brand-indigo transition-colors"><?php echo e($payment->invoice_number); ?></p>
                            <span class="px-4 py-1.5 bg-slate-50 border border-slate-200 text-[9px] font-plus-jakarta font-black text-slate-400 uppercase tracking-widest rounded-lg">
                                <?php echo e($payment->period ?? \Carbon\Carbon::parse($payment->created_at)->format('F Y')); ?>

                            </span>
                        </div>
                        <div class="flex items-center gap-3">
                             <i data-lucide="calendar" class="w-4 h-4 text-slate-300"></i>
                             <p class="text-[10px] font-plus-jakarta font-bold text-slate-400 uppercase tracking-widest tabular-nums">
                                SETTLED: <?php echo e($payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('d M Y • H:i') : '-'); ?>

                             </p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 md:mt-0 text-left md:text-right relative z-10">
                    <p class="text-2xl font-plus-jakarta font-black text-success-emerald tracking-tighter leading-none">+ Rp <?php echo e(number_format($payment->total, 0, ',', '.')); ?></p>
                    <div class="mt-5 flex items-center justify-end gap-3">
                        <span class="px-5 py-2 text-[9px] font-montserrat font-black uppercase tracking-widest rounded-xl bg-slate-50 border border-slate-200 text-slate-400">
                            <?php echo e($payment->payment_method ?? 'AUTOMATIC_GATEWAY'); ?>

                        </span>
                    </div>
                </div>
                <i data-lucide="shield-check" class="absolute -right-12 -bottom-12 w-48 h-48 text-success-emerald opacity-[0.02] pointer-events-none group-hover:rotate-0 rotate-12 transition-transform duration-1000"></i>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="py-56 text-center space-y-10 grayscale opacity-60">
                <div class="w-28 h-28 bg-slate-50 rounded-[3rem] flex items-center justify-center mx-auto text-slate-200 border border-slate-100 shadow-inner/soft">
                    <i data-lucide="receipt" class="w-14 h-14"></i>
                </div>
                <div>
                    <h5 class="text-[16px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-widest leading-none">Void_Ledger</h5>
                    <p class="text-[10px] font-montserrat font-bold text-saas-text-muted mt-3 uppercase tracking-widest">Zero validated revenue traces localized in the registry.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Interface Paginator -->
    <?php if($payments->hasPages()): ?>
    <div class="pt-8 text-center px-4">
        <?php echo e($payments->links()); ?>

    </div>
    <?php endif; ?>

    <!-- Assurance Directive -->
    <div class="bg-brand-indigo p-14 rounded-[4rem] shadow-layered-indigo flex flex-col md:flex-row items-center justify-between gap-12 group relative overflow-hidden">
        <div class="flex items-center gap-10 relative z-10">
             <div class="w-20 h-20 bg-white/10 rounded-[2.5rem] flex items-center justify-center text-white shadow-inner group-hover:scale-110 transition-transform duration-500">
                <i data-lucide="file-check" class="w-10 h-10"></i>
             </div>
             <div>
                <h4 class="text-[16px] font-plus-jakarta font-black text-white uppercase tracking-tight leading-none mb-4">Revenue Transparency Protocol</h4>
                <p class="text-[11px] font-montserrat font-bold text-white/60 leading-relaxed uppercase tracking-tighter max-w-md">
                    All settled packets are cryptographically signed and archived for 24 months. If an anomaly exists in your revenue trace, contact engineering triage immediately.
                </p>
             </div>
        </div>
        <button class="px-12 py-6 bg-white text-brand-indigo font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl hover:scale-105 transition-all shadow-2xl relative z-10 flex items-center gap-4">
             <i data-lucide="download" class="w-4.5 h-4.5"></i> DOWNLOAD_ANNUAL_LEDGER
        </button>
        <i data-lucide="activity" class="absolute -right-16 -bottom-16 w-80 h-80 text-white opacity-[0.05] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.customer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/customer/payments.blade.php ENDPATH**/ ?>