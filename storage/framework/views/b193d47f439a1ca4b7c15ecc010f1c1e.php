<?php $__env->startSection('title', 'Unit Intelligence: ' . $technician->name); ?>
<?php $__env->startSection('page-title', 'Engineering Performance Metrics'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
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
        <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-brand-indigo via-brand-indigo/30 to-transparent"></div>
        
        <div class="flex flex-col md:flex-row items-center gap-10 p-2">
            <!-- Unit Identity Pulse -->
            <div class="relative shrink-0 group">
                <div class="w-32 h-32 bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-[2.5rem] flex items-center justify-center text-brand-indigo shadow-inner group-hover:rotate-12 transition-transform duration-500">
                    <span class="text-4xl font-outfit font-black italic"><?php echo e(strtoupper(substr($technician->name, 0, 1))); ?></span>
                </div>
                <div class="absolute -bottom-2 -right-2 px-4 py-1.5 <?php echo e($technician->is_active ? 'bg-success-emerald' : 'bg-danger-rose'); ?> text-white text-[9px] font-outfit font-extrabold uppercase tracking-widest rounded-xl shadow-layered italic animate-in zoom-in duration-300">
                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-white mr-1.5 animate-pulse"></span>
                    <?php echo e($technician->is_active ? 'ACTIVE_FLIGHT' : 'INACTIVE_GROUND'); ?>

                </div>
            </div>

            <!-- Hub Metadata -->
            <div class="flex-1 space-y-4">
                <div class="flex flex-wrap items-center gap-4">
                    <h1 class="text-4xl md:text-5xl font-outfit font-black text-saas-text-heading tracking-tight uppercase leading-none italic"><?php echo e($technician->name); ?></h1>
                </div>
                
                <div class="flex flex-wrap items-center gap-x-8 gap-y-3">
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="shield-check" class="w-4 h-4 text-brand-indigo" style="stroke-width: 2"></i>
                        <span class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-widest italic leading-none">Role: <span class="text-saas-text-heading border-b border-brand-indigo/20 ml-1"><?php echo e(strtoupper($technician->role ?? 'FIELD_ENGINEER')); ?></span></span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="map-pin" class="w-4 h-4 text-slate-400" style="stroke-width: 2"></i>
                        <span class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-widest italic leading-none">Area: <span class="text-saas-text-heading ml-1"><?php echo e($technician->area_coverage ?? 'GLOBAL_UNRESTRICTED'); ?></span></span>
                    </div>
                </div>
            </div>

            <!-- Operations Center -->
            <div class="flex items-center gap-4 shrink-0">
                <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.technicians.edit', $technician),'variant' => 'secondary','size' => 'lg','class' => 'bg-white border-slate-200 text-saas-text-muted hover:border-warning-amber/30 hover:text-warning-amber shadow-sm italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.technicians.edit', $technician)),'variant' => 'secondary','size' => 'lg','class' => 'bg-white border-slate-200 text-saas-text-muted hover:border-warning-amber/30 hover:text-warning-amber shadow-sm italic']); ?>
                    <i data-lucide="edit-3" class="w-4 h-4 mr-2" style="stroke-width: 2"></i> CALIBRATE PROFILE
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
            </div>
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Performance Intelligence (Left) -->
        <div class="lg:col-span-8 space-y-8">
            <!-- Engineering Profile Matrix -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered']); ?>
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic mb-10 flex items-center gap-2">
                    <i data-lucide="fingerprint" class="w-4 h-4 text-brand-indigo"></i> Engineering Unit Profile
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-10">
                    <div class="space-y-1">
                        <p class="text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic opacity-60">Full Legal Name</p>
                        <p class="text-[14px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tight"><?php echo e($technician->name); ?></p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic opacity-60">Primary Communication</p>
                        <p class="text-[14px] font-geist font-bold text-saas-text-heading tabular-nums italic"><?php echo e($technician->phone ?? '- UNSPECIFIED -'); ?></p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic opacity-60">Authentication Email</p>
                        <p class="text-[14px] font-outfit font-bold text-saas-text-heading italic"><?php echo e($technician->email ?? 'NO_AUTH_CHANNEL'); ?></p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic opacity-60">Enlistment Date</p>
                        <p class="text-[14px] font-outfit font-bold text-saas-text-heading italic"><?php echo e($technician->created_at->format('d M Y')); ?> <span class="text-[10px] text-slate-300 ml-2">(<?php echo e($technician->created_at->diffForHumans()); ?>)</span></p>
                    </div>
                </div>
                
                <div class="mt-12 pt-10 border-t border-slate-100 flex flex-col md:flex-row gap-8">
                    <div class="flex-1 p-6 bg-slate-50 border border-slate-200/60 rounded-3xl shadow-sm/soft">
                        <div class="flex items-center gap-4 mb-4">
                            <i data-lucide="map" class="w-5 h-5 text-brand-indigo"></i>
                            <h4 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic">Operational Jurisdiction</h4>
                        </div>
                        <p class="text-[13px] font-outfit font-bold text-saas-text-muted italic leading-relaxed">
                            <?php echo e($technician->area_coverage ?? 'Assigned to global dynamic response fleet. No regional restriction detected.'); ?>

                        </p>
                    </div>
                    <div class="w-full md:w-64 p-6 bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-3xl flex flex-col items-center justify-center text-center">
                         <i data-lucide="award" class="w-8 h-8 text-brand-indigo mb-3"></i>
                         <p class="text-[10px] font-outfit font-black text-brand-indigo uppercase tracking-widest italic">Engineering Class</p>
                         <p class="text-[14px] font-outfit font-black text-saas-text-heading uppercase italic mt-1"><?php echo e(strtoupper($technician->role ?? 'FIELD_TECHNICIAN')); ?></p>
                    </div>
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

        <!-- Operational Metrics (Right) -->
        <div class="lg:col-span-4 space-y-8">
             <!-- Performance Statistics -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-brand-indigo text-white shadow-layered-indigo overflow-hidden relative']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-brand-indigo text-white shadow-layered-indigo overflow-hidden relative']); ?>
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 blur-3xl rounded-full"></div>
                <div class="absolute -left-10 -bottom-10 w-32 h-32 bg-indigo-400/20 blur-2xl rounded-full"></div>
                
                <div class="relative space-y-8">
                    <h3 class="text-[11px] font-outfit font-extrabold text-white/60 uppercase tracking-[0.2em] italic flex items-center gap-2">
                        <i data-lucide="trending-up" class="w-4 h-4"></i> Deployment Metrics
                    </h3>
                    
                    <div class="space-y-6">
                        <div class="flex items-center justify-between group">
                            <span class="text-[11px] font-outfit font-bold text-white/70 uppercase tracking-widest italic">Total Tasks</span>
                            <span class="text-3xl font-geist font-black italic tabular-nums group-hover:scale-110 transition-transform">0</span>
                        </div>
                        <div class="w-full h-1.5 bg-white/10 rounded-full overflow-hidden">
                            <div class="h-full bg-white transition-all duration-1000" style="width: 0%"></div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-4 bg-white/10 rounded-2xl backdrop-blur-sm border border-white/10">
                                <p class="text-[9px] font-outfit font-bold text-white/50 uppercase italic mb-1">COMPLETED</p>
                                <p class="text-xl font-geist font-black italic tabular-nums">0</p>
                            </div>
                            <div class="p-4 bg-white/10 rounded-2xl backdrop-blur-sm border border-white/10">
                                <p class="text-[9px] font-outfit font-bold text-white/50 uppercase italic mb-1">PENDING</p>
                                <p class="text-xl font-geist font-black italic tabular-nums">0</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pt-4 border-t border-white/10">
                        <p class="text-[9px] font-outfit font-bold text-white/40 uppercase tracking-widest italic text-center leading-relaxed">
                            PERFORMANCE INDEX: N/A <br> <span class="opacity-50">Requires more deployment data for calibration.</span>
                        </p>
                    </div>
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

            <!-- Deployment Archive (Placeholder) -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered p-8']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered p-8']); ?>
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic flex items-center gap-2">
                        <i data-lucide="history" class="w-4 h-4 text-slate-400"></i> Deployment Log
                    </h3>
                    <div class="px-2.5 py-0.5 bg-slate-50 border border-slate-200 rounded-md text-[8px] font-outfit font-black text-slate-400 uppercase tracking-widest italic leading-none">
                        HISTORY
                    </div>
                </div>
                
                <div class="py-12 text-center group grayscale opacity-40">
                    <i data-lucide="folder-search" class="w-12 h-12 mx-auto mb-4 text-slate-300 group-hover:rotate-12 transition-transform"></i>
                    <p class="text-[10px] font-outfit font-bold text-slate-400 uppercase tracking-[0.2em] italic leading-relaxed px-6">
                        No historical task engagement archived for this engineering unit
                    </p>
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
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/technicians/show.blade.php ENDPATH**/ ?>