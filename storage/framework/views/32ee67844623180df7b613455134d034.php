<?php $__env->startSection('title', 'SNMP_SURVEILLANCE: Unified Grid'); ?>
<?php $__env->startSection('page-title', 'Global Network Telemetry'); ?>

<?php $__env->startSection('admin-content'); ?>
<div class="space-y-12 animate-in pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8">
        <div>
            <h1 class="text-4xl font-extrabold text-white tracking-tighter uppercase italic leading-none">SNMP_SURVEILLANCE</h1>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.4em] mt-2 italic font-mono">Monitoring <?php echo e($devices->count()); ?> Managed Network Entities</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="<?php echo e(route('admin.snmp.dashboard')); ?>" class="px-8 py-4 bg-white/5 border border-white/10 text-slate-400 rounded-2xl text-[9px] font-black uppercase tracking-widest hover:text-white hover:bg-white/10 transition-all flex items-center gap-3 font-mono">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i> ANALYTICS_HUB
            </a>
            <button onclick="document.getElementById('addDeviceModal').classList.remove('hidden')" class="px-10 py-5 bg-white text-obsidian rounded-[2rem] text-[10px] font-black uppercase tracking-[0.3em] hover:bg-slate-200 transition-all active:scale-95 flex items-center gap-3 shadow-glow-white-sm">
                <i data-lucide="plus-circle" class="w-5 h-5"></i> REGISTER_NODE
            </button>
        </div>
    </div>

    <?php if(!$enabled): ?>
    <div class="p-8 bg-warning-amber/10 border border-warning-amber/20 rounded-[3rem] flex items-center gap-8 backdrop-blur-3xl animate-pulse">
        <div class="w-16 h-16 bg-warning-amber/20 rounded-[1.5rem] flex items-center justify-center text-warning-amber shadow-glow-amber-sm">
            <i data-lucide="alert-triangle" class="w-8 h-8"></i>
        </div>
        <div>
            <span class="text-[10px] font-black text-warning-amber uppercase tracking-[0.4em] block italic mb-1">SNMP_PROTOCOL_SUSPENDED</span>
            <p class="text-xs font-bold text-white uppercase italic tracking-tight leading-relaxed max-w-2xl">Core SNMP engine is currently detached. Ensure <code class="bg-white/10 px-2 py-0.5 rounded font-mono text-warning-amber">SNMP_ENABLED=true</code> is defined in the secure environment layer and PHP-SNMP extension is initialized.</p>
        </div>
    </div>
    <?php endif; ?>

    <!-- Telemetry Pulse -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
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
            <span class="text-[8px] font-black text-slate-500 uppercase tracking-widest block mb-4 italic">TOTAL_MANAGED_NODES</span>
            <div class="flex items-center gap-6">
                <div class="w-12 h-12 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center text-signal-blue group-hover:shadow-glow-blue-sm transition-all duration-500">
                    <i data-lucide="server" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-3xl font-black text-white font-mono tracking-tighter"><?php echo e($devices->count()); ?></span>
                    <span class="text-[9px] font-black text-slate-600 block uppercase italic tracking-widest">Active Assets</span>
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
            <span class="text-[8px] font-black text-slate-500 uppercase tracking-widest block mb-4 italic">NODE_STATE: REACHABLE</span>
            <div class="flex items-center gap-6">
                <div class="w-12 h-12 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center text-success-emerald group-hover:shadow-glow-emerald-sm transition-all duration-500">
                    <i data-lucide="check-circle" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-3xl font-black text-white font-mono tracking-tighter"><?php echo e($devices->where('status', 'online')->count()); ?></span>
                    <span class="text-[9px] font-black text-slate-600 block uppercase italic tracking-widest">Telemetry OK</span>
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
            <span class="text-[8px] font-black text-slate-500 uppercase tracking-widest block mb-4 italic">NODE_STATE: CRITICAL</span>
            <div class="flex items-center gap-6">
                <div class="w-12 h-12 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center text-danger-rose group-hover:shadow-glow-rose-sm transition-all duration-500">
                    <i data-lucide="alert-octagon" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-3xl font-black text-white font-mono tracking-tighter"><?php echo e($devices->where('status', 'offline')->count()); ?></span>
                    <span class="text-[9px] font-black text-slate-600 block uppercase italic tracking-widest">Signal Loss</span>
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
            <span class="text-[8px] font-black text-slate-500 uppercase tracking-widest block mb-4 italic">NODE_STATE: INDETERMINATE</span>
            <div class="flex items-center gap-6">
                <div class="w-12 h-12 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center text-slate-500 group-hover:shadow-glow-white-sm transition-all duration-500">
                    <i data-lucide="help-circle" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-3xl font-black text-white font-mono tracking-tighter"><?php echo e($devices->where('status', 'unknown')->count()); ?></span>
                    <span class="text-[9px] font-black text-slate-600 block uppercase italic tracking-widest">Awaiting Handshake</span>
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

    <!-- Surveillance Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php $__empty_1 = true; $__currentLoopData = $devices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $device): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="group relative">
            <div class="absolute inset-0 bg-gradient-to-br from-white/5 to-transparent rounded-[3rem] opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
            <div class="relative bg-surface-deep/30 border border-white/10 p-10 rounded-[3rem] backdrop-blur-3xl shadow-2xl transition-all group-hover:border-white/20 group-hover:translate-y-[-4px]">
                
                <div class="flex items-start justify-between mb-8">
                    <div class="flex items-center gap-5">
                        <div class="w-16 h-16 bg-obsidian rounded-2x border border-white/10 flex items-center justify-center transition-all group-hover:scale-110 group-hover:border-signal-blue/50">
                            <i data-lucide="<?php echo e($device->type === 'router' ? 'router' : ($device->type === 'switch' ? 'layers' : ($device->type === 'olt' ? 'hard-drive' : 'cpu'))); ?>" 
                                class="w-8 h-8 <?php echo e($device->status === 'online' ? 'text-signal-blue' : 'text-slate-600'); ?>"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-white uppercase italic tracking-tighter tracking-tight"><?php echo e($device->name); ?></h3>
                            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest italic mt-1 font-mono"><?php echo e($device->host); ?></p>
                        </div>
                    </div>
                    <?php if($device->status === 'online'): ?>
                    <div class="w-3 h-3 bg-success-emerald rounded-full animate-pulse shadow-glow-emerald"></div>
                    <?php else: ?>
                    <div class="w-3 h-3 bg-danger-rose rounded-full shadow-glow-rose"></div>
                    <?php endif; ?>
                </div>

                <div class="space-y-6">
                    <?php if($device->location): ?>
                    <div class="flex items-center gap-3 px-4 py-2 bg-white/5 border border-white/5 rounded-xl w-fit">
                        <i data-lucide="map-pin" class="w-3 h-3 text-slate-500"></i>
                        <span class="text-[9px] font-black text-slate-400 uppercase italic tracking-widest"><?php echo e($device->location); ?></span>
                    </div>
                    <?php endif; ?>

                    <!-- Resource Utilization Matrix -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-obsidian/40 border border-white/5 rounded-2xl group/util transition-all hover:bg-obsidian">
                            <span class="text-[8px] font-black text-slate-600 uppercase tracking-widest block mb-2 italic">CPU_LOAD</span>
                            <div class="flex items-baseline gap-1">
                                <span class="text-xl font-black text-white font-mono tracking-tighter"><?php echo e($device->cpu_usage ?? '0'); ?></span>
                                <span class="text-[10px] font-black text-slate-600">%</span>
                            </div>
                            <div class="w-full h-1 bg-white/5 rounded-full mt-3 overflow-hidden">
                                <div class="h-full bg-signal-blue transition-all duration-1000" style="width: <?php echo e($device->cpu_usage ?? 0); ?>%"></div>
                            </div>
                        </div>
                        <div class="p-4 bg-obsidian/40 border border-white/5 rounded-2xl group/util transition-all hover:bg-obsidian">
                            <span class="text-[8px] font-black text-slate-600 uppercase tracking-widest block mb-2 italic">MEM_VIRT</span>
                            <div class="flex items-baseline gap-1">
                                <span class="text-xl font-black text-white font-mono tracking-tighter"><?php echo e($device->memory_usage ?? '0'); ?></span>
                                <span class="text-[10px] font-black text-slate-600">%</span>
                            </div>
                            <div class="w-full h-1 bg-white/5 rounded-full mt-3 overflow-hidden">
                                <div class="h-full bg-success-emerald transition-all duration-1000" style="width: <?php echo e($device->memory_usage ?? 0); ?>%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-4">
                        <a href="<?php echo e(route('admin.snmp.device', $device->host)); ?>" class="flex-1 px-6 py-4 bg-white text-obsidian rounded-2xl text-[9px] font-black uppercase tracking-widest text-center hover:bg-slate-200 transition-all italic">
                            PROBE_DEVICE
                        </a>
                        <form action="<?php echo e(route('admin.snmp.devices.delete', $device->id)); ?>" method="POST" class="inline">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="p-4 bg-white/5 border border-white/10 text-slate-500 hover:text-danger-rose hover:bg-danger-rose/10 rounded-2xl transition-all" onclick="return confirm('PERMANENTLY PURGE ASSET FROM MONITORING?')">
                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <?php if($device->last_check): ?>
                <div class="mt-8 pt-6 border-t border-white/5 flex items-center justify-center gap-2">
                    <i data-lucide="history" class="w-3 h-3 text-slate-700"></i>
                    <p class="text-[8px] font-black text-slate-700 uppercase tracking-widest italic">LAST_PROBE: <?php echo e(strtoupper($device->last_check->diffForHumans())); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-span-full py-40 bg-surface-deep/20 border-2 border-dashed border-white/5 rounded-[4rem] flex flex-col items-center justify-center gap-8">
            <div class="w-24 h-24 bg-white/5 rounded-[2.5rem] flex items-center justify-center text-slate-700">
                <i data-lucide="database-zap" class="w-12 h-12"></i>
            </div>
            <div class="text-center space-y-2">
                <p class="text-2xl font-black text-white tracking-widest uppercase italic">NO MANAGED ASSETS DETECTED</p>
                <p class="text-xs font-bold text-slate-600 uppercase tracking-widest italic">SURVEILLANCE GRID IS CURRENTLY EMPTY</p>
            </div>
            <button onclick="document.getElementById('addDeviceModal').classList.remove('hidden')" class="px-12 py-6 bg-white text-obsidian rounded-[2rem] text-[10px] font-black uppercase tracking-[0.4em] hover:shadow-glow-white-sm active:scale-95 transition-all italic">
                REGISTER_FIRST_NODE
            </button>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Logic (Obsidian Refined) -->
<div id="addDeviceModal" class="hidden fixed inset-0 flex items-center justify-center z-[100] p-6">
    <div class="absolute inset-0 bg-obsidian/90 backdrop-blur-xl" onclick="this.parentElement.classList.add('hidden')"></div>
    <div class="relative w-full max-w-xl bg-surface-deep border border-white/10 rounded-[4rem] p-16 shadow-2xl animate-in zoom-in-95 duration-300 overflow-hidden">
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-signal-blue/5 rounded-full blur-[100px] pointer-events-none"></div>
        
        <div class="flex justify-between items-start mb-12">
            <div>
                <h3 class="text-3xl font-black text-white uppercase italic tracking-tighter">NODE_REGISTRATION</h3>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.4em] mt-2 italic font-mono">Defining SNMP Telemetry Parameters</p>
            </div>
            <button onclick="document.getElementById('addDeviceModal').classList.add('hidden')" class="w-12 h-12 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center text-slate-500 hover:text-white transition-all">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>

        <form action="<?php echo e(route('admin.snmp.devices.store')); ?>" method="POST" class="space-y-8">
            <?php echo csrf_field(); ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'ASSET_MNEMONIC','icon' => 'tag']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'ASSET_MNEMONIC','icon' => 'tag']); ?>
                    <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'name','required' => true,'placeholder' => 'CORE_SWITCH_A']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'name','required' => true,'placeholder' => 'CORE_SWITCH_A']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal945b594ada8772decca2dba05a7d1c4c)): ?>
<?php $attributes = $__attributesOriginal945b594ada8772decca2dba05a7d1c4c; ?>
<?php unset($__attributesOriginal945b594ada8772decca2dba05a7d1c4c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal945b594ada8772decca2dba05a7d1c4c)): ?>
<?php $component = $__componentOriginal945b594ada8772decca2dba05a7d1c4c; ?>
<?php unset($__componentOriginal945b594ada8772decca2dba05a7d1c4c); ?>
<?php endif; ?>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $attributes = $__attributesOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__attributesOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $component = $__componentOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__componentOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'IPV4_HOST_TARGET','icon' => 'globe']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'IPV4_HOST_TARGET','icon' => 'globe']); ?>
                    <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'host','required' => true,'placeholder' => '10.0.0.1','class' => 'font-mono text-signal-blue']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'host','required' => true,'placeholder' => '10.0.0.1','class' => 'font-mono text-signal-blue']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal945b594ada8772decca2dba05a7d1c4c)): ?>
<?php $attributes = $__attributesOriginal945b594ada8772decca2dba05a7d1c4c; ?>
<?php unset($__attributesOriginal945b594ada8772decca2dba05a7d1c4c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal945b594ada8772decca2dba05a7d1c4c)): ?>
<?php $component = $__componentOriginal945b594ada8772decca2dba05a7d1c4c; ?>
<?php unset($__componentOriginal945b594ada8772decca2dba05a7d1c4c); ?>
<?php endif; ?>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $attributes = $__attributesOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__attributesOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $component = $__componentOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__componentOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'COMMUNITY_STRING','icon' => 'key']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'COMMUNITY_STRING','icon' => 'key']); ?>
                    <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'community','placeholder' => 'public','class' => 'font-mono']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'community','placeholder' => 'public','class' => 'font-mono']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal945b594ada8772decca2dba05a7d1c4c)): ?>
<?php $attributes = $__attributesOriginal945b594ada8772decca2dba05a7d1c4c; ?>
<?php unset($__attributesOriginal945b594ada8772decca2dba05a7d1c4c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal945b594ada8772decca2dba05a7d1c4c)): ?>
<?php $component = $__componentOriginal945b594ada8772decca2dba05a7d1c4c; ?>
<?php unset($__componentOriginal945b594ada8772decca2dba05a7d1c4c); ?>
<?php endif; ?>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $attributes = $__attributesOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__attributesOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $component = $__componentOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__componentOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'DEVICE_CLASS','icon' => 'layers']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'DEVICE_CLASS','icon' => 'layers']); ?>
                    <select name="type" required class="w-full bg-obsidian/50 border border-white/5 rounded-2xl px-6 py-4 text-xs font-black text-white uppercase italic tracking-widest focus:ring-2 focus:ring-signal-blue outline-none transition-all">
                        <option value="router">ROUTER_GATEWAY</option>
                        <option value="switch">L2_L3_SWITCH</option>
                        <option value="olt">OLT_INFRA</option>
                        <option value="server">NODE_SERVER</option>
                        <option value="ap">WLAN_TRANSCEIVER</option>
                        <option value="other">GENERIC_UDP</option>
                    </select>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $attributes = $__attributesOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__attributesOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $component = $__componentOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__componentOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>
                <div class="col-span-full">
                    <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'DEPLOYMENT_ZONE','icon' => 'map-pin']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'DEPLOYMENT_ZONE','icon' => 'map-pin']); ?>
                        <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'location','placeholder' => 'DC_ALPHA_GRID_4','class' => 'uppercase italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'location','placeholder' => 'DC_ALPHA_GRID_4','class' => 'uppercase italic']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal945b594ada8772decca2dba05a7d1c4c)): ?>
<?php $attributes = $__attributesOriginal945b594ada8772decca2dba05a7d1c4c; ?>
<?php unset($__attributesOriginal945b594ada8772decca2dba05a7d1c4c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal945b594ada8772decca2dba05a7d1c4c)): ?>
<?php $component = $__componentOriginal945b594ada8772decca2dba05a7d1c4c; ?>
<?php unset($__componentOriginal945b594ada8772decca2dba05a7d1c4c); ?>
<?php endif; ?>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $attributes = $__attributesOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__attributesOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $component = $__componentOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__componentOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>
                </div>
            </div>

            <button type="submit" class="w-full py-8 bg-white text-obsidian rounded-[2.5rem] text-[12px] font-black uppercase tracking-[0.4em] hover:bg-slate-200 transition-all italic flex items-center justify-center gap-4 active:scale-95 shadow-glow-white-sm mt-8">
                <i data-lucide="plus" class="w-6 h-6"></i> COMMIT_NODE_REGISTRY
            </button>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    setInterval(function() {
        document.querySelectorAll('.status-indicator').forEach(function(el) {
            const host = el.dataset.host;
            fetch(`<?php echo e(route('admin.snmp.ping')); ?>?host=${host}`)
                .then(r => r.json())
                .then(data => {
                    if(data.online) {
                        el.className = 'w-3 h-3 bg-success-emerald rounded-full animate-pulse shadow-glow-emerald';
                    } else {
                        el.className = 'w-3 h-3 bg-danger-rose rounded-full shadow-glow-rose';
                    }
                });
        });
    }, 45000);
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>


            <?php if(!$enabled): ?>
            <div class="bg-yellow-900/50 border border-yellow-600 rounded-xl p-4 mb-6">
                <div class="flex">
                    <i class="fas fa-exclamation-triangle text-yellow-400 mr-3 mt-1"></i>
                    <div>
                        <h3 class="text-yellow-300 font-medium">SNMP Tidak Aktif</h3>
                        <p class="text-yellow-400/80 text-sm mt-1">
                            Aktifkan SNMP dengan mengatur <code class="bg-yellow-900 px-1 rounded">SNMP_ENABLED=true</code> di file .env.
                            Pastikan PHP SNMP extension sudah terinstall.
                        </p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-gray-800 rounded-xl p-4 border border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-sm">Total Devices</p>
                            <p class="text-2xl font-bold text-white"><?php echo e($devices->count()); ?></p>
                        </div>
                        <div class="h-12 w-12 bg-blue-600/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-server text-blue-400 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-800 rounded-xl p-4 border border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-sm">Online</p>
                            <p class="text-2xl font-bold text-green-400"><?php echo e($devices->where('status', 'online')->count()); ?></p>
                        </div>
                        <div class="h-12 w-12 bg-green-600/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-400 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-800 rounded-xl p-4 border border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-sm">Offline</p>
                            <p class="text-2xl font-bold text-red-400"><?php echo e($devices->where('status', 'offline')->count()); ?></p>
                        </div>
                        <div class="h-12 w-12 bg-red-600/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-times-circle text-red-400 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-800 rounded-xl p-4 border border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-sm">Unknown</p>
                            <p class="text-2xl font-bold text-gray-400"><?php echo e($devices->where('status', 'unknown')->count()); ?></p>
                        </div>
                        <div class="h-12 w-12 bg-gray-600/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-question-circle text-gray-400 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Devices Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php $__empty_1 = true; $__currentLoopData = $devices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $device): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="bg-gray-800 rounded-xl border border-gray-700 p-6 hover:border-gray-600 transition">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center">
                            <div class="p-3 rounded-lg bg-<?php echo e($device->status_color); ?>-900/50">
                                <i class="fas <?php echo e($device->type_icon); ?> text-<?php echo e($device->status_color); ?>-400 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-bold text-white"><?php echo e($device->name); ?></h3>
                                <p class="text-sm text-gray-400 font-mono"><?php echo e($device->host); ?></p>
                                <p class="text-xs text-gray-500 mt-1"><?php echo e(ucfirst($device->type)); ?></p>
                            </div>
                        </div>
                        <span class="status-indicator w-3 h-3 rounded-full bg-<?php echo e($device->status_color); ?>-400 <?php echo e($device->status === 'online' ? 'animate-pulse' : ''); ?>" data-host="<?php echo e($device->host); ?>"></span>
                    </div>
                    
                    <?php if($device->location): ?>
                    <p class="text-gray-500 text-sm mt-3">
                        <i class="fas fa-map-marker-alt mr-1"></i><?php echo e($device->location); ?>

                    </p>
                    <?php endif; ?>

                    <?php if($device->cpu_usage || $device->memory_usage): ?>
                    <div class="mt-4 grid grid-cols-2 gap-2">
                        <?php if($device->cpu_usage): ?>
                        <div class="bg-gray-700/50 rounded-lg p-2">
                            <p class="text-xs text-gray-400">CPU</p>
                            <p class="text-sm text-white"><?php echo e($device->cpu_usage); ?>%</p>
                        </div>
                        <?php endif; ?>
                        <?php if($device->memory_usage): ?>
                        <div class="bg-gray-700/50 rounded-lg p-2">
                            <p class="text-xs text-gray-400">Memory</p>
                            <p class="text-sm text-white"><?php echo e($device->memory_usage); ?>%</p>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <div class="mt-4 flex space-x-2">
                        <a href="<?php echo e(route('admin.snmp.device', $device->host)); ?>" class="flex-1 text-center py-2 bg-cyan-900/50 text-cyan-400 rounded-lg hover:bg-cyan-900 text-sm transition">
                            <i class="fas fa-eye mr-1"></i>Detail
                        </a>
                        <form action="<?php echo e(route('admin.snmp.devices.delete', $device->id)); ?>" method="POST" class="flex-1">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="w-full py-2 bg-red-900/50 text-red-400 rounded-lg hover:bg-red-900 text-sm transition" onclick="return confirm('Hapus device ini?')">
                                <i class="fas fa-trash mr-1"></i>Hapus
                            </button>
                        </form>
                    </div>
                    
                    <?php if($device->last_check): ?>
                    <p class="text-xs text-gray-500 mt-3 text-center">
                        Last check: <?php echo e($device->last_check->diffForHumans()); ?>

                    </p>
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-3 bg-gray-800 rounded-xl border border-gray-700 p-8 text-center">
                    <i class="fas fa-server text-4xl text-gray-600 mb-3"></i>
                    <p class="text-gray-400">Belum ada perangkat yang dimonitor</p>
                    <button onclick="document.getElementById('addDeviceModal').classList.remove('hidden')" class="mt-4 text-cyan-400 hover:underline">
                        <i class="fas fa-plus mr-1"></i>Tambah Device
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<!-- Add Device Modal -->
<div id="addDeviceModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-gray-800 rounded-xl p-6 w-full max-w-md border border-gray-700">
        <h3 class="text-lg font-bold text-white mb-4">Add Network Device</h3>
        <form action="<?php echo e(route('admin.snmp.devices.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Device Name *</label>
                    <input type="text" name="name" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-cyan-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">IP Address *</label>
                    <input type="text" name="host" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-cyan-500" placeholder="192.168.1.1">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">SNMP Community</label>
                    <input type="text" name="community" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-cyan-500" placeholder="public">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Device Type *</label>
                    <select name="type" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-cyan-500">
                        <option value="router">Router</option>
                        <option value="switch">Switch</option>
                        <option value="olt">OLT</option>
                        <option value="server">Server</option>
                        <option value="ap">Access Point</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Location</label>
                    <input type="text" name="location" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-cyan-500" placeholder="Data Center 1">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-cyan-500"></textarea>
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('addDeviceModal').classList.add('hidden')" class="px-4 py-2 bg-gray-700 text-gray-300 rounded-lg hover:bg-gray-600 transition">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-700 transition">
                    <i class="fas fa-plus mr-2"></i>Add Device
                </button>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-refresh status every 30 seconds
    setInterval(function() {
        document.querySelectorAll('.status-indicator').forEach(function(el) {
            const host = el.dataset.host;
            fetch(`<?php echo e(route('admin.snmp.ping')); ?>?host=${host}`)
                .then(r => r.json())
                .then(data => {
                    el.classList.remove('bg-gray-400', 'bg-green-400', 'bg-red-400');
                    el.classList.add(data.online ? 'bg-green-400' : 'bg-red-400');
                    if (data.online) {
                        el.classList.add('animate-pulse');
                    } else {
                        el.classList.remove('animate-pulse');
                    }
                });
        });
    }, 30000);
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/snmp/index.blade.php ENDPATH**/ ?>