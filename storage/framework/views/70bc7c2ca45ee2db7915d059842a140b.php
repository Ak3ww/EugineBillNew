<?php $__env->startSection('page-title-prefix', 'Integration'); ?>
<?php $__env->startSection('page-title-suffix', 'Control Matrix'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">

    <!-- Integration Grid (Tactical Cards) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        
        <!-- NAS Orchestration -->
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
            <div class="flex justify-between items-start mb-10">
                <div class="w-14 h-14 bg-orange-500/5 border border-orange-500/10 rounded-[1.5rem] flex items-center justify-center text-orange-500 shadow-sm transition-transform group-hover:scale-110">
                    <i data-lucide="server" class="w-7 h-7"></i>
                </div>
                <?php $routerCount = \App\Models\Router::where('is_active', true)->count(); ?>
                <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $routerCount > 0 ? 'success' : 'danger','size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($routerCount > 0 ? 'success' : 'danger'),'size' => 'sm']); ?>
                    <?php echo e($routerCount > 0 ? 'ACTIVE_' . $routerCount : 'VOID_STATE'); ?>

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
            <div class="mb-8">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight mb-2">Network NAS Hub</h3>
                <p class="text-[11px] font-montserrat font-bold text-saas-text-muted tracking-wide">Multi-NAS Mikrotik RouterOS Cluster</p>
            </div>
            <div class="space-y-4 mb-10 text-[11px] font-montserrat font-bold text-slate-400">
                <?php if($routerCount > 0): ?>
                    <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-success-emerald"></i> <?php echo e($routerCount); ?> Nodes Synchronized</p>
                    <p class="flex items-center gap-2"><i data-lucide="zap" class="w-3.5 h-3.5 text-orange-500"></i> PPPoE & Hotspot Layer Ready</p>
                <?php else: ?>
                    <p class="flex items-center gap-2 opacity-60"><i data-lucide="x" class="w-3.5 h-3.5"></i> No active routers detected</p>
                <?php endif; ?>
            </div>
            <a href="<?php echo e(route('admin.settings.mikrotik')); ?>" class="flex items-center justify-center gap-2 w-full py-4 bg-orange-500 text-white font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-layered-orange hover:shadow-glow-orange hover:scale-[1.02] active:scale-95 transition-all">
                <i data-lucide="settings-2" class="w-4 h-4"></i> MANAGE_NAS_POOL
            </a>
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

        <!-- RADIUS Protocol -->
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
            <div class="flex justify-between items-start mb-10">
                <div class="w-14 h-14 bg-purple-500/5 border border-purple-500/10 rounded-[1.5rem] flex items-center justify-center text-purple-500 shadow-sm transition-transform group-hover:scale-110">
                    <i data-lucide="shield-check" class="w-7 h-7"></i>
                </div>
                <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => ($integrations['radius'] && $integrations['radius']->enabled) ? 'success' : 'danger','size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(($integrations['radius'] && $integrations['radius']->enabled) ? 'success' : 'danger'),'size' => 'sm']); ?>
                    <?php echo e(($integrations['radius'] && $integrations['radius']->enabled) ? 'AUTH_ENABLED' : 'AUTH_GATED'); ?>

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
            <div class="mb-8">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight mb-2">RADIUS Authorization</h3>
                <p class="text-[11px] font-montserrat font-bold text-saas-text-muted tracking-wide">FreeRADIUS Database Engine</p>
            </div>
            <div class="space-y-4 mb-4 text-[11px] font-montserrat font-bold text-slate-400">
                <?php if($integrations['radius']): ?>
                    <p class="flex items-center gap-2 font-plus-jakarta font-black text-purple-500/70 tabular-nums"><i data-lucide="link" class="w-3.5 h-3.5"></i> <?php echo e($integrations['radius']->getConfig('host', '0.0.0.0')); ?></p>
                    <?php if($integrations['radius']->last_tested_at): ?>
                    <p class="flex items-center gap-2"><i data-lucide="activity" class="w-3.5 h-3.5 <?php echo e($integrations['radius']->last_test_success ? 'text-success-emerald' : 'text-danger-rose'); ?>"></i> PULSE: <?php echo e($integrations['radius']->last_tested_at->diffForHumans()); ?></p>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="opacity-60">Configuration void</p>
                <?php endif; ?>
            </div>

            <!-- Primary Auth Source Toggle -->
            <div class="mb-10 p-4 bg-purple-500/5 border border-purple-500/10 rounded-2xl">
                <p class="text-[9px] font-montserrat font-black text-purple-500 uppercase tracking-widest mb-3">Primary_Auth_Driver</p>
                <div class="flex gap-2">
                    <?php 
                        $currentDriver = $integrations['radius'] ? $integrations['radius']->getConfig('primary_driver', 'mikrotik') : 'mikrotik';
                    ?>
                    <button onclick="updateAuthDriver('radius')" class="flex-1 py-2 text-[8px] font-black uppercase tracking-widest rounded-lg transition-all <?php echo e($currentDriver == 'radius' ? 'bg-purple-500 text-white shadow-glow-purple' : 'bg-white text-slate-400 border border-slate-100 hover:border-purple-300'); ?>">
                        RADIUS_DB
                    </button>
                    <button onclick="updateAuthDriver('mikrotik')" class="flex-1 py-2 text-[8px] font-black uppercase tracking-widest rounded-lg transition-all <?php echo e($currentDriver == 'mikrotik' ? 'bg-orange-500 text-white shadow-glow-orange' : 'bg-white text-slate-400 border border-slate-100 hover:border-orange-300'); ?>">
                        MIKROTIK
                    </button>
                </div>
            </div>
            <a href="<?php echo e(route('admin.settings.radius')); ?>" class="flex items-center justify-center gap-2 w-full py-4 bg-purple-500 text-white font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-layered-purple hover:shadow-glow-purple hover:scale-[1.02] active:scale-95 transition-all">
                <i data-lucide="command" class="w-4 h-4"></i> CONFIGURE_RADIUS
            </a>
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

        <!-- GenieACS (TR-069) -->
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
            <div class="flex justify-between items-start mb-10">
                <div class="w-14 h-14 bg-brand-indigo/5 border border-brand-indigo/10 rounded-[1.5rem] flex items-center justify-center text-brand-indigo shadow-sm transition-transform group-hover:scale-110">
                    <i data-lucide="router" class="w-7 h-7"></i>
                </div>
                <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => ($integrations['genieacs'] && $integrations['genieacs']->enabled) ? 'success' : 'danger','size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(($integrations['genieacs'] && $integrations['genieacs']->enabled) ? 'success' : 'danger'),'size' => 'sm']); ?>
                    <?php echo e(($integrations['genieacs'] && $integrations['genieacs']->enabled) ? 'ACS_ONLINE' : 'ACS_OFFLINE'); ?>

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
            <div class="mb-8">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight mb-2">GenieACS Orchestrator</h3>
                <p class="text-[11px] font-montserrat font-bold text-saas-text-muted tracking-wide">TR-069 CPE Orchestration</p>
            </div>
            <div class="space-y-4 mb-10 text-[11px] font-montserrat font-bold text-slate-400">
                <?php if($integrations['genieacs']): ?>
                    <p class="flex items-center gap-2 truncate opacity-70"><i data-lucide="globe" class="w-3.5 h-3.5"></i> <?php echo e($integrations['genieacs']->getConfig('url', 'N/A')); ?></p>
                    <?php if($integrations['genieacs']->last_tested_at): ?>
                    <p class="flex items-center gap-2"><i data-lucide="activity" class="w-3.5 h-3.5 <?php echo e($integrations['genieacs']->last_test_success ? 'text-success-emerald' : 'text-danger-rose'); ?>"></i> SYNC: <?php echo e($integrations['genieacs']->last_tested_at->diffForHumans()); ?></p>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="opacity-60">Hardware sync void</p>
                <?php endif; ?>
            </div>
            <a href="<?php echo e(route('admin.settings.genieacs')); ?>" class="flex items-center justify-center gap-2 w-full py-4 bg-brand-indigo text-white font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-layered-indigo hover:shadow-glow-indigo hover:scale-[1.02] active:scale-95 transition-all">
                <i data-lucide="zap" class="w-4 h-4"></i> MANAGE_TR-069
            </a>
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

        <!-- WhatsApp Gateway -->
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
            <div class="flex justify-between items-start mb-10">
                <div class="w-14 h-14 bg-emerald-500/5 border border-emerald-500/10 rounded-[1.5rem] flex items-center justify-center text-emerald-500 shadow-sm transition-transform group-hover:scale-110">
                    <i data-lucide="message-square" class="w-7 h-7"></i>
                </div>
                <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => ($integrations['whatsapp'] && $integrations['whatsapp']->enabled) ? 'success' : 'danger','size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(($integrations['whatsapp'] && $integrations['whatsapp']->enabled) ? 'success' : 'danger'),'size' => 'sm']); ?>
                    <?php echo e(($integrations['whatsapp'] && $integrations['whatsapp']->enabled) ? 'COMMS_ON' : 'COMMS_OFF'); ?>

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
            <div class="mb-8">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight mb-2">WhatsApp Gateway</h3>
                <p class="text-[11px] font-montserrat font-bold text-saas-text-muted tracking-wide">Automated Packet Dispatcher</p>
            </div>
            <div class="space-y-4 mb-10 text-[11px] font-montserrat font-bold text-slate-400">
                <?php if($integrations['whatsapp']): ?>
                    <p class="flex items-center gap-2 truncate opacity-70"><i data-lucide="link" class="w-3.5 h-3.5"></i> <?php echo e($integrations['whatsapp']->getConfig('api_url', 'N/A')); ?></p>
                    <?php if($integrations['whatsapp']->last_tested_at): ?>
                    <p class="flex items-center gap-2"><i data-lucide="activity" class="w-3.5 h-3.5 <?php echo e($integrations['whatsapp']->last_test_success ? 'text-success-emerald' : 'text-danger-rose'); ?>"></i> LAST: <?php echo e($integrations['whatsapp']->last_tested_at->diffForHumans()); ?></p>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="opacity-60">Communications void</p>
                <?php endif; ?>
            </div>
            <a href="<?php echo e(route('admin.settings.whatsapp')); ?>" class="flex items-center justify-center gap-2 w-full py-4 bg-emerald-500 text-white font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-layered-emerald hover:shadow-glow-emerald hover:scale-[1.02] active:scale-95 transition-all">
                <i data-lucide="send" class="w-4 h-4"></i> Tweak_NOTIFICATION_API
            </a>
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

        <!-- Settlement Cores (Global PG) -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 group border-success-emerald/10']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 group border-success-emerald/10']); ?>
            <div class="flex justify-between items-start mb-10">
                <div class="w-14 h-14 bg-success-emerald/5 border border-success-emerald/10 rounded-[1.5rem] flex items-center justify-center text-success-emerald shadow-sm transition-transform group-hover:scale-110">
                    <i data-lucide="credit-card" class="w-7 h-7"></i>
                </div>
                <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'success','size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'success','size' => 'sm']); ?>SETTLEMENT_CORE <?php echo $__env->renderComponent(); ?>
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
            <div class="mb-8">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight mb-2">Financial Gateways</h3>
                <p class="text-[11px] font-montserrat font-bold text-saas-text-muted tracking-wide">Midtrans, Xendit & Duitku</p>
            </div>
            <div class="flex flex-wrap gap-2 mb-10">
                <?php $__currentLoopData = ['midtrans', 'xendit', 'duitku']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="px-2 py-1 bg-slate-50 border border-slate-100 text-slate-400 rounded-lg text-[8px] font-montserrat font-black uppercase tracking-widest flex items-center gap-1.5">
                    <span class="w-1 h-1 rounded-full <?php echo e(($integrations[$pg] ?? false) ? 'bg-success-emerald' : 'bg-slate-200'); ?>"></span> <?php echo e($pg); ?>

                </span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <a href="<?php echo e(route('admin.settings.midtrans')); ?>" class="py-2.5 bg-brand-indigo/5 text-brand-indigo border border-brand-indigo/20 rounded-xl text-[9px] font-black uppercase tracking-widest text-center hover:bg-brand-indigo hover:text-white transition-all font-montserrat">MID_CORE</a>
                <a href="<?php echo e(route('admin.settings.xendit')); ?>" class="py-2.5 bg-brand-indigo/5 text-brand-indigo border border-brand-indigo/20 rounded-xl text-[9px] font-black uppercase tracking-widest text-center hover:bg-brand-indigo hover:text-white transition-all font-montserrat">XEN_CORE</a>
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

        <!-- Backbone Infrastructure -->
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 group border-pink-500/10']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 group border-pink-500/10']); ?>
            <div class="flex justify-between items-start mb-10">
                <div class="w-14 h-14 bg-pink-500/5 border border-pink-500/10 rounded-[1.5rem] flex items-center justify-center text-pink-500 shadow-sm transition-transform group-hover:scale-110">
                    <i data-lucide="broadcast-tower" class="w-7 h-7"></i>
                </div>
                <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'brand','size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'brand','size' => 'sm']); ?>BACKBONE_ACTIVE <?php echo $__env->renderComponent(); ?>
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
            <div class="mb-8">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight mb-2">OLT Network Protocol</h3>
                <p class="text-[11px] font-montserrat font-bold text-saas-text-muted tracking-wide">SNMP/Telnet GPON/EPON Layer</p>
            </div>
            <div class="space-y-4 mb-10 text-[11px] font-montserrat font-bold text-slate-400">
                <p class="flex items-center gap-2"><i data-lucide="cpu" class="w-3.5 h-3.5"></i> Fiber backbone orchestration</p>
                <p class="flex items-center gap-2"><i data-lucide="zap" class="w-3.5 h-3.5"></i> Global OLT Master configuration</p>
            </div>
            <a href="<?php echo e(route('admin.olt.index')); ?>" class="flex items-center justify-center gap-2 w-full py-4 bg-pink-500 text-white font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-layered-pink hover:shadow-glow-pink hover:scale-[1.02] active:scale-95 transition-all">
                <i data-lucide="shield" class="w-4 h-4"></i> ACCESS_BACKBONE
            </a>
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

    <!-- Supplementary Interconnects -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 pb-20">
        <!-- NOC Alerts -->
        <div class="bg-white border border-slate-200/60 rounded-[3.5rem] p-10 shadow-layered-indigo/5 relative overflow-hidden group">
            <div class="flex items-center gap-4 mb-10">
                <div class="w-12 h-12 bg-sky-500/5 border border-sky-500/10 rounded-2xl flex items-center justify-center text-sky-500 shadow-sm">
                    <i data-lucide="bell-ring" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight">Intelligence Alerts</h3>
                    <p class="text-[10px] font-montserrat font-bold text-saas-text-muted uppercase tracking-widest opacity-60">Telegram NOC Bot & Internal Pings</p>
                </div>
            </div>
            <p class="text-[11px] font-montserrat font-bold text-slate-400 leading-relaxed mb-8">Deploy real-time LOS (Loss of Signal) alerts and network diagnostic reports directly to your operations terminal via Telegram.</p>
            <button onclick="alert('Module Telegram in optimization queue.')" class="px-10 py-4 bg-white border border-slate-200 text-slate-400 font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl hover:text-brand-indigo hover:border-brand-indigo/30 transition-all">CONFIGURE_NOC_BOT</button>
            <i data-lucide="send" class="absolute -right-10 -bottom-10 w-48 h-48 text-sky-500 opacity-[0.03] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
        </div>

        <!-- CRM & ERP Bridge -->
        <div class="bg-white border border-slate-200/60 rounded-[3.5rem] p-10 shadow-layered-indigo/5 relative overflow-hidden group">
            <div class="flex items-center gap-4 mb-10">
                <div class="w-12 h-12 bg-teal-500/5 border border-teal-500/10 rounded-2xl flex items-center justify-center text-teal-500 shadow-sm">
                    <i data-lucide="layers" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight">Enterprise ERP Link</h3>
                    <p class="text-[10px] font-montserrat font-bold text-saas-text-muted uppercase tracking-widest opacity-60">Accounting & CRM Synchronization</p>
                </div>
            </div>
            <p class="text-[11px] font-montserrat font-bold text-slate-400 leading-relaxed mb-8">Unified ledger synchronization with Jurnal, Accurate, and custom CRM API endpoints for absolute financial audit control.</p>
            <div class="flex gap-4">
                <a href="<?php echo e(route('admin.integration.crm')); ?>" class="px-8 py-4 bg-white border border-slate-200 text-slate-400 font-montserrat font-black text-[9px] uppercase tracking-widest rounded-2xl hover:text-teal-600 hover:border-teal-600/30 transition-all">SYNC_CRM</a>
                <a href="<?php echo e(route('admin.integration.accounting')); ?>" class="px-8 py-4 bg-white border border-slate-200 text-slate-400 font-montserrat font-black text-[9px] uppercase tracking-widest rounded-2xl hover:text-emerald-600 hover:border-emerald-600/30 transition-all">ACC_LEDGER</a>
            </div>
            <i data-lucide="wallet" class="absolute -right-10 -bottom-10 w-48 h-48 text-teal-500 opacity-[0.03] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
        </div>
    </div>

    <!-- Direct Directive Box -->
    <div class="p-8 bg-brand-indigo/5 border border-brand-indigo/10 rounded-[2.5rem] flex items-start gap-6 relative group overflow-hidden">
        <div class="w-12 h-12 bg-white border border-brand-indigo/10 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm shrink-0">
            <i data-lucide="info" class="w-6 h-6"></i>
        </div>
        <div class="space-y-2">
            <h4 class="text-[12px] font-montserrat font-black text-saas-text-heading uppercase">Protocol Directives</h4>
            <p class="text-[11px] font-montserrat font-bold text-saas-text-muted leading-relaxed">
                Configurations are persisted in the primary system cluster. Manual modification of `.env` packets is not required for established integrations. Always perform a 'Signal Pulse Test' before committing new gateway parameters to production.
            </p>
        </div>
        <i data-lucide="shield-check" class="absolute -right-12 -bottom-12 w-48 h-48 text-brand-indigo opacity-[0.03] pointer-events-none"></i>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function updateAuthDriver(driver) {
    // Premium SaaS Feedback: Loading logic
    const buttons = document.querySelectorAll('button[onclick^="updateAuthDriver"]');
    buttons.forEach(btn => {
        btn.disabled = true;
        btn.style.opacity = '0.5';
    });

    fetch("<?php echo e(route('admin.settings.radius.update-driver')); ?>", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"
        },
        body: JSON.stringify({ driver: driver })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Hot reload approach for premium feel
            window.location.reload();
        } else {
            alert("Protocol Error: " + data.message);
            buttons.forEach(btn => {
                btn.disabled = false;
                btn.style.opacity = '1';
            });
        }
    })
    .catch(error => {
        console.error("Transmission Error:", error);
        buttons.forEach(btn => {
            btn.disabled = false;
            btn.style.opacity = '1';
        });
    });
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/settings/integrations.blade.php ENDPATH**/ ?>