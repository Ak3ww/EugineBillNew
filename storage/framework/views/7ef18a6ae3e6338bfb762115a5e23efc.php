<?php $__env->startSection('title', 'Node Insight: ' . $ipMonitor->ip_address); ?>
<?php $__env->startSection('page-title', 'Surveillance Deep Telemetry'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Navigation Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="flex items-center gap-8">
            <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.ip-monitor.index'),'variant' => 'secondary','size' => 'lg','class' => 'w-14 h-14 p-0 flex items-center justify-center rounded-2xl shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.ip-monitor.index')),'variant' => 'secondary','size' => 'lg','class' => 'w-14 h-14 p-0 flex items-center justify-center rounded-2xl shadow-sm']); ?>
                <i data-lucide="arrow-left" class="w-6 h-6"></i>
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
            <div>
                <div class="flex items-center gap-4">
                    <h1 class="text-4xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none"><?php echo e($ipMonitor->ip_address); ?></h1>
                    <div class="flex items-center gap-2 px-3 py-1 bg-<?php echo e($ipMonitor->status === 'up' ? 'success-emerald' : 'danger-rose'); ?>/5 border border-<?php echo e($ipMonitor->status === 'up' ? 'success-emerald' : 'danger-rose'); ?>/10 rounded-full">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-<?php echo e($ipMonitor->status === 'up' ? 'success-emerald' : 'danger-rose'); ?> opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-<?php echo e($ipMonitor->status === 'up' ? 'success-emerald' : 'danger-rose'); ?>"></span>
                        </span>
                        <span class="text-[9px] font-outfit font-black text-<?php echo e($ipMonitor->status === 'up' ? 'success-emerald' : 'danger-rose'); ?> uppercase tracking-widest italic"><?php echo e($ipMonitor->status); ?></span>
                    </div>
                </div>
                <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                    <?php echo e($ipMonitor->display_name); ?> • NODE_TELEMETRY
                </p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="pingNow()" class="px-10 py-5 bg-success-emerald text-white rounded-[2rem] text-[10px] font-outfit font-black uppercase tracking-widest hover:shadow-layered-success transition-all active:scale-95 flex items-center gap-3 italic">
                <i data-lucide="zap" class="w-5 h-5" id="ping-icon"></i> EXECUTE_PROBE
            </button>
            <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.ip-monitor.edit', $ipMonitor),'variant' => 'secondary','size' => 'lg','class' => 'w-14 h-14 p-0 flex items-center justify-center rounded-2xl shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.ip-monitor.edit', $ipMonitor)),'variant' => 'secondary','size' => 'lg','class' => 'w-14 h-14 p-0 flex items-center justify-center rounded-2xl shadow-sm']); ?>
                <i data-lucide="settings-2" class="w-6 h-6"></i>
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Main Telemetry Horizon (Left) -->
        <div class="lg:col-span-8 space-y-8">
            <!-- Global Pulse Sensors -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-6 overflow-hidden relative']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-6 overflow-hidden relative']); ?>
                    <div class="absolute -right-4 -top-4 opacity-[0.03]">
                        <i data-lucide="activity" class="w-16 h-16 text-saas-text-heading"></i>
                    </div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-2 italic leading-none">Operational State</p>
                    <p class="text-2xl font-outfit font-black text-<?php echo e($ipMonitor->status === 'up' ? 'success-emerald' : 'danger-rose'); ?> italic uppercase tracking-tight"><?php echo e($ipMonitor->status); ?></p>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-6']); ?>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-2 italic leading-none">Live Latency</p>
                    <div class="flex items-end gap-1">
                        <p class="text-2xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums leading-none"><?php echo e($ipMonitor->latency_ms ?? '--'); ?></p>
                        <span class="text-[9px] font-outfit font-black text-slate-300 uppercase italic">MS</span>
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

                <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-6 border-'.e($uptimeStats['uptime_percent'] >= 99 ? 'success-emerald' : 'warning-amber').'/20']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-6 border-'.e($uptimeStats['uptime_percent'] >= 99 ? 'success-emerald' : 'warning-amber').'/20']); ?>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-2 italic leading-none">Uptime Ledger (30D)</p>
                    <p class="text-2xl font-geist font-black text-<?php echo e($uptimeStats['uptime_percent'] >= 99 ? 'success-emerald' : 'warning-amber'); ?> italic tracking-tighter tabular-nums leading-none"><?php echo e($uptimeStats['uptime_percent']); ?>%</p>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-6']); ?>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-2 italic leading-none">Avg Response</p>
                    <div class="flex items-end gap-1">
                        <p class="text-2xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums leading-none"><?php echo e($uptimeStats['avg_latency_ms'] ?? '--'); ?></p>
                        <span class="text-[9px] font-outfit font-black text-slate-300 uppercase italic">MS</span>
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

            <!-- Visualization: Heartbeat Matrix -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered p-10 relative overflow-hidden group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered p-10 relative overflow-hidden group']); ?>
                <div class="flex items-center justify-between mb-12 relative z-10">
                    <div class="flex items-center gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                            <i data-lucide="bar-chart-3" class="w-5 h-5" style="stroke-width: 1.5"></i>
                        </div>
                        <div class="space-y-0.5">
                            <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Heartbeat Visualization</h3>
                            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">7D_TEMPORAL_UPTIME_MATRIX</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-6">
                        <div class="flex items-center gap-2 capitalize">
                            <span class="w-2 h-2 rounded-full bg-success-emerald shadow-sm"></span>
                            <span class="text-[9px] font-outfit font-bold text-saas-text-muted uppercase italic tracking-widest">STABLE_LINK</span>
                        </div>
                        <div class="flex items-center gap-2 capitalize">
                            <span class="w-2 h-2 rounded-full bg-danger-rose shadow-sm"></span>
                            <span class="text-[9px] font-outfit font-bold text-saas-text-muted uppercase italic tracking-widest">DEGRADED_STATE</span>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-end justify-between h-56 gap-4 px-2 relative z-10">
                    <?php $__currentLoopData = $dailyData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex-1 flex flex-col items-center group">
                        <div class="w-full bg-slate-50 border border-slate-100 rounded-[1.5rem] relative h-full transition-all group-hover:bg-slate-100/50 group-hover:border-slate-200 overflow-hidden shadow-inner/soft">
                            <div class="absolute bottom-0 left-0 right-0 bg-<?php echo e($day['uptime'] >= 99 ? 'success-emerald' : ($day['uptime'] >= 95 ? 'warning-amber' : 'danger-rose')); ?> opacity-[0.85] rounded-t-[1rem] transition-all duration-1000 group-hover:opacity-100" style="height: <?php echo e($day['uptime']); ?>%">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/5 to-transparent"></div>
                            </div>
                            
                            <!-- Premium Tooltip -->
                            <div class="absolute -top-14 left-1/2 -translate-x-1/2 bg-saas-text-heading text-white px-5 py-2.5 rounded-2xl text-[10px] font-outfit font-black uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-all pointer-events-none whitespace-nowrap z-20 shadow-layered italic border border-white/10 scale-90 group-hover:scale-100">
                                <?php echo e($day['uptime']); ?>% UPTIME_RATE
                            </div>
                        </div>
                        <span class="text-[10px] font-geist font-black text-slate-400 mt-6 uppercase tracking-tighter italic opacity-60 tabular-nums"><?php echo e($day['label']); ?></span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <i data-lucide="pulse" class="absolute -right-12 -bottom-12 w-64 h-64 text-brand-indigo opacity-[0.02] pointer-events-none"></i>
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

            <!-- Telemetry Narrative Ledger -->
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
                <div class="px-10 py-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Historical Triage Ledger</h3>
                    <span class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic tracking-widest leading-none">LATEST_50_RECORDS</span>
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
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">WAVE_TIMESTAMP</th>
                            <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">SURVEILLANCE_STATE</th>
                            <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">LATENCY_MAP</th>
                            <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">LOSS_VECTOR</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <?php $__empty_1 = true; $__currentLoopData = $recentLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                            <td class="px-10 py-6">
                                <span class="text-[11px] font-geist font-black text-slate-400 tracking-widest uppercase italic opacity-80 tabular-nums"><?php echo e($log->checked_at->format('d/m • H:i:s')); ?></span>
                            </td>
                            <td class="px-10 py-6">
                                <div class="inline-flex items-center gap-2 px-3 py-1 bg-<?php echo e($log->status_color === 'green' ? 'success-emerald' : 'danger-rose'); ?>/5 border border-<?php echo e($log->status_color === 'green' ? 'success-emerald' : 'danger-rose'); ?>/10 rounded-lg">
                                    <span class="w-1.5 h-1.5 rounded-full bg-<?php echo e($log->status_color === 'green' ? 'success-emerald' : 'danger-rose'); ?>"></span>
                                    <span class="text-[9px] font-outfit font-black text-<?php echo e($log->status_color === 'green' ? 'success-emerald' : 'danger-rose'); ?> uppercase tracking-widest italic"><?php echo e($log->status); ?></span>
                                </div>
                            </td>
                            <td class="px-10 py-6">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[13px] font-geist font-black text-saas-text-heading italic tabular-nums tracking-tighter"><?php echo e($log->latency_ms ?? '--'); ?></span>
                                    <span class="text-[8px] font-outfit font-bold text-slate-300 uppercase italic">MS</span>
                                </div>
                            </td>
                            <td class="px-10 py-6 text-right">
                                <span class="text-[12px] font-geist font-black text-<?php echo e(($log->packet_loss ?? 0) > 0 ? 'danger-rose' : 'slate-300'); ?> tabular-nums italic opacity-80"><?php echo e($log->packet_loss ?? 0); ?>%</span>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="px-10 py-20 text-center opacity-40">
                                <p class="text-[11px] font-outfit font-black uppercase tracking-widest italic">TELEMETRY_STREAM_VACUUM</p>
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

        <!-- Infrastructure Strategy (Right) -->
        <div class="lg:col-span-4 space-y-8">
            <!-- Asset Identity Matrix -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered p-10 relative overflow-hidden group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered p-10 relative overflow-hidden group']); ?>
                <i data-lucide="cpu" class="absolute -right-8 -top-8 w-40 h-40 text-brand-indigo opacity-[0.03] group-hover:rotate-12 transition-transform duration-700"></i>
                
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic mb-10 flex items-center gap-3 relative z-10">
                    <i data-lucide="database" class="w-4 h-4 text-brand-indigo"></i> NODE_ARCHITECTURE
                </h3>
                
                <div class="space-y-6 relative z-10">
                    <div class="p-6 bg-slate-50 border border-slate-100 rounded-3xl hover:border-brand-indigo/20 transition-all group/node">
                        <p class="text-[9px] font-outfit font-black text-slate-400 uppercase tracking-widest mb-3 italic leading-none">Surveillance Primary IP</p>
                        <div class="flex items-center justify-between">
                            <span class="text-[15px] font-geist font-black text-saas-text-heading tabular-nums italic tracking-tighter"><?php echo e($ipMonitor->ip_address); ?></span>
                            <button onclick="copyToClipboard('<?php echo e($ipMonitor->ip_address); ?>')" class="text-slate-300 hover:text-brand-indigo transition-colors">
                                <i data-lucide="copy" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <div class="p-6 bg-slate-50 border border-slate-100 rounded-3xl group/cust">
                        <p class="text-[9px] font-outfit font-black text-slate-400 uppercase tracking-widest mb-3 italic leading-none">Associated Subscriber</p>
                        <?php if($ipMonitor->customer): ?>
                        <div class="flex flex-col gap-1">
                            <a href="<?php echo e(route('admin.customers.show', $ipMonitor->customer)); ?>" class="text-[13px] font-outfit font-black text-brand-indigo hover:opacity-70 transition-all uppercase italic tracking-tight"><?php echo e($ipMonitor->customer->name); ?></a>
                            <span class="text-[10px] font-outfit font-bold text-saas-text-muted uppercase italic tracking-widest opacity-60 leading-tight">UID: <?php echo e($ipMonitor->customer->billing_id); ?></span>
                        </div>
                        <?php else: ?>
                        <span class="text-[12px] font-outfit font-black text-saas-text-muted uppercase italic opacity-40">GHOST_ASSET_RECORD</span>
                        <?php endif; ?>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-5 bg-slate-50/50 border border-slate-100 rounded-[1.5rem]">
                            <p class="text-[8px] font-outfit font-black text-slate-400 uppercase tracking-widest mb-2 italic">Scan PACE</p>
                            <span class="text-[13px] font-geist font-black text-saas-text-heading italic tabular-nums tracking-tighter"><?php echo e($ipMonitor->check_interval); ?>S</span>
                        </div>
                        <div class="p-5 bg-slate-50/50 border border-slate-100 rounded-[1.5rem]">
                            <p class="text-[8px] font-outfit font-black text-slate-400 uppercase tracking-widest mb-2 italic">Threshold</p>
                            <span class="text-[13px] font-geist font-black text-saas-text-heading italic tabular-nums tracking-tighter"><?php echo e($ipMonitor->alert_threshold); ?>X</span>
                        </div>
                    </div>

                    <div class="pt-6 mt-4 border-t border-slate-100 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-outfit font-bold text-saas-text-muted uppercase italic tracking-widest">Surveillance_Positive</span>
                            <span class="text-[11px] font-geist font-black text-success-emerald uppercase italic tabular-nums tracking-tighter"><?php echo e($ipMonitor->last_up ? $ipMonitor->last_up->diffForHumans(['short' => true]) : '--'); ?></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-outfit font-bold text-saas-text-muted uppercase italic tracking-widest">Surveillance_Detached</span>
                            <span class="text-[11px] font-geist font-black text-danger-rose uppercase italic tabular-nums tracking-tighter"><?php echo e($ipMonitor->last_down ? $ipMonitor->last_down->diffForHumans(['short' => true]) : '--'); ?></span>
                        </div>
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

            <!-- Incident Archive Pulsar -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered p-10 relative overflow-hidden group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered p-10 relative overflow-hidden group']); ?>
                <div class="flex items-center justify-between mb-10 relative z-10">
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic flex items-center gap-3">
                        <i data-lucide="bell-ring" class="w-4 h-4 text-danger-rose"></i> INCIDENT_STREAM
                    </h3>
                </div>
                
                <div class="space-y-5 relative z-10">
                    <?php $__empty_1 = true; $__currentLoopData = $ipMonitor->alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="p-5 bg-slate-50/50 border border-slate-100 rounded-2xl group/alert hover:bg-slate-50 transition-all">
                        <div class="flex items-start gap-4 mb-3">
                            <div class="w-8 h-8 rounded-xl bg-<?php echo e($alert->type_color === 'red' ? 'danger-rose' : 'warning-amber'); ?>/5 flex items-center justify-center text-<?php echo e($alert->type_color === 'red' ? 'danger-rose' : 'warning-amber'); ?> border border-<?php echo e($alert->type_color === 'red' ? 'danger-rose' : 'warning-amber'); ?>/10">
                                <i data-lucide="alert-octagon" class="w-4 h-4"></i>
                            </div>
                            <div class="flex-1">
                                <span class="text-[11px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tight leading-none block mb-1.5"><?php echo e($alert->title); ?></span>
                                <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic opacity-60 leading-none"><?php echo e($alert->created_at->diffForHumans()); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="py-12 text-center grayscale opacity-40">
                        <i data-lucide="shield-check" class="w-10 h-10 text-slate-200 mx-auto mb-4"></i>
                        <h5 class="text-[10px] font-outfit font-black uppercase tracking-widest italic">Clear Sky</h5>
                        <p class="text-[8px] font-outfit font-bold text-slate-300 uppercase mt-2 italic">Zero anomalies detected in surveillance orbit.</p>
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
    </div>
</div>

<script>
function pingNow() {
    const icon = document.getElementById('ping-icon');
    icon.classList.add('animate-spin');
    
    window.dispatchEvent(new CustomEvent('toast', {
        detail: { message: 'INITIATING_SURVEILLANCE_PROBE...', type: 'info' }
    }));
    
    fetch('<?php echo e(route("admin.ip-monitor.ping", $ipMonitor)); ?>', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        icon.classList.remove('animate-spin');
        if (data.success) {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: { message: 'PROBE_ACKNOWLEDGED: TELEMETRY_STABLE', type: 'success' }
            }));
            setTimeout(() => location.reload(), 1500);
        } else {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: { message: 'PROBE_FAILURE: TARGET_UNRESPONSIVE', type: 'danger' }
            }));
        }
    })
    .catch(() => {
        icon.classList.remove('animate-spin');
        window.dispatchEvent(new CustomEvent('toast', {
            detail: { message: 'CORE_IO_FAILURE: NODE_TIMEOUT', type: 'danger' }
        }));
    });
}

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/ip-monitor/show.blade.php ENDPATH**/ ?>