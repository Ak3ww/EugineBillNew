<?php $__env->startSection('title', __('messages.router_manager')); ?>
<?php $__env->startSection('page-title-prefix', __('messages.nav_infrastructure')); ?>
<?php $__env->startSection('page-title-suffix', __('messages.router_manager')); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <?php if (isset($component)) { $__componentOriginale5ca541831c72a09f823693a4ea64b1e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5ca541831c72a09f823693a4ea64b1e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.back-button','data' => ['route' => 'admin.settings.integrations']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.back-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'admin.settings.integrations']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5ca541831c72a09f823693a4ea64b1e)): ?>
<?php $attributes = $__attributesOriginale5ca541831c72a09f823693a4ea64b1e; ?>
<?php unset($__attributesOriginale5ca541831c72a09f823693a4ea64b1e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5ca541831c72a09f823693a4ea64b1e)): ?>
<?php $component = $__componentOriginale5ca541831c72a09f823693a4ea64b1e; ?>
<?php unset($__componentOriginale5ca541831c72a09f823693a4ea64b1e); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.settings.mikrotik.routers.create'),'variant' => 'primary','size' => 'sm','class' => 'shadow-glow-indigo px-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.settings.mikrotik.routers.create')),'variant' => 'primary','size' => 'sm','class' => 'shadow-glow-indigo px-6']); ?>
        <i data-lucide="plus" class="w-4 h-4 mr-2"></i> <?php echo e(__('messages.add_router')); ?>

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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="p-8 space-y-12 animate-in fade-in duration-1000">
    <!-- Main Fleet Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php $__empty_1 = true; $__currentLoopData = $routers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'group flex flex-col h-full bg-white border-slate-200/60 transition-all duration-500 hover:shadow-layered-indigo hover:-translate-y-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'group flex flex-col h-full bg-white border-slate-200/60 transition-all duration-500 hover:shadow-layered-indigo hover:-translate-y-1']); ?>
            <!-- Header Glow -->
            <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-brand-indigo/40 via-purple-400/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>

            <div class="p-8 flex-1 flex flex-col space-y-8 relative">
                <!-- Card Header -->
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-5">
                        <div class="relative">
                            <div class="w-14 h-14 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center text-brand-indigo group-hover:bg-brand-indigo group-hover:text-white transition-all duration-500 shadow-sm">
                                <i data-lucide="server" class="w-6 h-6 stroke-[1.5]"></i>
                            </div>
                            <?php if($r->is_active): ?>
                                <span class="absolute -top-1.5 -right-1.5 w-4 h-4 bg-success-emerald border-4 border-white rounded-full shadow-sm animate-pulse"></span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-headings font-black text-saas-text-heading tracking-tight uppercase italic leading-none group-hover:text-brand-indigo transition-colors"><?php echo e($r->name); ?></h3>
                                <div id="signal-<?php echo e($r->id); ?>" class="w-2.5 h-2.5 rounded-full bg-slate-200 shadow-sm" title="<?php echo e(__('messages.checking_signal')); ?>"></div>
                            </div>
                            <p class="text-[10px] font-mono font-bold text-slate-400 uppercase tracking-widest mt-2 flex items-center gap-1.5">
                                <i data-lucide="globe" class="w-3 h-3 text-slate-300"></i>
                                <?php echo e($r->host); ?>

                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-x-4 group-hover:translate-x-0">
                        <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.settings.mikrotik.routers.edit', $r),'variant' => 'ghost','size' => 'sm','class' => 'w-9 h-9 !p-0 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition-all']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.settings.mikrotik.routers.edit', $r)),'variant' => 'ghost','size' => 'sm','class' => 'w-9 h-9 !p-0 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition-all']); ?>
                            <i data-lucide="settings-2" class="w-4 h-4"></i>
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
                        
                        <form action="<?php echo e(route('admin.settings.mikrotik.destroy', $r)); ?>" method="POST" onsubmit="return confirm('<?php echo e(__('messages.confirm_delete_router', ['name' => $r->name])); ?>')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['type' => 'submit','variant' => 'ghost','size' => 'sm','class' => 'w-9 h-9 !p-0 rounded-xl hover:bg-rose-50 hover:text-rose-600 transition-all text-slate-300','disabled' => $r->customers_count > 0]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','variant' => 'ghost','size' => 'sm','class' => 'w-9 h-9 !p-0 rounded-xl hover:bg-rose-50 hover:text-rose-600 transition-all text-slate-300','disabled' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($r->customers_count > 0)]); ?>
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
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
                    </div>
                </div>

                <!-- Metrics -->
                <div class="grid grid-cols-2 gap-px bg-slate-100 border border-slate-100 rounded-2xl overflow-hidden shadow-inner-sm">
                    <div class="bg-white p-4 space-y-1">
                        <span class="text-[8px] font-headings font-black text-slate-400 uppercase tracking-[0.2em] block"><?php echo e(__('messages.nas_identity')); ?></span>
                        <div class="flex items-center gap-2">
                             <span class="text-[11px] font-mono font-bold text-saas-text-heading tracking-tight uppercase"><?php echo e($r->username); ?></span>
                        </div>
                    </div>
                    <div class="bg-white p-4 space-y-1 border-l border-slate-100">
                        <span class="text-[8px] font-headings font-black text-slate-400 uppercase tracking-[0.2em] block"><?php echo e(__('messages.active_subscribers')); ?></span>
                        <div class="flex items-center gap-2">
                             <span class="text-[12px] font-black text-brand-indigo"><?php echo e($r->customers_count); ?></span>
                        </div>
                    </div>
                </div>

                <?php if($r->vpn_ip): ?>
                <div class="<?php echo e($r->vpn_status === 'pending' ? 'bg-amber-500/5 border-amber-500/20' : 'bg-brand-indigo/[0.03] border-brand-indigo/20'); ?> border border-dashed rounded-2xl p-4 flex items-center justify-between transition-colors duration-500">
                    <div class="flex items-center gap-3">
                         <div class="w-8 h-8 rounded-xl <?php echo e($r->vpn_status === 'pending' ? 'bg-amber-500' : 'bg-brand-indigo'); ?> text-white flex items-center justify-center shadow-md">
                            <i data-lucide="<?php echo e($r->vpn_status === 'pending' ? 'clock' : 'shield'); ?>" class="w-4 h-4"></i>
                         </div>
                         <div>
                            <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest block"><?php echo e($r->vpn_status === 'pending' ? __('messages.awaiting_connection') : __('messages.vpn_tunnel_active')); ?></span>
                            <span class="text-[11px] font-mono font-bold <?php echo e($r->vpn_status === 'pending' ? 'text-amber-600' : 'text-brand-indigo'); ?>"><?php echo e($r->vpn_ip); ?></span>
                         </div>
                    </div>
                    <span class="w-2 h-2 rounded-full <?php echo e($r->vpn_status === 'pending' ? 'bg-amber-400' : 'bg-success-emerald'); ?> animate-pulse"></span>
                </div>
                <?php endif; ?>

                <!-- Actions -->
                <div class="pt-2 flex flex-col gap-2.5">
                    <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['onclick' => 'provisionRouter(\''.e($r->id).'\', \''.e($r->ros_version).'\', '.e($r->has_public_ip ? 1 : 0).')','variant' => 'secondary','size' => 'sm','class' => 'w-full justify-center gap-3 px-5 font-headings py-3 bg-brand-indigo/5 hover:bg-brand-indigo/10 border-brand-indigo/20 group/btn shadow-sm transition-all duration-300 text-brand-indigo']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['onclick' => 'provisionRouter(\''.e($r->id).'\', \''.e($r->ros_version).'\', '.e($r->has_public_ip ? 1 : 0).')','variant' => 'secondary','size' => 'sm','class' => 'w-full justify-center gap-3 px-5 font-headings py-3 bg-brand-indigo/5 hover:bg-brand-indigo/10 border-brand-indigo/20 group/btn shadow-sm transition-all duration-300 text-brand-indigo']); ?>
                        <i data-lucide="zap" class="w-4 h-4 text-brand-indigo animate-pulse"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest"><?php echo e(__('messages.provision_vpn')); ?> ⚡</span>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.mikrotik.sync.index', ['router_id' => $r->id]),'variant' => 'secondary','size' => 'sm','class' => 'w-full justify-center gap-3 px-5 font-headings py-3 '.e($r->vpn_status === 'linked' ? 'bg-slate-100 hover:bg-slate-200 text-slate-700' : 'bg-slate-50 opacity-40 cursor-not-allowed text-slate-400').' group/btn shadow-sm transition-all duration-300','disabled' => $r->vpn_status !== 'linked']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.mikrotik.sync.index', ['router_id' => $r->id])),'variant' => 'secondary','size' => 'sm','class' => 'w-full justify-center gap-3 px-5 font-headings py-3 '.e($r->vpn_status === 'linked' ? 'bg-slate-100 hover:bg-slate-200 text-slate-700' : 'bg-slate-50 opacity-40 cursor-not-allowed text-slate-400').' group/btn shadow-sm transition-all duration-300','disabled' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($r->vpn_status !== 'linked')]); ?>
                        <i data-lucide="repeat" class="w-4 h-4 <?php echo e($r->vpn_status === 'linked' ? 'text-slate-500 group-hover/btn:text-brand-indigo' : 'text-slate-300'); ?> transition-colors"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest <?php echo e($r->vpn_status === 'linked' ? 'group-hover/btn:text-brand-indigo' : ''); ?>"><?php echo e(__('messages.sync_secrets')); ?></span>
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
        <div class="col-span-full text-center py-20">
             <?php if (isset($component)) { $__componentOriginal6062e5aa01493f011ecf7fb512157545 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6062e5aa01493f011ecf7fb512157545 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.empty-state','data' => ['title' => __('messages.no_data'),'subtitle' => __('messages.no_routers'),'icon' => 'server-off','action' => ['label' => __('messages.add_router'), 'route' => route('admin.settings.mikrotik.routers.create'), 'icon' => 'plus']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('messages.no_data')),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('messages.no_routers')),'icon' => 'server-off','action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['label' => __('messages.add_router'), 'route' => route('admin.settings.mikrotik.routers.create'), 'icon' => 'plus'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6062e5aa01493f011ecf7fb512157545)): ?>
<?php $attributes = $__attributesOriginal6062e5aa01493f011ecf7fb512157545; ?>
<?php unset($__attributesOriginal6062e5aa01493f011ecf7fb512157545); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6062e5aa01493f011ecf7fb512157545)): ?>
<?php $component = $__componentOriginal6062e5aa01493f011ecf7fb512157545; ?>
<?php unset($__componentOriginal6062e5aa01493f011ecf7fb512157545); ?>
<?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Implementation Guide -->
    <div class="mt-16">
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-slate-50 border-slate-200 shadow-sm relative overflow-hidden']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-slate-50 border-slate-200 shadow-sm relative overflow-hidden']); ?>
            <div class="absolute top-0 right-0 p-8 opacity-5">
                <i data-lucide="book-open" class="w-32 h-32"></i>
            </div>
            
            <div class="p-10 space-y-10">
                <div>
                    <h2 class="text-2xl font-headings font-black text-saas-text-heading tracking-tight uppercase italic leading-none"><?php echo e(__('messages.implementation_guide')); ?></h2>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-3"><?php echo e(__('messages.edge_protocol')); ?></p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <?php $__currentLoopData = ['1', '2', '3', '4']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="relative group">
                        <div class="text-4xl font-headings font-black text-slate-200/50 group-hover:text-brand-indigo/20 transition-colors duration-500 mb-4 select-none italic tracking-tighter">0<?php echo e($step); ?></div>
                        <p class="text-[12px] font-medium text-slate-600 leading-relaxed font-outfit">
                            <?php echo e(__('messages.guide_step_'.$step)); ?>

                        </p>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

<?php $__env->startPush('modals'); ?>
    
    <?php if (isset($component)) { $__componentOriginalfd966394c547f1139e07a9feff4c07c8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfd966394c547f1139e07a9feff4c07c8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.tactical-modal','data' => ['id' => 'modal-provision','title' => 'Provisioning Hub','subtitle' => 'Security Tunnel Deployment','icon' => 'zap','maxWidth' => 'md']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.tactical-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modal-provision','title' => 'Provisioning Hub','subtitle' => 'Security Tunnel Deployment','icon' => 'zap','maxWidth' => 'md']); ?>
        <div id="provision_content" class="p-8 text-center flex flex-col items-center gap-6">
            <div class="relative w-20 h-20">
                <div class="absolute inset-0 bg-brand-indigo/20 rounded-full animate-ping"></div>
                <div class="relative w-20 h-20 bg-brand-indigo text-white rounded-full flex items-center justify-center shadow-lg shadow-brand-indigo/30 z-10 transition-transform hover:scale-110 duration-500">
                    <i data-lucide="zap" class="w-10 h-10"></i>
                </div>
            </div>
            <div>
                <h4 class="text-lg font-headings font-black text-saas-text-heading tracking-tight uppercase italic leading-none"><?php echo e(__('messages.deploying_tunnel')); ?></h4>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-3"><?php echo e(__('messages.establishing_connection')); ?></p>
            </div>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfd966394c547f1139e07a9feff4c07c8)): ?>
<?php $attributes = $__attributesOriginalfd966394c547f1139e07a9feff4c07c8; ?>
<?php unset($__attributesOriginalfd966394c547f1139e07a9feff4c07c8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfd966394c547f1139e07a9feff4c07c8)): ?>
<?php $component = $__componentOriginalfd966394c547f1139e07a9feff4c07c8; ?>
<?php unset($__componentOriginalfd966394c547f1139e07a9feff4c07c8); ?>
<?php endif; ?>

    
    <?php if (isset($component)) { $__componentOriginalfd966394c547f1139e07a9feff4c07c8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfd966394c547f1139e07a9feff4c07c8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.tactical-modal','data' => ['id' => 'modal-vpn-script','title' => 'VPN Bootstrap Script','subtitle' => 'Manual NAT Traversal','icon' => 'code','maxWidth' => 'lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.tactical-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modal-vpn-script','title' => 'VPN Bootstrap Script','subtitle' => 'Manual NAT Traversal','icon' => 'code','maxWidth' => 'lg']); ?>
        <div class="p-8 space-y-6">
            <div id="vpn_script_container" class="space-y-4 max-h-[40vh] overflow-y-auto pr-2 custom-scrollbar border-b border-slate-50 pb-4">
                <!-- Dynamic Script Cards will be injected here -->
            </div>

            <div class="bg-warning-amber/5 border border-warning-amber/10 p-5 rounded-2xl flex items-start gap-4 shadow-sm">
                <i data-lucide="info" class="w-5 h-5 text-warning-amber shrink-0"></i>
                <p class="text-[11px] font-medium text-warning-amber/80 leading-relaxed italic font-outfit">
                    Note: Once all commands are executed, the dashboard will automatically detect the link and turn <span class="text-success-emerald font-black underline decoration-success-emerald/30">Active</span>.
                </p>
            </div>
            
            <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['onclick' => 'window.dispatchEvent(new CustomEvent(\'close-modal-modal-vpn-script\'))','variant' => 'secondary','class' => 'w-full bg-slate-100 border-slate-200 text-slate-600 hover:bg-slate-200 rounded-2xl py-4 font-black uppercase text-[10px] tracking-widest']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['onclick' => 'window.dispatchEvent(new CustomEvent(\'close-modal-modal-vpn-script\'))','variant' => 'secondary','class' => 'w-full bg-slate-100 border-slate-200 text-slate-600 hover:bg-slate-200 rounded-2xl py-4 font-black uppercase text-[10px] tracking-widest']); ?>
                <?php echo e(__('messages.close')); ?>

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
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfd966394c547f1139e07a9feff4c07c8)): ?>
<?php $attributes = $__attributesOriginalfd966394c547f1139e07a9feff4c07c8; ?>
<?php unset($__attributesOriginalfd966394c547f1139e07a9feff4c07c8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfd966394c547f1139e07a9feff4c07c8)): ?>
<?php $component = $__componentOriginalfd966394c547f1139e07a9feff4c07c8; ?>
<?php unset($__componentOriginalfd966394c547f1139e07a9feff4c07c8); ?>
<?php endif; ?>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // PROVISION VPN
    function provisionRouter(routerId, version = null, hasPublic = null) {
        // Skip confirmation ONLY for v6 NAT (Manual)
        const isManual = (version === 'v6' && hasPublic === 0);
        
        if (!isManual) {
            if (!confirm('<?php echo e(__('messages.confirm_provision')); ?>')) return;
        }

        // Perform fetch first
        fetch(`/admin/settings/mikrotik/routers/${routerId}/provision`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.is_manual) {
                    // Redirect to the dedicated Provisioning Hub
                    window.location.href = `/admin/settings/mikrotik/routers/${routerId}/provisioning-hub`;
                } else {
                    // Auto Case: Show Provisioning Hub and then success
                    window.dispatchEvent(new CustomEvent('open-modal-modal-provision'));
                    setTimeout(() => {
                        window.dispatchEvent(new CustomEvent('close-modal-modal-provision'));
                        window.dispatchEvent(new CustomEvent('toast', {
                            detail: { message: data.message || '<?php echo e(__('messages.provision_success')); ?>', type: 'success' }
                        }));
                        setTimeout(() => location.reload(), 2000);
                    }, 1500);
                }
            } else {
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: '<?php echo e(__('messages.provision_failed')); ?> ' + data.message, type: 'danger' }
                }));
            }
        })
        .catch(err => {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: { message: '<?php echo e(__('messages.critical_handshake_error')); ?>', type: 'danger' }
            }));
        });
    }

    function copySingleCommand(btn) {
        // Find the command text in the same card
        const card = btn.closest('.group');
        const cmd = card.querySelector('.cmd-text').innerText;
        
        const icon = btn.querySelector('i');
        const span = btn.querySelector('span');
        
        navigator.clipboard.writeText(cmd).then(() => {
            const originalIcon = icon.getAttribute('data-lucide');
            const originalText = span.innerText;
            
            span.innerText = '<?php echo e(__('messages.copied')); ?>';
            span.classList.add('text-success-emerald');
            icon.setAttribute('data-lucide', 'check');
            lucide.createIcons();
            
            setTimeout(() => {
                span.innerText = originalText;
                span.classList.remove('text-success-emerald');
                icon.setAttribute('data-lucide', originalIcon);
                lucide.createIcons();
            }, 2000);
        });
    }

    function copyVpnScript() {
        // Legacy
    }

    window.addEventListener('close-modal-modal-vpn-script', () => {
        location.reload();
    });

    // SIGNAL HEARTBEAT
    function refreshSignals() {
        document.querySelectorAll('[id^="signal-"]').forEach(el => {
            const routerId = el.id.split('-')[1];
            fetch(`/admin/settings/mikrotik/routers/${routerId}/ping`)
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'online') {
                        el.classList.remove('bg-slate-200', 'bg-rose-500');
                        el.classList.add('bg-success-emerald', 'animate-pulse');
                        el.title = '<?php echo e(__('messages.signal_stable')); ?> (' + data.latency + 'ms)';
                    } else {
                        el.classList.remove('bg-success-emerald', 'animate-pulse');
                        el.classList.add('bg-rose-500');
                        el.title = '<?php echo e(__('messages.signal_lost')); ?>';
                    }
                })
                .catch(() => {
                    el.classList.add('bg-rose-500');
                });
        });
    }

    // Auto refresh signals every 30s
    setTimeout(refreshSignals, 2000);
    setInterval(refreshSignals, 30000);
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/settings/mikrotik.blade.php ENDPATH**/ ?>