<?php $__env->startSection('page-title-prefix', 'Infrastructure'); ?>
<?php $__env->startSection('page-title-suffix', 'Deployment Hub'); ?>
<?php $__env->startSection('title', 'NAS Provisioning Hub'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-[85vh] flex flex-col items-center justify-center py-8 sm:py-12 px-4 sm:px-6">
    <!-- Header Protocol -->
    <div class="max-w-4xl w-full text-center mb-10 sm:mb-12 space-y-4">
        <div class="inline-flex items-center gap-3 bg-brand-indigo/10 border border-brand-indigo/10 px-4 sm:px-6 py-2 rounded-full mb-2 sm:mb-4">
            <div class="w-2 h-2 rounded-full bg-brand-indigo animate-ping"></div>
            <span class="text-[9px] sm:text-[10px] font-black uppercase tracking-[0.2em] text-brand-indigo italic"><?php echo e(__('messages.infra_dep_mode')); ?></span>
        </div>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-black text-slate-900 tracking-tight leading-loose font-outfit">
            <?php echo e(__('messages.provisioning_hub_title')); ?> <br class="sm:hidden"> <span class="bg-gradient-to-r from-brand-indigo to-brand-slate bg-clip-text text-transparent italic"><?php echo e($router->name); ?></span>
        </h1>
        <p class="text-slate-500 max-w-2xl mx-auto text-xs sm:text-sm md:text-base font-medium leading-relaxed italic px-2">
            <?php echo e(__('messages.provisioning_hub_subtitle')); ?>

        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 max-w-6xl w-full">
        <!-- Sidebar: Status & Pulse -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white/70 backdrop-blur-xl border border-slate-200/60 p-8 rounded-[2.5rem] shadow-sm sticky top-24">
                <div class="space-y-8">
                    <!-- Live Sentinel -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic"><?php echo e(__('messages.sec_sentinel')); ?></h3>
                            <span id="connection-status-badge" class="px-3 py-1 bg-warning-amber/10 text-warning-amber text-[9px] font-black uppercase tracking-widest rounded-full italic"><?php echo e(__('messages.waiting_link')); ?></span>
                        </div>
                        <div id="connection-pulse" class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden relative">
                            <div class="absolute inset-y-0 left-0 bg-brand-indigo animate-[shimmer_2s_infinite] w-1/3 rounded-full"></div>
                        </div>
                        <p class="text-[11px] text-slate-400 font-medium italic"><?php echo e(__('messages.sentinel_listening')); ?></p>
                    </div>

                    <hr class="border-slate-100">

                    <!-- Meta Data -->
                    <div class="space-y-4">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic"><?php echo e(__('messages.node_identity')); ?></h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-[11px]">
                                <span class="text-slate-400 font-bold uppercase tracking-tighter italic"><?php echo e(__('messages.nas_uid')); ?></span>
                                <span class="text-slate-900 font-black font-mono">NAS-<?php echo e(str_pad($router->id, 3, '0', STR_PAD_LEFT)); ?></span>
                            </div>
                            <div class="flex justify-between items-center text-[11px]">
                                <span class="text-slate-400 font-bold uppercase tracking-tighter italic"><?php echo e(__('messages.protocol')); ?></span>
                                <span class="text-brand-indigo font-black font-mono uppercase"><?php echo e(__('messages.' . ($router->vpn_protocol ?? 'sstp') . '_tunnel')); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Cancel / Back -->
                    <div class="pt-4">
                        <a href="<?php echo e(route('admin.mikrotik.index')); ?>" class="flex items-center justify-center gap-2 w-full py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-danger-rose transition-colors border border-dashed border-slate-200 rounded-2xl">
                            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                            <?php echo e(__('messages.abort_deployment')); ?>

                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Guide -->
        <div class="lg:col-span-8 space-y-6 pb-24">
            <?php $__currentLoopData = $script; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $stepNum = str_pad($index + 1, 2, '0', STR_PAD_LEFT); ?>
            <div class="bg-white/80 backdrop-blur-md border border-slate-200/60 p-8 rounded-[2.5rem] shadow-sm hover:shadow-md hover:border-brand-indigo/20 transition-all duration-500 group">
                <div class="flex flex-col md:flex-row gap-6">
                    <div class="shrink-0">
                        <div class="w-14 h-14 rounded-2xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-xl font-black text-brand-indigo font-mono italic group-hover:scale-110 transition-transform duration-500">
                            <?php echo e($stepNum); ?>

                        </div>
                    </div>
                    <div class="flex-1 space-y-4 min-w-0"> <!-- Added min-w-0 for better wrapping -->
                        <div class="flex flex-col sm:flex-row justify-between items-start gap-3">
                            <div class="min-w-0 flex-1">
                                <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic mb-1"><?php echo e(__('messages.execution_step')); ?></h3>
                                <p class="text-xs sm:text-sm font-bold text-slate-800 leading-relaxed font-outfit italic px-1 break-words"><?php echo e($item['tip']); ?></p>
                            </div>
                            <button onclick="copyCmd(this)" class="shrink-0 flex items-center gap-2 bg-slate-50 hover:bg-brand-indigo/10 text-brand-indigo border border-slate-100 hover:border-brand-indigo/20 px-4 py-2.5 rounded-xl text-[9px] font-black uppercase tracking-widest transition-all group/btn w-full sm:w-auto justify-center">
                                <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                                <span><?php echo e(__('messages.copy_cmd')); ?></span>
                            </button>
                        </div>

                        <!-- Enhanced Terminal Code Block -->
                        <div class="relative overflow-hidden rounded-2xl border border-slate-900 bg-[#0d1117] shadow-2xl group/terminal">
                            <!-- Terminal Header -->
                            <div class="flex items-center justify-between px-4 py-2 bg-slate-800/50 border-b border-white/5">
                                <div class="flex gap-1.5">
                                    <div class="w-2 h-2 rounded-full bg-danger-rose/40"></div>
                                    <div class="w-2 h-2 rounded-full bg-warning-amber/40"></div>
                                    <div class="w-2 h-2 rounded-full bg-success-emerald/40"></div>
                                </div>
                                <span class="text-[8px] font-bold text-slate-500 uppercase tracking-widest italic">bash — mikrotik_shell</span>
                            </div>
                            
                            <div class="p-5 sm:p-7 overflow-x-auto custom-scrollbar">
                                <pre class="cmd-text text-slate-100 text-[10px] sm:text-[11px] font-mono leading-relaxed whitespace-pre-wrap break-all"><?php echo e($item['cmd']); ?></pre>
                            </div>
                            
                            <!-- Subtle Glow -->
                            <div class="absolute inset-0 bg-brand-indigo/5 opacity-0 group-hover/terminal:opacity-100 transition-opacity pointer-events-none"></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <!-- Final Note -->
            <div class="bg-brand-indigo text-white p-10 rounded-[2.5rem] shadow-2xl shadow-brand-indigo/20 relative overflow-hidden group">
                <div class="absolute -right-12 -bottom-12 w-64 h-64 bg-white/5 rounded-full blur-3xl group-hover:bg-white/10 transition-colors duration-1000"></div>
                <div class="relative flex items-start gap-6">
                    <div class="p-4 bg-white/10 rounded-2xl shrink-0">
                        <i data-lucide="shield-check" class="w-8 h-8 text-white"></i>
                    </div>
                    <div class="space-y-2">
                        <h4 class="text-lg font-black italic tracking-tight"><?php echo e(__('messages.deployment_finalization')); ?></h4>
                        <p class="text-brand-indigo-light text-sm font-medium leading-relaxed italic opacity-80">
                            <?php echo e(__('messages.finalization_desc')); ?>

                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(300%); }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function copyCmd(btn) {
        const card = btn.closest('.group');
        const text = card.querySelector('.cmd-text').innerText;
        
        navigator.clipboard.writeText(text).then(() => {
            const span = btn.querySelector('span');
            const icon = btn.querySelector('i');
            const originalText = span.innerText;
            
            span.innerText = '<?php echo e(__('messages.copied')); ?>';
            btn.classList.add('bg-success-emerald/10', 'text-success-emerald', 'border-success-emerald/20');
            btn.classList.remove('bg-slate-50', 'text-brand-indigo', 'border-slate-100');
            icon.setAttribute('data-lucide', 'check');
            lucide.createIcons();
            
            setTimeout(() => {
                span.innerText = originalText;
                btn.classList.remove('bg-success-emerald/10', 'text-success-emerald', 'border-success-emerald/20');
                btn.classList.add('bg-slate-50', 'text-brand-indigo', 'border-slate-100');
                icon.setAttribute('data-lucide', 'copy');
                lucide.createIcons();
            }, 2000);
        });
    }

    // Live Connection Watcher (Sentinel Loop)
    let checkInterval = setInterval(() => {
        fetch('<?php echo e(route('admin.settings.mikrotik.routers.ping', $router->id)); ?>')
            .then(res => res.json())
            .then(data => {
                if (data.status === 'online' || data.vpn_status === 'linked') {
                    clearInterval(checkInterval);
                    
                    // Trigger Celebration & Redirect
                    const badge = document.getElementById('connection-status-badge');
                    const pulse = document.getElementById('connection-pulse').children[0];
                    
                    badge.innerText = '<?php echo e(__('messages.connected_success')); ?>';
                    badge.classList.remove('bg-warning-amber/10', 'text-warning-amber');
                    badge.classList.add('bg-success-emerald/10', 'text-success-emerald');
                    
                    pulse.classList.remove('bg-brand-indigo');
                    pulse.classList.add('bg-success-emerald');
                    
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { message: '<?php echo e(__('messages.link_established_msg')); ?>', type: 'success' }
                    }));

                    setTimeout(() => {
                        window.location.href = '<?php echo e(route('admin.mikrotik.index')); ?>';
                    }, 2500);
                }
            })
            .catch(err => console.error('<?php echo e(__('messages.sentinel_failed')); ?>', err));
    }, 5000); // 5 Seconds poll
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/routers/provisioning-hub.blade.php ENDPATH**/ ?>