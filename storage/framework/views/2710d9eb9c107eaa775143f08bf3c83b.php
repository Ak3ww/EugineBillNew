<?php $__env->startSection('title', 'Deployment Queue — EugineBill'); ?>
<?php $__env->startSection('page-title', 'Antrian Pasang Baru'); ?>

<?php $__env->startSection('technician-content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-montserrat font-black text-brand-indigo uppercase tracking-[0.2em]">Priority Deployment Stream</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase leading-none">Antrian<br><span class="text-brand-indigo">Instalasi</span></h1>
            <p class="text-[11px] font-montserrat font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 leading-none">
                Deployment priorities based on registration epoch
            </p>
        </div>
        <div class="flex items-center gap-4">
            <div class="px-6 py-4 bg-brand-indigo/5 border border-brand-indigo/10 rounded-2xl flex items-center gap-3">
                <span class="w-2.5 h-2.5 bg-brand-indigo rounded-full animate-pulse shadow-glow-indigo"></span>
                <span class="text-[10px] font-montserrat font-black text-brand-indigo uppercase tracking-widest leading-none"><?php echo e(count($installations ?? [])); ?> TOTAL_QUEUE</span>
            </div>
        </div>
    </div>

    <!-- Installations Grid -->
    <div class="grid grid-cols-1 gap-8 animate-in" style="animation-delay: 0.1s">
        <?php $__empty_1 = true; $__currentLoopData = $installations ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 lg:p-10 flex flex-col lg:flex-row items-center justify-between gap-10 group hover:border-brand-indigo/30 transition-all border-l-4 border-l-brand-indigo border-slate-200/60 shadow-sm/soft']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 lg:p-10 flex flex-col lg:flex-row items-center justify-between gap-10 group hover:border-brand-indigo/30 transition-all border-l-4 border-l-brand-indigo border-slate-200/60 shadow-sm/soft']); ?>
            <div class="flex flex-col lg:flex-row items-center gap-10 w-full lg:w-auto text-center lg:text-left">
                <!-- Status Icon -->
                <div class="relative shrink-0">
                    <div class="w-20 h-20 lg:w-24 lg:h-24 rounded-[2rem] bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo group-hover:bg-brand-indigo group-hover:text-white transition-all duration-500 shadow-inner/soft">
                        <i data-lucide="plus-square" class="w-10 h-10"></i>
                    </div>
                </div>

                <!-- Info -->
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4">
                        <h2 class="text-2xl font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight"><?php echo e($customer->name); ?></h2>
                        <span class="text-[10px] bg-slate-100 text-slate-400 px-4 py-1.5 rounded-xl font-plus-jakarta font-black border border-slate-200 tracking-widest uppercase">REG: <?php echo e($customer->created_at->format('d/m/Y')); ?></span>
                    </div>
                    <div class="flex items-center justify-center lg:justify-start gap-4">
                        <div class="w-6 h-6 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center">
                            <i data-lucide="map-pin" class="w-3 h-3 text-slate-400"></i>
                        </div>
                        <p class="text-[11px] text-saas-text-muted font-montserrat font-bold uppercase tracking-widest opacity-80 decoration-brand-indigo/30 underline-offset-4"><?php echo e($customer->address); ?></p>
                    </div>
                    <div class="flex items-center justify-center lg:justify-start gap-5 mt-6">
                        <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'brand','class' => '!py-2 px-6 !rounded-lg !tracking-widest uppercase']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'brand','class' => '!py-2 px-6 !rounded-lg !tracking-widest uppercase']); ?>
                             <?php echo e($customer->package->name ?? 'STANDARD_PACK'); ?>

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
                        <span class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span> LAYANAN_RESIDENSIAL
                        </span>
                    </div>
                </div>
            </div>

            <!-- Operational Actions -->
            <div class="flex flex-wrap items-center justify-center gap-4 w-full lg:w-auto pt-8 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                <a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $customer->phone)); ?>" target="_blank" 
                   class="flex items-center gap-4 px-8 py-5 bg-success-emerald/5 border border-success-emerald/10 rounded-2xl text-success-emerald hover:bg-success-emerald hover:text-white transition-all group/btn shadow-sm/soft">
                    <i data-lucide="message-circle" class="w-5 h-5 group-hover/btn:scale-110 transition-transform"></i>
                    <span class="text-[10px] font-montserrat font-black uppercase tracking-widest">CONNECT_COMMS</span>
                </a>
                
                <a href="https://maps.google.com/?q=<?php echo e($customer->latitude); ?>,<?php echo e($customer->longitude); ?>" target="_blank"
                   class="flex items-center gap-4 px-8 py-5 bg-white border border-slate-200 rounded-2xl text-slate-400 hover:bg-slate-50 hover:text-brand-indigo hover:border-brand-indigo/30 transition-all group/btn shadow-sm/soft">
                    <i data-lucide="navigation" class="w-5 h-5 group-hover/btn:scale-110 transition-transform"></i>
                    <span class="text-[10px] font-montserrat font-black uppercase tracking-widest">DEPLOY_NAV</span>
                </a>

                <a href="<?php echo e(route('technician.tasks.show', $customer->id)); ?>" class="w-16 h-16 bg-brand-indigo text-white rounded-2xl flex items-center justify-center shadow-layered-indigo hover:scale-105 active:scale-95 transition-all">
                    <i data-lucide="chevron-right" class="w-7 h-7"></i>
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
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="py-48 text-center space-y-8 grayscale opacity-60 bg-slate-50 rounded-[4rem] border border-dashed border-slate-200">
            <div class="w-24 h-24 bg-white rounded-[3rem] flex items-center justify-center mx-auto text-success-emerald border border-slate-200 shadow-inner/soft">
                <i data-lucide="check-check" class="w-12 h-12"></i>
            </div>
            <div>
                <h3 class="text-3xl font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tighter leading-none">Antrian_Bersih</h3>
                <p class="text-[11px] text-saas-text-muted font-montserrat font-bold uppercase tracking-[0.3em] mt-6 opacity-70">All provisioning requests have been processed or scheduled.</p>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Interface Paginator Hub -->
    <?php if(isset($installations) && $installations->hasPages()): ?>
    <div class="pt-12 px-4 text-center">
        <?php echo e($installations->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.technician', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/technician/installations.blade.php ENDPATH**/ ?>