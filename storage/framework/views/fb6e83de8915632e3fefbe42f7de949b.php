<?php $__env->startSection('title', 'Infrastructure Sync Matrix'); ?>
<?php $__env->startSection('page-title', 'Network State Synchronization'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Data Integrity Layer</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Gateway<br><span class="text-brand-indigo">Sync Matrix</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Bidirectional Synchronization of Network Assets & Quality of Service (QoS) Schematics
            </p>
        </div>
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
            <i data-lucide="arrow-left" class="w-5 h-5 mr-3"></i> BACK_TO_HUB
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

    <!-- Technical Guidance Matrix -->
    <div class="p-8 bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-[2.5rem] flex items-start gap-6 relative overflow-hidden group shadow-inner/soft">
        <div class="w-12 h-12 bg-white border border-brand-indigo/20 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm relative z-10">
            <i data-lucide="info" class="w-6 h-6"></i>
        </div>
        <div class="space-y-3 relative z-10">
            <h4 class="text-[12px] font-outfit font-black text-brand-indigo uppercase italic tracking-widest leading-none">Synchronization Protocols</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-2">
                <div class="space-y-1">
                    <p class="text-[10px] font-outfit font-black text-saas-text-heading uppercase italic leading-none">⬇️ PULL_INBOUND</p>
                    <p class="text-[9px] font-outfit font-bold text-saas-text-muted italic leading-relaxed">Ingests assets from the Mikrotik registry into the local SQL cluster. Use for winbox-origin records.</p>
                </div>
                <div class="space-y-1">
                    <p class="text-[10px] font-outfit font-black text-brand-indigo uppercase italic leading-none">⬆️ PUSH_OUTBOUND</p>
                    <p class="text-[9px] font-outfit font-bold text-saas-text-muted italic leading-relaxed">Injects local assets into the Mikrotik hardware registry. Required for web-generated vouchers.</p>
                </div>
                <div class="space-y-1">
                    <p class="text-[10px] font-outfit font-black text-purple-600 uppercase italic leading-none">🔄 FULL_DUAL_SYNC</p>
                    <p class="text-[9px] font-outfit font-bold text-saas-text-muted italic leading-relaxed">Atomic execution of both inbound and outbound cycles to ensure absolute parity across the cluster.</p>
                </div>
            </div>
        </div>
        <i data-lucide="refresh-cw" class="absolute -right-8 -top-8 w-40 h-40 text-brand-indigo opacity-[0.03] pointer-events-none group-hover:rotate-180 duration-1000"></i>
    </div>

    <!-- Live Drifts Pulse -->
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
            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-3 italic leading-none">Registry Profiles</p>
            <div class="flex items-center justify-between">
                <h3 class="text-3xl font-geist font-black text-saas-text-heading italic tabular-nums leading-none"><?php echo e($profiles); ?></h3>
                <div class="w-10 h-10 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-300">
                    <i data-lucide="layers" class="w-5 h-5"></i>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 group']); ?>
            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-3 italic leading-none">Registry Vouchers</p>
            <div class="flex items-center justify-between">
                <h3 class="text-3xl font-geist font-black text-saas-text-heading italic tabular-nums leading-none"><?php echo e($vouchers); ?></h3>
                <div class="w-10 h-10 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-300">
                    <i data-lucide="ticket" class="w-5 h-5"></i>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 group bg-'.e($unsyncedProfiles > 0 ? 'warning-amber' : 'slate-50').'/5 border-'.e($unsyncedProfiles > 0 ? 'warning-amber' : 'slate-200').'/20']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 group bg-'.e($unsyncedProfiles > 0 ? 'warning-amber' : 'slate-50').'/5 border-'.e($unsyncedProfiles > 0 ? 'warning-amber' : 'slate-200').'/20']); ?>
            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-3 italic leading-none">Profile Drift</p>
            <div class="flex items-center justify-between">
                <h3 class="text-3xl font-geist font-black text-<?php echo e($unsyncedProfiles > 0 ? 'warning-amber' : 'saas-text-muted'); ?> italic tabular-nums leading-none"><?php echo e($unsyncedProfiles); ?></h3>
                <div class="w-3 h-3 rounded-full <?php echo e($unsyncedProfiles > 0 ? 'bg-warning-amber animate-pulse' : 'bg-slate-200 opacity-20'); ?>"></div>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 group bg-'.e($unsyncedVouchers > 0 ? 'danger-rose' : 'slate-50').'/5 border-'.e($unsyncedVouchers > 0 ? 'danger-rose' : 'slate-200').'/20']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 group bg-'.e($unsyncedVouchers > 0 ? 'danger-rose' : 'slate-50').'/5 border-'.e($unsyncedVouchers > 0 ? 'danger-rose' : 'slate-200').'/20']); ?>
            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-3 italic leading-none">Voucher Drift</p>
            <div class="flex items-center justify-between">
                <h3 class="text-3xl font-geist font-black text-<?php echo e($unsyncedVouchers > 0 ? 'danger-rose' : 'saas-text-muted'); ?> italic tabular-nums leading-none"><?php echo e($unsyncedVouchers); ?></h3>
                <div class="w-3 h-3 rounded-full <?php echo e($unsyncedVouchers > 0 ? 'bg-danger-rose animate-pulse' : 'bg-slate-200 opacity-20'); ?>"></div>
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

    <!-- Sync Controller -->
    <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered p-12 overflow-hidden relative group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered p-12 overflow-hidden relative group']); ?>
        <form action="<?php echo e(route('admin.vouchers.hotspot.sync.do')); ?>" method="POST" class="space-y-12">
            <?php echo csrf_field(); ?>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Direction Vector -->
                <div class="space-y-6">
                    <h4 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic leading-none">Sync_Direction_Vector</h4>
                    <div class="grid grid-cols-1 gap-4">
                        <label class="relative group cursor-pointer">
                            <input type="radio" name="direction" value="pull" checked class="sr-only">
                            <div class="p-6 border-2 rounded-2xl flex items-center justify-between transition-all" 
                                 :class="$el.previousElementSibling.checked ? 'border-success-emerald bg-success-emerald/[0.02]' : 'border-slate-100 hover:border-slate-200 bg-slate-50/50'">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-white border border-slate-100 flex items-center justify-center text-success-emerald shadow-sm">
                                        <i data-lucide="download-cloud" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <p class="text-[12px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tight">INBOUND_PULL</p>
                                        <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic">Mikrotik → Cluster</p>
                                    </div>
                                </div>
                                <i data-lucide="check-circle" class="w-5 h-5 text-success-emerald opacity-0 transition-opacity" :class="$el.closest('label').querySelector('input').checked && 'opacity-100'"></i>
                            </div>
                        </label>

                        <label class="relative group cursor-pointer">
                            <input type="radio" name="direction" value="push" class="sr-only">
                            <div class="p-6 border-2 rounded-2xl flex items-center justify-between transition-all" 
                                 :class="$el.previousElementSibling.checked ? 'border-brand-indigo bg-brand-indigo/[0.02]' : 'border-slate-100 hover:border-slate-200 bg-slate-50/50'">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-white border border-slate-100 flex items-center justify-center text-brand-indigo shadow-sm">
                                        <i data-lucide="upload-cloud" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <p class="text-[12px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tight">OUTBOUND_PUSH</p>
                                        <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic">Cluster → Mikrotik</p>
                                    </div>
                                </div>
                                <i data-lucide="check-circle" class="w-5 h-5 text-brand-indigo opacity-0 transition-opacity" :class="$el.closest('label').querySelector('input').checked && 'opacity-100'"></i>
                            </div>
                        </label>

                        <label class="relative group cursor-pointer">
                            <input type="radio" name="direction" value="full" class="sr-only">
                            <div class="p-6 border-2 rounded-2xl flex items-center justify-between transition-all" 
                                 :class="$el.previousElementSibling.checked ? 'border-purple-600 bg-purple-600/[0.02]' : 'border-slate-100 hover:border-slate-200 bg-slate-50/50'">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-white border border-slate-100 flex items-center justify-center text-purple-600 shadow-sm">
                                        <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <p class="text-[12px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tight">ATOMIC_FULL_PARITY</p>
                                        <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic">Bidirectional Legacy Cleanup</p>
                                    </div>
                                </div>
                                <i data-lucide="check-circle" class="w-5 h-5 text-purple-600 opacity-0 transition-opacity" :class="$el.closest('label').querySelector('input').checked && 'opacity-100'"></i>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Asset Type Matrix -->
                <div class="space-y-6">
                    <h4 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic leading-none">Asset_Type_Triage</h4>
                    <div class="grid grid-cols-1 gap-4">
                         <label class="relative group cursor-pointer">
                            <input type="radio" name="type" value="all" checked class="sr-only">
                            <div class="p-6 border-2 rounded-2xl flex items-center justify-between transition-all" 
                                 :class="$el.previousElementSibling.checked ? 'border-slate-800 bg-slate-50' : 'border-slate-100 hover:border-slate-200 bg-slate-50/50'">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-white border border-slate-100 rounded-xl flex items-center justify-center text-slate-800 shadow-sm">
                                        <i data-lucide="blocks" class="w-5 h-5"></i>
                                    </div>
                                    <p class="text-[12px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tight">GLOBAL_ARCHIVE (ALL)</p>
                                </div>
                                <i data-lucide="check-circle" class="w-5 h-5 text-slate-800 opacity-0 transition-opacity" :class="$el.closest('label').querySelector('input').checked && 'opacity-100'"></i>
                            </div>
                        </label>

                        <div class="grid grid-cols-2 gap-4">
                            <label class="relative group cursor-pointer">
                                <input type="radio" name="type" value="profile" class="sr-only">
                                <div class="p-6 border-2 rounded-2xl flex items-center justify-center transition-all h-full" 
                                     :class="$el.previousElementSibling.checked ? 'border-slate-800 bg-slate-50' : 'border-slate-100 hover:border-slate-200 bg-slate-50/50'">
                                    <div class="text-center">
                                        <p class="text-[12px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tight italic">PROFILES_ONLY</p>
                                    </div>
                                </div>
                            </label>

                            <label class="relative group cursor-pointer">
                                <input type="radio" name="type" value="voucher" class="sr-only">
                                <div class="p-6 border-2 rounded-2xl flex items-center justify-center transition-all h-full" 
                                     :class="$el.previousElementSibling.checked ? 'border-slate-800 bg-slate-50' : 'border-slate-100 hover:border-slate-200 bg-slate-50/50'">
                                    <div class="text-center">
                                        <p class="text-[12px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tight italic">VOUCHERS_ONLY</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-12 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="flex items-center gap-4">
                    <?php if($mikrotikConnected): ?>
                    <div class="flex items-center gap-2 px-4 py-2 bg-success-emerald/5 border border-success-emerald/10 rounded-xl">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-success-emerald opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-success-emerald"></span>
                        </span>
                        <span class="text-[10px] font-outfit font-black text-success-emerald uppercase italic tracking-widest">HW_LINK_ACTIVE</span>
                    </div>
                    <?php else: ?>
                     <div class="flex items-center gap-2 px-4 py-2 bg-danger-rose/5 border border-danger-rose/10 rounded-xl">
                        <i data-lucide="link-2-off" class="w-3 h-3 text-danger-rose"></i>
                        <span class="text-[10px] font-outfit font-black text-danger-rose uppercase italic tracking-widest">HW_LINK_OFFLINE</span>
                    </div>
                    <?php endif; ?>
                    <p class="text-[10px] font-outfit font-bold text-saas-text-muted italic max-w-sm">Synchronizing infrastructure parameters updates the live hardware registry. High-volume records may take up to 30ms per node instantiation.</p>
                </div>

                <button type="submit" class="w-full md:w-auto px-16 py-6 bg-brand-indigo text-white font-outfit font-black text-[12px] uppercase tracking-[0.2em] rounded-[1.5rem] shadow-layered-indigo hover:scale-105 active:scale-95 transition-all italic flex items-center justify-center gap-4 group disabled:grayscale disabled:opacity-50" <?php echo e(!$mikrotikConnected ? 'disabled' : ''); ?>>
                    <i data-lucide="zap" class="w-5 h-5 group-hover:scale-125 transition-transform duration-500"></i> INITIATE_SYNC_PULSE
                </button>
            </div>
        </form>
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

    <!-- Sync Triage Ledger -->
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
                    <i data-lucide="history" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Historical Triage Ledger</h3>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none opacity-60">AUDIT_SNAPSHOT_OF_RECENT_PULSES</p>
                </div>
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
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">TIMESTAMP_VECTOR</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">ASSET_TYPE</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">FLOW_DIRECTION</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-left">EXEC_STATUS</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">YIELD_RESULT</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                <?php $__empty_1 = true; $__currentLoopData = $recentLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                    <td class="px-10 py-6">
                        <span class="text-[11px] font-geist font-black text-slate-400 tracking-widest uppercase italic tabular-nums leading-none"><?php echo e($log->created_at->format('d/m • H:i:s')); ?></span>
                    </td>
                    <td class="px-10 py-6">
                        <span class="text-[11px] font-outfit font-black text-saas-text-heading uppercase italic tracking-widest"><?php echo e($log->type); ?></span>
                    </td>
                    <td class="px-10 py-6">
                        <?php if($log->direction === 'pull'): ?>
                        <div class="flex items-center gap-2 text-success-emerald">
                            <i data-lucide="arrow-down-left" class="w-4 h-4"></i>
                            <span class="text-[10px] font-outfit font-black uppercase italic tracking-widest">INBOUND_PULL</span>
                        </div>
                        <?php elseif($log->direction === 'push'): ?>
                        <div class="flex items-center gap-2 text-brand-indigo">
                            <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                            <span class="text-[10px] font-outfit font-black uppercase italic tracking-widest">OUTBOUND_PUSH</span>
                        </div>
                        <?php else: ?>
                        <div class="flex items-center gap-2 text-purple-600">
                            <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                            <span class="text-[10px] font-outfit font-black uppercase italic tracking-widest">FULL_SYNC</span>
                        </div>
                        <?php endif; ?>
                    </td>
                    <td class="px-10 py-6">
                        <?php
                            $statusVariant = match($log->status) {
                                'success' => 'success',
                                'partial' => 'warning',
                                'failed' => 'danger',
                                default => 'neutral'
                            };
                        ?>
                        <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $statusVariant,'size' => 'sm','class' => 'italic font-black px-4 uppercase tracking-[0.1em]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($statusVariant),'size' => 'sm','class' => 'italic font-black px-4 uppercase tracking-[0.1em]']); ?>
                            <?php echo e(strtoupper($log->status)); ?>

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
                    <td class="px-10 py-6 text-right">
                        <div class="flex flex-col items-end gap-1">
                            <span class="text-[12px] font-geist font-black text-saas-text-heading italic tabular-nums">+<?php echo e($log->created); ?> / ~<?php echo e($log->updated); ?></span>
                            <span class="text-[8px] font-outfit font-bold text-slate-300 uppercase italic">CREATED / UPDATED</span>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="px-10 py-20 text-center grayscale opacity-40">
                         <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100 shadow-inner">
                            <i data-lucide="terminal" class="w-8 h-8 text-slate-300"></i>
                        </div>
                        <h5 class="text-[11px] font-outfit font-black uppercase tracking-widest italic leading-none">TRIAGE_LEDGER_EMPTY</h5>
                        <p class="text-[9px] font-outfit font-bold text-slate-400 mt-2 italic">Zero synchronization events recorded in this orbit.</p>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/vouchers/hotspot-sync.blade.php ENDPATH**/ ?>