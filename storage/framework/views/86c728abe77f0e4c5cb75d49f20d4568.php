<?php $__env->startSection('page-title-prefix', 'Network'); ?>
<?php $__env->startSection('page-title-suffix', 'Edge Aggregator Matrix'); ?>
<?php $__env->startSection('title', 'Router Management'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <div class="flex items-center gap-3">
        <!-- EMERGENCY BUTTON (Global) -->
        <button type="button" 
                onclick="confirmEmergencyStop()"
                class="h-9 px-6 bg-danger-rose/10 border border-danger-rose/20 text-danger-rose hover:bg-danger-rose hover:text-white transition-all font-black uppercase tracking-widest text-[9px] rounded-xl flex items-center gap-2 group shadow-sm shadow-danger-rose/5">
            <i data-lucide="zap-off" class="w-3.5 h-3.5 group-hover:animate-pulse"></i> EMERGENCY_KILL_ALL_VPN
        </button>

        <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.settings.mikrotik.routers.create'),'variant' => 'primary','size' => 'sm','class' => 'h-9 px-6 shadow-glow-indigo font-black uppercase tracking-widest text-[9px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.settings.mikrotik.routers.create')),'variant' => 'primary','size' => 'sm','class' => 'h-9 px-6 shadow-glow-indigo font-black uppercase tracking-widest text-[9px]']); ?>
            <i data-lucide="plus-circle" class="w-3.5 h-3.5 mr-2"></i> PROVISION_ROUTER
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
<div class="space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-1000 pb-24">

    <!-- Telemetry Pulse -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'group hover:border-brand-indigo/20 transition-all']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'group hover:border-brand-indigo/20 transition-all']); ?>
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-brand-indigo/5 rounded-xl flex items-center justify-center text-brand-indigo border border-brand-indigo/10">
                    <i data-lucide="server" class="w-6 h-6" style="stroke-width: 1.5"></i>
                </div>
                <span class="text-[8px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Inventory</span>
            </div>
            <div class="space-y-1">
                <p class="text-3xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums"><?php echo e($routers->count()); ?></p>
                <span class="text-[9px] font-outfit font-bold text-saas-text-muted uppercase tracking-widest">Aggregate Nodes</span>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'group hover:border-success-emerald/20 transition-all']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'group hover:border-success-emerald/20 transition-all']); ?>
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-success-emerald/5 rounded-xl flex items-center justify-center text-success-emerald border border-success-emerald/10">
                    <i data-lucide="shield-check" class="w-6 h-6" style="stroke-width: 1.5"></i>
                </div>
                <span class="text-[8px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Health Status</span>
            </div>
            <div class="space-y-1">
                <p class="text-3xl font-geist font-black text-success-emerald italic tracking-tighter tabular-nums"><?php echo e($routers->where('vpn_status', 'linked')->count()); ?></p>
                <span class="text-[9px] font-outfit font-bold text-saas-text-muted uppercase tracking-widest">Active Tunnels</span>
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
        
        <div class="lg:col-span-2 hidden lg:block"></div>
    </div>

    <!-- Fleet Registry Table -->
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
        <thead class="bg-slate-50/80 border-b border-slate-200/60 sticky top-0 z-10 backdrop-blur-md">
            <tr>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Aggregate Node</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Network Link Mask</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-center">Protocol Security</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Capacity</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">Operations</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php $__empty_1 = true; $__currentLoopData = $routers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $router): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="group hover:bg-slate-50/50 transition-all duration-300" id="router-row-<?php echo e($router->id); ?>">
                <!-- Aggregate Node -->
                <td class="px-8 py-6">
                    <div class="flex items-center gap-4">
                        <div class="w-11 h-11 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 group-hover:text-brand-indigo group-hover:border-brand-indigo/30 transition-all shadow-sm relative">
                            <i data-lucide="cpu" class="w-5 h-5 shadow-glow-indigo" style="stroke-width: 1.5"></i>
                            <?php if($router->vpn_status === 'linked'): ?>
                                <span class="absolute -top-1 -right-1 w-3 h-3 bg-success-emerald rounded-full border-2 border-white animate-pulse"></span>
                            <?php endif; ?>
                        </div>
                        <div class="space-y-1">
                            <span class="text-[14px] font-outfit font-extrabold text-saas-text-heading group-hover:text-brand-indigo transition-colors uppercase italic tracking-tight leading-none"><?php echo e($router->name); ?></span>
                            <div class="flex items-center gap-2">
                                <span class="px-1.5 py-0.5 rounded-md bg-slate-100 border border-slate-200 text-[8px] font-black text-slate-400 uppercase tracking-widest italic">OS_<?php echo e($router->os_version ?: 'V6_LEGACY'); ?></span>
                                <span class="text-[9px] font-geist font-bold text-slate-400/80"><?php echo e($router->host); ?></span>
                            </div>
                        </div>
                    </div>
                </td>

                <!-- Link Matrix -->
                <td class="px-8 py-6">
                    <?php if($router->vpn_status === 'unprovisioned'): ?>
                        <button onclick="startProvisioning(<?php echo e($router->id); ?>)" class="group/shield flex items-center gap-3 px-4 py-2.5 bg-brand-indigo/5 border border-brand-indigo/10 hover:border-brand-indigo/40 rounded-xl transition-all shadow-sm">
                            <i data-lucide="link" class="w-4 h-4 text-brand-indigo group-hover/shield:rotate-12 transition-transform"></i>
                            <div class="text-left">
                                <p class="text-[9px] font-outfit font-black text-brand-indigo uppercase tracking-widest leading-none">INITIALIZE_LINK</p>
                                <p class="text-[8px] font-outfit font-medium text-slate-400 uppercase tracking-tighter italic">One-Click Setup</p>
                            </div>
                        </button>
                    <?php elseif($router->vpn_status === 'provisioning'): ?>
                        <div class="flex items-center gap-3 px-4 py-2.5 bg-warning-amber/5 border border-warning-amber/20 rounded-xl">
                            <div class="w-4 h-4 rounded-full border-2 border-warning-amber border-t-transparent animate-spin"></div>
                            <div class="text-left">
                                <p class="text-[9px] font-outfit font-black text-warning-amber uppercase tracking-widest leading-none">PROVISIONING...</p>
                                <p class="text-[8px] font-outfit font-medium text-slate-400 uppercase tracking-tighter italic italic animate-pulse">Handshaking via API</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="flex flex-col gap-1.5">
                            <div class="flex items-center gap-2">
                                <span class="text-[8px] font-black text-success-emerald uppercase tracking-widest leading-none bg-success-emerald/10 px-1.5 py-0.5 rounded-md border border-success-emerald/20">TUNNEL_ACTIVE</span>
                                <span class="text-[10px] font-geist font-black text-slate-900 font-mono tracking-tighter"><?php echo e($router->vpn_ip); ?></span>
                            </div>
                            <p class="text-[8px] font-outfit font-medium text-slate-400 uppercase tracking-tighter italic opacity-60">Optimized Link via <?php echo e($router->vpn_protocol); ?></p>
                        </div>
                    <?php endif; ?>
                </td>

                <!-- Protocol Security -->
                <td class="px-8 py-6 text-center">
                    <?php if($router->vpn_status === 'linked'): ?>
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-white border border-slate-100 rounded-xl shadow-sm">
                            <?php if($router->vpn_protocol === 'wireguard'): ?>
                                <span class="w-2 h-2 rounded-full bg-brand-indigo shadow-glow-indigo"></span>
                                <span class="text-[9px] font-outfit font-black text-slate-900 uppercase tracking-widest italic">MODERN_WG_V7</span>
                            <?php else: ?>
                                <span class="w-2 h-2 rounded-full bg-warning-amber shadow-glow-amber"></span>
                                <span class="text-[9px] font-outfit font-black text-slate-900 uppercase tracking-widest italic">TUNNEL_L2TP_V6</span>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <span class="text-[9px] font-outfit font-extrabold text-slate-300 uppercase italic tracking-widest">Protocol Pending</span>
                    <?php endif; ?>
                </td>

                <!-- Capacity -->
                <td class="px-8 py-6">
                    <div class="flex items-baseline gap-1">
                        <span class="text-xl font-geist font-black text-saas-text-heading tracking-tighter tabular-nums leading-none"><?php echo e($router->customers()->count()); ?></span>
                        <span class="text-[10px] font-outfit font-bold text-slate-400 uppercase italic tracking-widest opacity-60">Tenants</span>
                    </div>
                </td>

                <!-- Operations -->
                <td class="px-8 py-6">
                    <div class="flex items-center justify-end gap-2.5">
                        <a href="<?php echo e(route('admin.settings.mikrotik.routers.edit', $router)); ?>" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Edit Node">
                            <i data-lucide="settings" class="w-4 h-4" style="stroke-width: 1.5"></i>
                        </a>
                        <form action="<?php echo e(route('admin.settings.mikrotik.routers.destroy', $router)); ?>" method="POST" class="inline" id="delete-router-<?php echo e($router->id); ?>">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="button" @click="$dispatch('open-confirm', { 
                                    title: 'Terminate Node?', 
                                    message: 'Are you sure you want to terminate <?php echo e($router->name); ?>? This will sever all VPN links.',
                                    variant: 'danger',
                                    confirmText: 'TERMINATE_NOW',
                                    onConfirm: () => document.getElementById('delete-router-<?php echo e($router->id); ?>').submit() 
                                })" 
                                class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-danger-rose hover:border-danger-rose/30 rounded-xl flex items-center justify-center transition-all shadow-sm" <?php echo e($router->customers()->count() > 0 ? 'disabled style="opacity:0.2; cursor:not-allowed"' : ''); ?>>
                                <i data-lucide="trash-2" class="w-4 h-4" style="stroke-width: 1.5"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" class="px-8 py-32 text-center">
                    <div class="w-20 h-20 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 border border-slate-100 grayscale opacity-40">
                        <i data-lucide="shield-off" class="w-10 h-10 text-slate-400"></i>
                    </div>
                    <h5 class="text-lg font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic leading-none">Intelligence Matrix Empty</h5>
                    <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.2em] mt-3 italic opacity-60 leading-none">No edge aggregator nodes found in the registry.</p>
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
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function startProvisioning(routerId) {
    if(!confirm('⚡ Mulai One-Click Provisioning? Sistem akan otomatis menghubungkan Mikrotik ke VPS melalui jalur aman.')) return;
    
    // UI Progress State
    const row = document.getElementById(`router-row-${routerId}`);
    // Refresh page for now to show loading state from backend, or use AJAX for better UX
    fetch(`/admin/routers/${routerId}/provision`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if(data.success) {
            window.location.reload();
        } else {
            alert('🚨 Provisioning Gagal: ' + data.message);
        }
    })
    .catch(err => alert('🚨 Error Koneksi: ' + err.message));
}

function confirmEmergencyStop() {
    if(!confirm('‼️ PERINGATAN DARURAT: Anda akan mematikan SELURUH jalur VPN dari VPS ke semua Mikrotik secara instan. Lanjutkan?')) return;
    
    fetch('<?php echo e(route('admin.routers.emergency_stop')); ?>', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        alert('✅ Protokol Darurat Selesai: ' + data.message);
        window.location.reload();
    })
    .catch(err => alert('🚨 Gagal menjalankan protokol darurat: ' + err.message));
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/routers/index.blade.php ENDPATH**/ ?>