<?php $__env->startSection('title', 'Infrastructure Hub: Hotspot Dashboard'); ?>
<?php $__env->startSection('page-title', 'Network Operations Center'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Edge Control Node</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Hotspot<br><span class="text-brand-indigo">Management</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] italic leading-none">
                Synchronized 2-Way Command & Control Protocol
            </p>
        </div>
        
        <div class="flex items-center gap-4">
            <!-- Connection Status -->
            <div class="flex items-center gap-4 bg-white border border-slate-200 rounded-3xl px-6 py-4 shadow-sm">
                <?php if($mikrotikConnected): ?>
                    <div class="relative">
                        <div class="w-10 h-10 bg-success-emerald/10 rounded-xl flex items-center justify-center text-success-emerald border border-success-emerald/20">
                            <i data-lucide="zap" class="w-5 h-5 fill-current" style="stroke-width: 1.5"></i>
                        </div>
                        <span class="absolute -top-1 -right-1 w-3.5 h-3.5 bg-success-emerald border-2 border-white rounded-full animate-pulse shadow-glow-emerald"></span>
                    </div>
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-outfit font-extrabold text-success-emerald uppercase tracking-widest leading-none">EDGE_ONLINE</span>
                        <p class="text-[12px] font-geist font-bold text-saas-text-heading leading-none"><?php echo e($mikrotikIdentity ?? 'MikroTik OS'); ?></p>
                    </div>
                <?php else: ?>
                    <div class="w-10 h-10 bg-danger-rose/10 rounded-xl flex items-center justify-center text-danger-rose border border-danger-rose/20">
                        <i data-lucide="zap-off" class="w-5 h-5" style="stroke-width: 1.5"></i>
                    </div>
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-outfit font-extrabold text-danger-rose uppercase tracking-widest leading-none">EDGE_OFFLINE</span>
                        <p class="text-[12px] font-geist font-bold text-saas-text-muted leading-none tracking-tighter uppercase italic">Configure Link</p>
                    </div>
                <?php endif; ?>
                <div class="w-px h-8 bg-slate-100 mx-2"></div>
                <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.settings.mikrotik'),'variant' => 'secondary','class' => 'aspect-square p-2 border-slate-100 opacity-60 hover:opacity-100','title' => 'Telemetry Settings']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.settings.mikrotik')),'variant' => 'secondary','class' => 'aspect-square p-2 border-slate-100 opacity-60 hover:opacity-100','title' => 'Telemetry Settings']); ?>
                    <i data-lucide="settings" class="w-4.5 h-4.5"></i>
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
    </div>

    <!-- Intelligence Matrix -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Profiles -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'group hover:border-brand-indigo/30 transition-all duration-500 overflow-hidden relative']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'group hover:border-brand-indigo/30 transition-all duration-500 overflow-hidden relative']); ?>
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-brand-indigo/[0.03] rounded-full group-hover:scale-150 transition-transform duration-700"></div>
            <div class="flex flex-col h-full relative z-10">
                <div class="flex items-center justify-between mb-8">
                    <div class="w-12 h-12 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm group-hover:shadow-layered-indigo transition-all">
                        <i data-lucide="layers" class="w-6 h-6" style="stroke-width: 1.5"></i>
                    </div>
                    <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-widest italic opacity-60">Service Tiers</span>
                </div>
                <div class="space-y-1">
                    <h4 class="text-3xl font-geist font-black text-saas-text-heading tracking-tighter tabular-nums leading-none"><?php echo e($stats['total_profiles']); ?></h4>
                    <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.1em] italic leading-none"><?php echo e($stats['active_profiles']); ?> ACTIVE_PROTOCOLS</p>
                </div>
                <div class="mt-8 pt-6 border-t border-slate-50 flex items-center justify-between">
                    <a href="<?php echo e(route('admin.hotspot.profiles')); ?>" class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-widest italic group-hover:translate-x-1 transition-transform inline-flex items-center gap-2">
                        Registry Vault <i data-lucide="chevron-right" class="w-3 h-3"></i>
                    </a>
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

        <!-- Total Vouchers -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'group hover:border-success-emerald/30 transition-all duration-500 overflow-hidden relative']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'group hover:border-success-emerald/30 transition-all duration-500 overflow-hidden relative']); ?>
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-success-emerald/[0.03] rounded-full group-hover:scale-150 transition-transform duration-700"></div>
            <div class="flex flex-col h-full relative z-10">
                <div class="flex items-center justify-between mb-8">
                    <div class="w-12 h-12 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-success-emerald shadow-sm group-hover:shadow-layered transition-all">
                        <i data-lucide="ticket" class="w-6 h-6" style="stroke-width: 1.5"></i>
                    </div>
                    <span class="text-[10px] font-outfit font-extrabold text-success-emerald uppercase tracking-widest italic opacity-60">Token Inventory</span>
                </div>
                <div class="space-y-1">
                    <h4 class="text-3xl font-geist font-black text-saas-text-heading tracking-tighter tabular-nums leading-none"><?php echo e($stats['total_vouchers']); ?></h4>
                    <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.1em] italic leading-none"><?php echo e($stats['unused_vouchers']); ?> PENDING_USAGE</p>
                </div>
                <div class="mt-8 pt-6 border-t border-slate-50 flex items-center justify-between">
                    <a href="<?php echo e(route('admin.hotspot.vouchers')); ?>" class="text-[10px] font-outfit font-extrabold text-success-emerald uppercase tracking-widest italic group-hover:translate-x-1 transition-transform inline-flex items-center gap-2">
                        Token Ledger <i data-lucide="chevron-right" class="w-3 h-3"></i>
                    </a>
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

        <!-- Used/Expired Vouchers -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'group hover:border-slate-300 transition-all duration-500 overflow-hidden relative']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'group hover:border-slate-300 transition-all duration-500 overflow-hidden relative']); ?>
            <div class="flex flex-col h-full relative z-10">
                <div class="flex items-center justify-between mb-8">
                    <div class="w-12 h-12 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-slate-400 shadow-sm group-hover:text-saas-text-heading transition-all">
                        <i data-lucide="activity" class="w-6 h-6" style="stroke-width: 1.5"></i>
                    </div>
                    <span class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic opacity-60">Active Sessions</span>
                </div>
                <div class="space-y-1">
                    <h4 class="text-3xl font-geist font-black text-saas-text-heading tracking-tighter tabular-nums leading-none"><?php echo e($stats['used_vouchers']); ?></h4>
                    <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.1em] italic leading-none"><?php echo e($stats['expired_vouchers']); ?> ARCHIVED_LIFECYCLE</p>
                </div>
                <div class="mt-8 pt-6 border-t border-slate-50">
                    <span class="text-[10px] font-outfit font-bold text-slate-300 uppercase italic tracking-widest">Historical Telemetry</span>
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

        <!-- Synchronization Status -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'group hover:border-warning-amber/30 transition-all duration-500 overflow-hidden relative bg-slate-50/30']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'group hover:border-warning-amber/30 transition-all duration-500 overflow-hidden relative bg-slate-50/30']); ?>
            <div class="flex flex-col h-full relative z-10">
                <div class="flex items-center justify-between mb-8">
                    <div class="w-12 h-12 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-warning-amber shadow-sm group-hover:shadow-layered transition-all">
                        <i data-lucide="refresh-cw" class="w-6 h-6 group-hover:rotate-180 transition-transform duration-1000" style="stroke-width: 1.5"></i>
                    </div>
                    <span class="text-[10px] font-outfit font-extrabold text-warning-amber uppercase tracking-widest italic opacity-60">Shadow Ledger</span>
                </div>
                <div class="space-y-1">
                    <h4 class="text-3xl font-geist font-black text-saas-text-heading tracking-tighter tabular-nums leading-none"><?php echo e($stats['unsynced_profiles'] + $stats['unsynced_vouchers']); ?></h4>
                    <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.1em] italic leading-none"><?php echo e($stats['unsynced_profiles']); ?> PROFILE / <?php echo e($stats['unsynced_vouchers']); ?> TOKEN</p>
                </div>
                <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
                    <a href="<?php echo e(route('admin.hotspot.sync')); ?>" class="text-[10px] font-outfit font-extrabold text-warning-amber uppercase tracking-widest italic group-hover:translate-x-1 transition-transform inline-flex items-center gap-2">
                        Synchronize <i data-lucide="zap" class="w-3 h-3 fill-current"></i>
                    </a>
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

    <!-- Rapid Operations Control -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <a href="<?php echo e(route('admin.hotspot.vouchers.generate')); ?>" class="group relative bg-brand-indigo rounded-[2.5rem] p-10 text-white overflow-hidden shadow-layered-indigo hover:shadow-layered-indigo/60 transition-all duration-500 hover:-translate-y-1">
            <div class="absolute -right-12 -top-12 w-48 h-48 bg-white/10 rounded-full group-hover:scale-110 transition-transform duration-700 blur-2xl"></div>
            <div class="relative z-10 flex flex-col h-full">
                <div class="w-16 h-16 bg-white/10 rounded-3xl flex items-center justify-center mb-8 border border-white/20 group-hover:rotate-12 transition-transform shadow-glow-white">
                    <i data-lucide="plus-circle" class="w-8 h-8" style="stroke-width: 1.5"></i>
                </div>
                <h3 class="text-2xl font-outfit font-extrabold italic uppercase tracking-tighter leading-none mb-3">Batch<br>Generation</h3>
                <p class="text-[11px] font-outfit font-bold text-white/60 uppercase tracking-widest italic italic">Provision Authenticated Tokens</p>
            </div>
        </a>

        <a href="<?php echo e(route('admin.hotspot.sync')); ?>" class="group relative bg-success-emerald rounded-[2.5rem] p-10 text-white overflow-hidden shadow-layered hover:shadow-layered/60 transition-all duration-500 hover:-translate-y-1">
            <div class="absolute -right-12 -top-12 w-48 h-48 bg-white/10 rounded-full group-hover:scale-110 transition-transform duration-700 blur-2xl"></div>
            <div class="relative z-10 flex flex-col h-full">
                <div class="w-16 h-16 bg-white/10 rounded-3xl flex items-center justify-center mb-8 border border-white/20 group-hover:-rotate-12 transition-transform shadow-glow-white">
                    <i data-lucide="refresh-ccw" class="w-8 h-8" style="stroke-width: 1.5"></i>
                </div>
                <h3 class="text-2xl font-outfit font-extrabold italic uppercase tracking-tighter leading-none mb-3">Edge<br>Synchronization</h3>
                <p class="text-[11px] font-outfit font-bold text-white/60 uppercase tracking-widest italic italic">Converge RADIUS & Local DB</p>
            </div>
        </a>

        <a href="<?php echo e(route('admin.hotspot.profiles.create')); ?>" class="group relative bg-slate-900 rounded-[2.5rem] p-10 text-white overflow-hidden shadow-layered-dark hover:shadow-layered-dark/60 transition-all duration-500 hover:-translate-y-1">
            <div class="absolute -right-12 -top-12 w-48 h-48 bg-white/5 rounded-full group-hover:scale-110 transition-transform duration-700 blur-2xl"></div>
            <div class="relative z-10 flex flex-col h-full">
                <div class="w-16 h-16 bg-white/10 rounded-3xl flex items-center justify-center mb-8 border border-white/20 group-hover:scale-110 transition-transform shadow-glow-white">
                    <i data-lucide="layers-2" class="w-8 h-8" style="stroke-width: 1.5"></i>
                </div>
                <h3 class="text-2xl font-outfit font-extrabold italic uppercase tracking-tighter leading-none mb-3">Provision<br>Profile</h3>
                <p class="text-[11px] font-outfit font-bold text-white/60 uppercase tracking-widest italic italic">Architect Logical Service Ties</p>
            </div>
        </a>
    </div>

    <!-- Active Telemetry Log -->
    <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered overflow-hidden']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered overflow-hidden']); ?>
        <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-9 h-9 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400">
                    <i data-lucide="terminal" class="w-4.5 h-4.5" style="stroke-width: 1.5"></i>
                </div>
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Operational Convergence Log</h3>
            </div>
            <a href="<?php echo e(route('admin.hotspot.logs')); ?>" class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-widest italic hover:translate-x-1 transition-transform inline-flex items-center gap-2">
                FULL_MANIFEST <i data-lucide="chevron-right" class="w-3 h-3"></i>
            </a>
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
            <thead class="bg-white border-b border-slate-100">
                <tr>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Chronos</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Protocol</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Vector</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Status</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Delta (C/U/D)</th>
                    <th class="px-8 py-5 text-[9px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic text-right">Executor</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php $__empty_1 = true; $__currentLoopData = $recentLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="group hover:bg-slate-50/30 transition-all">
                    <td class="px-8 py-5">
                        <span class="text-[11px] font-geist font-bold text-saas-text-muted tabular-nums uppercase"><?php echo e($log->created_at->diffForHumans()); ?></span>
                    </td>
                    <td class="px-8 py-5">
                        <span class="text-[11px] font-outfit font-extrabold text-saas-text-heading italic uppercase tracking-tight"><?php echo e($log->type); ?></span>
                    </td>
                    <td class="px-8 py-5">
                        <?php
                            $isPush = str_contains(strtolower($log->direction_label), 'push') || str_contains($log->direction, 'push');
                            $dirVariant = $isPush ? 'brand' : 'success';
                        ?>
                        <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $dirVariant,'size' => 'xs','class' => 'italic px-3']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($dirVariant),'size' => 'xs','class' => 'italic px-3']); ?>
                            <?php echo e($isPush ? 'EDGE_PUSH' : 'EDGE_PULL'); ?>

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
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full <?php echo e($log->status === 'success' ? 'bg-success-emerald' : 'bg-danger-rose'); ?>"></span>
                            <span class="text-[10px] font-outfit font-black text-saas-text-heading uppercase italic tracking-widest"><?php echo e(strtoupper($log->status)); ?></span>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-3 tabular-nums font-geist font-bold text-[11px]">
                            <span class="text-success-emerald">+<?php echo e($log->created); ?></span>
                            <span class="text-warning-amber">~<?php echo e($log->updated); ?></span>
                            <span class="text-danger-rose">-<?php echo e($log->deleted); ?></span>
                        </div>
                    </td>
                    <td class="px-8 py-5 text-right">
                        <span class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase italic"><?php echo e($log->user->name ?? 'SYSTEM_KERNEL'); ?></span>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="px-8 py-16 text-center">
                        <p class="text-[11px] font-outfit font-bold text-slate-300 uppercase italic tracking-widest">No convergence events detected in active buffer.</p>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/hotspot/index.blade.php ENDPATH**/ ?>