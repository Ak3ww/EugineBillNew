<?php $__env->startSection('title', 'Access Ledger: ' . $username); ?>
<?php $__env->startSection('page-title', 'Security Logic Trace'); ?>

<?php $__env->startSection('admin-content'); ?>
<div class="space-y-10 animate-in pb-20">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-1">
            <h1 class="text-3xl font-extrabold text-white tracking-tighter uppercase italic"><?php echo e($username); ?></h1>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.4em] italic">Session History & Connectivity Pulse</p>
        </div>
        <div class="flex gap-4">
            <a href="<?php echo e(route('admin.radius.index', ['tab' => 'users'])); ?>" class="px-6 py-4 bg-white/5 border border-white/10 text-slate-400 rounded-2xl text-[9px] font-black uppercase tracking-widest hover:border-signal-blue hover:text-signal-blue transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4 inline-block mr-2"></i> RETURN TO REGISTRY
            </a>
        </div>
    </div>

    <!-- Stats Matrix -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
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
            <p class="text-[8px] font-black text-slate-600 uppercase tracking-widest mb-1">TOTAL SESSIONS</p>
            <p class="text-3xl font-black text-white font-mono tracking-tighter"><?php echo e($history->count()); ?></p>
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
            <p class="text-[8px] font-black text-slate-600 uppercase tracking-widest mb-1">AGGREGATE DURATION</p>
            <p class="text-xl font-black text-signal-blue font-mono tracking-tighter uppercase">CALCULATING...</p>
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

    <!-- History Table -->
    <?php if (isset($component)) { $__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.data-table','data' => ['headers' => ['Chronology', 'Temporal Scope', 'Duration', 'Payload (IN/OUT)', 'Exit Status']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Chronology', 'Temporal Scope', 'Duration', 'Payload (IN/OUT)', 'Exit Status'])]); ?>
        <?php $__empty_1 = true; $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr class="group hover:bg-white/5 transition-colors border-b border-white/5 last:border-0">
            <td class="px-8 py-6">
                <div class="flex items-center gap-4">
                    <div class="w-2 h-2 rounded-full <?php echo e($session->acctstoptime ? 'bg-slate-700' : 'bg-success-emerald animate-pulse'); ?>"></div>
                    <span class="text-[10px] font-black text-white font-mono"><?php echo e($session->acctstarttime); ?></span>
                </div>
            </td>
            <td class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-tighter">
                <?php echo e($session->acctstoptime ?? 'LIVE_SESSION'); ?>

            </td>
            <td class="px-8 py-6">
                <span class="px-3 py-1 bg-obsidian border border-white/5 rounded-lg text-[10px] font-black text-slate-400 font-mono italic">
                    <?php echo e(gmdate('H:i:s', $session->acctsessiontime ?? 0)); ?>

                </span>
            </td>
            <td class="px-8 py-6">
                <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-2">
                        <i data-lucide="arrow-down" class="w-3 h-3 text-success-emerald"></i>
                        <span class="text-[10px] font-black text-white font-mono"><?php echo e(number_format(($session->acctinputoctets ?? 0) / 1048576, 2)); ?> MB</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i data-lucide="arrow-up" class="w-3 h-3 text-signal-blue"></i>
                        <span class="text-[10px] font-black text-white font-mono"><?php echo e(number_format(($session->acctoutputoctets ?? 0) / 1048576, 2)); ?> MB</span>
                    </div>
                </div>
            </td>
            <td class="px-8 py-6">
                <?php if($session->acctterminatecause): ?>
                <span class="text-[9px] font-black text-slate-600 uppercase tracking-widest bg-white/5 px-3 py-1 rounded-lg">
                    <?php echo e($session->acctterminatecause); ?>

                </span>
                <?php else: ?>
                <span class="text-[9px] font-black text-success-emerald uppercase tracking-widest animate-pulse">
                    ESTABLISHED
                </span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <!-- Empty handled by component -->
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

    <div class="mt-8">
        <?php echo e($history->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/radius/history.blade.php ENDPATH**/ ?>