<?php $__env->startSection('title', 'Hotspot Profiles'); ?>
<?php $__env->startSection('page-title', 'Profile Settings'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Service Profiles</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Profile<br><span class="text-brand-indigo">Hub</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Manage user profiles and connection speed limits.
            </p>
        </div>
        <div class="flex items-center gap-4">
            <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.vouchers.index'),'variant' => 'secondary','size' => 'lg','class' => 'px-8 py-5 shadow-sm/soft italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.vouchers.index')),'variant' => 'secondary','size' => 'lg','class' => 'px-8 py-5 shadow-sm/soft italic']); ?>
                <i data-lucide="arrow-left" class="w-5 h-5 mr-3"></i> <?php echo e(__('messages.back')); ?>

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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.vouchers.hotspot.profiles.create'),'variant' => 'brand','size' => 'lg','class' => 'px-10 py-5 shadow-layered-indigo italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.vouchers.hotspot.profiles.create')),'variant' => 'brand','size' => 'lg','class' => 'px-10 py-5 shadow-layered-indigo italic']); ?>
                <i data-lucide="plus" class="w-5 h-5 mr-3"></i> Create Profile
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

    <!-- Infrastructure Link Orbit -->
    <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered p-10 relative overflow-hidden group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered p-10 relative overflow-hidden group']); ?>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 relative z-10">
            <div class="flex items-center gap-8">
                <?php if($mikrotikConnected): ?>
                <div class="w-20 h-20 bg-success-emerald/5 border border-success-emerald/10 rounded-[2rem] flex items-center justify-center text-success-emerald shadow-inner group-hover:scale-110 transition-all">
                    <i data-lucide="link" class="w-10 h-10"></i>
                </div>
                <div>
                    <div class="flex items-center gap-4 mb-2">
                        <h3 class="text-2xl font-outfit font-black text-saas-text-heading italic uppercase tracking-tight">Router Connected</h3>
                        <span class="relative flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-success-emerald opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-success-emerald"></span>
                        </span>
                    </div>
                    <p class="text-[10px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] italic leading-none">Status: Secure | Sync Active</p>
                </div>
                <?php else: ?>
                <div class="w-20 h-20 bg-danger-rose/5 border border-danger-rose/10 rounded-[2rem] flex items-center justify-center text-danger-rose shadow-inner group-hover:animate-pulse transition-all">
                    <i data-lucide="link-2-off" class="w-10 h-10"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-outfit font-black text-danger-rose italic uppercase tracking-tight mb-2">Connection Lost</h3>
                    <p class="text-[10px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] italic leading-none">Action Required: <a href="<?php echo e(route('admin.settings.mikrotik')); ?>" class="text-brand-indigo hover:opacity-70 transition-all underline decoration-brand-indigo/30 underline-offset-4">Check Connection</a></p>
                </div>
                <?php endif; ?>
            </div>

            <form action="<?php echo e(route('admin.vouchers.hotspot.sync.do')); ?>" method="POST" class="inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="direction" value="pull">
                <input type="hidden" name="type" value="profile">
                <button type="submit" class="px-12 py-6 bg-brand-indigo text-white font-outfit font-black text-[10px] uppercase tracking-widest rounded-[2rem] shadow-layered-indigo hover:scale-105 transition-all flex items-center gap-4 italic active:scale-95 group">
                    <i data-lucide="refresh-cw" class="w-6 h-6 transition-transform group-hover:rotate-180 duration-1000"></i> Sync from Router
                </button>
            </form>
        </div>
        <i data-lucide="layers" class="absolute -right-12 -top-12 w-64 h-64 text-brand-indigo opacity-[0.02] pointer-events-none rotate-12"></i>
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

    <!-- Profile List -->
    <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered overflow-hidden p-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered overflow-hidden p-0']); ?>
        <div class="px-10 py-7 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo">
                    <i data-lucide="code" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Profile List</h3>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none opacity-60">Configured Speed Limits</p>
                </div>
            </div>
            <div class="text-[10px] font-outfit font-black text-brand-indigo uppercase italic select-none">
                <?php echo e($profiles->count()); ?> Profiles Found
            </div>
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
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Profile Name</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Bandwidth Limit</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Session Timeout</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Price</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">User Count</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">Sync Status</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right"><?php echo e(__('messages.actions')); ?></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                <?php $__empty_1 = true; $__currentLoopData = $profiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                    <td class="px-10 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 group-hover:bg-brand-indigo group-hover:text-white transition-all shadow-inner">
                                <i data-lucide="layers-2" class="w-4 h-4"></i>
                            </div>
                            <span class="text-[13px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tight italic leading-none group-hover:text-brand-indigo transition-colors"><?php echo e($profile->name); ?></span>
                        </div>
                    </td>
                    <td class="px-10 py-6">
                        <div class="px-3 py-1 bg-slate-50 border border-slate-100 rounded-lg w-fit group-hover:border-success-emerald/10 transition-all">
                            <span class="text-[10px] font-geist font-black text-saas-text-heading uppercase italic tracking-widest tabular-nums"><?php echo e($profile->rate_limit ?: 'Unlimited'); ?></span>
                        </div>
                    </td>
                    <td class="px-10 py-6">
                        <span class="text-[12px] font-geist font-black text-saas-text-muted italic opacity-80 tabular-nums"><?php echo e($profile->session_timeout ?: 'Persistent'); ?></span>
                    </td>
                    <td class="px-10 py-6">
                        <?php if($profile->price > 0): ?>
                        <span class="text-[13px] font-geist font-black text-brand-indigo tabular-nums italic tracking-tighter">Rp <?php echo e(number_format($profile->price, 0, ',', '.')); ?></span>
                        <?php else: ?>
                        <span class="text-[10px] font-outfit font-black text-slate-300 uppercase italic">Free</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-10 py-6">
                        <div class="flex items-center gap-2">
                             <span class="text-[13px] font-geist font-black text-saas-text-heading tabular-nums italic tracking-tighter"><?php echo e($profile->vouchers_count); ?></span>
                             <span class="text-[8px] font-outfit font-bold text-slate-300 uppercase italic">Users</span>
                        </div>
                    </td>
                    <td class="px-10 py-6">
                        <?php if($profile->synced): ?>
                        <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'success','size' => 'sm','class' => 'italic font-black px-4 uppercase tracking-[0.1em]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'success','size' => 'sm','class' => 'italic font-black px-4 uppercase tracking-[0.1em]']); ?>Synced <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'warning','size' => 'sm','class' => 'italic font-black px-4 uppercase tracking-[0.1em] animate-pulse']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'warning','size' => 'sm','class' => 'italic font-black px-4 uppercase tracking-[0.1em] animate-pulse']); ?>Out of Sync <?php echo $__env->renderComponent(); ?>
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
                        <?php if(!$profile->is_active): ?>
                        <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'neutral','size' => 'sm','class' => 'italic font-black px-4 uppercase tracking-[0.1em] ml-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'neutral','size' => 'sm','class' => 'italic font-black px-4 uppercase tracking-[0.1em] ml-2']); ?>Inactive <?php echo $__env->renderComponent(); ?>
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
                    <td class="px-10 py-6 text-right">
                        <div class="flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-all translate-x-4 group-hover:translate-x-0">
                            <a href="<?php echo e(route('admin.vouchers.hotspot.profiles.edit', $profile)); ?>" class="w-10 h-10 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm">
                                <i data-lucide="edit-3" class="w-5 h-5"></i>
                            </a>
                            <form action="<?php echo e(route('admin.vouchers.hotspot.profiles.delete', $profile)); ?>" method="POST" class="inline" id="delete-profile-<?php echo e($profile->id); ?>">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="button" @click="$dispatch('open-confirm', { 
                                    title: 'Delete Profile?', 
                                    message: 'Profile <?php echo e($profile->name); ?> will be deleted. Existing vouchers using this profile may be disconnected.',
                                    variant: 'danger',
                                    confirmText: '<?php echo e(__('messages.delete')); ?>',
                                    onConfirm: () => {
                                        document.getElementById('delete-profile-<?php echo e($profile->id); ?>').submit();
                                    }
                                })" class="w-10 h-10 bg-white border border-slate-200 text-slate-300 hover:text-danger-rose hover:border-danger-rose/30 rounded-xl flex items-center justify-center transition-all shadow-sm">
                                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="px-10 py-32 text-center grayscale opacity-40">
                         <div class="w-20 h-20 bg-slate-50 border border-slate-100 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 shadow-inner/soft">
                            <i data-lucide="layers" class="w-10 h-10 text-slate-200"></i>
                        </div>
                        <h5 class="text-[13px] font-outfit font-black uppercase tracking-widest italic leading-none">No Profiles Found</h5>
                        <p class="text-[10px] font-outfit font-bold text-saas-text-muted mt-2 italic">No bandwidth profiles found in the system.</p>
                        <a href="<?php echo e(route('admin.vouchers.hotspot.profiles.create')); ?>" class="mt-8 inline-flex items-center gap-2 px-8 py-4 bg-brand-indigo text-white font-outfit font-black text-[9px] uppercase tracking-widest rounded-xl shadow-layered-indigo hover:scale-105 transition-all italic underline decoration-brand-indigo/30 underline-offset-4">Create New Profile</a>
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
        
        <?php if($profiles->hasPages()): ?>
        <div class="p-8 border-t border-slate-100 bg-slate-50/30">
            <?php echo e($profiles->links('vendor.pagination.enterprise')); ?>

        </div>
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

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/vouchers/hotspot-profiles.blade.php ENDPATH**/ ?>