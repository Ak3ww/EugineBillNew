<?php $__env->startSection('title', 'Node Explorer: ' . $odp->name); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <div class="flex items-center gap-3 overflow-x-auto no-scrollbar py-1">
        <?php if (isset($component)) { $__componentOriginale5ca541831c72a09f823693a4ea64b1e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5ca541831c72a09f823693a4ea64b1e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.back-button','data' => ['route' => 'admin.network.odps.index']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.back-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'admin.network.odps.index']); ?>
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
        <div class="h-6 w-px bg-slate-200 shrink-0"></div>
        <div class="flex items-center gap-2 shrink-0">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-indigo animate-pulse"></span>
            <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest leading-none">Detail Node Terkalibrasi</span>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- Leaflet Support -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #odp-map { height: 400px; width: 100%; border-radius: 2.5rem; overflow: hidden; border: 2px solid rgba(0,0,0,0.05); z-index: 10; }
    .custom-odp-marker { display: flex; align-items: center; justify-content: center; background: #6366f1; border: 3px solid white; border-radius: 8px; box-shadow: 0 10px 20px rgba(99, 102, 241, 0.4); transform: rotate(45deg); width: 24px !important; height: 24px !important; }
    .custom-customer-endpoint { display: flex; align-items: center; justify-content: center; }
</style>

<div class="pt-0 -mt-2 md:-mt-6 pb-12 animate-in fade-in slide-in-from-bottom-3 duration-700">
    <div class="max-w-7xl mx-auto px-4 md:px-6 space-y-4 md:space-y-8">
        
        <!-- Indigo Managed Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 p-5 md:p-10 bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-[2rem] md:rounded-[2.5rem] relative overflow-hidden group shadow-sm transition-all">
            <div class="absolute -right-12 -top-12 w-64 h-64 bg-brand-indigo/5 rounded-full blur-3xl pointer-events-none group-hover:scale-110 transition-transform duration-1000"></div>
            
            <div class="flex items-center gap-6 relative z-10 w-full">
                <div class="w-14 h-14 md:w-20 md:h-20 bg-brand-indigo text-white rounded-3xl flex items-center justify-center shadow-glow-indigo rotate-[-4deg] shrink-0">
                    <i data-lucide="box" class="w-7 h-7 md:w-10 md:h-10 fill-current"></i>
                </div>
                <div class="space-y-2">
                    <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/10 border border-brand-indigo/20 rounded-full">
                        <span class="text-[8px] md:text-[9px] font-headings font-black text-brand-indigo uppercase tracking-[0.3em] leading-none">Node Identity: <?php echo e($odp->code); ?></span>
                    </div>
                    <h1 class="text-2xl md:text-5xl font-headings font-black text-saas-text-heading tracking-tight uppercase leading-none">
                        <?php echo e($odp->name); ?>

                    </h1>
                </div>
            </div>
            
            <div class="flex items-center gap-3 relative z-10 w-full md:w-auto pt-2 md:pt-0">
                <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $odp->status === 'active' ? 'success' : ($odp->status === 'full' ? 'danger' : 'warning'),'size' => 'md','class' => 'px-8 py-3 !rounded-2xl font-black uppercase tracking-widest text-[11px] shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($odp->status === 'active' ? 'success' : ($odp->status === 'full' ? 'danger' : 'warning')),'size' => 'md','class' => 'px-8 py-3 !rounded-2xl font-black uppercase tracking-widest text-[11px] shadow-sm']); ?>
                    <?php echo e($odp->status); ?>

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
                <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.network.odps.edit', $odp),'variant' => 'brand','size' => 'lg','class' => 'flex-1 md:flex-none !rounded-2xl !py-4 shadow-layered-indigo']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.network.odps.edit', $odp)),'variant' => 'brand','size' => 'lg','class' => 'flex-1 md:flex-none !rounded-2xl !py-4 shadow-layered-indigo']); ?>
                    <i data-lucide="settings-2" class="w-4 h-4 mr-2"></i> Konfigurasi Node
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

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8">
            <!-- Left Panel: Topology & Port Mapping -->
            <div class="lg:col-span-8 space-y-6 md:space-y-8">
                
                <!-- Saturation Dashboard -->
                <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => '!bg-white !border-white/40 !rounded-[2.5rem] md:!rounded-[3rem] shadow-xl relative overflow-hidden group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => '!bg-white !border-white/40 !rounded-[2.5rem] md:!rounded-[3rem] shadow-xl relative overflow-hidden group']); ?>
                    <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-brand-indigo via-brand-indigo/30 to-transparent"></div>
                    
                    <div class="p-6 sm:p-8 md:p-12 flex flex-col md:flex-row items-center gap-10 md:gap-16">
                        <!-- Port Gauge (Fluid Scaling) -->
                        <?php 
                            $pct = ($odp->capacity > 0) ? (($odp->used_ports / $odp->capacity) * 100) : 0;
                            $colorClass = $pct > 85 ? 'text-danger-rose' : ($pct > 60 ? 'text-warning-amber' : 'text-brand-indigo');
                        ?>
                        <div class="relative w-40 h-40 md:w-56 md:h-56 shrink-0 flex items-center justify-center">
                            <svg class="w-full h-full -rotate-90 transform" viewBox="0 0 100 100">
                                <circle cx="50" cy="50" r="42" fill="transparent" stroke="currentColor" stroke-width="8" class="text-slate-50" />
                                <circle cx="50" cy="50" r="42" fill="transparent" stroke="currentColor" stroke-width="8" 
                                        stroke-dasharray="264" stroke-dashoffset="<?php echo e(264 - (2.64 * $pct)); ?>" 
                                        class="<?php echo e($colorClass); ?> transition-all duration-1000 ease-out" 
                                        stroke-linecap="round" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-4xl md:text-5xl font-geist font-black <?php echo e($colorClass); ?> tabular-nums leading-none tracking-tighter"><?php echo e(round($pct)); ?>%</span>
                                <span class="text-[9px] md:text-[10px] font-headings font-black text-slate-300 uppercase tracking-widest mt-1">Saturasi</span>
                            </div>
                        </div>

                        <!-- Data Matrix -->
                        <div class="flex-1 w-full space-y-10">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-400">
                                    <i data-lucide="plug-zap" class="w-5 h-5"></i>
                                </div>
                                <h3 class="text-[11px] md:text-[12px] font-headings font-black text-saas-text-heading uppercase tracking-[0.2em] leading-none">Port Allocation Analysis</h3>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                                <div class="p-5 bg-slate-50/50 rounded-2xl border border-slate-100/50">
                                    <p class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest leading-none mb-2">Capacity</p>
                                    <p class="text-2xl md:text-3xl font-geist font-black text-saas-text-heading tabular-nums leading-none"><?php echo e($odp->capacity); ?></p>
                                </div>
                                <div class="p-5 bg-slate-50/50 rounded-2xl border border-slate-100/50">
                                    <p class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest leading-none mb-2">Used_Port</p>
                                    <p class="text-2xl md:text-3xl font-geist font-black text-warning-amber tabular-nums leading-none"><?php echo e($odp->used_ports); ?></p>
                                </div>
                                <div class="p-5 bg-brand-indigo/[0.02] rounded-2xl border border-brand-indigo/10">
                                    <p class="text-[9px] font-headings font-black text-brand-indigo/40 uppercase tracking-widest leading-none mb-2">Free_Slot</p>
                                    <p class="text-2xl md:text-3xl font-geist font-black text-brand-indigo tabular-nums leading-none"><?php echo e($odp->capacity - $odp->used_ports); ?></p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 pt-2">
                                 <div class="w-2 h-2 rounded-full <?php echo e($odp->status === 'active' ? 'bg-success-emerald animate-pulse' : 'bg-slate-300'); ?>"></div>
                                 <p class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest opacity-80">
                                    Site Protocol: <?php echo e($odp->status === 'active' ? 'Operational_Nominal' : 'Access_Restricted'); ?>

                                 </p>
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

                <!-- GIS Viewport Dashboard -->
                <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => '!bg-white !border-white/40 !rounded-[2.5rem] md:!rounded-[3rem] shadow-xl p-2 group/map']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => '!bg-white !border-white/40 !rounded-[2.5rem] md:!rounded-[3rem] shadow-xl p-2 group/map']); ?>
                    <div id="odp-map"></div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6 md:p-10">
                        <div class="space-y-6">
                             <div class="flex items-center gap-3">
                                <i data-lucide="map-pin" class="w-4 h-4 text-brand-indigo"></i>
                                <h4 class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-widest">Geo-Matrix Translation</h4>
                            </div>
                            <div class="grid grid-cols-2 gap-6">
                                <div class="space-y-1">
                                    <span class="text-[9px] font-headings font-black text-slate-300 uppercase tracking-widest">Latitude</span>
                                    <p class="text-[14px] font-geist font-black text-brand-indigo tabular-nums"><?php echo e(number_format($odp->latitude, 8)); ?></p>
                                </div>
                                <div class="space-y-1">
                                    <span class="text-[9px] font-headings font-black text-slate-300 uppercase tracking-widest">Longitude</span>
                                    <p class="text-[14px] font-geist font-black text-brand-indigo tabular-nums"><?php echo e(number_format($odp->longitude, 8)); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-6">
                             <div class="flex items-center gap-3">
                                <i data-lucide="info" class="w-4 h-4 text-brand-indigo"></i>
                                <h4 class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-widest">Site Topology Reference</h4>
                            </div>
                            <div class="space-y-1">
                                <span class="text-[9px] font-headings font-black text-slate-300 uppercase tracking-widest">Alamat / Lokasi Pasang</span>
                                <p class="text-[13px] md:text-[14px] font-geist font-bold text-saas-text-heading leading-relaxed uppercase"><?php echo e($odp->location_name ?? 'INFRASTRUCTURE_UNMAPPED_SITE'); ?></p>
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
            </div>

            <!-- Right Panel: Telemetry & Intelligence -->
            <div class="lg:col-span-4 space-y-6 md:space-y-8">
                <!-- Connected Assets Registry -->
                <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => '!bg-white !border-white/40 !rounded-[2.5rem] md:!rounded-[3rem] shadow-xl p-6 md:p-10']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => '!bg-white !border-white/40 !rounded-[2.5rem] md:!rounded-[3rem] shadow-xl p-6 md:p-10']); ?>
                    <h3 class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-[0.2em] mb-10 flex items-center gap-2">
                        <i data-lucide="activity" class="w-4 h-4 text-brand-indigo"></i> Network Connectivity Matrix
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-5 bg-slate-50/50 border border-slate-100 rounded-2xl group hover:border-brand-indigo/30 hover:bg-white transition-all">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-white border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:text-brand-indigo transition-all shadow-sm">
                                    <i data-lucide="users" class="w-5 h-5"></i>
                                </div>
                                <span class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-tight">Cabling Subscriber</span>
                            </div>
                            <span class="text-xl font-geist font-black text-brand-indigo tabular-nums"><?php echo e($odp->cableRoutes()->count()); ?></span>
                        </div>

                        <div class="flex items-center justify-between p-5 bg-slate-50/50 border border-slate-100 rounded-2xl group hover:border-brand-indigo/30 hover:bg-white transition-all">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-white border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:text-brand-indigo transition-all shadow-sm">
                                    <i data-lucide="cpu" class="w-5 h-5"></i>
                                </div>
                                <span class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-tight">ONU Assets</span>
                            </div>
                            <span class="text-xl font-geist font-black text-brand-indigo tabular-nums"><?php echo e($odp->onuDevices()->count()); ?></span>
                        </div>

                        <div class="flex items-center justify-between p-5 bg-slate-50/50 border border-slate-100 rounded-2xl group hover:border-brand-indigo/30 hover:bg-white transition-all">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-white border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:text-brand-indigo transition-all shadow-sm">
                                    <i data-lucide="git-branch" class="w-5 h-5"></i>
                                </div>
                                <span class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-tight">Topology Links</span>
                            </div>
                            <span class="text-xl font-geist font-black text-brand-indigo tabular-nums"><?php echo e($odp->networkSegmentsStart()->count() + $odp->networkSegmentsEnd()->count()); ?></span>
                        </div>
                    </div>
                    
                    <div class="mt-10 pt-8 border-t border-slate-50">
                        <p class="text-[9px] font-headings font-black text-slate-300 uppercase tracking-[0.2em] mb-3">Deployment Data</p>
                        <div class="flex items-center gap-4">
                            <i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i>
                            <p class="text-[13px] font-geist font-black text-saas-text-heading tabular-nums">
                                <?php echo e($odp->installation_date ? $odp->installation_date->format('d M Y') : 'PROTO_UNDATED'); ?>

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

                <!-- Technical Notes -->
                <?php if($odp->notes): ?>
                <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => '!bg-brand-indigo/[0.02] !border-brand-indigo/10 !rounded-[2.5rem] p-8 shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => '!bg-brand-indigo/[0.02] !border-brand-indigo/10 !rounded-[2.5rem] p-8 shadow-sm']); ?>
                    <p class="text-[9px] font-headings font-black text-brand-indigo/60 uppercase tracking-widest mb-4">Infrastructure Notes</p>
                    <p class="text-[12px] font-geist font-bold text-saas-text-muted leading-relaxed uppercase opacity-80">
                        "<?php echo e($odp->notes); ?>"
                    </p>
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
                <?php endif; ?>

                <!-- Risk Management -->
                <div class="pt-4 px-2">
                     <form id="delete-odp-<?php echo e($odp->id); ?>" action="<?php echo e(route('admin.network.odps.destroy', $odp)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="button" class="w-full group p-6 border border-dashed border-danger-rose/20 rounded-[2rem] hover:bg-danger-rose/5 transition-all text-center"
                                @click="$dispatch('open-confirm', { 
                                    title: 'Terminate Physical Node?', 
                                    message: 'Apakah Anda yakin ingin menghapus terminal ODP <?php echo e($odp->name); ?>? Penghapusan akan memutus relasi fisik pada topologi.',
                                    variant: 'danger',
                                    confirmText: 'DECOMMISSION SITE',
                                    onConfirm: () => document.getElementById('delete-odp-<?php echo e($odp->id); ?>').submit() 
                                })">
                            <span class="text-[10px] font-headings font-black text-danger-rose/40 group-hover:text-danger-rose uppercase tracking-[0.3em] transition-colors leading-none">Terminate Infrastructure Link</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Connected Subscribers Section -->
        <?php if($odp->cableRoutes->count() > 0): ?>
        <div class="space-y-6 pt-4 animate-in fade-in slide-in-from-bottom-5 duration-700 delay-150">
            <div class="flex items-center justify-between px-2">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-brand-indigo border border-brand-indigo/20 flex items-center justify-center text-white shrink-0 shadow-lg shadow-brand-indigo/20 rotate-[-2deg]">
                        <i data-lucide="network" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h2 class="text-[15px] font-headings font-black text-saas-text-heading tracking-[0.2em] uppercase">Subscribers Endpoint</h2>
                        <p class="text-[10px] font-headings font-bold text-slate-400 mt-1 uppercase tracking-widest">Daftar pelanggan aktif di node ini (<?php echo e($odp->cableRoutes->count()); ?> Endpoint)</p>
                    </div>
                </div>
            </div>

            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => '!bg-white !border-white/40 !rounded-[2.5rem] md:!rounded-[3rem] shadow-xl overflow-hidden p-0 relative']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => '!bg-white !border-white/40 !rounded-[2.5rem] md:!rounded-[3rem] shadow-xl overflow-hidden p-0 relative']); ?>
                <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-brand-indigo via-brand-indigo/30 to-transparent z-10"></div>
                
                <div class="overflow-x-auto no-scrollbar">
                    <table class="w-full text-left whitespace-nowrap">
                        <thead class="bg-slate-50 border-b border-slate-100">
                            <tr>
                                <th class="pl-8 pr-6 py-6 font-headings text-[10px] font-bold uppercase tracking-widest text-slate-400 w-24">Port Slot</th>
                                <th class="px-6 py-6 font-headings text-[10px] font-bold uppercase tracking-widest text-slate-400">Identity</th>
                                <th class="px-6 py-6 font-headings text-[10px] font-bold uppercase tracking-widest text-slate-400">Cable Routing</th>
                                <th class="px-6 py-6 font-headings text-[10px] font-bold uppercase tracking-widest text-slate-400">Link State</th>
                                <th class="pr-8 pl-6 py-6 font-headings text-[10px] font-bold uppercase tracking-widest text-slate-400 text-right">Inspect</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100/50">
                            <?php $__currentLoopData = $odp->cableRoutes->sortBy('port_number'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-brand-indigo/[0.02] transition-colors group">
                                    <td class="pl-8 pr-6 py-5">
                                        <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-500 font-geist font-black text-[14px] flex items-center justify-center border border-slate-200 shadow-sm group-hover:border-brand-indigo/30 group-hover:text-brand-indigo transition-all">
                                            <?php echo e($route->port_number ?? '-'); ?>

                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <?php if($route->customer): ?>
                                            <div class="flex items-center gap-4">
                                                <div class="w-10 h-10 rounded-xl bg-brand-indigo/10 flex items-center justify-center shrink-0 shadow-sm group-hover:bg-brand-indigo group-hover:text-white transition-all text-brand-indigo text-xs font-headings font-black uppercase">
                                                    <?php echo e(\Illuminate\Support\Str::substr($route->customer->name, 0, 1)); ?>

                                                </div>
                                                <div>
                                                    <p class="text-[13px] font-headings font-bold text-saas-text-heading capitalize leading-none"><?php echo e($route->customer->name); ?></p>
                                                    <p class="text-[10px] font-geist font-medium text-slate-400 mt-1 <?php echo e($route->customer->mikrotik_username ? 'text-brand-indigo/80' : ''); ?> tracking-wide"><?php echo e($route->customer->mikrotik_username ?? $route->customer->username); ?></p>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-[11px] font-medium text-slate-400 italic">Unassigned Link</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-2">
                                            <i data-lucide="split" class="w-4 h-4 text-slate-300"></i>
                                            <p class="text-[14px] font-geist font-black text-saas-text-heading tabular-nums"><?php echo e(number_format($route->cable_length, 0)); ?> <span class="text-[10px] font-headings uppercase text-slate-400 ml-0.5 opacity-80">Meters</span></p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $route->status === 'active' ? 'success' : 'warning','size' => 'sm','class' => '!px-4 !py-1.5 !rounded-lg uppercase font-black text-[9px] tracking-[0.2em] shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($route->status === 'active' ? 'success' : 'warning'),'size' => 'sm','class' => '!px-4 !py-1.5 !rounded-lg uppercase font-black text-[9px] tracking-[0.2em] shadow-sm']); ?>
                                            <span class="w-1.5 h-1.5 rounded-full <?php echo e($route->status === 'active' ? 'bg-success-emerald animate-pulse' : 'bg-warning-amber'); ?> mr-2"></span>
                                            <?php echo e($route->status); ?>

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
                                    <td class="pr-8 pl-6 py-5 text-right">
                                        <?php if($route->customer): ?>
                                            <a href="<?php echo e(route('admin.customers.show', $route->customer)); ?>" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-500 hover:border-brand-indigo/30 hover:bg-brand-indigo/5 hover:text-brand-indigo transition-all duration-300 font-headings font-bold uppercase text-[9px] tracking-widest shadow-sm">
                                                Detail <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 ml-1"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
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
        <?php endif; ?>
        
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<?php if($odp->latitude && $odp->longitude): ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('turbo:load', function() {
        const mapContainer = document.getElementById('odp-map');
        if(!mapContainer) return;

        const map = L.map('odp-map', {
            zoomControl: false,
            attributionControl: false
        }).setView([<?php echo e($odp->latitude); ?>, <?php echo e($odp->longitude); ?>], 18);
        
        // Google Standard Roadmap (Brighter, flatter, better contrast for data)
        L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            maxZoom: 22,
            subdomains:['mt0','mt1','mt2','mt3']
        }).addTo(map);

        setTimeout(() => map.invalidateSize(), 500);
        
        // Custom ODP Node
        let odpIcon = L.divIcon({
            className: 'custom-odp-marker',
            iconSize: [24, 24],
            iconAnchor: [12, 12]
        });

        const odpLocation = [<?php echo e($odp->latitude); ?>, <?php echo e($odp->longitude); ?>];

        L.marker(odpLocation, { icon: odpIcon }).addTo(map)
            .bindPopup('<div class="p-3 text-center"><h4 class="font-headings font-black text-brand-indigo uppercase text-[11px]"><?php echo e($odp->name); ?></h4><p class="text-[9px] font-headings font-black text-slate-400 uppercase mt-1 tracking-widest"><?php echo e($odp->code); ?></p></div>');
            
        // Render Customer Cable Routing
        <?php if($odp->cableRoutes->count() > 0): ?>
            const bounds = L.latLngBounds([odpLocation]);
            
            let customerIcon = L.divIcon({
                className: 'custom-customer-endpoint',
                html: '<div class="w-4 h-4 bg-white rounded-full border-[3px] border-brand-indigo shadow-md ring-4 ring-brand-indigo/10 flex items-center justify-center transform transition-transform hover:scale-125"><div class="w-1.5 h-1.5 bg-brand-indigo rounded-full"></div></div>',
                iconSize: [16, 16],
                iconAnchor: [8, 8]
            });

            <?php $__currentLoopData = $odp->cableRoutes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($route->customer && $route->customer->latitude && $route->customer->longitude): ?>
                    const cLoc_<?php echo e($route->customer->id); ?> = [<?php echo e($route->customer->latitude); ?>, <?php echo e($route->customer->longitude); ?>];
                    bounds.extend(cLoc_<?php echo e($route->customer->id); ?>);
                    
                    // Draw Telemetry Cable
                    L.polyline([odpLocation, cLoc_<?php echo e($route->customer->id); ?>], {
                        color: '#6366f1',
                        weight: 3,             // Thicker for better visibility
                        opacity: 0.9,          // Solid and bright
                        dashArray: '6, 8',     // Slightly longer dashes
                        lineCap: 'round',
                        lineJoin: 'round',
                        className: 'animate-pulse drop-shadow-md' // Added shadow for pop
                    }).addTo(map);

                    // Draw Endpoint Marker
                    L.marker(cLoc_<?php echo e($route->customer->id); ?>, { icon: customerIcon })
                     .addTo(map)
                     .bindPopup('<div class="p-3"><p class="text-[12px] font-headings font-black text-saas-text-heading capitalize"><?php echo e($route->customer->name); ?></p><div class="flex items-center gap-2 mt-2 pt-2 border-t border-slate-100"><span class="px-1.5 py-0.5 bg-slate-100 rounded text-[9px] font-bold text-slate-500 font-sans">Port <?php echo e($route->port_number ?? "-"); ?></span><span class="px-1.5 py-0.5 bg-brand-indigo/5 text-brand-indigo border border-brand-indigo/10 rounded text-[9px] font-bold font-sans"><?php echo e($route->cable_length); ?> M</span></div></div>');
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
            // Adjust viewport to encapsulate all links safely
            map.fitBounds(bounds, { padding: [60, 60], maxZoom: 19 });
        <?php endif; ?>

        L.control.zoom({ position: 'bottomleft' }).addTo(map);
    });
</script>
<?php endif; ?>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/network/odps/show.blade.php ENDPATH**/ ?>