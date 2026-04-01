<?php $__env->startSection('title', __('messages.vouchers_title')); ?>
<?php $__env->startSection('page-title', __('messages.vouchers_subtitle')); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24" x-data="{ activeTab: 'online' }">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]"><?php echo e(__('messages.vouchers_title')); ?></span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Voucher<br><span class="text-brand-indigo">Management</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                <?php echo e(__('messages.vouchers_subtitle')); ?>

            </p>
        </div>
        <div class="flex items-center gap-4">
            <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.vouchers.pricing'),'variant' => 'secondary','size' => 'lg','class' => 'px-8 py-5 shadow-sm/soft italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.vouchers.pricing')),'variant' => 'secondary','size' => 'lg','class' => 'px-8 py-5 shadow-sm/soft italic']); ?>
                <i data-lucide="tags" class="w-5 h-5 mr-3"></i> <?php echo e(__('messages.voucher_price')); ?>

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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.vouchers.generate'),'variant' => 'brand','size' => 'lg','class' => 'px-10 py-5 shadow-layered-indigo italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.vouchers.generate')),'variant' => 'brand','size' => 'lg','class' => 'px-10 py-5 shadow-layered-indigo italic']); ?>
                <i data-lucide="zap" class="w-5 h-5 mr-3"></i> <?php echo e(__('messages.voucher_generate')); ?>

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

    <!-- Strategy Tabs -->
    <div class="flex items-center gap-8 border-b border-slate-200/60 px-2">
        <button @click="activeTab = 'online'" :class="activeTab === 'online' ? 'text-brand-indigo border-brand-indigo' : 'text-slate-400 border-transparent hover:text-saas-text-heading'" class="pb-6 border-b-2 transition-all group relative">
            <div class="flex items-center gap-3">
                <i data-lucide="shopping-cart" class="w-5 h-5" :class="activeTab === 'online' ? 'stroke-[2.5]' : 'stroke-[1.5]'"></i>
                <span class="text-[11px] font-outfit font-black uppercase tracking-widest italic pt-0.5">Online Sales</span>
            </div>
        </button>
        <button @click="activeTab = 'hotspot'" :class="activeTab === 'hotspot' ? 'text-brand-indigo border-brand-indigo' : 'text-slate-400 border-transparent hover:text-saas-text-heading'" class="pb-6 border-b-2 transition-all group relative">
            <div class="flex items-center gap-3">
                <i data-lucide="wifi" class="w-5 h-5" :class="activeTab === 'hotspot' ? 'stroke-[2.5]' : 'stroke-[1.5]'"></i>
                <span class="text-[11px] font-outfit font-black uppercase tracking-widest italic pt-0.5">Hotspot System</span>
                <?php if($stats['hotspot_unsynced'] > 0): ?>
                <span class="px-2 py-0.5 bg-danger-rose text-white text-[8px] font-black rounded-lg animate-pulse uppercase italic tracking-tighter"><?php echo e($stats['hotspot_unsynced']); ?> UNSYNC</span>
                <?php endif; ?>
            </div>
        </button>
    </div>

    <!-- Online Sales -->
    <div x-show="activeTab === 'online'" x-cloak class="space-y-10 animate-in fade-in duration-500">
        <!-- Sales Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 group overflow-hidden relative']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 group overflow-hidden relative']); ?>
                <div class="flex justify-between items-start relative z-10">
                    <div class="space-y-2">
                        <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Total Revenue</p>
                        <h3 class="text-3xl font-geist font-black text-saas-text-heading italic tabular-nums leading-none">Rp <?php echo e(number_format($stats['total_sales'], 0, ',', '.')); ?></h3>
                    </div>
                    <div class="w-12 h-12 bg-success-emerald/5 border border-success-emerald/10 rounded-2xl flex items-center justify-center text-success-emerald group-hover:scale-110 transition-transform shadow-inner">
                        <i data-lucide="banknote" class="w-6 h-6"></i>
                    </div>
                </div>
                <div class="mt-6 flex items-center gap-2 relative z-10">
                    <span class="text-[9px] font-outfit font-bold text-success-emerald uppercase italic leading-none">Overall sales collection.</span>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 group overflow-hidden relative']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 group overflow-hidden relative']); ?>
                <div class="flex justify-between items-start relative z-10">
                    <div class="space-y-2">
                        <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Vouchers Issued</p>
                        <h3 class="text-3xl font-geist font-black text-saas-text-heading italic tabular-nums leading-none"><?php echo e(number_format($stats['total_vouchers'])); ?></h3>
                    </div>
                    <div class="w-12 h-12 bg-brand-indigo/5 border border-brand-indigo/10 rounded-2xl flex items-center justify-center text-brand-indigo group-hover:rotate-12 transition-transform shadow-inner">
                        <i data-lucide="ticket" class="w-6 h-6"></i>
                    </div>
                </div>
                <div class="mt-6 flex items-center gap-2 relative z-10">
                    <span class="text-[9px] font-outfit font-bold text-brand-indigo uppercase italic leading-none">Total vouchers purchased.</span>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 group overflow-hidden relative h-glow-indigo']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 group overflow-hidden relative h-glow-indigo']); ?>
                <div class="flex justify-between items-start relative z-10">
                    <div class="space-y-2">
                        <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Active Plans</p>
                        <h3 class="text-3xl font-geist font-black text-saas-text-heading italic tabular-nums leading-none"><?php echo e($stats['active_pricing']); ?></h3>
                    </div>
                    <div class="w-12 h-12 bg-warning-amber/5 border border-warning-amber/10 rounded-2xl flex items-center justify-center text-warning-amber group-hover:scale-110 transition-transform shadow-inner">
                        <i data-lucide="box" class="w-6 h-6"></i>
                    </div>
                </div>
                <div class="mt-6 flex items-center gap-2 relative z-10">
                    <span class="text-[9px] font-outfit font-bold text-warning-amber uppercase italic leading-none">Active Packages</span>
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

        <!-- Latest Sales -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'overflow-hidden p-0 border-slate-200/60 shadow-layered']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'overflow-hidden p-0 border-slate-200/60 shadow-layered']); ?>
            <div class="px-10 py-7 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo">
                        <i data-lucide="history" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Latest Sales</h3>
                        <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none opacity-60">Recent Activity</p>
                    </div>
                </div>
                <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.vouchers.purchases'),'variant' => 'secondary','size' => 'sm','class' => 'px-6 py-2.5 rounded-xl italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.vouchers.purchases')),'variant' => 'secondary','size' => 'sm','class' => 'px-6 py-2.5 rounded-xl italic']); ?>
                    <?php echo e(__('messages.history_ledger')); ?>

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
                        <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Date</th>
                        <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">ID</th>
                        <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Product</th>
                        <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Amount</th>
                        <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php $__empty_1 = true; $__currentLoopData = $recent_purchases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $purchase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                        <td class="px-10 py-6">
                            <span class="text-[11px] font-geist font-black text-slate-400 tracking-widest uppercase italic tabular-nums leading-none"><?php echo e($purchase->created_at->format('d/m • H:i')); ?></span>
                        </td>
                        <td class="px-10 py-6">
                            <span class="text-[13px] font-geist font-black text-saas-text-heading italic tracking-tighter leading-none"><?php echo e($purchase->phone_number); ?></span>
                        </td>
                        <td class="px-10 py-6">
                            <div class="px-3 py-1 bg-slate-50 border border-slate-100 rounded-lg w-fit group-hover:border-brand-indigo/10 transition-all">
                                <span class="text-[10px] font-outfit font-black text-saas-text-heading uppercase italic tracking-widest"><?php echo e($purchase->pricing->package_name ?? 'Unknown'); ?></span>
                            </div>
                        </td>
                        <td class="px-10 py-6">
                            <span class="text-[13px] font-geist font-black text-saas-text-heading italic tabular-nums tracking-tighter">Rp <?php echo e(number_format($purchase->price, 0, ',', '.')); ?></span>
                        </td>
                        <td class="px-10 py-6 text-right">
                            <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $purchase->status === 'success' ? 'success' : ($purchase->status === 'pending' ? 'warning' : 'danger'),'size' => 'sm','class' => 'italic font-black px-4 uppercase tracking-[0.1em]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($purchase->status === 'success' ? 'success' : ($purchase->status === 'pending' ? 'warning' : 'danger')),'size' => 'sm','class' => 'italic font-black px-4 uppercase tracking-[0.1em]']); ?>
                                <?php echo e($purchase->status); ?>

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
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="px-10 py-20 text-center grayscale opacity-40">
                             <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100 shadow-inner">
                                <i data-lucide="shopping-cart" class="w-8 h-8 text-slate-300"></i>
                            </div>
                            <h5 class="text-[11px] font-outfit font-black uppercase tracking-widest italic leading-none">No Sales Data</h5>
                            <p class="text-[9px] font-outfit font-bold text-slate-400 mt-2 italic">No transactions found in this period.</p>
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

    <!-- Hotspot Management -->
    <div x-show="activeTab === 'hotspot'" x-cloak class="space-y-10 animate-in fade-in duration-500">
        <!-- Router Connection -->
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
                            <h3 class="text-2xl font-outfit font-black text-saas-text-heading italic uppercase tracking-tight">System Connected</h3>
                            <span class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-success-emerald opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-success-emerald"></span>
                            </span>
                        </div>
                        <p class="text-[10px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] italic leading-none">Connection Stable</p>
                    </div>
                    <?php else: ?>
                    <div class="w-20 h-20 bg-danger-rose/5 border border-danger-rose/10 rounded-[2rem] flex items-center justify-center text-danger-rose shadow-inner group-hover:animate-pulse transition-all">
                        <i data-lucide="link-2-off" class="w-10 h-10"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-outfit font-black text-danger-rose italic uppercase tracking-tight mb-2">Connection Lost</h3>
                        <p class="text-[10px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] italic leading-none">
                            Action Required: <a href="<?php echo e(route('admin.settings.mikrotik')); ?>" class="text-brand-indigo hover:opacity-70 transition-all underline decoration-brand-indigo/30 underline-offset-4">Check Settings</a>
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
                <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.vouchers.hotspot.sync'),'variant' => 'brand','size' => 'lg','class' => 'px-12 py-6 shadow-layered-indigo italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.vouchers.hotspot.sync')),'variant' => 'brand','size' => 'lg','class' => 'px-12 py-6 shadow-layered-indigo italic']); ?>
                    <i data-lucide="refresh-cw" class="w-5 h-5 mr-3 transition-transform group-hover:rotate-180 duration-700"></i> Sync Now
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
            <i data-lucide="router" class="absolute -right-12 -top-12 w-64 h-64 text-brand-indigo opacity-[0.02] pointer-events-none rotate-45 group-hover:rotate-12 transition-transform duration-1000"></i>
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

        <!-- Hotspot Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 group h-glow-indigo']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 group h-glow-indigo']); ?>
                <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-3 italic leading-none"><?php echo e(__('messages.voucher_profiles')); ?></p>
                <div class="flex items-center justify-between">
                    <h3 class="text-3xl font-geist font-black text-saas-text-heading italic tabular-nums leading-none"><?php echo e($stats['hotspot_profiles']); ?></h3>
                    <a href="<?php echo e(route('admin.vouchers.hotspot.profiles')); ?>" class="w-9 h-9 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-300 hover:text-brand-indigo hover:border-brand-indigo/30 transition-all">
                        <i data-lucide="settings" class="w-4 h-4"></i>
                    </a>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 group']); ?>
                <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-3 italic leading-none">Total Vouchers</p>
                <div class="flex items-center justify-between">
                    <h3 class="text-3xl font-geist font-black text-saas-text-heading italic tabular-nums leading-none"><?php echo e($stats['hotspot_vouchers']); ?></h3>
                    <a href="<?php echo e(route('admin.vouchers.hotspot')); ?>" class="w-9 h-9 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-300 hover:text-brand-indigo hover:border-brand-indigo/30 transition-all">
                        <i data-lucide="database" class="w-4 h-4"></i>
                    </a>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 group group-hover:bg-slate-50/50 transition-all']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 group group-hover:bg-slate-50/50 transition-all']); ?>
                <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-3 italic leading-none">Available</p>
                <div class="flex items-center justify-between">
                    <h3 class="text-3xl font-geist font-black text-success-emerald italic tabular-nums leading-none"><?php echo e($stats['hotspot_unused']); ?></h3>
                    <div class="w-3 h-3 bg-success-emerald rounded-full opacity-20"></div>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 group bg-'.e($stats['hotspot_unsynced'] > 0 ? 'danger-rose' : 'slate-50').'/5 border-'.e($stats['hotspot_unsynced'] > 0 ? 'danger-rose' : 'slate-200').'/20']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 group bg-'.e($stats['hotspot_unsynced'] > 0 ? 'danger-rose' : 'slate-50').'/5 border-'.e($stats['hotspot_unsynced'] > 0 ? 'danger-rose' : 'slate-200').'/20']); ?>
                <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-3 italic leading-none">Sync Status</p>
                <div class="flex items-center justify-between">
                    <h3 class="text-3xl font-geist font-black text-<?php echo e($stats['hotspot_unsynced'] > 0 ? 'danger-rose' : 'saas-text-muted'); ?> italic tabular-nums leading-none"><?php echo e($stats['hotspot_unsynced']); ?></h3>
                    <p class="text-[8px] font-outfit font-extrabold text-slate-300 uppercase italic opacity-60">Unsynced</p>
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

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <a href="<?php echo e(route('admin.vouchers.generate')); ?>?type=hotspot" class="group relative p-10 bg-gradient-to-br from-brand-indigo to-indigo-700 rounded-[3.5rem] shadow-layered-indigo overflow-hidden hover:scale-[1.02] transition-all">
                <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-[0.03] transition-opacity"></div>
                <div class="relative z-10 flex items-center gap-6">
                    <div class="w-16 h-16 bg-white/10 border border-white/20 rounded-2xl flex items-center justify-center text-white shadow-xl backdrop-blur-md group-hover:rotate-12 transition-transform">
                        <i data-lucide="plus" class="w-8 h-8"></i>
                    </div>
                    <div class="space-y-1">
                        <h4 class="text-xl font-outfit font-black text-white italic uppercase tracking-tight"><?php echo e(__('messages.voucher_generate')); ?></h4>
                        <p class="text-[10px] font-outfit font-bold text-white/50 uppercase tracking-[0.2em] italic">Create New Vouchers</p>
                    </div>
                </div>
                <i data-lucide="zap" class="absolute -right-10 -bottom-10 w-48 h-48 text-white opacity-[0.05] pointer-events-none rotate-12"></i>
            </a>

            <a href="<?php echo e(route('admin.vouchers.hotspot.profiles')); ?>" class="group relative p-10 bg-gradient-to-br from-pink-600 to-purple-700 rounded-[3.5rem] shadow-layered-purple overflow-hidden hover:scale-[1.02] transition-all">
                <div class="relative z-10 flex items-center gap-6">
                    <div class="w-16 h-16 bg-white/10 border border-white/20 rounded-2xl flex items-center justify-center text-white shadow-xl backdrop-blur-md group-hover:-translate-y-1 transition-transform">
                        <i data-lucide="layers" class="w-8 h-8"></i>
                    </div>
                    <div class="space-y-1">
                        <h4 class="text-xl font-outfit font-black text-white italic uppercase tracking-tight"><?php echo e(__('messages.voucher_profiles')); ?></h4>
                        <p class="text-[10px] font-outfit font-bold text-white/50 uppercase tracking-[0.2em] italic">Manage Service Plans</p>
                    </div>
                </div>
                <i data-lucide="sliders" class="absolute -right-10 -bottom-10 w-48 h-48 text-white opacity-[0.05] pointer-events-none -rotate-12"></i>
            </a>

            <a href="<?php echo e(route('admin.vouchers.hotspot')); ?>" class="group relative p-10 bg-gradient-to-br from-success-emerald to-emerald-700 rounded-[3.5rem] shadow-layered-success overflow-hidden hover:scale-[1.02] transition-all">
                <div class="relative z-10 flex items-center gap-6">
                    <div class="w-16 h-16 bg-white/10 border border-white/20 rounded-2xl flex items-center justify-center text-white shadow-xl backdrop-blur-md group-hover:scale-110 transition-transform">
                        <i data-lucide="eye" class="w-8 h-8"></i>
                    </div>
                    <div class="space-y-1">
                        <h4 class="text-xl font-outfit font-black text-white italic uppercase tracking-tight">View Vouchers</h4>
                        <p class="text-[10px] font-outfit font-bold text-white/50 uppercase tracking-[0.2em] italic">Browse All Vouchers</p>
                    </div>
                </div>
                <i data-lucide="shield" class="absolute -right-10 -bottom-10 w-48 h-48 text-white opacity-[0.05] pointer-events-none"></i>
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/vouchers/index.blade.php ENDPATH**/ ?>