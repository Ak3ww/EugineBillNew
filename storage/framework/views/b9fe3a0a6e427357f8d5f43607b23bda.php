<?php $__env->startSection('title', 'Site Recalibration: ' . $odp->name); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <div class="flex items-center gap-3 overflow-x-auto no-scrollbar py-1">
        <?php if (isset($component)) { $__componentOriginale5ca541831c72a09f823693a4ea64b1e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5ca541831c72a09f823693a4ea64b1e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.back-button','data' => ['href' => route('admin.network.odps.show', $odp)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.back-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.network.odps.show', $odp))]); ?>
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
            <span class="w-1.5 h-1.5 rounded-full bg-warning-amber animate-pulse"></span>
            <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest leading-none">Rekalibrasi Node Infrastruktur</span>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- Leaflet Support -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<style>
    #map { height: 500px; width: 100%; z-index: 10; cursor: crosshair; }
    .custom-odp-marker { display: flex; align-items: center; justify-content: center; background: #f59e0b; border: 3px solid white; border-radius: 8px; box-shadow: 0 10px 20px rgba(245, 158, 11, 0.4); transform: rotate(45deg); width: 24px !important; height: 24px !important; }
    .leaflet-container { font-family: 'Geist', sans-serif !important; border-radius: 2.5rem; overflow: hidden; border: 2px solid rgba(0,0,0,0.05); }
    
    /* Search Hub Styling */
    .search-hub-container {
        position: absolute;
        top: 20px;
        left: 20px;
        right: 20px;
        z-index: 1000;
        pointer-events: none;
    }
    .search-hub-input {
        pointer-events: auto;
        width: 100%;
        max-width: 500px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 1.5rem;
        padding: 16px 24px 16px 56px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 13px;
        color: #1e293b;
        box-shadow: 0 20px 40px -10px rgba(0,0,0,0.15);
        outline: none;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .search-hub-input:focus {
        border-color: #6366f1;
        box-shadow: 0 25px 50px -12px rgba(99, 102, 241, 0.25);
        transform: translateY(-2px);
    }
    .search-hub-input:focus + .search-icon { color: #6366f1; }
    
    .search-hub-loading {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
    }
</style>

<div class="pt-0 -mt-2 md:-mt-6 pb-24 animate-in fade-in slide-in-from-bottom-3 duration-700">
    <div class="max-w-7xl mx-auto px-4 md:px-6 space-y-4 md:space-y-8">
        
        <!-- Indigo Managed Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 p-5 md:p-10 bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-[2rem] md:rounded-[2.5rem] relative overflow-hidden group shadow-sm transition-all">
            <div class="absolute -right-12 -top-12 w-64 h-64 bg-brand-indigo/5 rounded-full blur-3xl pointer-events-none group-hover:scale-110 transition-transform duration-1000"></div>
            
            <div class="flex items-center gap-6 relative z-10 w-full">
                <div class="w-14 h-14 md:w-20 md:h-20 bg-warning-amber text-white rounded-3xl flex items-center justify-center shadow-glow-indigo rotate-[4deg] shrink-0">
                    <i data-lucide="settings-2" class="w-7 h-7 md:w-10 md:h-10 fill-current"></i>
                </div>
                <div class="space-y-2">
                    <div class="inline-flex items-center px-4 py-1.5 bg-warning-amber/10 border border-warning-amber/20 rounded-full">
                        <span class="text-[8px] md:text-[9px] font-headings font-black text-warning-amber uppercase tracking-[0.3em] leading-none">Recalibration Protocol</span>
                    </div>
                    <h1 class="text-2xl md:text-5xl font-headings font-black text-saas-text-heading tracking-tight uppercase leading-none">
                        Edit <span class="text-warning-amber">Node</span> ODP
                    </h1>
                </div>
            </div>
            
            <div class="flex items-center gap-3 relative z-10 w-full md:w-auto pt-2 md:pt-0">
                <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.network.odps.show', $odp),'variant' => 'secondary','size' => 'lg','class' => 'flex-1 md:flex-none !rounded-2xl !py-4 shadow-sm uppercase tracking-widest text-[10px] font-black']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.network.odps.show', $odp)),'variant' => 'secondary','size' => 'lg','class' => 'flex-1 md:flex-none !rounded-2xl !py-4 shadow-sm uppercase tracking-widest text-[10px] font-black']); ?>
                    <i data-lucide="chevron-left" class="w-4 h-4 mr-2"></i> Kembali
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

        <form action="<?php echo e(route('admin.network.odps.update', $odp)); ?>" method="POST" id="odpForm" class="space-y-8">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Data Console (Left) -->
                <div class="lg:col-span-5 space-y-6 md:space-y-8 order-1">
                    <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => '!bg-white !border-white/40 !rounded-[2.5rem] md:!rounded-[3rem] shadow-xl p-8 md:p-12 space-y-8']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => '!bg-white !border-white/40 !rounded-[2.5rem] md:!rounded-[3rem] shadow-xl p-8 md:p-12 space-y-8']); ?>
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                                <i data-lucide="cpu" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-[0.2em] leading-none">Technical Parameters</h3>
                        </div>

                        <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'NAMA IDENTITAS ODP','name' => 'name']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'NAMA IDENTITAS ODP','name' => 'name']); ?>
                            <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'name','required' => true,'placeholder' => 'CONTOH: ODP-PUSAT-01','value' => old('name', $odp->name),'class' => '!rounded-2xl !py-4 font-headings font-black uppercase text-saas-text-heading']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'name','required' => true,'placeholder' => 'CONTOH: ODP-PUSAT-01','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('name', $odp->name)),'class' => '!rounded-2xl !py-4 font-headings font-black uppercase text-saas-text-heading']); ?>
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

                        <div class="grid grid-cols-2 gap-6">
                            <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'KODE NODE','name' => 'code']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'KODE NODE','name' => 'code']); ?>
                                <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'code','required' => true,'placeholder' => 'ODP-XXX','value' => old('code', $odp->code),'class' => '!rounded-2xl !py-4 font-geist font-black text-brand-indigo uppercase tabular-nums']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'code','required' => true,'placeholder' => 'ODP-XXX','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('code', $odp->code)),'class' => '!rounded-2xl !py-4 font-geist font-black text-brand-indigo uppercase tabular-nums']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'KAPASITAS PORT','name' => 'capacity']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'KAPASITAS PORT','name' => 'capacity']); ?>
                                <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['type' => 'number','name' => 'capacity','required' => true,'value' => old('capacity', $odp->capacity),'min' => '1','class' => '!rounded-2xl !py-4 font-geist font-black text-saas-text-heading tabular-nums']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'number','name' => 'capacity','required' => true,'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('capacity', $odp->capacity)),'min' => '1','class' => '!rounded-2xl !py-4 font-geist font-black text-saas-text-heading tabular-nums']); ?>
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

                        <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'STATUS OPERASIONAL','name' => 'status']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'STATUS OPERASIONAL','name' => 'status']); ?>
                            <div class="relative">
                                <select name="status" required class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 text-[13px] font-headings font-black text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none appearance-none transition-all shadow-sm">
                                    <option value="active" <?php echo e(old('status', $odp->status) == 'active' ? 'selected' : ''); ?>>NODE_OPERATIONAL (ACTIVE)</option>
                                    <option value="maintenance" <?php echo e(old('status', $odp->status) == 'maintenance' ? 'selected' : ''); ?>>IN_MAINTENANCE (LOCK)</option>
                                    <option value="full" <?php echo e(old('status', $odp->status) == 'full' ? 'selected' : ''); ?>>CAPACITY_SATURATED (FULL)</option>
                                </select>
                                <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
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

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'TANGGAL INSTALASI','name' => 'installation_date']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'TANGGAL INSTALASI','name' => 'installation_date']); ?>
                                <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['type' => 'date','name' => 'installation_date','value' => old('installation_date', $odp->installation_date?->format('Y-m-d')),'class' => '!rounded-2xl !py-4 font-geist font-bold tabular-nums']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'date','name' => 'installation_date','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('installation_date', $odp->installation_date?->format('Y-m-d'))),'class' => '!rounded-2xl !py-4 font-geist font-bold tabular-nums']); ?>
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
                            <div class="flex items-center pt-8">
                                <div class="px-6 py-3 bg-brand-indigo/[0.02] border border-brand-indigo/10 rounded-[1.5rem] w-full group hover:bg-brand-indigo/5 transition-all">
                                     <p class="text-[9px] font-headings font-black text-slate-300 uppercase tracking-widest leading-none mb-1">Ports Connected</p>
                                     <p class="text-[16px] font-geist font-black text-brand-indigo tabular-nums leading-none"><?php echo e($odp->used_ports ?? 0); ?> Assets</p>
                                </div>
                            </div>
                        </div>

                        <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'CATATAN AUDIT INFRASTRUKTUR','name' => 'notes']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'CATATAN AUDIT INFRASTRUKTUR','name' => 'notes']); ?>
                            <textarea name="notes" rows="4" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-5 text-[13px] font-geist font-medium text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all resize-none shadow-sm uppercase placeholder:opacity-50" placeholder="INTERNAL AUDIT NOTES..."><?php echo e(old('notes', $odp->notes)); ?></textarea>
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

                <!-- GIS Console (Right) -->
                <div class="lg:col-span-7 space-y-6 md:space-y-8 order-2">
                    <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => '!bg-white !border-white/40 !rounded-[2.5rem] md:!rounded-[3rem] shadow-xl p-2 relative group/map overflow-hidden min-h-[500px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => '!bg-white !border-white/40 !rounded-[2.5rem] md:!rounded-[3rem] shadow-xl p-2 relative group/map overflow-hidden min-h-[500px]']); ?>
                        
                        <!-- NEW: Universal Search Hub Overlay -->
                        <div class="search-hub-container flex flex-col items-center">
                            <div class="relative w-full max-w-lg mx-4">
                                <input type="text" id="addressSearch" placeholder="Cari alamat lengkap..." class="search-hub-input" autocomplete="off">
                                <i data-lucide="search" class="search-icon w-5 h-5"></i>
                                <div id="searchLoader" class="search-hub-loading hidden">
                                    <div class="w-4 h-4 border-2 border-brand-indigo/30 border-t-brand-indigo rounded-full animate-spin"></div>
                                </div>
                            </div>
                            <!-- Search Tips Layout -->
                            <div class="mt-2.5 flex items-center gap-2 px-4 py-1.5 bg-white/80 backdrop-blur-sm rounded-full border border-slate-200 shadow-sm animate-in fade-in slide-in-from-top-2 duration-500">
                                <i data-lucide="info" class="w-3.5 h-3.5 text-brand-indigo"></i>
                                <p class="text-[10px] font-headings font-bold text-slate-500 tracking-wide uppercase">Ketik alamat spesifik, lalu tekan <kbd class="px-1.5 py-0.5 ml-1 bg-slate-100 border border-slate-300 rounded text-[9px] text-slate-600 font-sans shadow-sm pointer-events-none">Enter</kbd></p>
                            </div>
                        </div>

                        <div id="map"></div>
                        
                        <!-- Technical Coords Footer (Universal Responsive) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6 md:p-10 border-t border-slate-50">
                            <div class="space-y-6">
                                 <div class="flex items-center gap-3">
                                    <i data-lucide="map-pinned" class="w-4 h-4 text-warning-amber"></i>
                                    <h4 class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-widest">Geo-Recalibration Matrix</h4>
                                </div>
                                <div class="grid grid-cols-2 gap-6">
                                    <div class="space-y-1">
                                        <span class="text-[9px] font-headings font-black text-slate-300 uppercase tracking-widest">Latitude</span>
                                        <input type="text" name="latitude" id="latitude" required readonly :value="old('latitude', $odp->latitude)" class="w-full bg-transparent border-none p-0 text-[14px] font-geist font-black text-warning-amber tabular-nums focus:ring-0">
                                    </div>
                                    <div class="space-y-1">
                                        <span class="text-[9px] font-headings font-black text-slate-300 uppercase tracking-widest">Longitude</span>
                                        <input type="text" name="longitude" id="longitude" required readonly :value="old('longitude', $odp->longitude)" class="w-full bg-transparent border-none p-0 text-[14px] font-geist font-black text-warning-amber tabular-nums focus:ring-0">
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-end justify-end">
                                <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['type' => 'button','variant' => 'brand','size' => 'lg','class' => 'w-full !rounded-2xl !py-6 shadow-layered-indigo font-black uppercase tracking-[0.2em] text-[11px]','onclick' => 'submitODP(this)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'brand','size' => 'lg','class' => 'w-full !rounded-2xl !py-6 shadow-layered-indigo font-black uppercase tracking-[0.2em] text-[11px]','onclick' => 'submitODP(this)']); ?>
                                    COMMIT SITE CALIBRATION <i data-lucide="refresh-cw" class="w-4 h-4 ml-3"></i>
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

                    <!-- Risk Disclaimer -->
                    <div class="p-8 bg-warning-amber/[0.03] border border-dashed border-warning-amber/20 rounded-[2.5rem] flex items-center gap-6 group hover:bg-warning-amber/[0.05] transition-all">
                        <div class="w-14 h-14 bg-white border border-warning-amber/10 rounded-2xl flex items-center justify-center text-warning-amber shadow-sm shrink-0 group-hover:scale-110 transition-transform">
                            <i data-lucide="shield-alert" class="w-7 h-7"></i>
                        </div>
                        <p class="text-[11px] font-headings font-black text-warning-amber uppercase tracking-widest leading-relaxed">
                            Site Recalibration Warning: Perubahan koordinat akan menggeser posisi fisik pada peta operasional lapangan. Kapasitas port tidak boleh dikurangi di bawah jumlah aset aktif saat ini.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Scripts -->
<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
<script>
    document.addEventListener('turbo:load', function() {
        const mapEl = document.getElementById('map');
        if(!mapEl) return;

        const oldLat = <?php echo e(old('latitude', $odp->latitude ?? '-6.2088')); ?>;
        const oldLng = <?php echo e(old('longitude', $odp->longitude ?? '106.8456')); ?>;
        const defaultCenter = [oldLat, oldLng]; 
        
        // Initialize Map
        const map = L.map('map', {
            zoomControl: false,
            attributionControl: false
        }).setView(defaultCenter, 17);
        
        // Google Hybrid Satellite
        L.tileLayer('http://{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 22,
            subdomains:['mt0','mt1','mt2','mt3']
        }).addTo(map);

        setTimeout(() => map.invalidateSize(), 500);

        // ODP Edit Marker (Amber Matrix)
        let odpIcon = L.divIcon({
            className: 'custom-odp-marker',
            iconSize: [24, 24],
            iconAnchor: [12, 12]
        });
        
        let odpMarker = L.marker(defaultCenter, {
            icon: odpIcon,
            draggable: true,
            zIndexOffset: 1000
        }).addTo(map);

        const inputLat = document.getElementById('latitude');
        const inputLng = document.getElementById('longitude');

        function updateCoords(latlng) {
            inputLat.value = latlng.lat.toFixed(8);
            inputLng.value = latlng.lng.toFixed(8);
        }

        odpMarker.on('dragend', function() { updateCoords(odpMarker.getLatLng()); });
        map.on('click', function(e) { odpMarker.setLatLng(e.latlng); updateCoords(e.latlng); });

        // Search Engine Integration (Strict direct fetch)
        const searchInput = document.getElementById('addressSearch');
        const searchLoader = document.getElementById('searchLoader');

        const executeSearch = async (query) => {
            if (!query || query.length < 3) return;

            searchLoader.classList.remove('hidden');
            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1`);
                const results = await response.json();
                
                searchLoader.classList.add('hidden');
                
                if(results && results.length > 0) {
                    const top = results[0];
                    const latlng = [parseFloat(top.lat), parseFloat(top.lon)];
                    
                    if (top.boundingbox) {
                        const bbox = [
                            [parseFloat(top.boundingbox[0]), parseFloat(top.boundingbox[2])],
                            [parseFloat(top.boundingbox[1]), parseFloat(top.boundingbox[3])]
                        ];
                        map.fitBounds(bbox, { padding: [50, 50], maxZoom: 18 });
                    } else {
                        map.flyTo(latlng, 18, { duration: 1.5 });
                    }
                    
                    odpMarker.setLatLng(latlng);
                    updateCoords({lat: latlng[0], lng: latlng[1]});
                    searchInput.value = top.display_name;
                    
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { title: 'LOKASI DITEMUKAN', message: 'Alamat terdeteksi secara presisi.', type: 'success' }
                    }));
                } else {
                     window.dispatchEvent(new CustomEvent('toast', {
                        detail: { title: 'LOKASI TIDAK DITEMUKAN', message: 'Coba alamat yang lebih spesifik.', type: 'error' }
                    }));
                }
            } catch (error) {
                console.error('GIS Error:', error);
                searchLoader.classList.add('hidden');
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { title: 'GIS_CONNECTION_ERROR', message: 'Gagal menghubungi server pemetaan.', type: 'error' }
                }));
            }
        };

        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                executeSearch(searchInput.value);
            }
        });

        // Close results on outside click
        document.addEventListener('click', (e) => {
            if(!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.classList.add('hidden');
            }
        });

        L.control.zoom({ position: 'bottomleft' }).addTo(map);
        lucide.createIcons();
    });

    function submitODP(btn) {
        btn.disabled = true;
        btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin mr-3"></div> SYNCHRONIZING...';
        btn.classList.add('opacity-80', 'cursor-wait');
        document.getElementById('odpForm').submit();
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/network/odps/edit.blade.php ENDPATH**/ ?>