<?php $__env->startSection('title', 'Add New Price'); ?>
<?php $__env->startSection('page-title', 'Revenue Yield Configuration'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex items-center gap-6 px-2">
        <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.vouchers.pricing'),'variant' => 'secondary','size' => 'lg','class' => 'w-14 h-14 p-0 flex items-center justify-center rounded-2xl shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.vouchers.pricing')),'variant' => 'secondary','size' => 'lg','class' => 'w-14 h-14 p-0 flex items-center justify-center rounded-2xl shadow-sm']); ?>
            <i data-lucide="arrow-left" class="w-6 h-6"></i>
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
        <div>
            <h1 class="text-3xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Price<br><span class="text-brand-indigo">Settings</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">Set the selling price and commission for your vouchers.</p>
        </div>
    </div>

    <!-- Provisioning Interface -->
    <form action="<?php echo e(route('admin.vouchers.pricing.store')); ?>" method="POST" class="space-y-10">
        <?php echo csrf_field(); ?>

        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered p-10']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered p-10']); ?>
            <div class="flex items-center gap-4 mb-10">
                <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo">
                    <i data-lucide="tag" class="w-5 h-5"></i>
                </div>
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Product Details</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Package Name','name' => 'package_name']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Package Name','name' => 'package_name']); ?>
                    <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'package_name','value' => ''.e(old('package_name')).'','required' => true,'placeholder' => 'e.g. VOUCHER_1_HOUR_LINK','class' => 'font-outfit font-black italic uppercase tracking-widest']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'package_name','value' => ''.e(old('package_name')).'','required' => true,'placeholder' => 'e.g. VOUCHER_1_HOUR_LINK','class' => 'font-outfit font-black italic uppercase tracking-widest']); ?>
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
                    <p class="text-[8px] font-outfit font-bold text-slate-400 uppercase tracking-widest mt-2 ml-1 italic opacity-60">The name customers see when buying vouchers.</p>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Temporal Link Duration (Hours)','name' => 'duration']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Temporal Link Duration (Hours)','name' => 'duration']); ?>
                    <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['type' => 'number','name' => 'duration','value' => ''.e(old('duration', 1)).'','required' => true,'min' => '1','class' => 'font-geist font-black italic tabular-nums']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'number','name' => 'duration','value' => ''.e(old('duration', 1)).'','required' => true,'min' => '1','class' => 'font-geist font-black italic tabular-nums']); ?>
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
                    <p class="text-[8px] font-outfit font-bold text-slate-400 uppercase tracking-widest mt-2 ml-1 italic opacity-60">Effective duration of the voucher once activated.</p>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered p-10']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered p-10']); ?>
            <div class="flex items-center gap-4 mb-10">
                <div class="w-10 h-10 rounded-xl bg-success-emerald/5 border border-success-emerald/10 flex items-center justify-center text-success-emerald">
                    <i data-lucide="banknote" class="w-5 h-5"></i>
                </div>
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Price & Commission</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Retail Yield (Customer)','name' => 'customer_price']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Retail Yield (Customer)','name' => 'customer_price']); ?>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none text-[9px] font-outfit font-black text-slate-300 italic">RP</div>
                        <input type="number" name="customer_price" value="<?php echo e(old('customer_price', 0)); ?>" required min="0" class="w-full pl-12 pr-6 py-4 bg-slate-50 border border-slate-200 rounded-xl text-[13px] font-geist font-black text-saas-text-heading outline-none focus:border-success-emerald/50 transition-all tabular-nums italic">
                    </div>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Distribution Yield (Agent)','name' => 'agent_price']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Distribution Yield (Agent)','name' => 'agent_price']); ?>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none text-[9px] font-outfit font-black text-slate-300 italic">RP</div>
                        <input type="number" name="agent_price" value="<?php echo e(old('agent_price', 0)); ?>" required min="0" class="w-full pl-12 pr-6 py-4 bg-slate-50 border border-slate-200 rounded-xl text-[13px] font-geist font-black text-saas-text-heading outline-none focus:border-brand-indigo/50 transition-all tabular-nums italic">
                    </div>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Agent Commission','name' => 'commission_amount']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Agent Commission','name' => 'commission_amount']); ?>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none text-[9px] font-outfit font-black text-slate-300 italic">RP</div>
                        <input type="number" name="commission_amount" value="<?php echo e(old('commission_amount', 0)); ?>" required min="0" class="w-full pl-12 pr-6 py-4 bg-slate-50 border border-slate-200 rounded-xl text-[13px] font-geist font-black text-saas-text-heading outline-none focus:border-purple-500/50 transition-all tabular-nums italic">
                    </div>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered p-10']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered p-10']); ?>
            <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Extended Product Metadata (Optional)','name' => 'description']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Extended Product Metadata (Optional)','name' => 'description']); ?>
                <textarea name="description" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-6 text-[13px] font-outfit font-bold text-saas-text-heading outline-none focus:border-brand-indigo/50 transition-all italic placeholder:text-slate-300" placeholder="Optional details about this pricing setup..."><?php echo e(old('description')); ?></textarea>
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

            <div class="mt-8 flex items-center gap-4">
                <label class="relative flex items-center gap-4 cursor-pointer p-4 bg-slate-50 border border-slate-100 rounded-2xl hover:border-success-emerald/20 transition-all active:scale-95 group">
                    <input type="checkbox" name="is_active" value="1" checked class="sr-only peer">
                    <div class="w-10 h-5 bg-slate-200 rounded-full peer peer-checked:bg-success-emerald transition-all after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:after:translate-x-5 shadow-inner"></div>
                    <span class="text-[10px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">Active Status</span>
                </label>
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

        <div class="flex flex-col md:flex-row items-center justify-between gap-8 pt-6">
            <div class="flex items-center gap-4 bg-white/50 px-6 py-4 rounded-2xl border border-slate-100">
                <i data-lucide="shield-alert" class="w-5 h-5 text-brand-indigo"></i>
                <p class="text-[10px] font-outfit font-bold text-saas-text-muted italic max-w-sm">New prices are immediately active in the system. Please verify all amounts before saving.</p>
            </div>
            
            <button type="submit" class="w-full md:w-auto px-20 py-8 bg-brand-indigo text-white font-outfit font-black text-[12px] uppercase tracking-[0.3em] rounded-[2.5rem] shadow-layered-indigo hover:scale-[1.02] active:scale-95 transition-all italic flex items-center justify-center gap-4 group">
                <i data-lucide="save" class="w-6 h-6 group-hover:scale-110 transition-transform"></i> COMMIT_INITIALIZATION
            </button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/vouchers/pricing-create.blade.php ENDPATH**/ ?>