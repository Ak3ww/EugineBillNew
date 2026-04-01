<?php $__env->startSection('title', 'Network Sync Logs'); ?>
<?php $__env->startSection('page-title', 'Sync History'); ?>

<?php $__env->startSection('admin-content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Sync Status</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Network<br><span class="text-brand-indigo">Sync Logs</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                History of data synchronization between system and network.
            </p>
        </div>
        <div class="flex items-center gap-4">
            <a href="<?php echo e(route('admin.vouchers.hotspot.sync')); ?>" class="px-8 py-4 bg-brand-indigo text-white rounded-2xl text-[9px] font-outfit font-black uppercase tracking-widest shadow-layered-indigo hover:scale-105 transition-all flex items-center gap-2 italic">
                <i data-lucide="refresh-cw" class="w-4 h-4"></i> Sync Now
            </a>
        </div>
    </div>

    <!-- Filter Control Layer -->
    <div class="bg-white border border-slate-200/60 p-10 rounded-[3.5rem] shadow-layered-indigo/5">
        <form action="<?php echo e(route('admin.vouchers.hotspot.sync')); ?>" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
            <div>
                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Log Type','icon' => 'layers']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Log Type','icon' => 'layers']); ?>
                    <select name="type" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-3.5 px-5 outline-none focus:border-brand-indigo/50 transition-all font-outfit font-black text-[10px] uppercase tracking-widest italic">
                        <option value="">All Types</option>
                        <option value="profile" <?php echo e(request('type') == 'profile' ? 'selected' : ''); ?>>PROFILES</option>
                        <option value="voucher" <?php echo e(request('type') == 'voucher' ? 'selected' : ''); ?>>VOUCHERS</option>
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
            </div>
            <div>
                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Direction','icon' => 'move']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Direction','icon' => 'move']); ?>
                    <select name="direction" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-3.5 px-5 outline-none focus:border-brand-indigo/50 transition-all font-outfit font-black text-[10px] uppercase tracking-widest italic">
                        <option value="">All Directions</option>
                        <option value="pull" <?php echo e(request('direction') == 'pull' ? 'selected' : ''); ?>>Pull from Network</option>
                        <option value="push" <?php echo e(request('direction') == 'push' ? 'selected' : ''); ?>>Push to Network</option>
                        <option value="full" <?php echo e(request('direction') == 'full' ? 'selected' : ''); ?>>Full Sync</option>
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
            </div>
            <div>
                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Status','icon' => 'filter']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Status','icon' => 'filter']); ?>
                    <select name="status" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-3.5 px-5 outline-none focus:border-brand-indigo/50 transition-all font-outfit font-black text-[10px] uppercase tracking-widest italic">
                        <option value="">All Status</option>
                        <option value="success" <?php echo e(request('status') == 'success' ? 'selected' : ''); ?>>Success</option>
                        <option value="failed" <?php echo e(request('status') == 'failed' ? 'selected' : ''); ?>>Failed</option>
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
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-3.5 bg-brand-indigo text-white font-outfit font-black text-[9px] uppercase tracking-widest rounded-xl shadow-layered-indigo hover:scale-105 transition-all italic">Filter</button>
                <a href="<?php echo e(route('admin.vouchers.hotspot.sync')); ?>" class="p-3.5 bg-slate-100 border border-slate-200 text-slate-400 rounded-xl hover:bg-slate-200 transition-all">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Sync Records Matrix -->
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
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Date & Time</th>
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Type</th>
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Direction</th>
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Status</th>
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Changes</th>
                <th class="px-10 py-5 text-right text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Operator</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 bg-white">
            <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                <td class="px-10 py-6">
                    <div class="flex flex-col">
                        <span class="text-[12px] font-geist font-black text-saas-text-heading italic tabular-nums uppercase"><?php echo e($log->created_at->format('Y_m_d')); ?></span>
                        <span class="text-[9px] font-geist font-bold text-slate-300 italic tabular-nums uppercase mt-0.5"><?php echo e($log->created_at->format('H:i:s')); ?></span>
                    </div>
                </td>
                <td class="px-10 py-6">
                    <span class="px-4 py-1.5 bg-slate-50 border border-slate-100 text-saas-text-heading rounded-lg text-[10px] font-outfit font-black uppercase tracking-widest italic"><?php echo e($log->type); ?></span>
                </td>
                <td class="px-10 py-6">
                    <?php
                        $dirClass = [
                            'pull' => 'bg-brand-indigo/5 text-brand-indigo border-brand-indigo/10',
                            'push' => 'bg-warning-amber/5 text-warning-amber border-warning-amber/10',
                            'full' => 'bg-purple-500/5 text-purple-500 border-purple-500/10'
                        ][$log->direction] ?? 'bg-slate-50 text-slate-400 border-slate-100';
                    ?>
                    <span class="px-4 py-1.5 <?php echo e($dirClass); ?> border rounded-lg text-[10px] font-outfit font-black uppercase tracking-widest italic flex items-center gap-2 w-fit">
                        <?php if($log->direction == 'pull'): ?> <i data-lucide="download" class="w-3 h-3"></i> Pull
                        <?php elseif($log->direction == 'push'): ?> <i data-lucide="upload" class="w-3 h-3"></i> Push
                        <?php else: ?> <i data-lucide="refresh-cw" class="w-3 h-3"></i> Full
                        <?php endif; ?>
                    </span>
                </td>
                <td class="px-10 py-6">
                    <?php if($log->status == 'success'): ?>
                    <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'success','size' => 'sm','class' => 'italic flex items-center gap-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'success','size' => 'sm','class' => 'italic flex items-center gap-2']); ?>
                        <span class="w-1 h-1 bg-current rounded-full animate-pulse shadow-[0_0_8px_currentColor]"></span> Success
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
                    <?php else: ?>
                    <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'danger','size' => 'sm','class' => 'italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'danger','size' => 'sm','class' => 'italic']); ?>Failed <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $attributes = $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $component = $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
                    <?php endif; ?>
                </td>
                <td class="px-10 py-6">
                    <div class="flex items-center gap-4">
                        <div class="flex flex-col items-center">
                            <span class="text-[8px] font-outfit font-bold text-success-emerald uppercase italic leading-none mb-1">New</span>
                            <span class="text-[12px] font-geist font-bold text-success-emerald tabular-nums italic">+<?php echo e($log->created); ?></span>
                        </div>
                        <div class="w-px h-6 bg-slate-100"></div>
                        <div class="flex flex-col items-center">
                            <span class="text-[8px] font-outfit font-bold text-brand-indigo uppercase italic leading-none mb-1">Updated</span>
                            <span class="text-[12px] font-geist font-bold text-brand-indigo tabular-nums italic">~<?php echo e($log->updated); ?></span>
                        </div>
                        <div class="w-px h-6 bg-slate-100"></div>
                        <div class="flex flex-col items-center">
                            <span class="text-[8px] font-outfit font-bold text-danger-rose uppercase italic leading-none mb-1">Failed</span>
                            <span class="text-[12px] font-geist font-bold text-danger-rose tabular-nums italic"><?php echo e($log->failed); ?></span>
                        </div>
                    </div>
                </td>
                <td class="px-10 py-6 text-right">
                    <div class="flex flex-col items-end">
                        <span class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase italic"><?php echo e($log->user->name ?? 'System'); ?></span>
                        <span class="text-[8px] font-geist font-bold text-slate-300 uppercase italic tracking-widest mt-0.5">ID: <?php echo e($log->user_id ?? '0'); ?></span>
                    </div>
                </td>
            </tr>
            <?php if($log->error_message): ?>
            <tr class="bg-danger-rose/[0.02]">
                <td colspan="6" class="px-10 py-4">
                    <div class="flex items-center gap-4 text-danger-rose">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i>
                        <span class="text-[10px] font-geist font-black uppercase italic tracking-tight">Error Detail:</span>
                        <span class="text-[10px] font-geist font-bold italic opacity-80"><?php echo e($log->error_message); ?></span>
                    </div>
                </td>
            </tr>
            <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="6" class="px-10 py-32 text-center grayscale opacity-60">
                    <div class="w-20 h-20 bg-slate-50 border border-slate-100 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 shadow-inner/soft">
                        <i data-lucide="cloud-off" class="w-10 h-10 text-slate-200"></i>
                    </div>
                    <h5 class="text-[13px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic">No Logs Found</h5>
                    <p class="text-[10px] font-outfit font-bold text-saas-text-muted mt-2 italic">No synchronization logs found in the database.</p>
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

    <?php if($logs->hasPages()): ?>
    <div class="mt-12">
        <?php echo e($logs->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/hotspot/logs.blade.php ENDPATH**/ ?>