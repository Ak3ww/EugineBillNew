<?php $__env->startSection('title', 'Identity Matrix — Eugine Light'); ?>
<?php $__env->startSection('page-title', 'Account_Settings'); ?>

<?php $__env->startSection('customer-content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Matrix -->
    <div class="px-2 space-y-4">
        <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
            <span class="text-[10px] font-montserrat font-black text-brand-indigo uppercase tracking-[0.2em]">Identity Management Engine Active</span>
        </div>
        <h1 class="text-4xl font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase leading-none">Identity<br><span class="text-brand-indigo">& Access Control</span></h1>
        <p class="text-[11px] font-montserrat font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 leading-none">Manage digital credentials and service authorization parameters</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- Identity Node Card -->
        <div class="lg:col-span-1 animate-in" style="animation-delay: 0.1s">
            <div class="bg-white border border-slate-200/60 p-12 lg:p-14 rounded-[3.5rem] overflow-hidden relative group shadow-premium">
                <div class="absolute -top-20 -right-20 w-64 h-64 bg-brand-indigo/5 rounded-full blur-[80px] group-hover:bg-brand-indigo/10 transition-all duration-1000"></div>
                
                <div class="relative z-10 space-y-14 text-center">
                    <div class="flex flex-col items-center">
                        <div class="w-36 h-36 rounded-[3rem] bg-white border border-slate-200/60 text-brand-indigo flex items-center justify-center shadow-inner/soft mb-10 group-hover:rotate-6 transition-transform duration-500 scale-110">
                            <span class="text-6xl font-plus-jakarta font-black tracking-tighter uppercase leading-none"><?php echo e(substr($customer->name ?? 'P', 0, 1)); ?></span>
                        </div>
                        <h2 class="text-3xl font-plus-jakarta font-black tracking-tight text-saas-text-heading uppercase leading-none"><?php echo e($customer->name ?? 'Subscriber'); ?></h2>
                        <div class="mt-8">
                            <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'success','size' => 'sm','class' => 'px-10 !rounded-lg !tracking-widest capitalize']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'success','size' => 'sm','class' => 'px-10 !rounded-lg !tracking-widest capitalize']); ?>
                                <?php echo e(strtoupper($customer->status ?? 'ACTIVE')); ?>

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
                        </div>
                    </div>

                    <div class="space-y-6 pt-12 border-t border-slate-100">
                        <div class="flex items-center justify-between">
                            <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none">ID_SUBSCRIBER</p>
                            <p class="text-[12px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-widest"><?php echo e($customer->customer_id ?? 'GEM-000000'); ?></p>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none">UPLINK_TIER</p>
                            <p class="text-[12px] font-plus-jakarta font-black text-brand-indigo uppercase"><?php echo e($customer->package->name ?? 'BASIC_FIBER'); ?></p>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none">NODE_EPOCH</p>
                            <p class="text-[12px] font-plus-jakarta font-black text-saas-text-muted uppercase"><?php echo e($customer->created_at->format('M Y')); ?></p>
                        </div>
                    </div>
                </div>
                <i data-lucide="user" class="absolute -right-12 -bottom-12 w-48 h-48 text-brand-indigo opacity-[0.02] pointer-events-none"></i>
            </div>
        </div>

        <!-- Configuration Interface -->
        <div class="lg:col-span-2 space-y-10 animate-in" style="animation-delay: 0.2s">
            <div class="bg-white border border-slate-200/60 p-10 lg:p-14 rounded-[3.5rem] shadow-premium group relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-48 h-48 bg-brand-indigo/5 rounded-full blur-3xl group-hover:bg-brand-indigo/10 transition-all duration-700"></div>

                <form action="<?php echo e(route('customer.profile.update')); ?>" method="POST" class="space-y-14 relative z-10">
                    <?php echo csrf_field(); ?>
                    
                    <!-- Connectivity Matrix -->
                    <div class="space-y-10">
                        <div class="flex items-center gap-6">
                            <div class="w-12 h-12 bg-brand-indigo/5 border border-brand-indigo/10 text-brand-indigo rounded-2xl flex items-center justify-center shadow-sm group-hover:rotate-12 transition-transform duration-500">
                                <i data-lucide="smartphone" class="w-6 h-6"></i>
                            </div>
                            <h3 class="text-[14px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight leading-none">Communication_Parameters</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'WHATSAPP_UPLINK','icon' => 'message-square']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'WHATSAPP_UPLINK','icon' => 'message-square']); ?>
                                <input type="tel" name="phone" value="<?php echo e($customer->phone ?? ''); ?>" required
                                    class="w-full px-8 py-5 bg-slate-50 border border-slate-200 rounded-2xl focus:border-brand-indigo/50 transition-all font-plus-jakarta font-bold text-saas-text-heading placeholder:text-slate-300 text-sm outline-none tracking-widest">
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'CORRESPONDENCE_EMAIL','icon' => 'mail']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'CORRESPONDENCE_EMAIL','icon' => 'mail']); ?>
                                <input type="email" name="email" value="<?php echo e($customer->email ?? ''); ?>"
                                    class="w-full px-8 py-5 bg-slate-50 border border-slate-200 rounded-2xl focus:border-brand-indigo/50 transition-all font-plus-jakarta font-bold text-saas-text-heading placeholder:text-slate-300 text-sm outline-none uppercase tracking-tight">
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
                    </div>

                    <!-- Authorization Triage -->
                    <div class="space-y-10">
                        <div class="flex items-center gap-6">
                            <div class="w-12 h-12 bg-danger-rose/5 border border-danger-rose/10 text-danger-rose rounded-2xl flex items-center justify-center shadow-sm group-hover:rotate-12 transition-transform duration-500">
                                <i data-lucide="key-round" class="w-6 h-6"></i>
                            </div>
                            <h3 class="text-[14px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight leading-none">Authorization_Credentials</h3>
                        </div>

                        <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'ROTATE_ACCESS_TOKEN (PASSWORD)','icon' => 'shield-alert']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'ROTATE_ACCESS_TOKEN (PASSWORD)','icon' => 'shield-alert']); ?>
                            <input type="password" name="password" placeholder="LEAVE BLANK FOR NO MODIFICATION"
                                class="w-full px-8 py-5 bg-slate-50 border border-slate-200 rounded-2xl focus:border-danger-rose/50 transition-all font-plus-jakarta font-bold text-saas-text-heading placeholder:text-slate-300 text-sm tracking-[0.4em] outline-none">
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

                    <button type="submit" class="w-full py-8 bg-brand-indigo text-white rounded-[2rem] font-plus-jakarta font-black text-xs uppercase tracking-[0.4em] shadow-layered-indigo transition-all hover:scale-[1.01] active:scale-95 flex items-center justify-center gap-4 group">
                        COMMIT_IDENTITY_SYCHRONIZATION <i data-lucide="save" class="w-5 h-5 group-hover:scale-125 transition-transform duration-300"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Security Protocol Directive -->
    <div class="bg-slate-50 border border-slate-200/60 p-12 rounded-[3.5rem] flex flex-col md:flex-row items-center gap-12 shadow-inner/soft animate-in relative overflow-hidden group" style="animation-delay: 0.3s">
        <div class="w-24 h-24 bg-white border border-slate-200/60 rounded-[2.5rem] flex items-center justify-center shrink-0 shadow-sm/soft group-hover:rotate-6 transition-transform duration-500">
            <i data-lucide="shield-check" class="w-12 h-12 text-brand-indigo animate-pulse"></i>
        </div>
        <div class="relative z-10">
            <h4 class="text-[12px] font-montserrat font-black text-saas-text-heading uppercase tracking-[0.3em] mb-6 leading-none">Assigned_Security_Directive</h4>
            <div class="space-y-4">
                <p class="text-[11px] text-saas-text-muted font-montserrat font-bold leading-relaxed uppercase tracking-tighter mr-12 lg:mr-24 opacity-80">
                    Modifying Master Identity Data (Legal Name & Service Coordinate) requires a manual validation bypass from a verified system administrator. <span class="text-brand-indigo font-black">Initiate a formal Support Packet</span> for all infrastructure identity recalibrations.
                </p>
            </div>
        </div>
        <i data-lucide="shield-half" class="absolute -right-16 -bottom-16 w-80 h-80 text-brand-indigo opacity-[0.02] pointer-events-none"></i>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.customer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/customer/profile.blade.php ENDPATH**/ ?>