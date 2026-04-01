<?php $__env->startSection('title', 'Field Identity — EugineBill'); ?>
<?php $__env->startSection('page-title', 'Profil & Identitas Lapangan'); ?>

<?php $__env->startSection('technician-content'); ?>
<div class="max-w-4xl mx-auto space-y-12 animate-in pb-20">
    <!-- Profile Hero Card -->
    <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-10 lg:p-14 relative overflow-hidden group border-slate-200/60 shadow-layered-indigo/5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-10 lg:p-14 relative overflow-hidden group border-slate-200/60 shadow-layered-indigo/5']); ?>
        <!-- Decoration -->
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-brand-indigo/5 rounded-full blur-[80px] group-hover:bg-brand-indigo/10 transition-all duration-700"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row items-center gap-10">
            <!-- Avatar Section -->
            <div class="relative shrink-0">
                <div class="absolute inset-0 bg-brand-indigo/10 rounded-[2.5rem] blur-2xl animate-pulse"></div>
                <div class="w-32 h-32 lg:w-40 lg:h-40 rounded-[2.5rem] bg-white flex items-center justify-center border-2 border-slate-100 shadow-inner/soft relative z-10 overflow-hidden">
                    <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($technician->name ?? 'Tech')); ?>&background=f8fafc&color=4f46e5&size=256&bold=true" alt="Tech Avatar" class="w-full h-full object-cover">
                    <div class="absolute bottom-4 right-4 w-6 h-6 bg-success-emerald rounded-full border-4 border-white"></div>
                </div>
            </div>

            <!-- Identity Info -->
            <div class="text-center md:text-left space-y-4 flex-grow">
                <div>
                    <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-[0.4em] mb-2 leading-none">OFFICIAL TECHNICIAN</p>
                    <h1 class="text-3xl lg:text-4xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter uppercase leading-none"><?php echo e($technician->name ?? 'Technician Name'); ?></h1>
                </div>
                
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-4">
                    <span class="px-4 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-[10px] font-montserrat font-black text-slate-500 uppercase tracking-widest">
                        <?php echo e(strtoupper($technician->role ?? 'TECHNICIAN')); ?>

                    </span>
                    <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => ''.e(($technician->status ?? 'active') == 'active' ? 'success' : 'danger').'','class' => '!py-1.5 px-4 !rounded-lg !tracking-widest capitalize']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => ''.e(($technician->status ?? 'active') == 'active' ? 'success' : 'danger').'','class' => '!py-1.5 px-4 !rounded-lg !tracking-widest capitalize']); ?>
                        <?php echo e(strtoupper($technician->status ?? 'ACTIVE')); ?>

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

                <div class="pt-6 grid grid-cols-2 lg:grid-cols-4 gap-6 text-left border-t border-slate-100">
                    <div>
                        <p class="text-[8px] font-montserrat font-black text-slate-400 uppercase tracking-widest mb-1 leading-none">Username</p>
                        <p class="text-xs font-plus-jakarta font-black text-saas-text-heading tracking-tighter"><?php echo e($technician->username ?? 'N/A'); ?></p>
                    </div>
                    <div>
                        <p class="text-[8px] font-montserrat font-black text-slate-400 uppercase tracking-widest mb-1 leading-none">Phone</p>
                        <p class="text-xs font-plus-jakarta font-black text-saas-text-heading tracking-tighter"><?php echo e($technician->phone ?? 'N/A'); ?></p>
                    </div>
                </div>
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

    <!-- Details and Performance -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Performance KPI -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'lg:col-span-1 p-10 flex flex-col items-center justify-center text-center space-y-8 border-slate-200/60 shadow-sm/soft']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'lg:col-span-1 p-10 flex flex-col items-center justify-center text-center space-y-8 border-slate-200/60 shadow-sm/soft']); ?>
            <p class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-[0.3em] leading-none mb-2">KPI PRODUCTION</p>
            <div class="w-32 h-32 rounded-full border-4 border-slate-100 flex items-center justify-center relative shadow-inner/soft">
                 <div class="absolute inset-0 border-t-4 border-brand-indigo rounded-full animate-spin-slow"></div>
                 <span class="text-5xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter leading-none">0</span>
            </div>
            <div>
                 <h4 class="text-sm font-montserrat font-black text-saas-text-heading uppercase tracking-tight">Tugas Selesai</h4>
                 <p class="text-[9px] text-slate-400 font-montserrat font-bold uppercase tracking-widest mt-2 leading-none">Periode: <?php echo e(date('F Y')); ?></p>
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

        <!-- Account Settings / Info -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'lg:col-span-2 p-10 flex flex-col justify-between border-slate-200/60 shadow-sm/soft']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'lg:col-span-2 p-10 flex flex-col justify-between border-slate-200/60 shadow-sm/soft']); ?>
            <div class="space-y-8">
                <div class="flex items-center gap-6 border-b border-slate-50 pb-8">
                    <div class="w-14 h-14 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-center text-slate-400 shadow-sm">
                         <i data-lucide="mail" class="w-7 h-7"></i>
                    </div>
                    <div>
                         <p class="text-[8px] font-montserrat font-black text-slate-400 uppercase tracking-widest mb-2 leading-none">Email Address</p>
                         <p class="text-sm font-plus-jakarta font-black text-saas-text-heading tracking-tight leading-none"><?php echo e($technician->email ?? 'N/A'); ?></p>
                    </div>
                </div>

                <div class="flex items-center gap-6 border-b border-slate-50 pb-8">
                    <div class="w-14 h-14 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-center text-slate-400 shadow-sm">
                         <i data-lucide="map-pin" class="w-7 h-7"></i>
                    </div>
                    <div>
                         <p class="text-[8px] font-montserrat font-black text-slate-400 uppercase tracking-widest mb-2 leading-none">Technical Area</p>
                         <p class="text-sm font-plus-jakarta font-black text-saas-text-heading tracking-tight leading-none uppercase"><?php echo e($technician->area ?? 'GLOBAL_DEPLOYMENT'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Lock Info -->
            <div class="mt-10 p-6 bg-slate-50 border border-slate-200 rounded-[2rem] flex items-start gap-5">
                <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-brand-indigo shadow-sm shrink-0">
                    <i data-lucide="lock" class="w-5 h-5"></i>
                </div>
                <div class="space-y-2">
                    <p class="text-[12px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight">Access Protocol Restricted</p>
                    <p class="text-[10px] font-montserrat font-bold text-saas-text-muted leading-relaxed">
                        Profil dikunci secara default. Hubungi Admin Pusat untuk perubahan data atau pemulihan kata sandi.
                    </p>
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
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.technician', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/technician/profile.blade.php ENDPATH**/ ?>