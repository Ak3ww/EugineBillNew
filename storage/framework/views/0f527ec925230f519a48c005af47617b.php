<?php $__env->startSection('title', 'Policy Intelligence: RADIUS Groups'); ?>
<?php $__env->startSection('page-title', 'Bandwidth Orchestration Matrix'); ?>

<?php $__env->startSection('admin-content'); ?>
<div class="space-y-10 animate-in pb-20">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-1">
            <h1 class="text-3xl font-extrabold text-white tracking-tighter uppercase italic">POLICY ENGINE</h1>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.4em] italic leading-loose">Managing Global Bandwidth Group Attributes</p>
        </div>
        <div class="flex gap-4">
            <a href="<?php echo e(route('admin.radius.index', ['tab' => 'groups'])); ?>" class="px-6 py-4 bg-white/5 border border-white/10 text-slate-400 rounded-2xl text-[9px] font-black uppercase tracking-widest hover:border-signal-blue hover:text-signal-blue transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4 inline-block mr-2"></i> RETURN TO HUB
            </a>
            <button onclick="document.getElementById('addGroupModalOverlay').classList.remove('hidden')" class="px-8 py-4 bg-white text-obsidian rounded-2xl text-[9px] font-black uppercase tracking-widest hover:bg-slate-200 transition-all flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-4 h-4"></i> NEW PROFILE
            </button>
        </div>
    </div>

    <!-- Group Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php $__empty_1 = true; $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupname => $attributes): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-surface-deep/40 border border-white/5 rounded-[3rem] p-10 hover:border-signal-blue/30 transition-all group relative overflow-hidden backdrop-blur-xl">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-xl font-black text-white tracking-tighter uppercase italic"><?php echo e($groupname); ?></h3>
                <div class="w-10 h-10 bg-white/5 rounded-2xl flex items-center justify-center text-slate-600 group-hover:text-signal-blue transition-colors">
                    <i data-lucide="layers" class="w-5 h-5"></i>
                </div>
            </div>
            
            <div class="space-y-4">
                <?php $__currentLoopData = $attributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex justify-between items-center bg-obsidian/40 border border-white/5 p-4 rounded-2xl group/item hover:bg-obsidian transition-colors">
                    <span class="text-[9px] font-black text-slate-600 uppercase tracking-widest group-hover/item:text-slate-400 transition-colors"><?php echo e($attr->attribute); ?></span>
                    <span class="text-[10px] font-black text-signal-blue font-mono tracking-tighter"><?php echo e($attr->value); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="mt-8 pt-8 border-t border-white/5 flex gap-2">
                <button class="flex-1 py-3 bg-white/5 hover:bg-danger-rose/10 hover:text-danger-rose rounded-xl text-[8px] font-black uppercase tracking-widest transition-all border border-white/5 hover:border-danger-rose/20">PURGE_POLICY</button>
            </div>
            
            <i data-lucide="activity" class="absolute -right-4 -top-4 w-24 h-24 text-white opacity-[0.02] pointer-events-none group-hover:opacity-[0.05] group-hover:scale-125 transition-all duration-700"></i>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-span-full py-40 bg-surface-deep/20 border-2 border-dashed border-white/5 rounded-[4rem] text-center">
            <i data-lucide="database-zap" class="w-16 h-16 mx-auto mb-6 text-slate-800 opacity-20"></i>
            <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.5em]">No centralized policies registered</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add Group Modal -->
<div id="addGroupModalOverlay" class="hidden fixed inset-0 z-[5000] animate-in fade-in duration-300">
    <div class="absolute inset-0 bg-obsidian/95 backdrop-blur-xl" onclick="document.getElementById('addGroupModalOverlay').classList.add('hidden')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md px-6">
        <div class="bg-surface-deep rounded-[4rem] border border-white/10 shadow-2xl overflow-hidden scale-in">
            <div class="p-12 border-b border-white/5 bg-obsidian/60">
                <h3 class="text-2xl font-black text-white tracking-tighter uppercase italic">NEW POLICY DEFINITION</h3>
                <p class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em] mt-2 italic leading-loose">Attaching Bandwidth Constraints to RADIUS Grouping</p>
            </div>
            <div class="p-12">
                <form action="<?php echo e(route('admin.radius.groups.store')); ?>" method="POST" class="space-y-8">
                    <?php echo csrf_field(); ?>
                    <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'GROUP IDENTIFIER','icon' => 'tag']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'GROUP IDENTIFIER','icon' => 'tag']); ?>
                        <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'groupname','required' => true,'placeholder' => 'e.g. ULTRA_100M']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'groupname','required' => true,'placeholder' => 'e.g. ULTRA_100M']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'DOWNSTREAM LIMIT','icon' => 'arrow-down']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'DOWNSTREAM LIMIT','icon' => 'arrow-down']); ?>
                        <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'download_limit','required' => true,'placeholder' => 'e.g. 100M']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'download_limit','required' => true,'placeholder' => 'e.g. 100M']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'UPSTREAM LIMIT','icon' => 'arrow-up']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'UPSTREAM LIMIT','icon' => 'arrow-up']); ?>
                        <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'upload_limit','required' => true,'placeholder' => 'e.g. 50M']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'upload_limit','required' => true,'placeholder' => 'e.g. 50M']); ?>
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
                    
                    <div class="flex gap-4 pt-6">
                        <button type="button" onclick="document.getElementById('addGroupModalOverlay').classList.add('hidden')" class="flex-1 py-5 bg-white/5 hover:bg-white/10 text-slate-400 font-black text-[9px] uppercase tracking-widest rounded-2xl transition-all">ABORT</button>
                        <button type="submit" class="flex-1 py-5 bg-signal-blue text-obsidian font-black text-[9px] uppercase tracking-[0.2em] rounded-2xl transition-all shadow-glow-blue">COMMIT_POLICY</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/radius/groups.blade.php ENDPATH**/ ?>