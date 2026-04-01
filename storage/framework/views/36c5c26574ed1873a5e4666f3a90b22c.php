<?php $__env->startSection('title', 'Field_Matrix — Eugine Light'); ?>
<?php $__env->startSection('page-title', 'Daftar_Tugas_Lapangan'); ?>

<?php $__env->startSection('technician-content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Tactical Filters & Search Oracle -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8 px-2">
        <div class="relative flex-grow max-w-xl group">
            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-slate-400 group-focus-within:text-brand-indigo transition-colors duration-500">
                <i data-lucide="search" class="w-5 h-5"></i>
            </div>
            <input type="text" placeholder="Search subscriber identity or node ID..." 
                class="w-full pl-16 pr-8 py-5 bg-white border border-slate-200/60 rounded-[2rem] focus:border-brand-indigo/50 focus:ring-4 focus:ring-brand-indigo/5 transition-all text-saas-text-heading placeholder-slate-300 outline-none text-[13px] font-montserrat font-bold shadow-sm/soft">
        </div>
        
        <div class="flex items-center gap-4">
            <div class="relative min-w-[220px]">
                <select class="w-full px-8 py-5 bg-white border border-slate-200/60 rounded-2xl text-[10px] font-montserrat font-black text-slate-500 uppercase tracking-widest outline-none appearance-none hover:border-brand-indigo/50 transition-all cursor-pointer shadow-sm/soft">
                    <option value="">ALL_STATUS_NODES</option>
                    <option value="pending">PENDING_WAITING</option>
                    <option value="in_progress">ENGAGED_IN_FIELD</option>
                    <option value="completed">SETTLED_SUCCESS</option>
                </select>
                <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
            </div>
            <button class="w-14 h-14 bg-white border border-slate-200/60 rounded-2xl flex items-center justify-center text-slate-400 hover:text-brand-indigo transition-all shadow-sm/soft">
                <i data-lucide="refresh-cw" class="w-5 h-5"></i>
            </button>
        </div>
    </div>

    <!-- Operational Deployment Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-10 animate-in" style="animation-delay: 0.1s">
        <?php $__empty_1 = true; $__currentLoopData = $tasks ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-white border border-slate-200/60 rounded-[3.5rem] flex flex-col group hover:border-brand-indigo/20 hover:shadow-premium transition-all duration-700 relative overflow-hidden shadow-sm/soft <?php echo e($task->type == 'installation' ? 'border-t-4 border-t-brand-indigo' : 'border-t-4 border-t-danger-rose'); ?>">
            <!-- Tactical Glow Layer -->
            <div class="absolute top-0 right-0 w-48 h-48 <?php echo e($task->type == 'installation' ? 'bg-brand-indigo/5' : 'bg-danger-rose/5'); ?> rounded-full blur-[80px] opacity-0 group-hover:opacity-100 transition-opacity duration-1000"></div>

            <div class="p-10 lg:p-12 flex-1 space-y-8 relative z-10">
                <div class="flex justify-between items-start">
                    <div class="inline-flex items-center px-4 py-2 bg-slate-50 border border-slate-200/60 rounded-xl">
                        <i data-lucide="<?php echo e($task->type == 'installation' ? 'plus-circle' : 'wrench'); ?>" class="w-4 h-4 mr-3 <?php echo e($task->type == 'installation' ? 'text-brand-indigo' : 'text-danger-rose'); ?>"></i> 
                        <span class="text-[9px] font-montserrat font-black tracking-[0.2em] uppercase text-slate-500">
                            <?php echo e($task->type == 'installation' ? 'PROVISIONING' : 'TRIAGE_REPAIR'); ?>

                        </span>
                    </div>
                    <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => ''.e($task->status == 'completed' ? 'success' : ($task->status == 'in_progress' ? 'warning' : 'danger')).'','class' => '!py-2 px-5 !rounded-lg !tracking-widest']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => ''.e($task->status == 'completed' ? 'success' : ($task->status == 'in_progress' ? 'warning' : 'danger')).'','class' => '!py-2 px-5 !rounded-lg !tracking-widest']); ?>
                        <?php echo e(strtoupper(str_replace('_', ' ', $task->status))); ?>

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
                
                <div class="space-y-3">
                    <h3 class="text-2xl font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase group-hover:text-brand-indigo transition-colors duration-500 leading-none"><?php echo e($task->customer->name ?? 'UNKNOWN_NODE'); ?></h3>
                    <div class="flex items-start gap-3 pt-2">
                        <div class="w-6 h-6 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="map-pin" class="w-3 h-3 text-slate-400"></i>
                        </div>
                        <p class="text-[11px] font-montserrat font-bold text-saas-text-muted uppercase tracking-widest line-clamp-2 opacity-80 leading-relaxed">
                            <?php echo e($task->customer->address ?? 'COORDINATES_ENCRYPTED'); ?>

                        </p>
                    </div>
                </div>
                
                <!-- Schedule Metadata -->
                <div class="flex items-center gap-5 bg-slate-50/50 p-6 rounded-[2rem] border border-slate-200/40 shadow-inner/soft">
                    <div class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-brand-indigo shadow-sm/soft">
                        <i data-lucide="calendar" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <span class="block text-[9px] font-montserrat font-black uppercase tracking-[0.3em] text-slate-400 mb-2 leading-none">EXECUTION_EPOCH</span>
                        <span class="text-saas-text-heading text-[12px] font-plus-jakarta font-black tracking-widest uppercase tabular-nums leading-none"><?php echo e($task->scheduled_at ? $task->scheduled_at->format('d M Y • H:i') . ' WIB' : 'IMMEDIATE_QUEUE'); ?></span>
                    </div>
                </div>
            </div>
            
            <!-- Strategic Action Node -->
            <div class="p-10 bg-slate-50/30 border-t border-slate-100 space-y-6 relative z-10">
                <div class="grid grid-cols-2 gap-4">
                    <a href="<?php echo e(route('technician.tasks.show', $task->id)); ?>" class="flex items-center justify-center px-6 py-4 bg-white border border-slate-200 text-slate-400 rounded-2xl text-[10px] font-montserrat font-black uppercase tracking-widest hover:border-brand-indigo hover:text-brand-indigo transition-all shadow-sm/soft">
                        <i data-lucide="file-text" class="w-4 h-4 mr-3 opacity-60"></i> PACKET_DETAIL
                    </a>
                    <button class="flex items-center justify-center px-6 py-4 bg-white border border-slate-200 text-slate-400 rounded-2xl text-[10px] font-montserrat font-black uppercase tracking-widest hover:border-brand-indigo hover:text-brand-indigo transition-all shadow-sm/soft">
                        <i data-lucide="navigation" class="w-4 h-4 mr-3 opacity-60"></i> GNSS_MAP
                    </button>
                    
                    <?php if($task->status !== 'completed'): ?>
                    <button class="col-span-2 flex items-center justify-center px-8 py-5 bg-brand-indigo text-white rounded-2xl text-[11px] font-montserrat font-black uppercase tracking-[0.4em] hover:scale-[1.02] active:scale-95 transition-all shadow-layered-indigo group">
                        ENGAGE_FIELD_PROTOCOL <i data-lucide="zap" class="w-5 h-5 ml-4 group-hover:scale-125 transition-transform"></i>
                    </button>
                    
                    <!-- Rapid Intervention Modules -->
                    <div class="col-span-2 grid grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                         <button class="flex items-center justify-center px-4 py-3 bg-slate-50/50 border border-slate-200 rounded-xl text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 transition-all text-[9px] font-montserrat font-black uppercase tracking-widest active:translate-y-0.5">
                            <i data-lucide="refresh-cw" class="w-3.5 h-3.5 mr-2.5 text-brand-indigo/60"></i> REBOOT_ONT
                        </button>
                        <button class="flex items-center justify-center px-4 py-3 bg-slate-50/50 border border-slate-200 rounded-xl text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 transition-all text-[9px] font-montserrat font-black uppercase tracking-widest active:translate-y-0.5">
                            <i data-lucide="cog" class="w-3.5 h-3.5 mr-2.5 text-brand-indigo/60"></i> FAST_ZTP
                        </button>
                    </div>
                    <?php else: ?>
                    <div class="col-span-2 py-4 text-center">
                        <div class="inline-flex items-center gap-3 px-6 py-2 bg-success-emerald/5 border border-success-emerald/10 rounded-full">
                            <i data-lucide="check-circle" class="w-4 h-4 text-success-emerald"></i>
                            <span class="text-[10px] font-montserrat font-black text-success-emerald uppercase tracking-[0.2em]">PACKET_SETTLED_ARCHIVED</span>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <i data-lucide="activity" class="absolute -right-16 -bottom-16 w-64 h-64 text-brand-indigo opacity-[0.01] pointer-events-none group-hover:rotate-0 rotate-12 transition-transform duration-1000"></i>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-span-full py-48 bg-slate-50 rounded-[4rem] border border-dashed border-slate-200 text-center animate-pulse shadow-inner/soft">
            <div class="w-28 h-28 bg-white rounded-[2.5rem] border border-slate-200 flex items-center justify-center mx-auto mb-10 shadow-sm/soft">
                <i data-lucide="coffee" class="w-14 h-14 text-success-emerald"></i>
            </div>
            <h3 class="text-3xl font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tighter leading-none">Manifest_Clear_Oracle</h3>
            <p class="text-[11px] text-saas-text-muted font-montserrat font-bold uppercase tracking-[0.3em] mt-6 opacity-70">Zero tactical deployment packets awaiting evaluation in your sector.</p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Interface Paginator Hub -->
    <?php if(isset($tasks) && method_exists($tasks, 'links')): ?>
    <div class="pt-12 px-4">
        <?php echo e($tasks->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.technician', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/technician/tasks.blade.php ENDPATH**/ ?>