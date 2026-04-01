<?php $__env->startSection('title', 'Network Assets: Hotspot Vouchers'); ?>
<?php $__env->startSection('page-title', 'Protocol Inventory'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Network Access Layer</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Access<br><span class="text-brand-indigo">Vouchers</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] italic leading-none">
                Managing <?php echo e($vouchers->total()); ?> Authenticated Session Tokens
            </p>
        </div>
        <div class="flex items-center gap-3">
            <form action="<?php echo e(route('admin.hotspot.sync.do')); ?>" method="POST" id="syncForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="direction" value="pull">
                <input type="hidden" name="type" value="voucher">
                <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['type' => 'button','variant' => 'secondary','size' => 'lg','class' => 'px-8 shadow-sm','onclick' => 'this.disabled=true; document.getElementById(\'syncForm\').submit();']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'secondary','size' => 'lg','class' => 'px-8 shadow-sm','onclick' => 'this.disabled=true; document.getElementById(\'syncForm\').submit();']); ?>
                    <i data-lucide="refresh-cw" class="w-4 h-4 mr-2" style="stroke-width: 2"></i> PULL FROM EDGE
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
            </form>
            <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.hotspot.vouchers.generate'),'variant' => 'brand','size' => 'lg','class' => 'px-10 py-5 shadow-layered-indigo']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.hotspot.vouchers.generate')),'variant' => 'brand','size' => 'lg','class' => 'px-10 py-5 shadow-layered-indigo']); ?>
                <i data-lucide="plus-circle" class="w-5 h-5 mr-3 transition-transform group-hover:rotate-90" style="stroke-width: 2"></i>
                GENERATE TOKENS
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

    <!-- Intelligence Filters -->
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
        <form action="" method="GET" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Global Search -->
                <div class="space-y-2">
                    <label class="text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic flex items-center gap-2">
                        <i data-lucide="search" class="w-3.5 h-3.5 text-brand-indigo" style="stroke-width: 2"></i> Identity Search
                    </label>
                    <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'search','value' => request('search'),'placeholder' => 'PROTOCOL_TOKEN_ID...','class' => 'font-mono tabular-nums']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'search','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request('search')),'placeholder' => 'PROTOCOL_TOKEN_ID...','class' => 'font-mono tabular-nums']); ?>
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
                </div>

                <!-- Profile Filter -->
                <div class="space-y-2">
                    <label class="text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic flex items-center gap-2">
                        <i data-lucide="layers" class="w-3.5 h-3.5 text-slate-400" style="stroke-width: 2"></i> Service Profile
                    </label>
                    <div class="relative">
                        <select name="profile_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-2 focus:ring-brand-indigo/20 outline-none appearance-none transition-all cursor-pointer">
                            <option value="">ALL PROFILES</option>
                            <?php $__currentLoopData = $profiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($profile->id); ?>" <?php echo e(request('profile_id') == $profile->id ? 'selected' : ''); ?>><?php echo e(strtoupper($profile->name)); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <i data-lucide="chevron-down" class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                    </div>
                </div>

                <!-- Status Filter -->
                <div class="space-y-2">
                    <label class="text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic flex items-center gap-2">
                        <i data-lucide="activity" class="w-3.5 h-3.5 text-success-emerald" style="stroke-width: 2"></i> Session State
                    </label>
                    <div class="relative">
                        <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-2 focus:ring-brand-indigo/20 outline-none appearance-none transition-all cursor-pointer">
                            <option value="">ALL STATES</option>
                            <option value="unused" <?php echo e(request('status') == 'unused' ? 'selected' : ''); ?>>PENDING_USAGE</option>
                            <option value="used" <?php echo e(request('status') == 'used' ? 'selected' : ''); ?>>SESSION_ACTIVE</option>
                            <option value="expired" <?php echo e(request('status') == 'expired' ? 'selected' : ''); ?>>LIFECYCLE_ENDED</option>
                        </select>
                        <i data-lucide="chevron-down" class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                    </div>
                </div>

                <!-- Execution Control -->
                <div class="flex items-end gap-3">
                    <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['type' => 'submit','variant' => 'secondary','class' => 'flex-1 py-3 text-[10px] font-bold tracking-widest']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','variant' => 'secondary','class' => 'flex-1 py-3 text-[10px] font-bold tracking-widest']); ?>
                        EXECUTE FILTER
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
                    <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.hotspot.vouchers'),'variant' => 'secondary','class' => 'aspect-square p-3 opacity-60 hover:opacity-100','title' => 'Reset Control']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.hotspot.vouchers')),'variant' => 'secondary','class' => 'aspect-square p-3 opacity-60 hover:opacity-100','title' => 'Reset Control']); ?>
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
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
        </form>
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

    <!-- Asset Registry Table -->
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
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Identity Token</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Security Secret</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Assigned Profile</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Quota/Limit</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Operational State</th>
                <th class="px-8 py-6 text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">Control</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php $__empty_1 = true; $__currentLoopData = $vouchers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voucher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                <td class="px-8 py-6">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-brand-indigo group-hover:shadow-sm transition-all">
                            <i data-lucide="ticket" class="w-4.5 h-4.5" style="stroke-width: 1.5"></i>
                        </div>
                        <span class="text-[13px] font-geist font-black text-saas-text-heading group-hover:text-brand-indigo transition-colors tabular-nums tracking-tighter"><?php echo e($voucher->username); ?></span>
                    </div>
                </td>
                <td class="px-8 py-6">
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-slate-100 border border-slate-200 rounded-xl w-fit group-hover:bg-white transition-all shadow-inner/soft">
                        <span class="text-[11px] font-geist font-bold text-slate-400 tabular-nums italic"><?php echo e($voucher->password); ?></span>
                    </div>
                </td>
                <td class="px-8 py-6">
                    <div class="flex flex-col">
                        <span class="text-[11px] font-outfit font-bold text-saas-text-heading uppercase italic tracking-tight leading-none"><?php echo e($voucher->profile_name); ?></span>
                        <span class="text-[8px] font-outfit font-extrabold text-slate-300 uppercase italic tracking-widest mt-1">SERVICE_IDENTITY</span>
                    </div>
                </td>
                <td class="px-8 py-6">
                    <div class="flex items-baseline gap-1">
                        <span class="text-[13px] font-geist font-black text-saas-text-heading tabular-nums italic"><?php echo e($voucher->formatted_limit); ?></span>
                    </div>
                </td>
                <td class="px-8 py-6">
                    <?php
                        $variant = match($voucher->status) {
                            'used' => 'success',
                            'expired' => 'danger',
                            default => 'warning'
                        };
                        $statusText = match($voucher->status) {
                            'used' => 'SESSION_ACTIVE',
                            'expired' => 'EXPIRED_ARCHIVE',
                            default => 'PROVISIONED_READY'
                        };
                    ?>
                    <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $variant,'size' => 'sm','class' => 'italic italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($variant),'size' => 'sm','class' => 'italic italic']); ?>
                        <?php echo e($statusText); ?>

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
                <td class="px-8 py-6">
                    <div class="flex items-center justify-end gap-2.5">
                        <form action="<?php echo e(route('admin.hotspot.vouchers.delete', $voucher)); ?>" method="POST" class="inline" id="delete-voucher-<?php echo e($voucher->id); ?>">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="button" @click="$dispatch('open-confirm', { 
                                    title: 'Void Voucher?', 
                                    message: 'Apakah Anda yakin ingin menghapus token <?php echo e($voucher->username); ?>? Tindakan ini permanen di cloud dan edge.',
                                    variant: 'danger',
                                    confirmText: 'Void Token',
                                    onConfirm: () => document.getElementById('delete-voucher-<?php echo e($voucher->id); ?>').submit() 
                                })" 
                                    class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-danger-rose hover:border-danger-rose/30 rounded-xl flex items-center justify-center transition-all shadow-sm">
                                <i data-lucide="trash-2" class="w-4 h-4" style="stroke-width: 1.5"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="6" class="px-8 py-32 text-center">
                    <div class="w-20 h-20 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 border border-slate-100 grayscale opacity-40">
                        <i data-lucide="ticket-slash" class="w-10 h-10 text-slate-400"></i>
                    </div>
                    <h5 class="text-lg font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic leading-none">Vault Empty</h5>
                    <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.2em] mt-3 italic opacity-60 leading-none">No access tokens detected in active inventory.</p>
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

    <!-- Pagination Strategy -->
    <?php if($vouchers->hasPages()): ?>
    <div class="px-4">
        <?php echo e($vouchers->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/hotspot/vouchers.blade.php ENDPATH**/ ?>