<?php $__env->startSection('title', 'NAS Core: Mikrotik Management'); ?>
<?php $__env->startSection('page-title-prefix', 'Infrastructure'); ?>
<?php $__env->startSection('page-title-suffix', 'Gateway'); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <div class="flex items-center gap-6">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-brand-indigo shadow-[0_0_8px_rgba(79,70,229,0.4)]"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Awaiting:</span>
            <span class="text-[11px] font-geist-mono font-bold text-brand-indigo leading-none"><?php echo e($stats['pppoe_online'] ?? 0); ?></span>
        </div>
        <div class="flex items-center gap-2 border-l border-slate-200 pl-6 h-4">
            <span class="w-2 h-2 rounded-full bg-success-emerald shadow-[0_0_8px_rgba(16,185,129,0.4)]"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Settled:</span>
            <span class="text-[11px] font-geist-mono font-bold text-success-emerald leading-none"><?php echo e($stats['hotspot_online'] ?? 0); ?></span>
        </div>
        <div class="flex items-center gap-4 border-l border-slate-200 pl-6 h-4">
            <div class="flex items-center gap-1.5 grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all cursor-pointer">
                <i data-lucide="cpu" class="w-3 h-3 text-slate-400"></i>
                <span class="text-[10px] font-geist-mono font-bold text-slate-600 leading-none"><?php echo e($stats['cpu_load'] ?? 0); ?>%</span>
            </div>
            <div class="flex items-center gap-1.5 grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all cursor-pointer">
                <i data-lucide="binary" class="w-3 h-3 text-slate-400"></i>
                <span class="text-[10px] font-geist-mono font-bold text-slate-600 leading-none"><?php echo e($stats['memory_usage'] ?? 0); ?>%</span>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <div class="flex items-center gap-3">
        <?php if(isset($routers) && $routers->count() > 0): ?>
        <form method="GET" action="<?php echo e(route('admin.mikrotik.index')); ?>" class="flex">
            <select name="status" class="w-full bg-slate-100/60 border border-slate-200/80 rounded-2xl px-5 py-3 text-[13px] font-geist font-bold text-saas-text-heading focus:bg-white focus:border-brand-indigo transition-all outline-none appearance-none">
                <?php $__currentLoopData = $routers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($r->id); ?>" <?php echo e($selectedRouterId == $r->id ? 'selected' : ''); ?>><?php echo e($r->name); ?> [<?php echo e($r->host); ?>]</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </form>
        <?php endif; ?>

        <div class="w-px h-6 bg-slate-200 mx-1"></div>

        <?php if($connected ?? false): ?>
            
            <button @click="converging = true; setTimeout(() => window.location.href = '<?php echo e(route('admin.mikrotik.sync.index', ['router_id' => $selectedRouterId])); ?>', 600)" 
                    class="flex items-center gap-3 px-6 h-10 bg-brand-indigo text-white rounded-xl border border-brand-indigo shadow-glow-indigo text-[10px] font-headings font-black uppercase tracking-widest hover:scale-105 active:scale-95 transition-all group/conv overflow-hidden relative cursor-pointer">
                <span class="relative z-10 flex items-center gap-3">
                    <i data-lucide="zap" class="w-4 h-4 fill-current group-hover/conv:animate-pulse"></i>
                    Buka_Migration_Hub
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 -translate-x-full group-hover/conv:translate-x-full transition-transform duration-1000"></div>
            </button>

            <div class="flex items-center gap-2 px-4 py-1.5 bg-success-emerald/5 text-success-emerald rounded-xl border border-success-emerald/10 text-[9px] font-headings font-black uppercase tracking-widest">
                <span class="w-1.5 h-1.5 bg-success-emerald rounded-full animate-pulse shadow-sm"></span>
                LINKED
            </div>
        <?php else: ?>
            <a href="<?php echo e(route('admin.settings.mikrotik')); ?>" class="flex items-center gap-2 px-4 py-1.5 bg-danger-rose/5 text-danger-rose rounded-xl border border-danger-rose/10 text-[9px] font-headings font-black uppercase tracking-widest shadow-glow-danger">
                <i data-lucide="shield-alert" class="w-3.5 h-3.5"></i> FAIL
            </a>
        <?php endif; ?>
        
        <button onclick="location.reload()" class="w-9 h-9 flex items-center justify-center bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl transition-all shadow-sm cursor-pointer">
            <i data-lucide="refresh-cw" class="w-4 h-4"></i>
        </button>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-12 p-8" x-data="{ activeTab: 'pppoe', converging: false }">
    
    
    <div x-show="converging" 
         x-transition:enter="transition ease-out duration-500"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-slate-900/40 backdrop-blur-xl" x-cloak>
        <div class="w-24 h-24 bg-white border border-slate-200 rounded-[2rem] flex items-center justify-center text-brand-indigo shadow-layered-indigo relative overflow-hidden group">
            <i data-lucide="zap" class="w-10 h-10 fill-current animate-bounce"></i>
        </div>
        <div class="mt-8 text-center space-y-2">
            <h3 class="text-xl font-headings font-black text-white uppercase tracking-tighter">Memuat_Hub...</h3>
            <p class="text-[9px] font-bold text-white/40 uppercase tracking-[0.2em]">Menyiapkan lingkungan migrasi</p>
        </div>
    </div>

    <div x-show="!converging" 
         x-transition:leave="transition ease-in duration-500"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-12"
         class="space-y-12">

    <?php if(!($connected ?? false)): ?>
    <div class="p-16 bg-white border border-slate-200 rounded-[3rem] relative overflow-hidden shadow-sm">
        <div class="flex flex-col md:flex-row items-center justify-between gap-12 relative z-10">
            <div class="flex items-center gap-10">
                <div class="w-20 h-20 bg-danger-rose/5 border border-danger-rose/10 rounded-[2rem] flex items-center justify-center text-danger-rose shadow-sm">
                    <i data-lucide="zap-off" class="w-8 h-8"></i>
                </div>
                <div class="space-y-3">
                    <h3 class="text-3xl font-headings font-black text-saas-text-heading uppercase tracking-tighter leading-none">CORE_IO_FAULT</h3>
                    <p class="text-[11px] font-headings font-bold text-danger-rose/60 uppercase tracking-widest leading-none">Unable to establish secure handshake with NAS: <span class="text-danger-rose"><?php echo e($routerName ?? 'Default'); ?></span></p>
                </div>
            </div>
            <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.settings.mikrotik'),'variant' => 'secondary','size' => 'lg','class' => 'px-10 py-4 h-14 uppercase tracking-widest text-[10px] font-black border-slate-200']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.settings.mikrotik')),'variant' => 'secondary','size' => 'lg','class' => 'px-10 py-4 h-14 uppercase tracking-widest text-[10px] font-black border-slate-200']); ?>
                <i data-lucide="key" class="w-4 h-4 mr-3"></i> REPAIR HANDSHAKE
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
        <i data-lucide="alert-triangle" class="absolute -right-12 -bottom-12 w-64 h-64 text-danger-rose opacity-[0.02] pointer-events-none rotate-12"></i>
    </div>
    <?php else: ?>
    <!-- Tabs Hub -->
    <div class="bg-white border border-slate-200 rounded-[2.5rem] shadow-sm overflow-hidden">
        <div class="p-3 border-b border-slate-100 bg-slate-50/40">
            <nav class="flex gap-2">
                <button @click="activeTab = 'pppoe'" :class="activeTab === 'pppoe' ? 'bg-white text-brand-indigo shadow-sm border border-slate-200' : 'text-slate-400 hover:text-saas-text-heading'" class="px-8 py-4 rounded-2xl text-[10px] font-headings font-black uppercase tracking-widest transition-all flex items-center gap-3 cursor-pointer">
                    <i data-lucide="ethernet" class="w-4 h-4"></i> PPPOE_ACTIVE (<?php echo e(count($pppoeActive ?? [])); ?>)
                </button>
                <button @click="activeTab = 'hotspot'" :class="activeTab === 'hotspot' ? 'bg-white text-brand-indigo shadow-sm border border-slate-200' : 'text-slate-400 hover:text-saas-text-heading'" class="px-8 py-4 rounded-2xl text-[10px] font-headings font-black uppercase tracking-widest transition-all flex items-center gap-3 cursor-pointer">
                    <i data-lucide="wifi" class="w-4 h-4"></i> HOTSPOT_ACTIVE (<?php echo e(count($hotspotActive ?? [])); ?>)
                </button>
                <button @click="activeTab = 'system'" :class="activeTab === 'system' ? 'bg-white text-brand-indigo shadow-sm border border-slate-200' : 'text-slate-400 hover:text-saas-text-heading'" class="px-8 py-4 rounded-2xl text-[10px] font-headings font-black uppercase tracking-widest transition-all flex items-center gap-3 cursor-pointer">
                    <i data-lucide="settings" class="w-4 h-4"></i> HARDWARE_METRICS
                </button>
            </nav>
        </div>

        <!-- PPPoE Content -->
        <div x-show="activeTab === 'pppoe'" class="pb-10 animate-in fade-in duration-700">
            <?php if (isset($component)) { $__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.data-table','data' => ['density' => 'compact','sticky' => 'true']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['density' => 'compact','sticky' => 'true']); ?>
                 <thead class="bg-slate-50/80 border-b border-slate-200/60 sticky top-0 z-10 backdrop-blur-md">
                    <tr>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Lifecycle ID</th>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Subscriber Node</th>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Service Tier</th>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Amount (IDR)</th>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Compliance</th>
                        <th class="px-8 py-4 text-left text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Timestamp</th>
                        <th class="px-8 py-4 text-right pr-12 text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest">Governance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                <?php $__empty_1 = true; $__currentLoopData = $pppoeActive ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="group hover:bg-slate-50 transition-all duration-300 cursor-pointer">
                    <td class="px-8 py-4">
                        <div class="flex items-center gap-4">
                            <span class="w-2 h-2 rounded-full bg-success-emerald shadow-[0_0_8px_rgba(16,185,129,0.4)] animate-pulse"></span>
                            <span class="text-[13px] font-headings font-extrabold text-saas-text-heading group-hover:text-brand-indigo transition-colors uppercase leading-none"><?php echo e($session['name']); ?></span>
                        </div>
                    </td>
                    <td class="px-8 py-4">
                        <span class="text-[11px] font-geist-mono font-bold text-slate-600 tabular-nums"><?php echo e($session['address'] ?? 'DYNAMIC'); ?></span>
                    </td>
                    <td class="px-8 py-4">
                        <span class="text-[9px] font-geist-mono font-bold text-slate-400 tracking-widest uppercase tabular-nums"><?php echo e($session['caller_id'] ?? 'MAC_NULL'); ?></span>
                    </td>
                    <td class="px-8 py-4">
                        <span class="text-[11px] font-geist-mono font-black text-brand-indigo tracking-widest tabular-nums uppercase leading-none"><?php echo e($session['uptime'] ?? '--:--:--'); ?></span>
                    </td>
                    <td class="px-8 py-4 pr-12 text-right">
                        <button onclick="disconnectUser('<?php echo e($session['name']); ?>', 'pppoe')" class="w-8 h-8 bg-white border border-slate-200 text-slate-400 hover:text-danger-rose hover:border-danger-rose/30 rounded-lg flex items-center justify-center transition-all shadow-sm cursor-pointer" title="FORCE_DISCONNECT">
                            <i data-lucide="power" class="w-3.5 h-3.5"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="px-10 py-32 text-center bg-white">
                            <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-6">
                                <i data-lucide="ghost" class="w-8 h-8 text-slate-200"></i>
                            </div>
                            <p class="text-[9px] font-headings font-bold text-slate-300 uppercase tracking-widest">Financial Ledger Sync-Locked</p>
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

        <!-- Hardware System Metrics -->
        <div x-show="activeTab === 'system'" class="p-12 animate-in fade-in duration-700 grid grid-cols-1 md:grid-cols-2 gap-8 bg-white" style="display: none;">
            <div class="bg-slate-100/30 border border-slate-200/60 rounded-3xl p-10 space-y-8">
                <h3 class="text-sm font-sora font-black text-saas-text-heading uppercase tracking-widest flex items-center gap-3">
                    <i data-lucide="cpu" class="w-4 h-4 text-brand-indigo"></i> Core Hardwares
                </h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center bg-white/50 p-4 rounded-2xl border border-white">
                        <span class="text-[10px] font-headings font-bold text-slate-400 uppercase tracking-widest leading-none">BOARD_NAME</span>
                        <span class="text-[11px] font-headings font-black text-saas-text-heading uppercase leading-none"><?php echo e($invoice->package->name ?? 'RECONFIGURATION'); ?></span>
                    </div>
                    <div class="flex justify-between items-center bg-white/50 p-4 rounded-2xl border border-white">
                        <span class="text-[10px] font-headings font-bold text-slate-400 uppercase tracking-widest leading-none">OS_VERSION</span>
                        <span class="text-[12px] font-geist-mono font-black text-brand-indigo uppercase tracking-tighter">v<?php echo e($systemResource['version'] ?? '--'); ?></span>
                    </div>
                    <div class="flex justify-between items-center bg-white/50 p-4 rounded-2xl border border-white">
                        <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest">Density Controls</span>
                        <span class="text-[12px] font-geist-mono font-black text-success-emerald uppercase tracking-tighter"><?php echo e($systemResource['uptime'] ?? '--'); ?></span>
                    </div>
                </div>
            </div>

            <div class="bg-slate-100/30 border border-slate-200/60 rounded-3xl p-10 space-y-8">
                <h3 class="text-sm font-sora font-black text-saas-text-heading uppercase tracking-widest flex items-center gap-3">
                    <i data-lucide="activity" class="w-4 h-4 text-success-emerald"></i> Resource Pulse
                </h3>
                <div class="space-y-8">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-[10px] font-headings font-bold text-slate-400 uppercase tracking-widest leading-none">CPU Utilization</span>
                            <span class="text-sm font-geist-mono font-black text-saas-text-heading leading-none"><?php echo e($stats['cpu_load'] ?? 0); ?>%</span>
                        </div>
                        <div class="w-full bg-slate-200/60 h-2 rounded-full overflow-hidden">
                            <div class="bg-brand-indigo h-full transition-all duration-1000 shadow-[0_0_10px_rgba(79,70,229,0.3)]" style="width: <?php echo e($stats['cpu_load'] ?? 0); ?>%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-[10px] font-headings font-bold text-slate-400 uppercase tracking-widest leading-none">Memory Committed</span>
                            <span class="text-sm font-geist-mono font-black text-saas-text-heading leading-none"><?php echo e($stats['memory_usage'] ?? 0); ?>%</span>
                        </div>
                        <div class="w-full bg-slate-200/60 h-2 rounded-full overflow-hidden">
                            <div class="bg-success-emerald h-full transition-all duration-1000 shadow-[0_0_10px_rgba(16,185,129,0.3)]" style="width: <?php echo e($stats['memory_usage'] ?? 0); ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function disconnectUser(username, type) {
    Swal.fire({
        title: 'TERMINATE_SESSION?',
        text: `Disconnect ${username} from core?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f43f5e',
        cancelButtonColor: '#1e293b',
        confirmButtonText: 'YES_TERMINATE',
        cancelButtonText: 'ABORT',
        background: '#ffffff',
        color: '#1e293b',
        customClass: {
            title: 'font-headings font-black uppercase text-lg',
            popup: 'rounded-[1.5rem] border border-slate-200',
            confirmButton: 'rounded-xl px-10 py-3 font-black text-[10px]',
            cancelButton: 'rounded-xl px-10 py-3 font-black text-[10px]'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('<?php echo e(route("admin.mikrotik.disconnect")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify({ username: username, type: type })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Session Terminated Successfully', type: 'success' } }));
                    setTimeout(() => location.reload(), 800);
                } else {
                    window.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Termination Failed', type: 'error' } }));
                }
            });
        }
    });
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/mikrotik/index.blade.php ENDPATH**/ ?>