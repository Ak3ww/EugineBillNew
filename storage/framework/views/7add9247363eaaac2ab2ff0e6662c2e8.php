<?php $__env->startSection('page-title-prefix', 'Network'); ?>
<?php $__env->startSection('page-title-suffix', 'Edge Edit: ' . $router->name); ?>
<?php $__env->startSection('title', __('messages.edit_router') . ': ' . $router->name); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <?php if (isset($component)) { $__componentOriginale5ca541831c72a09f823693a4ea64b1e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5ca541831c72a09f823693a4ea64b1e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.back-button','data' => ['route' => 'admin.settings.mikrotik']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.back-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'admin.settings.mikrotik']); ?>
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
    <div class="flex items-center gap-4">
        <div id="connection_status_pill" class="hidden items-center gap-2.5 px-4 py-1.5 bg-slate-900 rounded-full border border-slate-700 shadow-lg animate-in fade-in zoom-in duration-700">
            <div id="status_dot" class="w-2.5 h-2.5 rounded-full bg-slate-500 shadow-[0_0_8px_rgba(148,163,184,0.5)]"></div>
            <span id="status_text" class="text-[10px] font-headings font-black uppercase tracking-[0.15em] text-slate-300">Node_Initializing</span>
        </div>
        <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['type' => 'button','variant' => 'primary','size' => 'sm','class' => 'h-10 px-8 shadow-layered-indigo font-headings font-black uppercase tracking-[0.2em] text-[10px] bg-brand-indigo hover:scale-105 active:scale-95 transition-all duration-300 ring-1 ring-white/20','onclick' => 'testRouterConnection(this)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'primary','size' => 'sm','class' => 'h-10 px-8 shadow-layered-indigo font-headings font-black uppercase tracking-[0.2em] text-[10px] bg-brand-indigo hover:scale-105 active:scale-95 transition-all duration-300 ring-1 ring-white/20','onclick' => 'testRouterConnection(this)']); ?>
            <i data-lucide="activity" class="w-4 h-4 mr-2 text-brand-indigo-light"></i> <?php echo e(__('messages.test_signal')); ?>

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
        <div class="h-5 w-px bg-slate-200/60 mx-1"></div>
        <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['type' => 'button','variant' => 'secondary','size' => 'sm','class' => 'h-10 px-8 font-headings font-black uppercase tracking-[0.2em] text-[10px] border-slate-200 hover:bg-slate-50 hover:border-slate-300 transition-all duration-300','onclick' => 'window.dispatchEvent(new CustomEvent(\'app:show-loading\')); submitConfig(this)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'secondary','size' => 'sm','class' => 'h-10 px-8 font-headings font-black uppercase tracking-[0.2em] text-[10px] border-slate-200 hover:bg-slate-50 hover:border-slate-300 transition-all duration-300','onclick' => 'window.dispatchEvent(new CustomEvent(\'app:show-loading\')); submitConfig(this)']); ?>
            <i data-lucide="check-circle" class="w-4 h-4 mr-2 text-slate-400"></i> <?php echo e(__('messages.save_configuration')); ?>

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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto p-4 animate-in fade-in slide-in-from-bottom-8 duration-1000 pb-24">

    <!-- Form -->
    <div class="bg-white border border-slate-200/80 rounded-[3rem] p-10 shadow-premium relative overflow-hidden group/card ring-1 ring-slate-100/50">
        <!-- Strategic Background Deco -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-brand-indigo/[0.02] rounded-full blur-3xl pointer-events-none group-hover/card:bg-brand-indigo/[0.04] transition-colors duration-1000"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-slate-50 rounded-full blur-3xl pointer-events-none opacity-50"></div>
        
        <form action="<?php echo e(route('admin.settings.mikrotik.routers.update', $router)); ?>" method="POST" id="configForm">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 relative z-10">
                <!-- Left Column: Infrastructure Architecture -->
                <div class="space-y-6">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-11 h-11 rounded-2xl bg-brand-indigo flex items-center justify-center text-white shadow-layered-indigo rotate-3 group-hover/card:rotate-0 transition-transform duration-500">
                            <i data-lucide="layout-grid" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-[12px] font-headings font-black text-saas-text-heading uppercase tracking-[0.1em] leading-none"><?php echo e(__('messages.node_configuration')); ?></h3>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-2 leading-none">Infrastructure Layer</p>
                        </div>
                    </div>

                    <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => __('messages.nas_identity'),'name' => 'name']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('messages.nas_identity')),'name' => 'name']); ?>
                        <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'name','id' => 'router_name','required' => true,'placeholder' => 'Main Core Router','value' => old('name', $router->name),'icon' => 'tag','class' => 'h-12 bg-slate-50/30 font-semibold focus:bg-white transition-all']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'name','id' => 'router_name','required' => true,'placeholder' => 'Main Core Router','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('name', $router->name)),'icon' => 'tag','class' => 'h-12 bg-slate-50/30 font-semibold focus:bg-white transition-all']); ?>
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

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => __('messages.router_host'),'name' => 'host']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('messages.router_host')),'name' => 'host']); ?>
                            <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'host','id' => 'router_host','required' => true,'placeholder' => '192.168.1.1','value' => old('host', $router->host),'class' => 'h-12 font-geist-mono tracking-tight text-[13px]','icon' => 'cpu']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'host','id' => 'router_host','required' => true,'placeholder' => '192.168.1.1','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('host', $router->host)),'class' => 'h-12 font-geist-mono tracking-tight text-[13px]','icon' => 'cpu']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => __('messages.router_port'),'name' => 'port']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('messages.router_port')),'name' => 'port']); ?>
                            <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['type' => 'number','name' => 'port','id' => 'router_port','required' => true,'value' => old('port', $router->port),'class' => 'h-12 font-geist-mono text-center text-[13px]','icon' => 'settings-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'number','name' => 'port','id' => 'router_port','required' => true,'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('port', $router->port)),'class' => 'h-12 font-geist-mono text-center text-[13px]','icon' => 'settings-2']); ?>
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

                    <!-- DISCOVERY CARD -->
                    <div id="discovery_card" class="<?php echo e($router->os_version ? '' : 'hidden'); ?> animate-in fade-in slide-in-from-top-4 duration-700">
                        <div class="bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-2xl p-6 relative overflow-hidden group/discovery">
                            <div class="absolute top-0 right-0 p-4 opacity-5 group-hover/discovery:opacity-20 transition-opacity">
                                <i data-lucide="zap" class="w-16 h-16 text-brand-indigo"></i>
                            </div>
                            <div class="relative z-10 space-y-4">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-[10px] font-headings font-black text-brand-indigo uppercase tracking-[0.2em]">NODE_INTELLIGENCE</h4>
                                    <span id="discovery_badge" class="px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-widest text-white italic <?php echo e($router->os_version && (int)substr($router->os_version, 0, 1) >= 7 ? 'bg-brand-indigo' : 'bg-warning-amber'); ?>">
                                        <?php echo e($router->os_version ? ((int)substr($router->os_version, 0, 1) >= 7 ? 'MODERN_V7' : 'LEGACY_V6') : 'PENDING'); ?>

                                    </span>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest">Current Version</p>
                                        <p id="discovery_version" class="text-xs font-black text-slate-700 italic"><?php echo e($router->os_version ?: 'Unknown'); ?></p>
                                    </div>
                                    <div>
                                        <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest">Architecture</p>
                                        <p id="discovery_arch" class="text-xs font-black text-slate-700 italic">Verified via API</p>
                                    </div>
                                </div>
                                <div class="pt-2 border-t border-brand-indigo/5">
                                    <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mb-1">Status Link</p>
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="<?php echo e($router->vpn_status === 'linked' ? 'shield-check' : 'shield-alert'); ?>" class="w-3 h-3 <?php echo e($router->vpn_status === 'linked' ? 'text-success-emerald' : 'text-slate-300'); ?>"></i>
                                        <p id="discovery_recommendation" class="text-[10px] font-headings font-black <?php echo e($router->vpn_status === 'linked' ? 'text-success-emerald' : 'text-slate-400'); ?> uppercase tracking-widest">
                                            <?php echo e($router->vpn_status === 'linked' ? 'TUNNEL_SECURED' : 'READY_TO_PROVISION'); ?>

                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Tactical Intelligence & Auth -->
                <div class="space-y-6">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-11 h-11 rounded-2xl bg-slate-900 flex items-center justify-center text-white shadow-layered-dark -rotate-3 group-hover/card:rotate-0 transition-transform duration-500">
                            <i data-lucide="shield-check" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-[12px] font-headings font-black text-saas-text-heading uppercase tracking-[0.1em] leading-none">Security Protocol</h3>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-2 leading-none">Access Credentials</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => __('messages.pppoe_user'),'icon' => 'user']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('messages.pppoe_user')),'icon' => 'user']); ?>
                            <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'username','id' => 'router_user','required' => true,'placeholder' => 'admin','value' => old('username', $router->username),'class' => 'h-12 bg-slate-50/30 font-semibold focus:bg-white transition-all']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'username','id' => 'router_user','required' => true,'placeholder' => 'admin','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('username', $router->username)),'class' => 'h-12 bg-slate-50/30 font-semibold focus:bg-white transition-all']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => __('messages.pppoe_pass'),'icon' => 'key']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('messages.pppoe_pass')),'icon' => 'key']); ?>
                            <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['type' => 'password','name' => 'password','id' => 'router_pass','placeholder' => '••••••••','class' => 'h-12']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'password','name' => 'password','id' => 'router_pass','placeholder' => '••••••••','class' => 'h-12']); ?>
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

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => __('messages.os_version'),'icon' => 'cpu']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('messages.os_version')),'icon' => 'cpu']); ?>
                             <div class="flex bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-xl p-1 h-[50px] relative">
                                 <label class="flex-1 relative cursor-pointer group z-10">
                                     <input type="radio" name="ros_version" value="v6" <?php echo e(old('ros_version', $router->ros_version) === 'v6' ? 'checked' : ''); ?> class="peer sr-only">
                                     <div class="h-full flex items-center justify-center rounded-lg peer-checked:bg-brand-indigo peer-checked:text-white peer-checked:shadow-layered-indigo text-slate-900 font-black text-[10px] tracking-[0.15em] transition-all duration-300 uppercase"><?php echo e(__('messages.os_v6')); ?></div>
                                 </label>
                                 <label class="flex-1 relative cursor-pointer group z-10">
                                     <input type="radio" name="ros_version" value="v7" <?php echo e(old('ros_version', $router->ros_version) === 'v7' ? 'checked' : ''); ?> class="peer sr-only">
                                     <div class="h-full flex items-center justify-center rounded-lg peer-checked:bg-brand-indigo peer-checked:text-white peer-checked:shadow-layered-indigo text-slate-900 font-black text-[10px] tracking-[0.15em] transition-all duration-300 uppercase"><?php echo e(__('messages.os_v7')); ?></div>
                                 </label>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => __('messages.topology'),'icon' => 'map']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('messages.topology')),'icon' => 'map']); ?>
                             <div class="flex bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-xl p-1 h-[50px] relative">
                                <label class="flex-1 relative cursor-pointer group z-10">
                                    <input type="radio" name="has_public_ip" value="1" <?php echo e((old('has_public_ip', $router->has_public_ip) == '1') ? 'checked' : ''); ?> class="peer sr-only">
                                    <div class="h-full flex items-center justify-center rounded-lg peer-checked:bg-brand-indigo peer-checked:text-white peer-checked:shadow-layered-indigo text-slate-900 font-black text-[10px] tracking-[0.15em] transition-all duration-300 uppercase"><?php echo e(__('messages.topo_public')); ?></div>
                                </label>
                                <label class="flex-1 relative cursor-pointer group z-10">
                                    <input type="radio" name="has_public_ip" value="0" <?php echo e((old('has_public_ip', $router->has_public_ip) == '0' && old('has_public_ip', $router->has_public_ip) !== null) ? 'checked' : ''); ?> class="peer sr-only">
                                    <div class="h-full flex items-center justify-center rounded-lg peer-checked:bg-brand-indigo peer-checked:text-white peer-checked:shadow-layered-indigo text-slate-900 font-black text-[10px] tracking-[0.15em] transition-all duration-300 uppercase"><?php echo e(__('messages.topo_static')); ?></div>
                                </label>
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

                    <div class="pt-2 space-y-4">
                        <?php if (isset($component)) { $__componentOriginal4872ed234f6c19ac37f45efb1ea96b26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4872ed234f6c19ac37f45efb1ea96b26 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.toggle','data' => ['name' => 'is_active','label' => __('messages.node_active_label'),'description' => __('messages.node_active_desc'),'checked' => $router->is_active]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.toggle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'is_active','label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('messages.node_active_label')),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('messages.node_active_desc')),'checked' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($router->is_active)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4872ed234f6c19ac37f45efb1ea96b26)): ?>
<?php $attributes = $__attributesOriginal4872ed234f6c19ac37f45efb1ea96b26; ?>
<?php unset($__attributesOriginal4872ed234f6c19ac37f45efb1ea96b26); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4872ed234f6c19ac37f45efb1ea96b26)): ?>
<?php $component = $__componentOriginal4872ed234f6c19ac37f45efb1ea96b26; ?>
<?php unset($__componentOriginal4872ed234f6c19ac37f45efb1ea96b26); ?>
<?php endif; ?>

                        <!-- VPN Info Badge -->
                        <?php if($router->vpn_status === 'linked'): ?>
                            <div class="p-4 rounded-2xl bg-success-emerald/[0.03] border border-success-emerald/10 flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-success-emerald/10 flex items-center justify-center text-success-emerald">
                                    <i data-lucide="lock" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-[9px] font-headings font-black text-success-emerald uppercase tracking-widest leading-none">LINKED_VIA_<?php echo e(strtoupper($router->vpn_protocol)); ?></p>
                                    <p class="text-[11px] font-geist font-black text-slate-900 tracking-tighter mt-1"><?php echo e($router->vpn_ip); ?></p>
                                </div>
                            </div>
                        <?php else: ?>
                            <div id="protocol_preview" class="hidden p-4 rounded-2xl border-2 border-dashed border-slate-100 flex items-center gap-4">
                                <div id="protocol_icon" class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-300">
                                    <i data-lucide="shield" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-[9px] font-headings font-black text-slate-500 uppercase tracking-widest">VPN_PROVISIONING_MODE</p>
                                    <p id="protocol_text" class="text-[11px] font-outfit font-extrabold text-slate-400 uppercase italic">Ready to link</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-12 pt-8 border-t border-slate-100/80 flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="flex items-center gap-5 bg-slate-50/50 px-6 py-4 rounded-[1.5rem] border border-slate-100 grow">
                    <div class="w-10 h-10 rounded-xl bg-slate-200 flex items-center justify-center border border-slate-200 shadow-sm">
                        <i data-lucide="refresh-ccw" class="w-5 h-5 text-slate-400"></i>
                    </div>
                    <div>
                        <p class="text-[11px] font-headings font-black text-slate-800 uppercase tracking-[0.15em] leading-none mb-2"><?php echo e(__('messages.infra_discovery_title')); ?></p>
                        <p class="text-[10px] font-bold text-slate-600 leading-relaxed uppercase tracking-widest max-w-lg">
                            <?php echo e(__('messages.infra_discovery_desc')); ?>

                        </p>
                    </div>
                </div>
                <div class="flex-none">
                    <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['type' => 'button','variant' => 'primary','size' => 'lg','class' => 'h-14 px-12 shadow-glow-indigo font-headings font-black uppercase tracking-[0.2em] text-[11px] group','onclick' => 'submitConfig(this)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'primary','size' => 'lg','class' => 'h-14 px-12 shadow-glow-indigo font-headings font-black uppercase tracking-[0.2em] text-[11px] group','onclick' => 'submitConfig(this)']); ?>
                        <i data-lucide="save" class="w-5 h-5 mr-3 group-hover:scale-110 transition-transform"></i> UPDATE_NODE_CONFIG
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
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    function submitConfig(btn) {
        const originalContent = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin mr-3"></div> COMMITTING...';
        
        window.dispatchEvent(new CustomEvent('toast', {
            detail: { message: 'Updating Node Intelligence...', type: 'info' }
        }));
        
        setTimeout(() => {
            document.getElementById('configForm').submit();
        }, 800);
    }

    async function testRouterConnection(btn) {
        const originalContent = btn.innerHTML;
        const pill = document.getElementById('connection_status_pill');
        const dot = document.getElementById('status_dot');
        const text = document.getElementById('status_text');
        
        const dCard = document.getElementById('discovery_card');
        const dBadge = document.getElementById('discovery_badge');
        const dVersion = document.getElementById('discovery_version');
        const dArch = document.getElementById('discovery_arch');
        const dRec = document.getElementById('discovery_recommendation');
        const pPreview = document.getElementById('protocol_preview');

        btn.disabled = true;
        btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin mr-2"></div> PROBING...';
        
        const host = document.getElementById('router_host').value;
        const port = document.getElementById('router_port').value;
        const username = document.getElementById('router_user').value;
        const password = document.getElementById('router_pass').value;
        
        try {
            const response = await fetch('<?php echo e(route("admin.settings.mikrotik.routers.test_connection", $router->id)); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify({ host, port, username, password })
            });
            
            const data = await response.json();
            
            pill.classList.remove('hidden');
            pill.classList.add('flex');

            if (data.success) {
                dot.className = 'w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-[0_0_12px_rgba(16,185,129,0.6)] animate-pulse';
                text.innerText = 'Node_Ready: ' + (data.data.identity || 'ONLINE');
                text.className = 'text-[10px] font-headings font-black uppercase tracking-[0.15em] text-emerald-400';

                // Discovery Card Data
                dCard.classList.remove('hidden');
                dBadge.innerText = data.data.recommendation.badge;
                dBadge.className = data.data.recommendation.protocol === 'wireguard' 
                    ? 'px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-widest bg-brand-indigo text-white italic'
                    : 'px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-widest bg-warning-amber text-white italic';
                
                dVersion.innerText = data.data.version;
                dArch.innerText = data.data.architecture;
                dRec.innerText = data.data.recommendation.reason;
                
                if(pPreview) {
                    pPreview.classList.remove('hidden');
                    document.getElementById('protocol_text').innerText = 'System will auto-link via ' + data.data.recommendation.protocol.toUpperCase();
                    document.getElementById('protocol_icon').className = 'w-10 h-10 rounded-xl bg-success-emerald/10 flex items-center justify-center text-success-emerald';
                    document.getElementById('protocol_icon').innerHTML = '<i data-lucide="zap" class="w-5 h-5"></i>';
                }
                
                lucide.createIcons();

                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: 'Intelligence Gathered: ' + data.data.identity + ' identified.', type: 'success' }
                }));
            } else {
                dot.className = 'w-2.5 h-2.5 rounded-full bg-rose-500 shadow-[0_0_12px_rgba(244,63,94,0.6)]';
                text.innerText = 'Node_Failed';
                text.className = 'text-[10px] font-headings font-black uppercase tracking-[0.15em] text-rose-400';

                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: data.message || 'Probing Failed', type: 'danger' }
                }));
            }
        } catch (error) {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: { message: 'Tactical Error: Check console for telemetry', type: 'danger' }
            }));
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalContent;
            lucide.createIcons();
        }
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/routers/edit.blade.php ENDPATH**/ ?>