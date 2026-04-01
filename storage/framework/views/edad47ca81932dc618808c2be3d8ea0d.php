<?php $__env->startSection('title', 'Service Intelligence — Eugine Light'); ?>
<?php $__env->startSection('page-title', 'Service_Telemetry'); ?>

<?php $__env->startSection('customer-content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Trace -->
    <div class="px-2 space-y-4">
        <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
            <span class="text-[10px] font-montserrat font-black text-brand-indigo uppercase tracking-[0.2em]">Active Provisioning Layer</span>
        </div>
        <h1 class="text-4xl font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase leading-none">Service<br><span class="text-brand-indigo">Telemetry Matrix</span></h1>
        <p class="text-[11px] font-montserrat font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 leading-none">Global throughput monitoring and connection orchestration</p>
    </div>

    <!-- Active Connection Hero (Signal Hub) -->
    <div class="bg-white border border-slate-200/60 p-10 lg:p-14 rounded-[3.5rem] relative overflow-hidden group shadow-premium">
        <!-- Glows -->
        <div class="absolute -top-24 -right-24 w-80 h-80 bg-brand-indigo/5 rounded-full blur-[100px] group-hover:bg-brand-indigo/10 transition-all duration-1000"></div>
        <div class="absolute -bottom-24 -left-24 w-60 h-60 bg-success-emerald/5 rounded-full blur-[80px]"></div>
        
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-12">
            <div class="flex flex-col lg:flex-row items-center gap-10">
                <!-- Pulse Icon -->
                <div class="relative">
                    <div class="absolute inset-0 bg-brand-indigo/10 rounded-full blur-2xl animate-pulse"></div>
                    <div class="w-32 h-32 rounded-[2.5rem] bg-white border border-slate-200/60 flex items-center justify-center shadow-inner/soft relative z-10 group-hover:rotate-12 transition-transform duration-500">
                        <i data-lucide="wifi" class="w-16 h-16 <?php echo e($customer->status == 'active' ? 'text-brand-indigo' : 'text-danger-rose'); ?>" style="stroke-width: 2.5"></i>
                    </div>
                </div>

                <div class="text-center lg:text-left space-y-4">
                    <div class="flex items-center justify-center lg:justify-start gap-4">
                        <span class="w-3 h-3 <?php echo e($customer->status == 'active' ? 'bg-success-emerald shadow-glow-emerald' : 'bg-danger-rose shadow-glow-rose'); ?> rounded-full animate-pulse"></span>
                        <p class="text-[11px] font-montserrat font-black text-slate-400 uppercase tracking-[0.3em] leading-none">Connection_Pulse</p>
                    </div>
                    <h2 class="text-5xl lg:text-6xl font-plus-jakarta font-black tracking-tight uppercase <?php echo e($customer->status == 'active' ? 'text-saas-text-heading' : 'text-danger-rose'); ?> leading-none">
                        <?php echo e($customer->status == 'active' ? 'SYNCHRONIZED' : 'TERMINATED'); ?>

                    </h2>
                    <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-[0.2em]"><?php echo e(strtoupper($customer->nas_name ?? 'MAIN_GATEWAY_NODE')); ?> • LATENCY_OPTIMAL</p>
                </div>
            </div>
            
            <!-- Bandwidth Tier -->
            <div class="px-14 py-12 bg-slate-50 border border-slate-200/60 rounded-[3rem] text-center shadow-inner/soft group-hover:scale-105 transition-transform duration-500">
                <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-[0.4em] mb-4 leading-none">BANDWIDTH_TIER</p>
                <div class="flex flex-col">
                    <span class="text-5xl font-plus-jakarta font-black text-brand-indigo tracking-tighter uppercase leading-none tabular-nums"><?php echo e($customer->package->speed ?? 'N/A'); ?></span>
                </div>
            </div>
        </div>
        <i data-lucide="activity" class="absolute -right-16 -bottom-16 w-80 h-80 text-brand-indigo opacity-[0.02] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
    </div>

    <!-- Provisioning Architecture Detail -->
    <div class="bg-white border border-slate-200/60 rounded-[3.5rem] p-10 lg:p-14 shadow-premium">
        <div class="flex items-center gap-6 mb-12">
            <div class="w-12 h-12 bg-brand-indigo/5 border border-brand-indigo/10 text-brand-indigo rounded-2xl flex items-center justify-center shadow-inner/soft">
                <i data-lucide="box" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="text-lg font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight">Provisioning_Parameters</h3>
                <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-1.5 leading-none">Infrastructure identity & logical contract mapping</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-slate-50/50 p-8 rounded-3xl border border-slate-200/60 hover:border-brand-indigo/30 transition-all group">
                <p class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest mb-4 leading-none">SERVICE_PROFILE</p>
                <p class="text-base font-plus-jakarta font-black text-saas-text-heading leading-none group-hover:text-brand-indigo transition-colors"><?php echo e($customer->package->name ?? 'Enterprise_Standard'); ?></p>
            </div>
            <div class="bg-slate-50/50 p-8 rounded-3xl border border-slate-200/60 hover:border-success-emerald/30 transition-all group">
                <p class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest mb-4 leading-none">FISCAL_YIELD</p>
                <p class="text-base font-plus-jakarta font-black text-saas-text-heading leading-none tabular-nums group-hover:text-success-emerald transition-colors">Rp <?php echo e(number_format($customer->package->price ?? 0, 0, ',', '.')); ?></p>
            </div>
            <div class="bg-slate-50/50 p-8 rounded-3xl border border-slate-200/60 hover:border-slate-300/30 transition-all group">
                <p class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest mb-4 leading-none">NODE_IDENTITY</p>
                <p class="text-base font-plus-jakarta font-black text-saas-text-heading leading-none group-hover:text-slate-500 transition-colors uppercase tracking-tight tabular-nums"><?php echo e($customer->customer_id ?? 'GEM-000000'); ?></p>
            </div>
            <div class="bg-brand-indigo shadow-layered-indigo p-8 rounded-3xl border border-brand-indigo/20 group">
                <p class="text-[9px] font-montserrat font-black text-white/60 uppercase tracking-widest mb-4 leading-none">PPPOE_INTERFACE</p>
                <p class="text-base font-plus-jakarta font-black text-white leading-none"><?php echo e($customer->pppoe_username ?? 'ANON_USER'); ?></p>
            </div>
        </div>
    </div>

    <!-- Technical Assurance Instruction -->
    <div class="bg-slate-50 border border-slate-200/60 p-10 lg:p-14 rounded-[3.5rem] flex flex-col md:flex-row items-center gap-12 shadow-inner/soft group relative overflow-hidden">
        <div class="w-24 h-24 bg-white border border-slate-200/60 rounded-[2.5rem] flex items-center justify-center shrink-0 shadow-sm/soft group-hover:rotate-6 transition-transform duration-500">
            <i data-lucide="lightbulb" class="w-12 h-12 text-brand-indigo animate-pulse"></i>
        </div>
        <div class="relative z-10">
            <h4 class="text-[12px] font-montserrat font-black text-saas-text-heading uppercase tracking-[0.3em] mb-6 leading-none">Assurance_Directive_01</h4>
            <div class="space-y-8">
                <p class="text-[12px] text-saas-text-muted font-montserrat font-bold leading-relaxed uppercase tracking-tight">
                    If throughput degrades below SLA thresholds, please execute a <span class="text-brand-indigo font-black">HARD_POWER_CYCLE</span> on your ONT/CPE hardware. This calibrates interface parameters and clears dynamic ARP tables.
                </p>
                <div class="flex flex-wrap gap-4">
                     <span class="text-[9px] font-montserrat font-black bg-white border border-slate-200 text-slate-400 px-5 py-2 rounded-xl uppercase tracking-widest shadow-sm">#SELF_CALIBRATION</span>
                     <span class="text-[9px] font-montserrat font-black bg-white border border-slate-200 text-slate-400 px-5 py-2 rounded-xl uppercase tracking-widest shadow-sm">#NETWORK_HYGIENE</span>
                </div>
            </div>
        </div>
        <i data-lucide="zap" class="absolute -right-20 -bottom-20 w-80 h-80 text-brand-indigo opacity-[0.03] pointer-events-none"></i>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.customer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/customer/usage.blade.php ENDPATH**/ ?>