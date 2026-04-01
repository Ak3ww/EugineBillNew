@section('page-title-prefix', 'Network Infrastructure')
<?php $__env->startSection('page-title-suffix', 'Hardware Layer Diagnostics'); ?>
<?php $__env->startSection('title', 'Backbone Explorer: ' . $olt->name); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <div class="flex items-center gap-4">
        <?php if (isset($component)) { $__componentOriginale5ca541831c72a09f823693a4ea64b1e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5ca541831c72a09f823693a4ea64b1e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.back-button','data' => ['route' => route('admin.olt.index')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.back-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.olt.index'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5ca541831c72a09f823693a4ea64b1e)): ?>
<?php $attributes = $__attributesOriginale5ca541831c72a09f823693a4ea64b1e; ?>
<?php unset($__attributesOriginale5ca541831c72a09f823693a4ea64b1e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5ca541831c72a09f823693a4ea64b1e)): ?>
<?php $component = $__componentOriginale5ca541831c72a09f823693a4ea64b1e; ?>
<?php unset($__componentOriginale5ca541831c72a09f823693a4ea64b1e); ?>
<?php endif; ?>
        <div class="h-4 w-px bg-slate-200"></div>
        <div class="flex flex-col">
            <h1 class="text-[12px] font-headings font-black text-saas-text-heading uppercase tracking-tight leading-none"><?php echo e($olt->name); ?></h1>
            <p class="text-[8px] font-headings font-bold text-slate-400 uppercase tracking-widest mt-1"><?php echo e($olt->brand); ?> <?php echo e($olt->model); ?> <span class="mx-1 text-slate-300">|</span> <?php echo e($olt->ip_address); ?></p>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <div class="flex items-center gap-3">
        <form action="<?php echo e(route('admin.olt.sync', $olt)); ?>" method="POST" id="syncForm" class="m-0">
            <?php echo csrf_field(); ?>
            <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['type' => 'button','variant' => 'primary','size' => 'sm','class' => 'h-9 px-6 shadow-glow-indigo font-black uppercase tracking-widest text-[9px]','onclick' => 'submitSync(this)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'primary','size' => 'sm','class' => 'h-9 px-6 shadow-glow-indigo font-black uppercase tracking-widest text-[9px]','onclick' => 'submitSync(this)']); ?>
                <i data-lucide="zap" class="w-3.5 h-3.5 mr-2"></i> TRIGGER_SYNC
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
        <div class="h-4 w-px bg-slate-200 mx-1"></div>
        <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.olt.edit', $olt),'variant' => 'secondary','size' => 'sm','class' => 'h-9 px-6 font-black uppercase tracking-widest text-[9px] border-slate-200']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.olt.edit', $olt)),'variant' => 'secondary','size' => 'sm','class' => 'h-9 px-6 font-black uppercase tracking-widest text-[9px] border-slate-200']); ?>
            <i data-lucide="settings-2" class="w-3.5 h-3.5 mr-2"></i> RECALIBRATE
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-1000 pb-24">

    <!-- Vital Dashboard (Global Health) -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-6 border-slate-200/60 shadow-sm transition-all hover:scale-[1.02]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-6 border-slate-200/60 shadow-sm transition-all hover:scale-[1.02]']); ?>
            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 text-center italic">Total Nodes</p>
            <p class="text-3xl font-geist font-black text-saas-text-heading italic tracking-tighter text-center tabular-nums"><?php echo e($olt->total_onus); ?></p>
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
        
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-6 border-success-emerald/20 shadow-sm transition-all hover:scale-[1.02]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-6 border-success-emerald/20 shadow-sm transition-all hover:scale-[1.02]']); ?>
            <p class="text-[9px] font-outfit font-bold text-success-emerald/60 uppercase tracking-widest mb-1 text-center italic">Active Live</p>
            <p class="text-3xl font-geist font-black text-success-emerald italic tracking-tighter text-center tabular-nums"><?php echo e($statusCounts['online']); ?></p>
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

        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-6 border-warning-amber/20 shadow-sm transition-all hover:scale-[1.02]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-6 border-warning-amber/20 shadow-sm transition-all hover:scale-[1.02]']); ?>
            <p class="text-[9px] font-outfit font-bold text-warning-amber/60 uppercase tracking-widest mb-1 text-center italic">Dying Gasp</p>
            <p class="text-3xl font-geist font-black text-warning-amber italic tracking-tighter text-center tabular-nums"><?php echo e($statusCounts['dyinggasp']); ?></p>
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

        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-6 border-danger-rose/20 shadow-sm transition-all hover:scale-[1.02]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-6 border-danger-rose/20 shadow-sm transition-all hover:scale-[1.02]']); ?>
            <p class="text-[9px] font-outfit font-bold text-danger-rose/60 uppercase tracking-widest mb-1 text-center italic">LOS Failure</p>
            <p class="text-3xl font-geist font-black text-danger-rose italic tracking-tighter text-center tabular-nums"><?php echo e($statusCounts['los']); ?></p>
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

        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-6 border-slate-200/60 shadow-sm transition-all hover:scale-[1.02]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-6 border-slate-200/60 shadow-sm transition-all hover:scale-[1.02]']); ?>
            <p class="text-[9px] font-outfit font-bold text-slate-300 uppercase tracking-widest mb-1 text-center italic">Offline</p>
            <p class="text-3xl font-geist font-black text-slate-300 italic tracking-tighter text-center tabular-nums"><?php echo e($statusCounts['offline']); ?></p>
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Technical Specifications (Left) -->
        <div class="lg:col-span-4 space-y-8">
            <!-- Hardware Inventory -->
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
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic mb-8 flex items-center gap-2">
                    <i data-lucide="cpu" class="w-4 h-4 text-brand-indigo"></i> Hardware Inventory
                </h3>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-100 rounded-2x shadow-sm/soft">
                        <span class="text-[10px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">Protocol Address</span>
                        <span class="text-[13px] font-geist font-black text-saas-text-heading tabular-nums"><?php echo e($olt->ip_address); ?></span>
                    </div>
                    <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-100 rounded-2x shadow-sm/soft">
                        <span class="text-[10px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">SNMP Listen Port</span>
                        <span class="text-[13px] font-geist font-black text-saas-text-heading tabular-nums tracking-widest"><?php echo e($olt->snmp_port); ?></span>
                    </div>
                    <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-100 rounded-2x shadow-sm/soft">
                        <span class="text-[10px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">PON Capacity</span>
                        <span class="text-[13px] font-geist font-black text-saas-text-heading tabular-nums"><?php echo e($olt->total_pon_ports); ?> Slots</span>
                    </div>
                    <?php if($olt->temperature): ?>
                    <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-100 rounded-2x shadow-sm/soft">
                        <span class="text-[10px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">Core Thermal</span>
                        <span class="text-[15px] font-geist font-black <?php echo e($olt->temperature > 50 ? 'text-danger-rose' : 'text-success-emerald'); ?> tabular-nums italic"><?php echo e($olt->temperature); ?>°C</span>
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

            <!-- Cooling Telemetry Hub -->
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
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic mb-8 flex items-center gap-2">
                    <i data-lucide="fan" class="w-4 h-4 text-success-emerald animate-spin-slow"></i> Cooling Telemetry
                </h3>
                
                <div class="space-y-4">
                    <?php $__empty_1 = true; $__currentLoopData = $olt->fans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-center justify-between p-4 bg-slate-50 border border-slate-200 rounded-3xl group/fan hover:border-success-emerald/30 transition-all shadow-sm/soft">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center <?php echo e($fan->status == 'online' ? 'text-success-emerald shadow-sm shadow-success-emerald/20' : 'text-danger-rose'); ?> transition-colors">
                                    <i data-lucide="fan" class="w-5 h-5 <?php echo e($fan->status == 'online' ? 'animate-spin-slow' : ''); ?>" style="stroke-width: 1.5"></i>
                                </div>
                                <div>
                                    <p class="text-[11px] font-outfit font-black text-saas-text-heading uppercase tracking-tight italic"><?php echo e($fan->fan_name); ?></p>
                                    <p class="text-[8px] font-outfit font-bold text-slate-400 uppercase tracking-widest mt-0.5">Axial Unit #<?php echo e($loop->iteration); ?></p>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="flex items-center gap-2 justify-end">
                                    <p class="text-sm font-geist font-black text-saas-text-heading tabular-nums italic"><?php echo e(number_format($fan->speed_rpm)); ?></p>
                                    <span class="text-[8px] font-outfit font-bold text-slate-300 uppercase italic">RPM</span>
                                </div>
                                <span class="text-[7px] font-outfit font-black uppercase tracking-[0.2em] <?php echo e($fan->status == 'online' ? 'text-success-emerald' : 'text-danger-rose'); ?> italic"><?php echo e($fan->status); ?></span>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="py-10 text-center bg-slate-50/50 rounded-3xl border border-slate-200 border-dashed opacity-60">
                            <p class="text-[10px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-relaxed px-6">Hardware fan telemetry not established for this chassis</p>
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
        </div>

        <!-- Port Matrix & Registry (Right) -->
        <div class="lg:col-span-8 space-y-8">
            <!-- Port Interface Matrix -->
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
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic flex items-center gap-2">
                        <i data-lucide="zap" class="w-4 h-4 text-warning-amber"></i> PON Interface Matrix
                    </h3>
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-slate-50 rounded-xl border border-slate-100 shadow-sm/soft">
                        <span class="text-[9px] font-outfit font-black text-slate-400 uppercase tracking-widest italic opacity-60">Live Dynamics Only</span>
                        <div class="w-1.5 h-1.5 rounded-full bg-success-emerald animate-pulse"></div>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    <?php $__currentLoopData = $olt->ponPorts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $port): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="p-5 bg-white border border-slate-100 rounded-3xl shadow-sm/soft hover:shadow-layered transition-all group relative overflow-hidden">
                            <!-- Port Background Decor -->
                            <div class="absolute -right-2 -bottom-2 opacity-[0.03] group-hover:opacity-[0.08] group-hover:scale-125 transition-all duration-500">
                                <i data-lucide="network" class="w-16 h-16 text-brand-indigo"></i>
                            </div>

                            <div class="flex justify-between items-start mb-5 relative z-10">
                                <div class="w-9 h-9 border border-slate-200 bg-white rounded-xl flex items-center justify-center text-slate-300 group-hover:text-brand-indigo group-hover:border-brand-indigo/30 transition-all shadow-sm">
                                    <i data-lucide="link" class="w-4 h-4" style="stroke-width: 1.5"></i>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[8px] font-outfit font-black uppercase tracking-widest <?php echo e($port->status == 'up' ? 'text-success-emerald' : 'text-danger-rose'); ?> italic"><?php echo e($port->status); ?></span>
                                    <div class="w-1.5 h-1.5 rounded-full <?php echo e($port->status == 'up' ? 'bg-success-emerald shadow-sm shadow-success-emerald/50' : 'bg-danger-rose shadow-sm shadow-danger-rose/50'); ?>"></div>
                                </div>
                            </div>
                            <div class="relative z-10">
                                <p class="text-[12px] font-geist font-black text-saas-text-heading tracking-tight italic"><?php echo e($port->port_name); ?></p>
                                <div class="flex items-baseline gap-1 mt-1">
                                    <span class="text-2xl font-geist font-black text-brand-indigo tabular-nums italic"><?php echo e($port->online_onus); ?></span>
                                    <span class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic opacity-60">/ <?php echo e($port->total_onus); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

            <!-- ONU Registry Matrix -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered overflow-hidden p-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered overflow-hidden p-0']); ?>
                <div class="p-8 pb-4 flex items-center justify-between">
                     <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic flex items-center gap-2">
                        <i data-lucide="layers" class="w-4 h-4 text-brand-indigo"></i> ONU Distributed Registry
                    </h3>
                    <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.olt.onu.create', ['olt_id' => $olt->id]),'variant' => 'secondary','size' => 'sm','class' => 'py-2.5 px-6 font-bold text-[9px] italic border-slate-200']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.olt.onu.create', ['olt_id' => $olt->id])),'variant' => 'secondary','size' => 'sm','class' => 'py-2.5 px-6 font-bold text-[9px] italic border-slate-200']); ?>
                        PROVISION NODE <i data-lucide="plus-circle" class="w-3 h-3 ml-2"></i>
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

                <?php if (isset($component)) { $__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.data-table','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <thead class="bg-slate-50/50 border-y border-slate-200/60">
                        <tr>
                            <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Telemetry</th>
                            <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Node Identity / Serial</th>
                            <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Associated Entity</th>
                            <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-center">RX Dynamics</th>
                            <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <?php $__empty_1 = true; $__currentLoopData = $onus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $onu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                                <td class="px-8 py-5">
                                    <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $onu->status === 'online' ? 'success' : ($onu->status === 'los' ? 'danger' : ($onu->status === 'dyinggasp' ? 'warning' : 'neutral')),'size' => 'sm','class' => 'italic font-extrabold leading-none']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($onu->status === 'online' ? 'success' : ($onu->status === 'los' ? 'danger' : ($onu->status === 'dyinggasp' ? 'warning' : 'neutral'))),'size' => 'sm','class' => 'italic font-extrabold leading-none']); ?>
                                        <?php echo e(strtoupper($onu->status)); ?>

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
                                </td>
                                <td class="px-8 py-5">
                                    <div class="space-y-0.5">
                                        <p class="text-[12px] font-geist font-bold text-saas-text-heading tracking-widest uppercase group-hover:text-brand-indigo transition-colors"><?php echo e($onu->serial_number); ?></p>
                                        <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic tracking-widest leading-none opacity-60"><?php echo e($onu->name ?? 'IDENT_GENERIC'); ?></p>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <?php if($onu->customer): ?>
                                        <a href="<?php echo e(route('admin.customers.show', $onu->customer)); ?>" class="flex items-center gap-3 group/link max-w-xs">
                                            <div class="w-8 h-8 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-[11px] font-black text-slate-400 group-hover/link:text-brand-indigo group-hover/link:border-brand-indigo/30 transition-all shadow-sm">
                                                <?php echo e(substr($onu->customer->name, 0, 1)); ?>

                                            </div>
                                            <div class="space-y-0.5">
                                                <span class="text-[11px] font-outfit font-extrabold text-saas-text-muted group-hover/link:text-saas-text-heading transition-all uppercase italic tracking-tight block truncate"><?php echo e($onu->customer->name); ?></span>
                                                <span class="text-[8px] font-outfit font-bold text-slate-300 uppercase tracking-widest block italic leading-none">Service_Account</span>
                                            </div>
                                        </a>
                                    <?php else: ?>
                                        <div class="flex items-center gap-2 text-slate-300 opacity-60 italic">
                                            <i data-lucide="user-minus" class="w-3.5 h-3.5"></i>
                                            <span class="text-[9px] font-outfit font-bold uppercase tracking-widest">UNASSOCIATED</span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-8 py-5">
                                    <?php if($onu->rx_power): ?>
                                        <div class="flex flex-col items-center gap-2">
                                            <?php 
                                                $power = $onu->rx_power;
                                                $pColor = $power >= -25 ? 'bg-success-emerald' : ($power >= -28 ? 'bg-warning-amber' : 'bg-danger-rose');
                                                $pText = $power >= -25 ? 'text-success-emerald' : ($power >= -28 ? 'text-warning-amber' : 'text-danger-rose');
                                            ?>
                                            <div class="flex justify-center items-center gap-2">
                                                <p class="text-[12px] font-geist font-black <?php echo e($pText); ?> tabular-nums leading-none tracking-tight"><?php echo e($power); ?> <small class="text-[9px] opacity-60 font-bold ml-0.5">dBm</small></p>
                                            </div>
                                            <div class="w-24 h-1.5 bg-slate-100 rounded-full overflow-hidden border border-slate-200/50">
                                                <div class="h-full <?php echo e($pColor); ?> transition-all duration-1000" style="width: <?php echo e(min(100, max(5, ((-$power - 15) / 15) * 100))); ?>%"></div>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center">
                                            <span class="text-[9px] font-outfit font-bold text-slate-300 tracking-widest italic opacity-60 uppercase">- SILENCED -</span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <a href="<?php echo e(route('admin.olt.onu.show', $onu)); ?>" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Node Diagnostic Intelligence">
                                        <i data-lucide="zap" class="w-4 h-4" style="stroke-width: 1.5"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="px-8 py-32 text-center">
                                    <div class="w-20 h-20 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 border border-slate-100 grayscale opacity-40">
                                        <i data-lucide="layout-grid" class="w-10 h-10 text-slate-400"></i>
                                    </div>
                                    <h5 class="text-lg font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic leading-none">Vacuum Detected</h5>
                                    <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.2em] mt-3 italic opacity-60 leading-none">No distributed nodes registered on this backbone chassis.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0)): ?>
<?php $attributes = $__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0; ?>
<?php unset($__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0)): ?>
<?php $component = $__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0; ?>
<?php unset($__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0); ?>
<?php endif; ?>
                
                <?php if($onus->hasPages()): ?>
                <div class="p-8 border-t border-slate-100">
                    <?php echo e($onus->links('vendor.pagination.enterprise')); ?>

                </div>
                <?php endif; ?>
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

<style>
    @keyframes spin-slow {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .animate-spin-slow {
        animation: spin-slow 2s linear infinite;
    }
</style>

<?php $__env->startPush('scripts'); ?>
<script>
    function submitSync(btn) {
        btn.disabled = true;
        btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin mr-2"></div> SYNCHRONIZING...';
        btn.classList.add('opacity-80', 'cursor-wait');
        document.getElementById('syncForm').submit();
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/olt/show.blade.php ENDPATH**/ ?>