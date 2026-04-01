<?php $__env->startSection('title', 'Settlement_Dashboard — Eugine Light'); ?>
<?php $__env->startSection('page-title', 'Revenue_Recovery_Center'); ?>

<?php $__env->startSection('collector-content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Settlement_Ops Hero Node -->
    <div class="relative bg-white border border-slate-200/60 p-10 lg:p-14 rounded-[3.5rem] overflow-hidden shadow-sm/soft group">
        <!-- Animated Revenue Pulses -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-brand-indigo/5 rounded-full blur-[100px] group-hover:bg-brand-indigo/10 transition-all duration-1000"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-brand-indigo/5 rounded-full blur-[100px] group-hover:bg-brand-indigo/10 transition-all duration-1000"></div>
        
        <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-12">
            <div class="flex flex-col lg:flex-row items-center gap-10">
                <div class="relative">
                    <div class="absolute inset-0 bg-brand-indigo/10 rounded-[2rem] blur-xl animate-pulse"></div>
                    <div class="w-24 h-24 lg:w-28 lg:h-28 rounded-[2.5rem] bg-white border border-slate-100 flex items-center justify-center shadow-inner/soft relative z-10 scale-110 group-hover:rotate-6 transition-transform duration-500">
                        <i data-lucide="hand-coins" class="w-12 h-12 text-brand-indigo italic"></i>
                    </div>
                </div>
                <div class="text-center lg:text-left space-y-4">
                    <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                        <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.3em]">REVENUE_OPS_ACTIVE</span>
                    </div>
                    <h1 class="text-4xl lg:text-5xl font-outfit font-extrabold tracking-tight text-saas-text-heading uppercase italic leading-none">
                        Op_Coll: <span class="text-brand-indigo"><?php echo e($collector->name ?? 'Recovery_Node'); ?></span>
                    </h1>
                    <div class="flex items-center justify-center lg:justify-start gap-5">
                        <div class="flex items-center gap-2 px-4 py-1.5 bg-slate-50 border border-slate-200 rounded-lg">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400"></i>
                            <span class="text-[10px] font-outfit font-black text-slate-500 uppercase tracking-widest leading-none"><?php echo e(strtoupper($collector->area ?? 'GLOBAL_ZONE')); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col items-center lg:items-end gap-6">
                 <div class="px-10 py-8 bg-slate-50/50 rounded-[2.5rem] border border-slate-200/60 text-center shadow-inner/soft backdrop-blur-md min-w-[240px] group-hover:border-success-emerald/20 transition-all">
                    <p class="text-[10px] font-outfit font-black text-slate-400 uppercase tracking-[0.3em] mb-3 italic">TREASURY_LIQUID_TODAY</p>
                    <p class="text-3xl lg:text-4xl font-geist font-black text-success-emerald tracking-tighter uppercase leading-none italic tabular-nums">Rp <?php echo e(number_format($todayCollected ?? 0, 0, ',', '.')); ?></p>
                </div>
                <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">Status: <span class="text-success-emerald">Operational</span></p>
            </div>
        </div>
    </div>

    <!-- Settlement Strategic Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 animate-in" style="animation-delay: 0.1s">
        <!-- Target Node -->
        <div class="bg-white border border-slate-200/60 p-8 rounded-[2.5rem] shadow-sm/soft hover:shadow-layered transition-all group overflow-hidden relative border-l-4 border-l-brand-indigo">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-[10px] font-outfit font-black text-slate-400 uppercase tracking-[0.3em] mb-3 leading-none italic">DAILY_TARGET</p>
                    <p class="text-3xl font-outfit font-black text-saas-text-heading tracking-tighter italic font-tabular leading-none"><?php echo e($todayTarget ?? 0); ?></p>
                </div>
                <div class="w-12 h-12 bg-brand-indigo/5 rounded-2xl flex items-center justify-center border border-brand-indigo/10 group-hover:scale-110 transition-transform">
                    <i data-lucide="target" class="w-6 h-6 text-brand-indigo"></i>
                </div>
            </div>
        </div>

        <!-- Collection Node -->
        <div class="bg-white border border-slate-200/60 p-8 rounded-[2.5rem] shadow-sm/soft hover:shadow-layered transition-all group overflow-hidden relative border-l-4 border-l-success-emerald">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-[10px] font-outfit font-black text-slate-400 uppercase tracking-[0.3em] mb-3 leading-none italic">LIQUIDATED</p>
                    <p class="text-xl font-geist font-black text-success-emerald tracking-tighter italic font-tabular leading-none whitespace-nowrap">Rp <?php echo e(number_format($todayCollected ?? 0, 0, ',', '.')); ?></p>
                </div>
                <div class="w-12 h-12 bg-success-emerald/5 rounded-2xl flex items-center justify-center border border-success-emerald/10 group-hover:scale-110 transition-transform">
                    <i data-lucide="check-circle" class="w-6 h-6 text-success-emerald"></i>
                </div>
            </div>
        </div>

        <!-- Yield Node -->
        <div class="bg-white border border-slate-200/60 p-8 rounded-[2.5rem] shadow-sm/soft hover:shadow-layered transition-all group overflow-hidden relative border-l-4 border-l-purple-500">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-[10px] font-outfit font-black text-slate-400 uppercase tracking-[0.3em] mb-3 leading-none italic">YIELD_MONTH</p>
                    <p class="text-xl font-geist font-black text-purple-600 tracking-tighter italic font-tabular leading-none whitespace-nowrap">Rp <?php echo e(number_format($monthCommission ?? 0, 0, ',', '.')); ?></p>
                </div>
                <div class="w-12 h-12 bg-purple-500/5 rounded-2xl flex items-center justify-center border border-purple-500/10 group-hover:scale-110 transition-transform">
                    <i data-lucide="coins" class="w-6 h-6 text-purple-500"></i>
                </div>
            </div>
        </div>

        <!-- Risk Node -->
        <div class="bg-white border border-slate-200/60 p-8 rounded-[2.5rem] shadow-sm/soft hover:shadow-layered transition-all group overflow-hidden relative border-l-4 border-l-danger-rose">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-[10px] font-outfit font-black text-slate-400 uppercase tracking-[0.3em] mb-3 leading-none italic">UNPAID_ANOMALIES</p>
                    <p class="text-3xl font-outfit font-black text-danger-rose tracking-tighter italic font-tabular leading-none"><?php echo e($unpaidCount ?? 0); ?></p>
                </div>
                <div class="w-12 h-12 bg-danger-rose/5 rounded-2xl flex items-center justify-center border border-danger-rose/10 group-hover:scale-110 transition-transform">
                    <i data-lucide="alert-triangle" class="w-6 h-6 text-danger-rose"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Rapid Action Matrix -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 animate-in" style="animation-delay: 0.2s">
        <a href="<?php echo e(route('collector.invoices')); ?>" class="group bg-white border border-slate-200/60 p-8 rounded-[2.5rem] shadow-sm/soft hover:border-brand-indigo transition-all duration-500 text-center space-y-5 active:scale-95">
            <div class="w-14 h-14 bg-brand-indigo/5 text-brand-indigo rounded-2xl flex items-center justify-center mx-auto transition-transform group-hover:scale-110">
                <i data-lucide="file-search" class="w-7 h-7 italic"></i>
            </div>
            <p class="text-[10px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">LEDGER_VIEW</p>
        </a>
        <a href="<?php echo e(route('collector.collect')); ?>" class="group bg-white border border-slate-200/60 p-8 rounded-[2.5rem] shadow-sm/soft hover:border-success-emerald transition-all duration-500 text-center space-y-5 active:scale-95">
            <div class="w-14 h-14 bg-success-emerald/5 text-success-emerald rounded-2xl flex items-center justify-center mx-auto transition-transform group-hover:scale-110">
                <i data-lucide="wallet" class="w-7 h-7 italic"></i>
            </div>
            <p class="text-[10px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">SETTLE_NOW</p>
        </a>
        <a href="<?php echo e(route('collector.history')); ?>" class="group bg-white border border-slate-200/60 p-8 rounded-[2.5rem] shadow-sm/soft hover:border-purple-500 transition-all duration-500 text-center space-y-5 active:scale-95">
            <div class="w-14 h-14 bg-purple-500/5 text-purple-500 rounded-2xl flex items-center justify-center mx-auto transition-transform group-hover:scale-110">
                <i data-lucide="history" class="w-7 h-7 italic"></i>
            </div>
            <p class="text-[10px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">AUDIT_HST</p>
        </a>
        <a href="<?php echo e(route('collector.profile')); ?>" class="group bg-white border border-slate-200/60 p-8 rounded-[2.5rem] shadow-sm/soft hover:border-slate-400 transition-all duration-500 text-center space-y-5 active:scale-95">
            <div class="w-14 h-14 bg-slate-50 text-slate-400 rounded-2xl flex items-center justify-center mx-auto transition-transform group-hover:scale-110">
                <i data-lucide="user-cog" class="w-7 h-7 italic"></i>
            </div>
            <p class="text-[10px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">NODE_CONFIG</p>
        </a>
    </div>

    <!-- Settlement_Pipeline (Ledger Queue) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 animate-in" style="animation-delay: 0.3s">
        <!-- Unpaid Ledger Oracle -->
        <div class="bg-white border border-slate-200/60 rounded-[3.5rem] overflow-hidden shadow-sm/soft flex flex-col">
            <div class="p-10 border-b border-slate-100 flex items-center justify-between bg-slate-50/30">
                <div class="flex items-center gap-5">
                    <div class="w-12 h-12 bg-white border border-slate-200 text-danger-rose rounded-2xl flex items-center justify-center shadow-sm/soft">
                        <i data-lucide="file-warning" class="w-6 h-6 italic"></i>
                    </div>
                    <div>
                        <h3 class="text-[16px] font-outfit font-black text-saas-text-heading uppercase tracking-tight italic leading-none">Pending_Liquidation</h3>
                        <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mt-2 italic leading-none">Outstanding receivables in localized area</p>
                    </div>
                </div>
                <a href="<?php echo e(route('collector.invoices')); ?>" class="px-6 py-3 bg-white border border-slate-200 rounded-xl text-[9px] font-outfit font-black text-slate-400 hover:text-brand-indigo transition-all italic tracking-widest">
                    ALL_LDR
                </a>
            </div>

            <div class="divide-y divide-slate-100 flex-1">
                <?php $__empty_1 = true; $__currentLoopData = $pendingInvoices ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="p-10 flex items-center justify-between hover:bg-slate-50 group transition-all duration-500">
                    <div class="flex items-center gap-6">
                        <div class="w-14 h-14 bg-white border border-slate-200 group-hover:border-danger-rose/30 text-slate-300 group-hover:text-danger-rose rounded-2xl flex items-center justify-center transition-all duration-500 shadow-sm/soft">
                            <i data-lucide="file-text" class="w-7 h-7"></i>
                        </div>
                        <div>
                            <h4 class="text-[15px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tighter leading-none group-hover:text-danger-rose transition-all"><?php echo e($invoice->customer->name ?? 'NODE_NULL'); ?></h4>
                            <p class="text-[10px] font-outfit font-bold text-slate-400 uppercase tracking-widest mt-3 italic leading-none opacity-80 decoration-danger-rose/30 underline-offset-2"><?php echo e($invoice->invoice_number); ?> • <?php echo e($invoice->customer->address ?? ''); ?></p>
                        </div>
                    </div>
                    <div class="flex items-center gap-8">
                        <div class="text-right leading-none">
                            <p class="text-[16px] font-geist font-black text-saas-text-heading italic tabular-nums">Rp <?php echo e(number_format($invoice->total, 0, ',', '.')); ?></p>
                            <div class="mt-2.5 flex items-center justify-end gap-2">
                                <span class="w-1.5 h-1.5 rounded-full <?php echo e($invoice->isOverdue() ? 'bg-danger-rose animate-pulse' : 'bg-orange-500'); ?>"></span>
                                <span class="text-[9px] font-outfit font-black uppercase tracking-widest <?php echo e($invoice->isOverdue() ? 'text-danger-rose' : 'text-orange-500'); ?> italic">
                                    <?php echo e($invoice->isOverdue() ? 'OVERDUE_EPOCH' : 'UNSETTLED'); ?>

                                </span>
                            </div>
                        </div>
                        <a href="<?php echo e(route('collector.collect', $invoice->id)); ?>" class="w-14 h-14 bg-success-emerald text-white rounded-2xl flex items-center justify-center hover:scale-110 active:scale-95 transition-all shadow-glow-emerald">
                            <i data-lucide="circle-dollar-sign" class="w-6 h-6 italic"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="py-32 text-center space-y-6 grayscale opacity-30">
                    <i data-lucide="check-circle" class="w-16 h-16 mx-auto text-success-emerald italic"></i>
                    <p class="text-[11px] font-outfit font-black text-slate-400 uppercase tracking-widest italic">Ledger_Cleared: Operational Success</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Collection Stream (Recent Transactions) -->
        <div class="bg-white border border-slate-200/60 rounded-[3.5rem] overflow-hidden shadow-sm/soft flex flex-col">
            <div class="p-10 border-b border-slate-100 bg-slate-50/30 flex items-center gap-5">
                <div class="w-12 h-12 bg-white border border-slate-200 text-success-emerald rounded-2xl flex items-center justify-center shadow-sm/soft">
                    <i data-lucide="activity" class="w-6 h-6 italic"></i>
                </div>
                <div>
                    <h3 class="text-[16px] font-outfit font-black text-saas-text-heading uppercase tracking-tight italic leading-none">Settlement_Stream</h3>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mt-2 italic leading-none">Real-time revenue recovery packets</p>
                </div>
            </div>

            <div class="divide-y divide-slate-100 flex-1">
                <?php $__empty_1 = true; $__currentLoopData = $todayCollections ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $collection): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="p-10 flex items-center justify-between hover:bg-slate-50 transition-all duration-500 group relative overflow-hidden">
                    <div class="flex items-center gap-6 relative z-10">
                        <div class="w-14 h-14 bg-success-emerald/5 border border-success-emerald/10 text-success-emerald rounded-2xl flex items-center justify-center shadow-inner/soft group-hover:scale-110 transition-transform">
                            <i data-lucide="check" class="w-7 h-7"></i>
                        </div>
                        <div>
                            <h4 class="text-[15px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tighter leading-none group-hover:text-success-emerald transition-all"><?php echo e($collection->invoice->customer->name ?? 'RECOVERY_NODE'); ?></h4>
                            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mt-3 italic leading-none opacity-60"><?php echo e($collection->created_at->format('H:i')); ?> • SETTLED_SUCCESS</p>
                        </div>
                    </div>
                    <div class="text-right relative z-10 leading-none">
                        <p class="text-[18px] font-geist font-black text-success-emerald italic tabular-nums leading-none">Rp <?php echo e(number_format($collection->amount, 0, ',', '.')); ?></p>
                        <p class="text-[8px] font-outfit font-bold text-slate-300 uppercase tracking-[0.2em] mt-2 italic">SECURE_SETTLEMENT</p>
                    </div>
                    <i data-lucide="shield-check" class="absolute -right-6 -bottom-6 w-32 h-32 text-success-emerald opacity-[0.02] pointer-events-none group-hover:rotate-0 transition-all"></i>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="py-32 text-center space-y-6 grayscale opacity-30">
                    <i data-lucide="inbox" class="w-16 h-16 mx-auto text-slate-200 italic"></i>
                    <p class="text-[11px] font-outfit font-black text-slate-400 uppercase tracking-widest italic">Zero collection packets localized in stream</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.collector', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/collector/dashboard.blade.php ENDPATH**/ ?>