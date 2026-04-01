<?php $__env->startSection('title', 'POS_Terminal — Eugine Light'); ?>
<?php $__env->startSection('page-title', 'Revenue_Control_Center'); ?>

<?php $__env->startSection('agent-content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- POS Strategic Hero (Revenue Node) -->
    <div class="relative bg-white border border-slate-200/60 p-10 lg:p-14 rounded-[3.5rem] overflow-hidden shadow-sm/soft group">
        <!-- Animated Revenue Pulses -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-success-emerald/5 rounded-full blur-[100px] group-hover:bg-success-emerald/10 transition-all duration-1000"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-success-emerald/5 rounded-full blur-[100px] group-hover:bg-success-emerald/10 transition-all duration-1000"></div>
        
        <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-12">
            <div class="flex flex-col lg:flex-row items-center gap-10">
                <div class="relative">
                    <div class="absolute inset-0 bg-success-emerald/10 rounded-[2rem] blur-xl animate-pulse"></div>
                    <div class="w-24 h-24 lg:w-28 lg:h-28 rounded-[2.5rem] bg-white border border-slate-100 flex items-center justify-center shadow-inner/soft relative z-10 scale-110 group-hover:rotate-6 transition-transform duration-500">
                        <i data-lucide="ticket-check" class="w-12 h-12 text-success-emerald italic"></i>
                    </div>
                </div>
                <div class="text-center lg:text-left space-y-4">
                    <div class="inline-flex items-center px-4 py-1.5 bg-success-emerald/5 border border-success-emerald/10 rounded-full">
                        <span class="text-[10px] font-outfit font-extrabold text-success-emerald uppercase tracking-[0.3em]">POS_TERMINAL_ACTIVE</span>
                    </div>
                    <h1 class="text-4xl lg:text-5xl font-outfit font-extrabold tracking-tight text-saas-text-heading uppercase italic leading-none">
                        Op_Agent: <span class="text-brand-indigo"><?php echo e($agent->name ?? 'Revenue_Node'); ?></span>
                    </h1>
                    <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-widest italic opacity-80 decoration-brand-indigo/30 underline-offset-4">
                        Shift_Start: <?php echo e(now()->format('d M Y • H:i')); ?>

                    </p>
                </div>
            </div>

            <div class="flex flex-col items-center lg:items-end gap-6">
                 <div class="px-10 py-8 bg-slate-50/50 rounded-[2.5rem] border border-slate-200/60 text-center shadow-inner/soft backdrop-blur-md min-w-[240px] group-hover:border-success-emerald/20 transition-all">
                    <p class="text-[10px] font-outfit font-black text-slate-400 uppercase tracking-[0.3em] mb-3 italic">LEDGER_LIQUIDITY</p>
                    <p class="text-3xl lg:text-4xl font-geist font-black text-saas-text-heading tracking-tighter uppercase leading-none italic tabular-nums group-hover:text-success-emerald transition-colors">Rp <?php echo e(number_format($agent->balance ?? 0, 0, ',', '.')); ?></p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="w-2 h-2 bg-success-emerald rounded-full animate-ping"></span>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">Gateway Status: <span class="text-success-emerald">Synchronized</span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- POS Tactical Metrics -->
    <div class="grid grid-cols-2 md:grid-cols-3 gap-8 animate-in" style="animation-delay: 0.1s">
        <!-- Daily Trx -->
        <div class="bg-white border border-slate-200/60 p-8 lg:p-10 rounded-[2.5rem] shadow-sm/soft hover:shadow-layered transition-all group overflow-hidden relative border-l-4 border-l-brand-indigo">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-[10px] font-outfit font-black text-slate-400 uppercase tracking-[0.3em] mb-4 leading-none italic">DAILY_EMISSIONS</p>
                    <p class="text-4xl font-outfit font-black text-saas-text-heading tracking-tighter italic font-tabular leading-none"><?php echo e($todaySales ?? 0); ?></p>
                </div>
                <div class="w-14 h-14 bg-brand-indigo/5 rounded-2xl flex items-center justify-center border border-brand-indigo/10 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                    <i data-lucide="shopping-cart" class="w-7 h-7 text-brand-indigo"></i>
                </div>
            </div>
        </div>

        <!-- Monthly Aggregate -->
        <div class="bg-white border border-slate-200/60 p-8 lg:p-10 rounded-[2.5rem] shadow-sm/soft hover:shadow-layered transition-all group overflow-hidden relative border-l-4 border-l-purple-500">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-[10px] font-outfit font-black text-slate-400 uppercase tracking-[0.3em] mb-4 leading-none italic">MONTHLY_LOAD</p>
                    <p class="text-4xl font-outfit font-black text-saas-text-heading tracking-tighter italic font-tabular leading-none"><?php echo e($monthSales ?? 0); ?></p>
                </div>
                <div class="w-14 h-14 bg-purple-500/5 rounded-2xl flex items-center justify-center border border-purple-500/10 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                    <i data-lucide="line-chart" class="w-7 h-7 text-purple-500"></i>
                </div>
            </div>
        </div>

        <!-- Commission Delta -->
        <div class="col-span-2 md:col-span-1 bg-white border border-slate-200/60 p-8 lg:p-10 rounded-[2.5rem] shadow-sm/soft hover:shadow-layered transition-all group overflow-hidden relative border-l-4 border-l-orange-500">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-[10px] font-outfit font-black text-slate-400 uppercase tracking-[0.3em] mb-4 leading-none italic">COMMISSION_YIELD</p>
                    <p class="text-2xl lg:text-3xl font-geist font-black text-orange-600 tracking-tighter italic tabular-nums leading-none">Rp <?php echo e(number_format($monthCommission ?? 0, 0, ',', '.')); ?></p>
                </div>
                <div class="w-14 h-14 bg-orange-500/5 rounded-2xl flex items-center justify-center border border-orange-500/10 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                    <i data-lucide="coins" class="w-7 h-7 text-orange-500"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- POS Strategic Interface -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- Voucher Storefront Oracle -->
        <div class="lg:col-span-2 space-y-10">
            <div class="bg-white border border-slate-200/60 rounded-[3.5rem] overflow-hidden shadow-sm/soft">
                <div class="p-10 lg:p-12 border-b border-slate-100 flex flex-col md:flex-row justify-between items-center gap-8 bg-slate-50/30">
                    <div class="flex items-center gap-6">
                        <div class="w-14 h-14 bg-white border border-slate-200 text-brand-indigo rounded-2xl flex items-center justify-center shadow-sm/soft">
                            <i data-lucide="qr-code" class="w-7 h-7 italic"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-outfit font-black text-saas-text-heading uppercase tracking-tight italic leading-none">Voucher_Etalase</h3>
                            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mt-2 italic leading-none">Select protocol packet for immediate emission</p>
                        </div>
                    </div>
                </div>

                <div class="p-10 lg:p-12 grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <?php $__empty_1 = true; $__currentLoopData = $voucherPackages ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('agent.vouchers.sell', ['package' => $package->id])); ?>" class="group relative bg-white border border-slate-200 rounded-[2.5rem] p-10 hover:border-success-emerald transition-all duration-500 overflow-hidden shadow-sm/soft active:scale-95">
                        <!-- Branding Pulse -->
                        <div class="absolute -right-6 -bottom-6 opacity-[0.03] group-hover:opacity-[0.08] group-hover:rotate-12 transition-all duration-700">
                            <i data-lucide="ticket" class="w-48 h-48 text-success-emerald"></i>
                        </div>
                        
                        <div class="relative z-10 space-y-8">
                            <div class="flex items-center justify-between">
                                <div class="px-3 py-1 bg-slate-50 border border-slate-200 rounded-lg">
                                    <span class="text-[9px] font-outfit font-black text-slate-400 uppercase tracking-widest"><?php echo e($package->duration); ?> DAYS_ACTIVE</span>
                                </div>
                                <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-300 group-hover:text-success-emerald group-hover:border-success-emerald/50 group-hover:bg-success-emerald/5 transition-all">
                                    <i data-lucide="printer" class="w-5 h-5"></i>
                                </div>
                            </div>
                            
                            <div>
                                <h4 class="text-2xl font-outfit font-black text-saas-text-heading uppercase tracking-tighter italic leading-none group-hover:text-success-emerald transition-all"><?php echo e($package->name); ?></h4>
                                <div class="flex items-center gap-2 mt-4 opacity-60">
                                    <p class="text-[10px] font-outfit font-bold text-slate-400 uppercase tracking-widest leading-none italic">Net_Weight: Rp <?php echo e(number_format($package->agent_price, 0, ',', '.')); ?></p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-6 border-t border-slate-100">
                                <p class="text-3xl font-geist font-black text-brand-indigo tabular-nums tracking-tighter italic leading-none">Rp <?php echo e(number_format($package->customer_price, 0, ',', '.')); ?></p>
                                <div class="flex items-center gap-2 text-success-emerald opacity-0 group-hover:opacity-100 group-hover:translate-x-0 -translate-x-4 transition-all">
                                    <span class="text-[10px] font-outfit font-black uppercase tracking-widest italic">PRINT_PACKET</span>
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-full py-24 text-center space-y-6 grayscale opacity-50">
                        <i data-lucide="box-select" class="w-16 h-16 mx-auto text-slate-200"></i>
                        <p class="text-[12px] font-outfit font-black text-slate-400 uppercase tracking-widest italic leading-none">Registry_Empty</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Quick Action Nodes -->
            <div class="grid grid-cols-3 gap-8">
                <a href="<?php echo e(route('agent.vouchers.sell')); ?>" class="bg-white p-8 rounded-[2.5rem] border border-slate-200 hover:border-brand-indigo hover:shadow-premium transition-all duration-500 group text-center space-y-4">
                    <div class="w-16 h-16 bg-brand-indigo/5 text-brand-indigo rounded-2xl flex items-center justify-center mx-auto transition-transform group-hover:scale-110">
                        <i data-lucide="printer" class="w-8 h-8 italic"></i>
                    </div>
                    <p class="text-[10px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">CUSTOM_EMIT</p>
                </a>
                <a href="<?php echo e(route('agent.transactions')); ?>" class="bg-white p-8 rounded-[2.5rem] border border-slate-200 hover:border-brand-indigo hover:shadow-premium transition-all duration-500 group text-center space-y-4">
                    <div class="w-16 h-16 bg-brand-indigo/5 text-brand-indigo rounded-2xl flex items-center justify-center mx-auto transition-transform group-hover:scale-110">
                        <i data-lucide="receipt" class="w-8 h-8 italic"></i>
                    </div>
                    <p class="text-[10px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">TRANS_LOG</p>
                </a>
                <a href="<?php echo e(route('agent.profile')); ?>" class="bg-white p-8 rounded-[2.5rem] border border-slate-200 hover:border-brand-indigo hover:shadow-premium transition-all duration-500 group text-center space-y-4">
                    <div class="w-16 h-16 bg-brand-indigo/5 text-brand-indigo rounded-2xl flex items-center justify-center mx-auto transition-transform group-hover:scale-110">
                        <i data-lucide="user-cog" class="w-8 h-8 italic"></i>
                    </div>
                    <p class="text-[10px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">NODE_CONFIG</p>
                </a>
            </div>
        </div>

        <!-- Receipt_Engine (Right Column) -->
        <div class="lg:col-span-1">
            <div class="bg-white border border-slate-200/60 rounded-[3.5rem] overflow-hidden shadow-sm/soft sticky top-36">
                <div class="p-10 border-b border-dashed border-slate-200 text-center space-y-4">
                    <div class="w-16 h-16 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-center mx-auto text-slate-300">
                        <i data-lucide="scroll-text" class="w-8 h-8 italic"></i>
                    </div>
                    <div>
                        <h3 class="text-[14px] font-outfit font-black text-saas-text-heading uppercase tracking-widest leading-none italic">Manifest_Stream</h3>
                        <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mt-2 italic leading-none">Real-time settlement telemetry</p>
                    </div>
                </div>
                
                <div class="p-10 space-y-6 max-h-[600px] overflow-y-auto custom-scrollbar">
                    <?php $__empty_1 = true; $__currentLoopData = $recentTransactions ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="p-6 bg-slate-50/50 border border-slate-100 rounded-2xl group hover:bg-white hover:border-brand-indigo/20 transition-all duration-500 relative overflow-hidden">
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <span class="inline-flex px-3 py-1 text-[9px] font-outfit font-black uppercase tracking-widest rounded-lg <?php echo e($transaction->type == 'sale' ? 'bg-success-emerald/10 text-success-emerald' : 'bg-brand-indigo/10 text-brand-indigo'); ?> italic">
                                <?php echo e($transaction->type == 'sale' ? 'SALES_EMIT' : 'RELOAD_NODE'); ?>

                            </span>
                            <span class="text-[10px] font-geist font-bold text-slate-400 italic tabular-nums leading-none"><?php echo e($transaction->created_at->format('H:i')); ?></span>
                        </div>
                        <p class="font-outfit font-black text-[13px] text-saas-text-heading mb-4 leading-snug italic uppercase tracking-tighter relative z-10"><?php echo e($transaction->description); ?></p>
                        
                        <div class="flex justify-between items-end mt-6 pt-5 border-t border-dashed border-slate-200 relative z-10 leading-none">
                            <span class="text-[9px] text-slate-400 font-outfit font-bold uppercase tracking-widest italic"><?php echo e($transaction->created_at->format('d M•Y')); ?></span>
                            <p class="font-geist font-black text-[15px] <?php echo e($transaction->type == 'sale' ? 'text-success-emerald' : 'text-brand-indigo'); ?> italic tabular-nums">
                                <?php echo e($transaction->type == 'sale' ? '+$' : '$'); ?> <?php echo e(number_format($transaction->amount, 0, ',', '.')); ?>

                            </p>
                        </div>
                        <i data-lucide="activity" class="absolute -right-6 -bottom-6 w-24 h-24 text-brand-indigo opacity-[0.02] pointer-events-none group-hover:rotate-0 rotate-12 transition-all"></i>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="py-24 text-center opacity-30 grayscale space-y-6">
                        <i data-lucide="printer" class="w-12 h-12 mx-auto italic"></i>
                        <p class="text-[10px] font-outfit font-black text-slate-400 uppercase tracking-widest italic leading-none">EMPTY_QUEUE</p>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="p-10 pt-6 border-t border-dashed border-slate-200 bg-slate-50/30">
                    <p class="text-[9px] text-slate-400 font-outfit font-black mb-6 uppercase tracking-widest italic text-center opacity-60">*** CONSOLE_LOG_END ***</p>
                    <a href="<?php echo e(route('agent.transactions')); ?>" class="flex items-center justify-center w-full py-4 bg-white border border-slate-200 text-slate-400 font-outfit font-black text-[10px] uppercase tracking-[0.2em] rounded-2xl hover:text-brand-indigo hover:border-brand-indigo/50 transition-all italic shadow-sm/soft">
                        FULL_AUDIT_REPORT <i data-lucide="chevron-right" class="w-4 h-4 ml-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom Scrollbar for POS Oracle */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #e2e8f0; 
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #cbd5e1; 
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.agent', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/agent/dashboard.blade.php ENDPATH**/ ?>