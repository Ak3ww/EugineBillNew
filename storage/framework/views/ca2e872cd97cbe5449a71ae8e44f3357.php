<?php $__env->startSection('title', 'NODE_INTEL: ' . $host); ?>
<?php $__env->startSection('page-title', 'Granular Device Diagnostics'); ?>

<?php $__env->startSection('admin-content'); ?>
<div class="space-y-12 animate-in pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8">
        <div class="flex items-center gap-6">
            <a href="<?php echo e(route('admin.snmp.index')); ?>" class="w-14 h-14 bg-white/5 border border-white/10 text-slate-400 rounded-2xl flex items-center justify-center hover:text-white hover:bg-white/10 transition-all active:scale-90 shadow-xl">
                <i data-lucide="arrow-left" class="w-6 h-6"></i>
            </a>
            <div>
                <h1 class="text-4xl font-extrabold text-white tracking-tighter uppercase italic leading-none font-mono tracking-widest"><?php echo e($host); ?></h1>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.4em] mt-2 italic font-mono">Managed Network Entity Diagnostics</p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <button onclick="window.location.reload()" class="px-8 py-4 bg-white/5 border border-white/10 text-slate-400 rounded-2xl text-[9px] font-black uppercase tracking-widest hover:text-white hover:bg-white/10 transition-all flex items-center gap-3 font-mono">
                <i data-lucide="refresh-cw" class="w-4 h-4"></i> REFRESH_PROBE
            </button>
        </div>
    </div>

    <?php if(isset($systemInfo['error'])): ?>
    <div class="p-8 bg-danger-rose/10 border border-danger-rose/20 rounded-[3rem] flex items-center gap-8 backdrop-blur-3xl animate-pulse">
        <div class="w-16 h-16 bg-danger-rose/20 rounded-[1.5rem] flex items-center justify-center text-danger-rose shadow-glow-rose-sm">
            <i data-lucide="zap-off" class="w-8 h-8"></i>
        </div>
        <div>
            <span class="text-[10px] font-black text-danger-rose uppercase tracking-[0.4em] block italic mb-1">PROBE_FAILURE: TIMEOUT</span>
            <p class="text-xs font-bold text-white uppercase italic tracking-tight leading-relaxed max-w-2xl"><?php echo e($systemInfo['error']); ?></p>
        </div>
    </div>
    <?php else: ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- Core Diagnostics -->
        <div class="lg:col-span-2 space-y-12">
            <!-- System Identity -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                <h3 class="text-xs font-black text-white uppercase tracking-[0.2em] mb-10 italic flex items-center gap-3">
                    <span class="w-1.5 h-1.5 bg-signal-blue rounded-full"></span>
                    System Architecture Registry
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="p-6 bg-obsidian/40 border border-white/5 rounded-3xl flex items-center gap-5 group hover:border-signal-blue/30 transition-all">
                        <div class="w-12 h-12 bg-white/5 rounded-xl flex items-center justify-center text-slate-600 group-hover:text-signal-blue transition-all">
                            <i data-lucide="tag" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <span class="text-[8px] font-black text-slate-600 uppercase tracking-widest block mb-0.5">IDENT_LABEL</span>
                            <span class="text-sm font-black text-white uppercase italic tracking-tight font-mono"><?php echo e($systemInfo['name'] ?? 'UNKNOWN_NODE'); ?></span>
                        </div>
                    </div>
                    <div class="p-6 bg-obsidian/40 border border-white/5 rounded-3xl flex items-center gap-5 group hover:border-success-emerald/30 transition-all">
                        <div class="w-12 h-12 bg-white/5 rounded-xl flex items-center justify-center text-slate-600 group-hover:text-success-emerald transition-all">
                            <i data-lucide="clock" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <span class="text-[8px] font-black text-slate-600 uppercase tracking-widest block mb-0.5">UPTIME_SESSION</span>
                            <span class="text-sm font-black text-white uppercase italic tracking-tight font-mono"><?php echo e($systemInfo['uptime'] ?? '---'); ?></span>
                        </div>
                    </div>
                    <div class="col-span-full p-8 bg-obsidian/40 border border-white/5 rounded-[2.5rem] relative overflow-hidden">
                        <i data-lucide="info" class="absolute -right-6 -bottom-6 w-24 h-24 text-white opacity-[0.02]"></i>
                        <span class="text-[8px] font-black text-slate-600 uppercase tracking-widest block mb-3 italic">SYSTEM_METADATA_DESCRIPTION</span>
                        <p class="text-[10px] font-bold text-slate-400 uppercase italic tracking-tight leading-relaxed"><?php echo e($systemInfo['description'] ?? 'NO_METADATA_ARCHIVED_FOR_THIS_NODE'); ?></p>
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

            <!-- Resource Real-time Telemetry -->
            <?php if(!empty($resources)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <div class="flex justify-between items-start mb-10">
                        <div>
                            <span class="text-[8px] font-black text-slate-600 uppercase tracking-widest block mb-1 italic">COMPUTE_LOAD (CPU)</span>
                            <span class="text-4xl font-black text-white font-mono tracking-tighter"><?php echo e($resources['cpu_usage'] ?? 0); ?>%</span>
                        </div>
                        <div class="w-12 h-12 bg-signal-blue/10 border border-signal-blue/20 rounded-2xl flex items-center justify-center text-signal-blue shadow-glow-blue-sm">
                            <i data-lucide="cpu" class="w-6 h-6"></i>
                        </div>
                    </div>
                    <div class="w-full h-2 bg-white/5 rounded-full overflow-hidden">
                        <div class="h-full bg-signal-blue shadow-glow-blue transition-all duration-1000" style="width: <?php echo e($resources['cpu_usage'] ?? 0); ?>%"></div>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <div class="flex justify-between items-start mb-10">
                        <div>
                            <span class="text-[8px] font-black text-slate-600 uppercase tracking-widest block mb-1 italic">MEMORY_COMMIT (RAM)</span>
                            <span class="text-4xl font-black text-white font-mono tracking-tighter"><?php echo e($resources['memory_percent'] ?? 0); ?>%</span>
                        </div>
                        <div class="w-12 h-12 bg-success-emerald/10 border border-success-emerald/20 rounded-2xl flex items-center justify-center text-success-emerald shadow-glow-emerald-sm">
                            <i data-lucide="hard-drive" class="w-6 h-6"></i>
                        </div>
                    </div>
                    <div class="w-full h-2 bg-white/5 rounded-full overflow-hidden">
                        <div class="h-full bg-success-emerald shadow-glow-emerald transition-all duration-1000" style="width: <?php echo e($resources['memory_percent'] ?? 0); ?>%"></div>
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
            <?php endif; ?>

            <!-- Interface Matrix -->
            <div class="bg-surface-deep/30 border border-white/10 rounded-[4rem] p-12 backdrop-blur-3xl shadow-2xl overflow-hidden relative">
                <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-success-emerald/5 rounded-full blur-[100px] pointer-events-none"></div>
                
                <h3 class="text-xl font-black text-white tracking-tighter uppercase italic mb-10 flex items-center gap-4">
                    <span class="w-2 h-8 bg-success-emerald rounded-full"></span> AGGREGATED_INTERFACES
                </h3>

                <div class="overflow-hidden bg-obsidian/20 border border-white/5 rounded-[3rem]">
                    <?php if (isset($component)) { $__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.data-table','data' => ['headers' => ['IFACE_IDENTITY', 'BANDWIDTH_SPEED', 'OPERATIONAL_STATE', 'RX_VOLUME', 'TX_VOLUME']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['IFACE_IDENTITY', 'BANDWIDTH_SPEED', 'OPERATIONAL_STATE', 'RX_VOLUME', 'TX_VOLUME'])]); ?>
                        <?php $__empty_1 = true; $__currentLoopData = $interfaces; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $iface): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="group hover:bg-white/5 transition-all border-b border-white/5 last:border-0 hover:z-10 relative">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-white/5 rounded-lg flex items-center justify-center text-slate-500 group-hover:text-white transition-all">
                                        <i data-lucide="ethernet" class="w-4 h-4"></i>
                                    </div>
                                    <span class="text-[10px] font-black text-white uppercase italic tracking-tight font-mono"><?php echo e($iface['name']); ?></span>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <span class="text-[10px] font-black text-slate-500 font-mono italic tracking-widest uppercase"><?php echo e($iface['speed']); ?></span>
                            </td>
                            <td class="px-8 py-5">
                                <?php if($iface['status'] == 'up'): ?>
                                <span class="px-3 py-1 bg-success-emerald/10 text-success-emerald rounded-full text-[7px] font-black uppercase tracking-widest italic flex items-center gap-1.5 w-fit border border-success-emerald/20">
                                    <span class="w-1 h-1 bg-success-emerald rounded-full animate-pulse shadow-glow-emerald"></span>
                                    SIGNAL_UP
                                </span>
                                <?php else: ?>
                                <span class="px-3 py-1 bg-danger-rose/10 text-danger-rose rounded-full text-[7px] font-black uppercase tracking-widest italic flex items-center gap-1.5 w-fit border border-danger-rose/20">
                                    <span class="w-1 h-1 bg-danger-rose rounded-full"></span>
                                    SIGNAL_DOWN
                                </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="arrow-down-left" class="w-3 h-3 text-success-emerald"></i>
                                    <span class="text-[10px] font-black text-white font-mono leading-none"><?php echo e(number_format($iface['in_octets'] / 1048576, 2)); ?> <small class="text-[8px] text-slate-600">MB</small></span>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="arrow-up-right" class="w-3 h-3 text-signal-blue"></i>
                                    <span class="text-[10px] font-black text-white font-mono leading-none"><?php echo e(number_format($iface['out_octets'] / 1048576, 2)); ?> <small class="text-[8px] text-slate-600">MB</small></span>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center italic opacity-30">
                                <span class="text-[9px] font-black uppercase tracking-[0.5em]">No logical interfaces exposed by this node</span>
                            </td>
                        </tr>
                        <?php endif; ?>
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
                </div>
            </div>
        </div>

        <!-- Yield Advisory -->
        <div class="space-y-12">
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center text-warning-amber shadow-glow-amber-sm">
                        <i data-lucide="activity" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-black text-white uppercase italic tracking-tighter leading-none">THREAT_SURVEILLANCE</h4>
                        <p class="text-[8px] font-black text-slate-600 uppercase tracking-widest mt-1">Live Alert Stream</p>
                    </div>
                </div>
                <div class="space-y-6">
                    <div class="p-5 bg-white/5 border border-white/5 rounded-2xl group border-l-2 border-l-success-emerald">
                        <span class="text-[8px] font-black text-slate-500 block mb-1 font-mono">2026-03-25 18:45:12</span>
                        <p class="text-[9px] font-bold text-white uppercase italic leading-tight group-hover:text-success-emerald transition-all">Node Handshake Confirmed. Telemetry Stream Healthy.</p>
                    </div>
                    <div class="p-5 bg-white/5 border border-white/5 rounded-2xl group opacity-50">
                        <span class="text-[8px] font-black text-slate-500 block mb-1 font-mono">2026-03-25 18:30:05</span>
                        <p class="text-[9px] font-bold text-slate-400 uppercase italic leading-tight">SNMP Probe Cycle Completed. All Interfaces Responding.</p>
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

            <div class="bg-obsidian border border-white/10 rounded-[3rem] p-10 relative overflow-hidden group">
                <i data-lucide="shield" class="absolute -right-8 -bottom-8 w-40 h-40 text-signal-blue opacity-[0.03] group-hover:rotate-12 group-hover:scale-110 transition-all duration-1000"></i>
                <h4 class="text-[10px] font-black text-signal-blue uppercase tracking-[0.3em] italic mb-4">ENGINEERING_NOTICE</h4>
                <p class="text-[9px] font-bold text-slate-500 uppercase italic tracking-tight leading-relaxed">This device is utilizing SNMP v2c. For ultra-secure high-yield environments, upgrading to SNMP v3 with AES encryption is strictly advised by the core command center.</p>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>


            <?php if(isset($systemInfo['error'])): ?>
            <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-lg">
                <p class="text-red-700"><?php echo e($systemInfo['error']); ?></p>
            </div>
            <?php else: ?>

            <!-- System Info -->
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h2 class="text-lg font-semibold mb-4"><i class="fas fa-info-circle text-blue-500 mr-2"></i>System Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Name</p>
                        <p class="font-medium"><?php echo e($systemInfo['name'] ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Uptime</p>
                        <p class="font-medium"><?php echo e($systemInfo['uptime'] ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Description</p>
                        <p class="font-medium text-sm"><?php echo e(Str::limit($systemInfo['description'] ?? '-', 100)); ?></p>
                    </div>
                </div>
            </div>

            <!-- Resource Usage -->
            <?php if(!empty($resources)): ?>
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h2 class="text-lg font-semibold mb-4"><i class="fas fa-microchip text-green-500 mr-2"></i>Resource Usage</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500 mb-2">CPU Usage</p>
                        <div class="w-full bg-gray-200 rounded-full h-4">
                            <div class="bg-blue-600 h-4 rounded-full" style="width: <?php echo e($resources['cpu_usage'] ?? 0); ?>%"></div>
                        </div>
                        <p class="text-right text-sm mt-1"><?php echo e($resources['cpu_usage'] ?? 0); ?>%</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-2">Memory Usage</p>
                        <div class="w-full bg-gray-200 rounded-full h-4">
                            <div class="bg-green-600 h-4 rounded-full" style="width: <?php echo e($resources['memory_percent'] ?? 0); ?>%"></div>
                        </div>
                        <p class="text-right text-sm mt-1"><?php echo e($resources['memory_percent'] ?? 0); ?>%</p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Interfaces -->
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="px-6 py-4 border-b"><h2 class="text-lg font-semibold"><i class="fas fa-ethernet text-purple-500 mr-2"></i>Interfaces</h2></div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Interface</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Speed</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">In</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Out</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__empty_1 = true; $__currentLoopData = $interfaces; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $iface): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap font-medium"><?php echo e($iface['name']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo e($iface['speed']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full <?php echo e($iface['status'] == 'up' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?>">
                                    <?php echo e($iface['status']); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo e(number_format($iface['in_octets'] / 1048576, 2)); ?> MB</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo e(number_format($iface['out_octets'] / 1048576, 2)); ?> MB</td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No interfaces found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/snmp/device.blade.php ENDPATH**/ ?>