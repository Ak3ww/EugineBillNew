<?php $__env->startSection('title', __('messages.wa_title')); ?>
<?php $__env->startSection('page-title', __('messages.wa_subtitle')); ?>

<?php $__env->startSection('admin-content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]"><?php echo e(__('messages.wa_title')); ?></span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none"><?php echo e(__('messages.nav_integrations')); ?><br><span class="text-brand-indigo"><?php echo e(__('messages.wa_title')); ?></span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                <?php echo e(__('messages.wa_subtitle')); ?>

            </p>
        </div>
        <div class="flex items-center gap-4">
            <a href="<?php echo e(route('admin.whatsapp.index')); ?>" class="px-8 py-4 bg-white border border-slate-200 text-slate-400 rounded-2xl text-[9px] font-outfit font-black uppercase tracking-widest hover:text-brand-indigo hover:border-brand-indigo/30 transition-all flex items-center gap-2 italic shadow-sm/soft">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> <?php echo e(__('messages.back')); ?>

            </a>
        </div>
    </div>

    <!-- Metrics Pulse -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-6 group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-6 group']); ?>
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-brand-indigo/5 border border-brand-indigo/10 rounded-xl flex items-center justify-center text-brand-indigo group-hover:scale-110 transition-transform">
                    <i data-lucide="send" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic leading-none">Total Sent</p>
                    <p class="text-3xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums leading-none"><?php echo e(number_format($stats['total'])); ?></p>
                </div>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-6 border-success-emerald/20 shadow-sm/soft group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-6 border-success-emerald/20 shadow-sm/soft group']); ?>
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-success-emerald/5 border border-success-emerald/10 rounded-xl flex items-center justify-center text-success-emerald group-hover:scale-110 transition-transform">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic leading-none">Delivery OK</p>
                    <p class="text-3xl font-geist font-black text-success-emerald italic tracking-tighter tabular-nums leading-none"><?php echo e(number_format($stats['sent'])); ?></p>
                </div>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-6 border-danger-rose/20 shadow-sm/soft group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-6 border-danger-rose/20 shadow-sm/soft group']); ?>
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-danger-rose/5 border border-danger-rose/10 rounded-xl flex items-center justify-center text-danger-rose group-hover:scale-110 transition-transform">
                    <i data-lucide="shield-alert" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic leading-none">Failed Delivery</p>
                    <p class="text-3xl font-geist font-black text-danger-rose italic tracking-tighter tabular-nums leading-none"><?php echo e(number_format($stats['failed'])); ?></p>
                </div>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-6 border-brand-indigo/20 shadow-sm/soft group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-6 border-brand-indigo/20 shadow-sm/soft group']); ?>
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-brand-indigo/5 border border-brand-indigo/10 rounded-xl flex items-center justify-center text-brand-indigo group-hover:scale-110 transition-transform">
                    <i data-lucide="activity" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic leading-none">Today's Messages</p>
                    <p class="text-3xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums leading-none"><?php echo e(number_format($stats['today'])); ?></p>
                </div>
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

    <!-- Filter Control -->
    <div class="bg-white border border-slate-200/60 p-10 rounded-[3.5rem] shadow-layered-indigo/5">
        <form action="<?php echo e(route('admin.whatsapp.logs')); ?>" method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-6 items-end">
            <div class="md:col-span-1">
                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => ''.e(__('messages.search')).'','icon' => 'search']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => ''.e(__('messages.search')).'','icon' => 'search']); ?>
                    <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'search','value' => ''.e(request('search')).'','placeholder' => 'ID / Phone','class' => 'italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'search','value' => ''.e(request('search')).'','placeholder' => 'ID / Phone','class' => 'italic']); ?>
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
            </div>
            <div>
                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => ''.e(__('messages.wa_status')).'','icon' => 'filter']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => ''.e(__('messages.wa_status')).'','icon' => 'filter']); ?>
                    <select name="status" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-3.5 px-5 outline-none focus:border-brand-indigo/50 transition-all font-outfit font-black text-[10px] uppercase tracking-widest italic">
                        <option value=""><?php echo e(__('messages.all_status')); ?></option>
                        <option value="sent" <?php echo e(request('status') == 'sent' ? 'selected' : ''); ?>>SENT</option>
                        <option value="failed" <?php echo e(request('status') == 'failed' ? 'selected' : ''); ?>>FAILED</option>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Category','icon' => 'layers']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Category','icon' => 'layers']); ?>
                    <select name="type" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-3.5 px-5 outline-none focus:border-brand-indigo/50 transition-all font-outfit font-black text-[10px] uppercase tracking-widest italic">
                        <option value="">All Categories</option>
                        <?php $__currentLoopData = ['invoice', 'reminder', 'suspension', 'voucher', 'custom']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($t); ?>" <?php echo e(request('type') == $t ? 'selected' : ''); ?>><?php echo e(strtoupper($t)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Start Date','icon' => 'calendar']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Start Date','icon' => 'calendar']); ?>
                    <input type="date" name="start_date" value="<?php echo e(request('start_date')); ?>" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-3.5 px-5 outline-none focus:border-brand-indigo/50 transition-all font-geist font-bold text-[11px] italic">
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'End Date','icon' => 'calendar']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'End Date','icon' => 'calendar']); ?>
                    <input type="date" name="end_date" value="<?php echo e(request('end_date')); ?>" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-3.5 px-5 outline-none focus:border-brand-indigo/50 transition-all font-geist font-bold text-[11px] italic">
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
                <button type="submit" class="flex-1 py-3.5 bg-brand-indigo text-white font-outfit font-black text-[9px] uppercase tracking-widest rounded-xl shadow-layered-indigo hover:scale-105 transition-all italic"><?php echo e(__('messages.filter')); ?></button>
                <a href="<?php echo e(route('admin.whatsapp.logs')); ?>" class="p-3.5 bg-slate-100 border border-slate-200 text-slate-400 rounded-xl hover:bg-slate-200 transition-all">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Message Logs -->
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
        <thead class="bg-slate-50/80 border-b border-slate-200/60 sticky top-top-0 z-10 backdrop-blur-md">
            <tr>
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Date</th>
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic"><?php echo e(__('messages.wa_recipient')); ?></th>
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Category</th>
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic"><?php echo e(__('messages.wa_status')); ?></th>
                <th class="px-10 py-5 text-right text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic"><?php echo e(__('messages.actions')); ?></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 bg-white">
            <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                <td class="px-10 py-6">
                    <div class="flex flex-col">
                        <span class="text-[12px] font-geist font-black text-saas-text-heading italic tabular-nums uppercase"><?php echo e($log->created_at->format('d/m/Y')); ?></span>
                        <span class="text-[9px] font-geist font-bold text-slate-300 italic tabular-nums uppercase mt-0.5"><?php echo e($log->created_at->format('H:i:s')); ?></span>
                    </div>
                </td>
                <td class="px-10 py-6">
                    <div class="flex flex-col">
                        <span class="text-[13px] font-outfit font-extrabold text-saas-text-heading uppercase italic tracking-tight group-hover:text-brand-indigo transition-colors"><?php echo e($log->customer->name ?? 'Unknown'); ?></span>
                        <span class="text-[9px] font-geist font-black text-success-emerald uppercase flex items-center gap-1.5 opacity-60 mt-0.5">
                            <i data-lucide="message-square" class="w-3 h-3"></i> <?php echo e($log->phone); ?>

                        </span>
                    </div>
                </td>
                <td class="px-10 py-6">
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-slate-50 border border-slate-100 text-slate-400 rounded-lg text-[8px] font-outfit font-black uppercase tracking-widest italic"><?php echo e($log->type); ?></span>
                        <?php if($log->invoice): ?>
                        <a href="<?php echo e(route('admin.invoices.show', $log->invoice)); ?>" class="px-3 py-1 bg-brand-indigo/5 text-brand-indigo border border-brand-indigo/10 rounded-lg text-[8px] font-outfit font-black uppercase tracking-widest hover:bg-brand-indigo/10 transition-all italic">INV_<?php echo e($log->invoice->invoice_number); ?></a>
                        <?php endif; ?>
                    </div>
                </td>
                <td class="px-10 py-6">
                    <?php if($log->status == 'sent'): ?>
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
                        <span class="w-1 h-1 bg-current rounded-full animate-pulse shadow-[0_0_8px_currentColor]"></span> SENT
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
                    <?php elseif($log->status == 'failed'): ?>
                    <div class="flex flex-col gap-1.5">
                        <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'danger','size' => 'sm','class' => 'italic w-fit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'danger','size' => 'sm','class' => 'italic w-fit']); ?>FAILED <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $attributes = $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $component = $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
                        <span class="text-[8px] font-outfit font-bold text-danger-rose uppercase tracking-tight italic pl-1"><?php echo e(Str::limit($log->error_message, 24)); ?></span>
                    </div>
                    <?php else: ?>
                    <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'warning','size' => 'sm','class' => 'italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'warning','size' => 'sm','class' => 'italic']); ?>Queued <?php echo $__env->renderComponent(); ?>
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
                    <div class="flex items-center justify-end gap-3">
                        <button onclick="showMessage(<?php echo e($log->id); ?>)" class="w-10 h-10 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="View Message">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                        <?php if($log->status == 'failed'): ?>
                        <button onclick="resendMessage(<?php echo e($log->id); ?>)" class="w-10 h-10 bg-white border border-slate-200 text-slate-400 hover:text-success-emerald hover:border-success-emerald/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Resend">
                            <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                    <div id="message-<?php echo e($log->id); ?>" class="hidden"><?php echo e($log->message); ?></div>
                    <?php if($log->error_message): ?>
                    <div id="error-<?php echo e($log->id); ?>" class="hidden"><?php echo e($log->error_message); ?></div>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" class="px-10 py-32 text-center grayscale opacity-60">
                    <div class="w-20 h-20 bg-slate-50 border border-slate-100 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 shadow-inner/soft">
                        <i data-lucide="inbox" class="w-10 h-10 text-slate-200"></i>
                    </div>
                    <h5 class="text-[13px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic">No Logs Found</h5>
                    <p class="text-[10px] font-outfit font-bold text-saas-text-muted mt-2 italic">No communication history found in this range.</p>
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

<script>
function showMessage(id) {
    const message = document.getElementById('message-' + id).innerText;
    const errorEl = document.getElementById('error-' + id);
    const error = errorEl ? errorEl.innerText : null;
    
    let html = `
        <div class="space-y-6 text-left">
            <div class="p-10 bg-white border border-slate-200/60 rounded-[3rem] shadow-2xl relative overflow-hidden">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-brand-indigo/5 border border-brand-indigo/10 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm/soft">
                        <i data-lucide="message-square" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <span class="text-[10px] font-outfit font-black text-slate-400 uppercase tracking-widest block italic leading-none mb-1">Message Detail</span>
                        <span class="text-[14px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tight">Message Content</span>
                    </div>
                </div>
                <div class="p-8 bg-slate-50/80 border border-slate-100 rounded-[2rem] text-[12px] font-geist font-bold text-saas-text-heading leading-relaxed italic whitespace-pre-wrap selection:bg-brand-indigo/10">${message}</div>
                <i data-lucide="terminal" class="absolute -right-12 -bottom-12 w-48 h-48 text-brand-indigo opacity-[0.03] pointer-events-none"></i>
            </div>
    `;
    
    if (error) {
        html += `
            <div class="p-10 bg-danger-rose/5 border border-danger-rose/10 rounded-[3rem] relative overflow-hidden group">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-10 h-10 bg-white border border-danger-rose/20 rounded-xl flex items-center justify-center text-danger-rose shadow-sm group-hover:scale-110 transition-transform">
                        <i data-lucide="alert-octagon" class="w-5 h-5"></i>
                    </div>
                    <span class="text-[10px] font-outfit font-black text-danger-rose uppercase tracking-widest italic opacity-80">Error Message</span>
                </div>
                <p class="text-[11px] font-geist font-black text-saas-text-heading uppercase italic pl-14">${error}</p>
                <i data-lucide="shield-alert" class="absolute -right-8 -bottom-8 w-32 h-32 text-danger-rose opacity-[0.03] pointer-events-none"></i>
            </div>
        `;
    }
    
    html += '</div>';
    
    Swal.fire({
        title: null,
        html: html,
        width: 650,
        background: 'transparent',
        showConfirmButton: false,
        showCloseButton: true,
        customClass: {
            popup: 'rounded-[3.5rem]',
            closeButton: 'bg-white border border-slate-200 text-slate-400 hover:text-saas-text-heading rounded-full w-12 h-12 shadow-sm'
        },
        didOpen: () => {
            lucide.createIcons();
        }
    });
}

function resendMessage(id) {
    _showConfirm({
        title: 'Resend Message?',
        message: 'Are you sure you want to resend this message to the recipient?',
        variant: 'brand',
        onConfirm: () => {
             fetch('<?php echo e(url("admin/whatsapp/resend")); ?>/' + id, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    _showSuccessToast('Message Sent');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    _showErrorToast('Failed to resend: ' + data.message);
                }
            });
        }
    });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/whatsapp/logs.blade.php ENDPATH**/ ?>