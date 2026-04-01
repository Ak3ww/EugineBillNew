<?php $__env->startSection('title', 'Control_Center — Eugine Light'); ?>
<?php $__env->startSection('page-title', 'Pusat_Kendali_Lapangan'); ?>

<?php $__env->startSection('technician-content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24" x-data="{ syncComplete: false }">
    <!-- Field_Ops Hero Node -->
    <div class="relative bg-white border border-slate-200/60 p-10 lg:p-14 rounded-[3.5rem] overflow-hidden shadow-sm/soft group">
        <!-- Animated Background Pulses -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-brand-indigo/5 rounded-full blur-[100px] group-hover:bg-brand-indigo/10 transition-all duration-1000"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-brand-indigo/5 rounded-full blur-[100px] group-hover:bg-brand-indigo/10 transition-all duration-1000"></div>
        
        <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-12">
            <div class="flex flex-col lg:flex-row items-center gap-10">
                <div class="relative">
                    <div class="absolute inset-0 bg-brand-indigo/10 rounded-[2rem] blur-xl animate-pulse"></div>
                    <div class="w-24 h-24 lg:w-28 lg:h-28 rounded-[2.5rem] bg-white border border-slate-100 flex items-center justify-center shadow-inner/soft relative z-10 scale-110 group-hover:rotate-6 transition-transform duration-500">
                        <i data-lucide="shield-check" class="w-12 h-12 text-brand-indigo"></i>
                    </div>
                </div>
                <div class="text-center lg:text-left space-y-4">
                    <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                        <span class="text-[10px] font-montserrat font-black text-brand-indigo uppercase tracking-[0.3em]">FIELD_COMMAND_ACTIVE</span>
                    </div>
                    <h1 class="text-4xl lg:text-5xl font-plus-jakarta font-black tracking-tight text-saas-text-heading uppercase leading-none">
                        Welcome, <span class="text-brand-indigo"><?php echo e($technician->name ?? 'Op_Agent'); ?></span>
                    </h1>
                    <div class="flex items-center justify-center lg:justify-start gap-5">
                        <div class="flex items-center gap-2 px-4 py-1.5 bg-slate-50 border border-slate-200 rounded-lg">
                            <i data-lucide="zap" class="w-3.5 h-3.5 text-brand-indigo"></i>
                            <span class="text-[10px] font-montserrat font-black text-slate-500 uppercase tracking-widest leading-none"><?php echo e(strtoupper($technician->role ?? 'FIELD_TECHNICIAN')); ?></span>
                        </div>
                        <div class="flex items-center gap-2 px-4 py-1.5 bg-slate-50 border border-slate-200 rounded-lg">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400"></i>
                            <span class="text-[10px] font-montserrat font-black text-slate-500 uppercase tracking-widest leading-none"><?php echo e(strtoupper($technician->area ?? 'GLOBAL_ZONE')); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col items-center lg:items-end gap-6">
                 <div class="px-10 py-8 bg-slate-50/50 rounded-[2.5rem] border border-slate-200/60 text-center shadow-inner/soft backdrop-blur-md min-w-[200px] group-hover:border-brand-indigo/20 transition-all">
                    <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-[0.3em] mb-3">MONTHLY_KPI_LOAD</p>
                    <p class="text-5xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter uppercase leading-none font-tabular"><?php echo e($monthTasks ?? 0); ?></p>
                </div>
                <p class="text-[9px] font-montserrat font-bold text-slate-400 uppercase tracking-widest">Node Status: <span class="text-success-emerald">Operational</span></p>
            </div>
        </div>
    </div>

    <!-- Live Performance Matrix -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10 animate-in" style="animation-delay: 0.1s">
        <!-- Tasks Today -->
        <div class="bg-white border border-slate-200/60 p-10 rounded-[3rem] shadow-sm/soft hover:shadow-layered transition-all group overflow-hidden relative border-l-4 border-l-brand-indigo">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-[0.3em] mb-4 leading-none">DAILY_QUEUE</p>
                    <p class="text-4xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter font-tabular leading-none"><?php echo e($todayTasks ?? 0); ?></p>
                </div>
                <div class="w-16 h-16 bg-brand-indigo/5 rounded-2xl flex items-center justify-center border border-brand-indigo/10 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                    <i data-lucide="clipboard-list" class="w-8 h-8 text-brand-indigo"></i>
                </div>
            </div>
            <i data-lucide="list-todo" class="absolute -right-8 -bottom-8 w-32 h-32 text-brand-indigo opacity-[0.03] pointer-events-none group-hover:rotate-0 transition-transform"></i>
        </div>

        <!-- Success Load -->
        <div class="bg-white border border-slate-200/60 p-10 rounded-[3rem] shadow-sm/soft hover:shadow-layered transition-all group overflow-hidden relative border-l-4 border-l-success-emerald">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-[0.3em] mb-4 leading-none">SETTLED_TASKS</p>
                    <p class="text-4xl font-plus-jakarta font-black text-success-emerald tracking-tighter font-tabular leading-none"><?php echo e($completedTasks ?? 0); ?></p>
                </div>
                <div class="w-16 h-16 bg-success-emerald/5 rounded-2xl flex items-center justify-center border border-success-emerald/10 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                    <i data-lucide="check-circle-2" class="w-8 h-8 text-success-emerald"></i>
                </div>
            </div>
            <i data-lucide="verified" class="absolute -right-8 -bottom-8 w-32 h-32 text-success-emerald opacity-[0.03] pointer-events-none group-hover:rotate-0 transition-transform"></i>
        </div>

        <!-- Latency / Delayed -->
        <div class="bg-white border border-slate-200/60 p-10 rounded-[3rem] shadow-sm/soft hover:shadow-layered transition-all group overflow-hidden relative border-l-4 border-l-danger-rose">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-[0.3em] mb-4 leading-none">ANOMALIES_LOAD</p>
                    <p class="text-4xl font-plus-jakarta font-black text-danger-rose tracking-tighter font-tabular leading-none"><?php echo e($pendingTasks ?? 0); ?></p>
                </div>
                <div class="w-16 h-16 bg-danger-rose/5 rounded-2xl flex items-center justify-center border border-danger-rose/10 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                    <i data-lucide="alert-circle" class="w-8 h-8 text-danger-rose"></i>
                </div>
            </div>
            <i data-lucide="activity" class="absolute -right-8 -bottom-8 w-32 h-32 text-danger-rose opacity-[0.03] pointer-events-none group-hover:rotate-0 transition-transform"></i>
        </div>
    </div>

    <!-- Active Task Matrix (Queue) -->
    <div class="bg-white border border-slate-200/60 rounded-[3.5rem] overflow-hidden shadow-sm/soft animate-in" style="animation-delay: 0.2s">
        <div class="p-10 lg:p-12 border-b border-slate-100 flex flex-col md:flex-row justify-between items-center gap-8 bg-slate-50/30">
            <div class="flex items-center gap-6">
                <div class="w-14 h-14 bg-white border border-slate-200 text-brand-indigo rounded-2xl flex items-center justify-center shadow-sm/soft">
                    <i data-lucide="clock" class="w-7 h-7"></i>
                </div>
                <div>
                    <h3 class="text-xl font-montserrat font-black text-saas-text-heading uppercase tracking-tight">Provisioning_Queue</h3>
                    <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-1">Real-time scheduled installations and repair packets</p>
                </div>
            </div>
            <a href="<?php echo e(route('technician.tasks')); ?>" class="px-8 py-4 bg-white border border-slate-200 rounded-2xl text-[10px] font-montserrat font-black text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/50 transition-all uppercase tracking-[0.2em] shadow-sm/soft">
                LOAD_FULL_MANIFEST
            </a>
        </div>

        <div class="divide-y divide-slate-100/60">
            <?php $__empty_1 = true; $__currentLoopData = $tasks ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="p-10 lg:p-12 flex flex-col md:flex-row items-center justify-between gap-10 hover:bg-slate-50/50 transition-all group relative overflow-hidden">
                <div class="flex items-center gap-10 w-full md:w-auto relative z-10">
                    <div class="w-16 h-16 <?php echo e($task->type == 'installation' ? 'bg-brand-indigo/5 text-brand-indigo border-brand-indigo/10' : 'bg-danger-rose/5 text-danger-rose border-danger-rose/10'); ?> rounded-[2rem] flex items-center justify-center border group-hover:scale-110 group-hover:rotate-6 transition-all duration-500 shadow-inner/soft">
                        <i data-lucide="<?php echo e($task->type == 'installation' ? 'plus-circle' : 'wrench'); ?>" class="w-8 h-8"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-4">
                            <h4 class="text-xl font-montserrat font-black text-saas-text-heading tracking-tight uppercase group-hover:text-brand-indigo transition-all"><?php echo e($task->customer->name ?? 'NODE_NULL'); ?></h4>
                            <span class="text-[10px] bg-slate-100 text-slate-400 px-3 py-1 rounded-lg font-plus-jakarta font-bold tracking-widest uppercase">#<?php echo e($task->customer->customer_id ?? 'ID-ERR'); ?></span>
                        </div>
                        <div class="flex items-center gap-3 mt-4">
                             <div class="w-6 h-6 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center">
                                <i data-lucide="map-pin" class="w-3 h-3 text-slate-400"></i>
                             </div>
                             <p class="text-[11px] text-saas-text-muted font-montserrat font-bold uppercase tracking-widest opacity-80 decoration-brand-indigo/30 underline-offset-4"><?php echo e($task->customer->address ?? 'COORDINATES_UNAVAILABLE'); ?></p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-10 w-full md:w-auto justify-between md:justify-end relative z-10">
                    <div class="text-right hidden sm:block">
                        <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-widest mb-3">SCHEDULED_EPOCH</p>
                        <p class="text-sm font-plus-jakarta font-black text-saas-text-heading leading-none tracking-widest tabular-nums"><?php echo e($task->scheduled_at ? $task->scheduled_at->format('H:i') . ' WIB' : 'IMMEDIATE'); ?></p>
                    </div>
                    
                    <div class="flex items-center gap-6">
                        <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => ''.e($task->status == 'completed' ? 'success' : ($task->status == 'in_progress' ? 'warning' : 'danger')).'','class' => '!py-3 px-8 min-w-[140px] text-center !rounded-xl !tracking-[0.2em]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => ''.e($task->status == 'completed' ? 'success' : ($task->status == 'in_progress' ? 'warning' : 'danger')).'','class' => '!py-3 px-8 min-w-[140px] text-center !rounded-xl !tracking-[0.2em]']); ?>
                            <?php echo e(strtoupper($task->status)); ?>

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
                        
                        <a href="<?php echo e(route('technician.tasks.show', $task->id)); ?>" class="w-16 h-16 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/50 hover:shadow-glow-indigo transition-all group/btn shadow-sm/soft">
                            <i data-lucide="arrow-right" class="w-6 h-6 group-hover/btn:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>
                <i data-lucide="activity" class="absolute -right-12 -bottom-12 w-48 h-48 text-brand-indigo opacity-[0.02] pointer-events-none group-hover:rotate-0 rotate-12 transition-transform duration-700"></i>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="py-48 text-center space-y-8 grayscale opacity-60">
                <div class="w-24 h-24 bg-slate-50 rounded-[3rem] flex items-center justify-center mx-auto text-slate-200 border border-slate-100 shadow-inner/soft">
                    <i data-lucide="check" class="w-12 h-12 text-success-emerald"></i>
                </div>
                <div>
                    <h5 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-widest">Clear_Manifest</h5>
                    <p class="text-[10px] font-montserrat font-bold text-saas-text-muted mt-2 uppercase">Zero pending technical packets localized in the queue.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Field Strategic Tools Matrix -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 animate-in" style="animation-delay: 0.3s">
        <!-- Live Signal Mapping Node -->
        <a href="<?php echo e(route('technician.map')); ?>" class="bg-white border border-slate-200/60 p-12 lg:p-14 rounded-[4rem] group overflow-hidden relative border-l-8 border-l-brand-indigo shadow-sm/soft hover:shadow-premium transition-all duration-700">
            <div class="absolute -right-10 -bottom-10 opacity-10 group-hover:scale-110 group-hover:opacity-20 transition-all duration-1000">
                 <i data-lucide="map" class="w-72 h-72 text-brand-indigo"></i>
            </div>
            <div class="relative z-10 flex flex-col justify-between h-full space-y-12">
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-2 h-2 bg-brand-indigo rounded-full animate-pulse"></span>
                        <p class="text-[10px] font-montserrat font-extrabold text-brand-indigo uppercase tracking-[0.4em] leading-none">GEOSPATIAL_INTEL</p>
                    </div>
                    <h3 class="text-3xl font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tighter leading-none mb-6">GNSS Network <span class="text-brand-indigo">Real-time</span></h3>
                    <p class="text-[11px] text-saas-text-muted font-montserrat font-bold uppercase tracking-widest leading-relaxed max-w-[340px] opacity-80">
                        Strategic navigation to ODP clusters, signal-loss diagnostics, and incident epicenter triangulation.
                    </p>
                </div>
                <div class="flex items-center gap-4 text-brand-indigo font-montserrat font-black text-[11px] uppercase tracking-[0.4em] group-hover:translate-x-3 transition-transform">
                    ENGAGE_NAV_ENGINE <i data-lucide="compass" class="w-5 h-5 group-hover:rotate-45 transition-transform"></i>
                </div>
            </div>
        </a>

        <!-- Fast_Triage Multi-Toolkit -->
        <div class="bg-white border border-slate-200/60 p-10 lg:p-14 rounded-[4rem] shadow-sm/soft relative overflow-hidden group">
             <div class="flex items-center gap-6 mb-12">
                <div class="w-14 h-14 bg-brand-indigo/5 text-brand-indigo rounded-2xl flex items-center justify-center border border-brand-indigo/10 shadow-inner/soft group-hover:scale-110 transition-transform">
                    <i data-lucide="settings-2" class="w-7 h-7"></i>
                </div>
                <div>
                    <h3 class="text-[16px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight leading-none">Field_Triage Multi-Tools</h3>
                    <p class="text-[9px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-2 leading-none">Atomic diagnostic intervention protocols</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-8 relative z-10">
                 <button @click="$store.techOps.triggerSync()" class="flex flex-col items-center justify-center p-10 bg-slate-50 border border-slate-100 rounded-[2.5rem] hover:border-brand-indigo transition-all group/btn shadow-sm/soft active:scale-95">
                     <div class="w-16 h-16 bg-white border border-slate-200 rounded-2xl flex items-center justify-center mb-6 group-hover/btn:shadow-glow-indigo transition-all">
                        <i data-lucide="zap" class="w-8 h-8 text-brand-indigo group-hover/btn:scale-125 transition-transform" :class="$store.techOps.isSyncing ? 'animate-bounce' : ''"></i>
                     </div>
                     <span class="text-[10px] font-montserrat font-black text-slate-500 uppercase tracking-widest">OLT_SIGNAL_SYNC</span>
                 </button>
                 <button @click="$store.techOps.triggerSync()" class="flex flex-col items-center justify-center p-10 bg-slate-50 border border-slate-100 rounded-[2.5rem] hover:border-success-emerald transition-all group/btn shadow-sm/soft active:scale-95">
                     <div class="w-16 h-16 bg-white border border-slate-200 rounded-2xl flex items-center justify-center mb-6 group-hover/btn:shadow-glow-emerald transition-all">
                        <i data-lucide="user-check" class="w-8 h-8 text-success-emerald group-hover/btn:scale-125 transition-transform" :class="$store.techOps.isSyncing ? 'animate-spin' : ''"></i>
                     </div>
                     <span class="text-[10px] font-montserrat font-black text-slate-500 uppercase tracking-widest">RADIUS_NODE_AUDIT</span>
                 </button>
            </div>
            
            <div class="mt-8 text-center text-[9px] font-montserrat font-bold text-slate-400 uppercase tracking-widest" x-show="$store.techOps.lastSync">
                LAST_SYNC_EPOCH: <span x-text="$store.techOps.lastSync" class="text-brand-indigo"></span>
            </div>
            
            <i data-lucide="shield-half" class="absolute -right-12 -bottom-12 w-48 h-48 text-brand-indigo opacity-[0.02] pointer-events-none group-hover:rotate-0 rotate-12 transition-all duration-1000"></i>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.technician', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/technician/dashboard.blade.php ENDPATH**/ ?>