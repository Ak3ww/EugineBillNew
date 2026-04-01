<?php $__env->startSection('title', 'Onboarding: New Subscriber'); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <div class="flex items-center gap-3 overflow-x-auto no-scrollbar py-1">
        <?php if (isset($component)) { $__componentOriginale5ca541831c72a09f823693a4ea64b1e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5ca541831c72a09f823693a4ea64b1e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.back-button','data' => ['route' => 'admin.customers.index']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.back-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'admin.customers.index']); ?>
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
            <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest leading-none">Pendaftaran Aktif</span>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- Leaflet Support -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<style>
    /* Mobile-First Map Scaling */
    #map { z-index: 0; width: 100%; height: 100%; }
    
    .custom-customer-icon div { box-shadow: 0 0 20px rgba(244, 63, 94, 0.6); border: 3px solid white; }
    .custom-odp-icon div { border: 2px solid white; }
    .leaflet-container { font-family: 'Geist', sans-serif !important; border-radius: 2rem; overflow: hidden; border: 2px solid rgba(0,0,0,0.05); }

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
    }
    .search-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
    }
    
    .search-hub-loading {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .animate-dash {
        stroke-dasharray: 10;
        animation: dash 20s linear infinite;
    }
    @keyframes dash {
        to { stroke-dashoffset: -1000; }
    }
    
    .nexus-form-row { @apply flex flex-col md:flex-row md:items-center gap-3 md:gap-10 py-5 md:py-6 border-b border-slate-50 last:border-0; }
    .nexus-form-label { @apply w-full md:w-[30%] text-[10px] md:text-[11px] font-headings font-black text-slate-400 uppercase tracking-[0.2em] flex items-center gap-2.5 shrink-0; }
    .nexus-form-input { @apply flex-1 w-full; }
</style>

<div class="pt-0 -mt-2 md:-mt-6 pb-24 animate-in fade-in slide-in-from-bottom-3 duration-700 overflow-x-hidden">
    <div class="max-w-7xl mx-auto px-4 md:px-6 space-y-4 md:space-y-12">
        
        <!-- Indigo Header Strategy -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 p-6 md:p-14 bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-[2.5rem] md:rounded-[3.5rem] relative overflow-hidden group shadow-sm">
            <div class="absolute -right-16 -top-16 w-80 h-80 bg-brand-indigo/5 rounded-full blur-3xl pointer-events-none group-hover:scale-110 transition-transform duration-1000"></div>
            
            <div class="space-y-4 md:space-y-8 relative z-10 w-full">
                <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/10 border border-brand-indigo/20 rounded-full">
                    <span class="text-[8px] md:text-[10px] font-headings font-black text-brand-indigo uppercase tracking-[0.3em] leading-none">Nexus Provisioning Hub</span>
                </div>
                <div class="space-y-2 md:space-y-5">
                    <h1 class="text-3xl md:text-6xl font-headings font-black text-saas-text-heading tracking-tight uppercase leading-[0.9] md:leading-none">
                        Tambah <span class="text-brand-indigo">Pelanggan</span> Baru
                    </h1>
                    <p class="text-slate-400 text-[11px] md:text-[14px] font-bold uppercase tracking-widest leading-relaxed opacity-85 max-w-2xl">
                        Registrasi infrastruktur layanan dan sinkronisasi pemetaan ODP secara real-time.
                    </p>
                </div>
            </div>
            
            <div class="flex items-center gap-4 relative z-10 w-full md:w-auto pt-2 md:pt-0">
                <a href="<?php echo e(route('admin.customers.index')); ?>" class="flex-1 md:flex-none text-center px-10 py-5 bg-white/60 hover:bg-white border border-slate-200 rounded-2xl text-[10px] font-headings font-black uppercase tracking-widest text-slate-400 transition-all active:scale-95 shadow-sm">
                    Batalkan
                </a>
            </div>
        </div>

        <form action="<?php echo e(route('admin.customers.store')); ?>" method="POST" id="onboardForm" class="space-y-8 md:space-y-16">
            <?php echo csrf_field(); ?>
            
            <!-- Section 1: Identity Matrix -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => '!rounded-[2.5rem] md:!rounded-[3.5rem] overflow-hidden shadow-2xl border-white/40 group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => '!rounded-[2.5rem] md:!rounded-[3.5rem] overflow-hidden shadow-2xl border-white/40 group']); ?>
                <div class="p-6 sm:p-10 md:p-16 space-y-10 md:space-y-16">
                    <div class="flex items-center gap-6">
                        <div class="w-14 h-14 md:w-16 md:h-16 bg-brand-indigo/[0.04] border border-brand-indigo/10 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm shrink-0">
                            <i data-lucide="user-plus" class="w-7 h-7 md:w-8 md:h-8"></i>
                        </div>
                        <div>
                            <h3 class="text-[15px] md:text-[18px] font-headings font-black text-saas-text-heading uppercase tracking-widest leading-none">Data Konsumen</h3>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-2 opacity-70 leading-none">Identitas & Basis Penagihan</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-16 gap-y-2 relative">
                        <div class="space-y-0">
                            <div class="nexus-form-row">
                                <label class="nexus-form-label">Nama Lengkap</label>
                                <div class="nexus-form-input">
                                    <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'name','value' => old('name'),'placeholder' => 'CONTOH: ALEXANDER PIERCE','required' => true,'class' => '!text-[13px] md:!text-[15px] !font-black uppercase !h-14 md:!h-16 !bg-slate-50/40 !rounded-2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'name','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('name')),'placeholder' => 'CONTOH: ALEXANDER PIERCE','required' => true,'class' => '!text-[13px] md:!text-[15px] !font-black uppercase !h-14 md:!h-16 !bg-slate-50/40 !rounded-2xl']); ?>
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
                                </div>
                            </div>
                            <div class="nexus-form-row">
                                <label class="nexus-form-label">WhatsApp (WA)</label>
                                <div class="nexus-form-input">
                                    <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'phone','value' => old('phone'),'placeholder' => '628...','class' => '!text-[13px] md:!text-[15px] !font-black !h-14 md:!h-16 !bg-slate-50/40 !rounded-2xl tabular-nums']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'phone','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('phone')),'placeholder' => '628...','class' => '!text-[13px] md:!text-[15px] !font-black !h-14 md:!h-16 !bg-slate-50/40 !rounded-2xl tabular-nums']); ?>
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
                                </div>
                            </div>
                            <div class="nexus-form-row">
                                <label class="nexus-form-label">Email Pelanggan</label>
                                <div class="nexus-form-input">
                                    <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['type' => 'email','name' => 'email','value' => old('email'),'placeholder' => 'USER@DOMAIN.COM','class' => '!text-[13px] md:!text-[15px] !font-black !h-14 md:!h-16 !bg-slate-50/40 !rounded-2xl uppercase']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'email','name' => 'email','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('email')),'placeholder' => 'USER@DOMAIN.COM','class' => '!text-[13px] md:!text-[15px] !font-black !h-14 md:!h-16 !bg-slate-50/40 !rounded-2xl uppercase']); ?>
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
                                </div>
                            </div>
                        </div>
                        
                        <div class="space-y-0">
                            <div class="nexus-form-row !items-start">
                                <label class="nexus-form-label mt-5">Alamat Lengkap</label>
                                <div class="nexus-form-input">
                                    <textarea name="address" class="w-full bg-slate-50/40 border border-slate-200 rounded-[1.5rem] md:rounded-[2rem] text-[12px] md:text-[14px] font-bold text-saas-text-heading px-6 py-5 outline-none placeholder:text-slate-300 min-h-[140px] md:min-h-[180px] focus:border-brand-indigo focus:ring-4 focus:ring-brand-indigo/10 transition-all uppercase tracking-tight" placeholder="ALAMAT PEMASANGAN LENGKAP..."><?php echo e(old('address')); ?></textarea>
                                </div>
                            </div>
                            <div class="nexus-form-row border-0">
                                <label class="nexus-form-label">Status Awal</label>
                                <div class="nexus-form-input">
                                     <select name="status" required class="w-full bg-slate-50/40 border border-slate-200 rounded-2xl px-6 py-5 text-[12px] md:text-[14px] font-headings font-black text-brand-indigo focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none appearance-none transition-all shadow-sm">
                                         <option value="active">LANGSUNG AKTIF (PROVISIONING)</option>
                                         <option value="inactive">TUNGGU OFFLINE (DRAFT)</option>
                                     </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-10 md:pt-16 mt-8 md:mt-12 border-t border-slate-100 flex flex-col md:flex-row md:items-center gap-8 md:gap-16">
                        <div class="flex items-center gap-6 md:w-[30%] shrink-0">
                            <div class="w-14 h-14 md:w-16 md:h-16 bg-success-emerald/10 border border-success-emerald/20 rounded-2xl flex items-center justify-center text-success-emerald shadow-sm">
                                <i data-lucide="package-search" class="w-7 h-7 md:w-8 md:h-8"></i>
                            </div>
                            <div>
                                <h4 class="text-[14px] md:text-[16px] font-headings font-black text-saas-text-heading uppercase tracking-widest leading-none">Paket Langganan</h4>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-2 leading-none">Penetapan Tier Penagihan</p>
                            </div>
                        </div>
                        <div class="flex-1 w-full relative">
                            <?php if (isset($component)) { $__componentOriginalb8907069ea9ac768efa261a541e7ec56 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb8907069ea9ac768efa261a541e7ec56 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.select','data' => ['name' => 'package_id','required' => true,'class' => '!text-[14px] md:!text-[16px] !font-black !border-success-emerald/20 !h-16 md:!h-18 !bg-success-emerald/[0.01] !rounded-2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'package_id','required' => true,'class' => '!text-[14px] md:!text-[16px] !font-black !border-success-emerald/20 !h-16 md:!h-18 !bg-success-emerald/[0.01] !rounded-2xl']); ?>
                                <option value="">-- Pilih Paket Layanan Aktif --</option>
                                <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($p->id); ?>" <?php echo e(old('package_id') == $p->id ? 'selected' : ''); ?>>
                                        <?php echo e($p->name); ?> (Rp <?php echo e(number_format($p->price, 0, ',', '.')); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb8907069ea9ac768efa261a541e7ec56)): ?>
<?php $attributes = $__attributesOriginalb8907069ea9ac768efa261a541e7ec56; ?>
<?php unset($__attributesOriginalb8907069ea9ac768efa261a541e7ec56); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb8907069ea9ac768efa261a541e7ec56)): ?>
<?php $component = $__componentOriginalb8907069ea9ac768efa261a541e7ec56; ?>
<?php unset($__componentOriginalb8907069ea9ac768efa261a541e7ec56); ?>
<?php endif; ?>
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

            <!-- Section 2: NAS Orchestration -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => '!rounded-[2.5rem] md:!rounded-[3.5rem] overflow-hidden border-white/40 shadow-xl relative group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => '!rounded-[2.5rem] md:!rounded-[3.5rem] overflow-hidden border-white/40 shadow-xl relative group']); ?>
                <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-brand-indigo via-indigo-600 to-transparent"></div>
                
                <div class="p-6 sm:p-10 md:p-16 space-y-10 md:space-y-16 relative z-10">
                    <div class="flex items-center gap-6">
                        <div class="w-14 h-14 md:w-16 md:h-16 bg-brand-indigo text-white rounded-2xl flex items-center justify-center shadow-glow-indigo rotate-[-4deg] transition-transform group-hover:rotate-0 duration-500">
                            <i data-lucide="cpu" class="w-7 h-7 md:w-8 md:h-8 fill-current"></i>
                        </div>
                        <div>
                            <h3 class="text-[15px] md:text-[18px] font-headings font-black text-saas-text-heading uppercase tracking-widest leading-none">NAS Orchestration</h3>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-2 opacity-70 leading-none">Sinkronisasi Server MikroTik</p>
                        </div>
                    </div>

                    <div class="flex flex-col lg:flex-row gap-8 lg:gap-20 items-start">
                        <div class="w-full lg:w-[40%] space-y-10">
                            <div class="p-8 md:p-12 bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-[2rem] flex gap-6">
                                <i data-lucide="shield-check" class="w-7 h-7 text-brand-indigo shrink-0"></i>
                                <p class="text-[11px] md:text-[12px] font-bold text-brand-indigo/70 leading-relaxed uppercase tracking-tight">
                                    Otorisasi pendaftaran membutuhkan sinkronisasi data profile dan pool secara real-time dari router NAS operasional.
                                </p>
                            </div>

                            <div class="nexus-form-row !border-0 !py-0">
                                <label class="nexus-form-label lg:!w-[40%]">Device NAS</label>
                                <div class="flex-1 w-full relative">
                                    <?php if (isset($component)) { $__componentOriginalb8907069ea9ac768efa261a541e7ec56 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb8907069ea9ac768efa261a541e7ec56 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.select','data' => ['name' => 'router_id','id' => 'router_id','required' => true,'class' => '!text-brand-indigo !border-brand-indigo/20 !bg-white !font-black !text-[14px] md:!text-[16px] !h-16 md:!h-18 !shadow-sm !rounded-2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'router_id','id' => 'router_id','required' => true,'class' => '!text-brand-indigo !border-brand-indigo/20 !bg-white !font-black !text-[14px] md:!text-[16px] !h-16 md:!h-18 !shadow-sm !rounded-2xl']); ?>
                                        <option value="">-- Pilih Router Aktif --</option>
                                        <?php $__currentLoopData = $routers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($r->id); ?>" <?php echo e(old('router_id') == $r->id ? 'selected' : ''); ?>><?php echo e($r->name); ?> (<?php echo e($r->host); ?>)</option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb8907069ea9ac768efa261a541e7ec56)): ?>
<?php $attributes = $__attributesOriginalb8907069ea9ac768efa261a541e7ec56; ?>
<?php unset($__attributesOriginalb8907069ea9ac768efa261a541e7ec56); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb8907069ea9ac768efa261a541e7ec56)): ?>
<?php $component = $__componentOriginalb8907069ea9ac768efa261a541e7ec56; ?>
<?php unset($__componentOriginalb8907069ea9ac768efa261a541e7ec56); ?>
<?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Sync HUD -->
                        <div class="flex-1 w-full relative min-h-[180px] md:min-h-[240px]">
                            <div id="mikrotikLoader" class="hidden absolute inset-0 z-20">
                                <div class="w-full h-full flex flex-col items-center justify-center gap-6 bg-white/95 backdrop-blur-xl rounded-[2.5rem] border-2 border-dashed border-slate-200">
                                    <?php if (isset($component)) { $__componentOriginal24d1de566416065b996a1efd3c4678c6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal24d1de566416065b996a1efd3c4678c6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.loading-spinner','data' => ['size' => 'lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.loading-spinner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['size' => 'lg']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal24d1de566416065b996a1efd3c4678c6)): ?>
<?php $attributes = $__attributesOriginal24d1de566416065b996a1efd3c4678c6; ?>
<?php unset($__attributesOriginal24d1de566416065b996a1efd3c4678c6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal24d1de566416065b996a1efd3c4678c6)): ?>
<?php $component = $__componentOriginal24d1de566416065b996a1efd3c4678c6; ?>
<?php unset($__componentOriginal24d1de566416065b996a1efd3c4678c6); ?>
<?php endif; ?>
                                    <span class="text-[11px] font-headings font-black text-slate-400 uppercase tracking-widest animate-pulse">Menghubungkan Perangkat...</span>
                                </div>
                            </div>

                            <div id="mikrotikContainer" class="opacity-25 pointer-events-none space-y-2 transition-all duration-1000 grayscale">
                                <div class="nexus-form-row">
                                    <label class="nexus-form-label">Profil Layanan</label>
                                    <div class="nexus-form-input">
                                        <?php if (isset($component)) { $__componentOriginalb8907069ea9ac768efa261a541e7ec56 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb8907069ea9ac768efa261a541e7ec56 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.select','data' => ['name' => 'mikrotik_profile','id' => 'mikrotik_profile','required' => true,'class' => '!text-[13px] md:!text-[15px] !font-black !h-14 md:!h-16 !rounded-2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'mikrotik_profile','id' => 'mikrotik_profile','required' => true,'class' => '!text-[13px] md:!text-[15px] !font-black !h-14 md:!h-16 !rounded-2xl']); ?>
                                            <option value="">(Butuh Koneksi)</option>
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb8907069ea9ac768efa261a541e7ec56)): ?>
<?php $attributes = $__attributesOriginalb8907069ea9ac768efa261a541e7ec56; ?>
<?php unset($__attributesOriginalb8907069ea9ac768efa261a541e7ec56); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb8907069ea9ac768efa261a541e7ec56)): ?>
<?php $component = $__componentOriginalb8907069ea9ac768efa261a541e7ec56; ?>
<?php unset($__componentOriginalb8907069ea9ac768efa261a541e7ec56); ?>
<?php endif; ?>
                                    </div>
                                </div>
                                <div class="nexus-form-row">
                                    <label class="nexus-form-label">Gateway Info</label>
                                    <div class="nexus-form-input">
                                        <?php if (isset($component)) { $__componentOriginalb8907069ea9ac768efa261a541e7ec56 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb8907069ea9ac768efa261a541e7ec56 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.select','data' => ['name' => 'local_address','id' => 'local_address','class' => '!text-[13px] md:!text-[15px] !font-bold !h-14 md:!h-16 !rounded-2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'local_address','id' => 'local_address','class' => '!text-[13px] md:!text-[15px] !font-bold !h-14 md:!h-16 !rounded-2xl']); ?>
                                            <option value="">Profil Otomatis</option>
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb8907069ea9ac768efa261a541e7ec56)): ?>
<?php $attributes = $__attributesOriginalb8907069ea9ac768efa261a541e7ec56; ?>
<?php unset($__attributesOriginalb8907069ea9ac768efa261a541e7ec56); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb8907069ea9ac768efa261a541e7ec56)): ?>
<?php $component = $__componentOriginalb8907069ea9ac768efa261a541e7ec56; ?>
<?php unset($__componentOriginalb8907069ea9ac768efa261a541e7ec56); ?>
<?php endif; ?>
                                    </div>
                                </div>
                                <div class="nexus-form-row !border-0">
                                    <label class="nexus-form-label">Data IP Pool</label>
                                    <div class="nexus-form-input">
                                        <?php if (isset($component)) { $__componentOriginalb8907069ea9ac768efa261a541e7ec56 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb8907069ea9ac768efa261a541e7ec56 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.select','data' => ['name' => 'remote_address','id' => 'remote_address','class' => '!text-[13px] md:!text-[15px] !font-bold !h-14 md:!h-16 !rounded-2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'remote_address','id' => 'remote_address','class' => '!text-[13px] md:!text-[15px] !font-bold !h-14 md:!h-16 !rounded-2xl']); ?>
                                            <option value="">Profil Otomatis</option>
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb8907069ea9ac768efa261a541e7ec56)): ?>
<?php $attributes = $__attributesOriginalb8907069ea9ac768efa261a541e7ec56; ?>
<?php unset($__attributesOriginalb8907069ea9ac768efa261a541e7ec56); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb8907069ea9ac768efa261a541e7ec56)): ?>
<?php $component = $__componentOriginalb8907069ea9ac768efa261a541e7ec56; ?>
<?php unset($__componentOriginalb8907069ea9ac768efa261a541e7ec56); ?>
<?php endif; ?>
                                    </div>
                                </div>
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

            <!-- Section 3: GIS Hub -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => '!rounded-[2.5rem] md:!rounded-[3.5rem] flex flex-col overflow-hidden shadow-2xl border-white/40 group relative']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => '!rounded-[2.5rem] md:!rounded-[3.5rem] flex flex-col overflow-hidden shadow-2xl border-white/40 group relative']); ?>
                
                <!-- Main Split View Container -->
                <div class="flex flex-col md:flex-row min-h-[550px]">
                    <!-- Left Panel: GIS Config -->
                    <div class="p-6 sm:p-10 md:p-14 w-full md:w-[45%] lg:w-[40%] bg-white relative z-10 flex flex-col border-b md:border-b-0 md:border-r border-slate-100">
                        <div class="flex items-center gap-5 mb-10 w-full">
                            <div class="w-12 h-12 md:w-16 md:h-16 bg-warning-amber/10 border border-warning-amber/20 rounded-[1.5rem] flex items-center justify-center text-warning-amber shadow-sm shrink-0">
                                <i data-lucide="map-pinned" class="w-6 h-6 md:w-8 md:h-8"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-[15px] md:text-[18px] font-headings font-black text-saas-text-heading uppercase tracking-widest leading-none">Hub Pemetaan ODP</h3>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-2 opacity-70 leading-none">Kalibrasi Infrastruktur GIS</p>
                            </div>
                        </div>

                        <div class="space-y-8 flex-1">
                            <div class="space-y-3">
                                <label class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest ml-1 leading-none">PILIH NODE ODP AKTIF</label>
                                <div class="flex gap-3 relative">
                                    <?php if (isset($component)) { $__componentOriginalb8907069ea9ac768efa261a541e7ec56 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb8907069ea9ac768efa261a541e7ec56 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.select','data' => ['name' => 'odp_id','id' => 'odp_id','class' => '!text-[13px] md:!text-[15px] !font-black !border-warning-amber/30 !flex-1 !h-14 md:!h-16 !bg-slate-50 hover:!bg-white !rounded-2xl transition-all shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'odp_id','id' => 'odp_id','class' => '!text-[13px] md:!text-[15px] !font-black !border-warning-amber/30 !flex-1 !h-14 md:!h-16 !bg-slate-50 hover:!bg-white !rounded-2xl transition-all shadow-sm']); ?>
                                        <option value="">-- Lokasi ODP --</option>
                                        <?php $__currentLoopData = $odps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($o->id); ?>" data-lat="<?php echo e($o->latitude); ?>" data-lng="<?php echo e($o->longitude); ?>" data-nextport="<?php echo e($o->used_ports + 1); ?>">
                                                <?php echo e($o->code); ?> / <?php echo e(Str::limit($o->name, 20)); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb8907069ea9ac768efa261a541e7ec56)): ?>
<?php $attributes = $__attributesOriginalb8907069ea9ac768efa261a541e7ec56; ?>
<?php unset($__attributesOriginalb8907069ea9ac768efa261a541e7ec56); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb8907069ea9ac768efa261a541e7ec56)): ?>
<?php $component = $__componentOriginalb8907069ea9ac768efa261a541e7ec56; ?>
<?php unset($__componentOriginalb8907069ea9ac768efa261a541e7ec56); ?>
<?php endif; ?>
                                    <button type="button" id="btn_fokus_odp" class="h-14 w-14 md:h-16 md:w-16 bg-warning-amber text-white shrink-0 rounded-2xl hover:shadow-glow-amber transition-all active:scale-95 flex items-center justify-center cursor-pointer pointer-events-auto relative z-50">
                                        <i data-lucide="target" class="w-6 h-6"></i>
                                    </button>
                                </div>
                            </div>

                            <div id="cableInputs" class="grid grid-cols-2 gap-4 opacity-10 pointer-events-none transition-all duration-700">
                                <div class="space-y-3">
                                    <label class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest ml-1 leading-none">Port</label>
                                    <input type="number" name="port_number" id="port_number" placeholder="1-8" class="w-full bg-slate-50 border border-slate-200 rounded-2xl h-14 md:h-16 text-center text-[16px] md:text-[20px] font-geist-mono font-black text-saas-text-heading focus:border-brand-indigo outline-none transition-all shadow-sm" />
                                </div>
                                <div class="space-y-3">
                                    <label class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest ml-1 leading-none">Jarak (Meter)</label>
                                    <div class="relative w-full">
                                        <input type="number" name="cable_length" id="cable_length" placeholder="Mis: 150" 
                                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl h-14 md:h-16 pl-6 pr-12 text-[16px] md:text-[20px] font-geist-mono font-black text-warning-amber focus:border-brand-indigo outline-none transition-all shadow-sm">
                                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[9px] font-headings font-black text-slate-300 uppercase tracking-widest pointer-events-none">M</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Panel: Map Viewport -->
                    <div class="flex-1 w-full md:w-[55%] lg:w-[60%] relative group/map bg-slate-100 min-h-[400px]">
                        <!-- Search Hub Overlay -->
                        <div class="absolute top-6 left-6 right-6 z-[1000] flex flex-col pointer-events-none">
                            <div class="relative w-full max-w-[400px] shadow-xl rounded-[1.5rem]">
                                <input type="text" id="addressSearch" placeholder="Cari alamat pasang..." class="w-full bg-white/95 backdrop-blur-md border border-slate-200/80 rounded-[1.5rem] pl-14 pr-6 py-4 text-[13px] font-headings font-black text-saas-text-heading outline-none pointer-events-auto shadow-sm" autocomplete="off">
                                <i data-lucide="search" class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-brand-indigo pointer-events-none"></i>
                                <div id="searchLoader" class="absolute right-5 top-1/2 -translate-y-1/2 hidden">
                                    <div class="w-4 h-4 border-2 border-brand-indigo/30 border-t-brand-indigo rounded-full animate-spin"></div>
                                </div>
                            </div>
                            <div class="mt-2.5 inline-flex items-center gap-2 px-4 py-2 bg-white/90 backdrop-blur-xl rounded-full border border-slate-200/80 shadow-sm self-start">
                                <i data-lucide="info" class="w-3.5 h-3.5 text-brand-indigo"></i>
                                <p class="text-[9px] font-headings font-black text-slate-500 tracking-wider uppercase">Ketik alamat dan tekan <kbd class="px-1.5 py-0.5 ml-1 bg-slate-100 border border-slate-300 rounded text-[9px] text-brand-indigo shadow-sm uppercase font-black">Enter</kbd></p>
                            </div>
                        </div>

                        <!-- Leaflet Container -->
                        <div id="map" class="absolute inset-0 w-full h-full border-0 !rounded-none !z-0"></div>
                        
                        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 z-20 px-8 py-3 bg-slate-900/90 backdrop-blur-xl border border-white/10 rounded-full shadow-2xl pointer-events-none hidden lg:block opacity-0 group-hover/map:opacity-100 transition-opacity duration-700">
                            <span class="text-[10px] font-headings font-black text-white uppercase tracking-widest flex items-center gap-3">
                                <i data-lucide="mouse-pointer-2" class="w-4 h-4 text-warning-amber animate-pulse"></i>
                                Geser titik merah ke rumah pelanggan
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Authorization Center (Clean & Elegant) -->
                <div class="px-6 py-6 border-t border-slate-100/90 bg-white relative z-10 sm:px-10">
                    <button type="button" id="btnSubmitOnboard" onclick="submitOnboardForm(this)" 
                            class="w-full relative group py-4 px-8 bg-brand-indigo rounded-full overflow-hidden transition-all hover:shadow-glow-indigo active:scale-95 shadow-md border border-brand-indigo/50">
                        <div class="absolute inset-0 bg-gradient-to-tr from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="flex items-center justify-center gap-3 relative z-10">
                            <i data-lucide="rocket" id="iconSubmitOnboard" class="w-5 h-5 text-white transition-transform group-hover:-translate-y-1 group-hover:translate-x-1"></i>
                            <span id="textSubmitOnboard" class="text-[13px] font-headings font-black text-white uppercase tracking-[0.2em]">PROSES PENDAFTARAN</span>
                        </div>
                    </button>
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

            <input type="hidden" name="latitude" id="input_lat">
            <input type="hidden" name="longitude" id="input_lng">
        </form>
    </div>
</div>

<!-- Scripts -->
<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
<script>
    function submitOnboardForm(btn) {
        const form = document.getElementById('onboardForm');
        
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        btn.disabled = true;
        
        window.dispatchEvent(new CustomEvent('app:show-loading'));

        const text = document.getElementById('textSubmitOnboard');
        const icon = document.getElementById('iconSubmitOnboard');
        
        if(text) text.innerText = 'MEMPROSES...';
        if(icon) icon.outerHTML = '<div class="w-6 h-6 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>';
        
        btn.classList.add('opacity-80', 'cursor-wait');
        
        form.submit();
    }

    document.addEventListener('turbo:load', function() {
        const mapContainer = document.getElementById('map');
        if (!mapContainer) return;

        // --- NAS SYNC ENGINE ---
        const routerSelect = document.getElementById('router_id');
        const mkLoader = document.getElementById('mikrotikLoader');
        const mkContainer = document.getElementById('mikrotikContainer');
        const profileSelect = document.getElementById('mikrotik_profile');
        const localSelect = document.getElementById('local_address');
        const remoteSelect = document.getElementById('remote_address');

        if(routerSelect) {
            routerSelect.addEventListener('change', async function() {
                const routerId = this.value;
                if(!routerId) {
                    mkContainer.classList.add('opacity-25', 'pointer-events-none');
                    return;
                }

                mkLoader.classList.remove('hidden');
                mkContainer.classList.add('opacity-25', 'pointer-events-none');

                try {
                    const res = await fetch(`/admin/customers/mikrotik-options/${routerId}`);
                    if (!res.ok) throw new Error(`HTTP ${res.status}`);
                    const data = await res.json();
                    
                    if(data.error) throw new Error(data.error);

                    profileSelect.innerHTML = '<option value="">-- PILIH PROFIL --</option>';
                    data.profiles.forEach(p => profileSelect.innerHTML += `<option value="${p}">${p}</option>`);

                    remoteSelect.innerHTML = '<option value="">OTOMATIS (PROFILE DEFAULT)</option>';
                    data.pools.forEach(p => remoteSelect.innerHTML += `<option value="${p}">${p}</option>`);

                    localSelect.innerHTML = '<option value="">OTOMATIS (PROFILE DEFAULT)</option>';
                    data.addresses.forEach(a => localSelect.innerHTML += `<option value="${a}">${a}</option>`);

                    mkContainer.classList.remove('opacity-25', 'pointer-events-none');
                } catch (err) {
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { title: 'KONEKSI NAS GAGAL', message: err.message, type: 'danger' }
                    }));
                } finally {
                    mkLoader.classList.add('hidden');
                }
            });
        }

        // --- GIS PROVISIONING ENGINE ---
        const defaultCenter = [-6.2088, 106.8456]; 
        const map = L.map('map', { zoomControl: false }).setView(defaultCenter, 13);
        
        L.tileLayer('http://{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 22,
            subdomains:['mt0','mt1','mt2','mt3']
        }).addTo(map);

        setTimeout(() => map.invalidateSize(), 500);

        let customerIcon = L.divIcon({
            className: 'custom-customer-icon',
            html: "<div class='w-8 h-8 bg-danger-rose rounded-full flex items-center justify-center animate-in zoom-in duration-700 shadow-2xl'><div class='w-2.5 h-2.5 bg-white rounded-full'></div></div>",
            iconSize: [32, 32],
            iconAnchor: [16, 16]
        });
        
        let customerMarker = L.marker(defaultCenter, {
            icon: customerIcon,
            draggable: true,
            zIndexOffset: 1000
        }).addTo(map);

        const inputLat = document.getElementById('input_lat');
        const inputLng = document.getElementById('input_lng');
        const odpSelect = document.getElementById('odp_id');
        const cableInputs = document.getElementById('cableInputs');
        const cableLengthInput = document.getElementById('cable_length');
        const cableLengthVal = document.getElementById('cable_length_val');

        let activeLine = null;

        const recalcDistance = () => {
            let selOpt = odpSelect.options[odpSelect.selectedIndex];
            if(!selOpt?.value || !selOpt.dataset.lat) {
                if(activeLine) map.removeLayer(activeLine);
                activeLine = null;
                return;
            }
            
            let odpLL = L.latLng(parseFloat(selOpt.dataset.lat), parseFloat(selOpt.dataset.lng));
            let custLL = customerMarker.getLatLng();
            
            if(activeLine) map.removeLayer(activeLine);
            activeLine = L.polyline([odpLL, custLL], {color: '#6366f1', weight: 6, dashArray: '15, 20', opacity: 0.8, className: 'animate-dash'}).addTo(map);

            let dist = odpLL.distanceTo(custLL);
            let finalDist = Math.ceil(dist * 1.25); 
            cableLengthInput.value = finalDist;
        };

        const updateInputs = (latlng) => {
            inputLat.value = latlng.lat.toFixed(8);
            inputLng.value = latlng.lng.toFixed(8);
            recalcDistance();
        };
        
        updateInputs(customerMarker.getLatLng());
        customerMarker.on('dragend', () => updateInputs(customerMarker.getLatLng()));

        let odpIcon = L.divIcon({
            className: 'custom-odp-icon',
            html: "<div class='w-6 h-6 bg-warning-amber rounded-[6px] rotate-45 flex items-center justify-center shadow-2xl border-2 border-white'></div>",
            iconSize: [24, 24],
            iconAnchor: [12, 12]
        });

        let odpMarkers = {};

        if(odpSelect) {
            Array.from(odpSelect.options).forEach(opt => {
                if(opt.value) {
                    let lat = parseFloat(opt.dataset.lat), lng = parseFloat(opt.dataset.lng);
                    if(lat && lng) {
                        let m = L.marker([lat, lng], {icon: odpIcon}).addTo(map);
                        m.bindPopup(`<div class='odp-popup p-6 min-w-[220px]'><span class='text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest leading-none'>Titik Infrastruktur Terdeteksi</span><p class='text-[15px] font-headings font-black text-white uppercase mt-2'>${opt.text}</p></div>`);
                        odpMarkers[opt.value] = m;
                    }
                }
            });

            if(Object.keys(odpMarkers).length > 0) {
                let group = new L.featureGroup(Object.values(odpMarkers));
                map.fitBounds(group.getBounds().pad(0.3));
            }

            odpSelect.addEventListener('change', function() {
                let selOpt = this.options[this.selectedIndex];
                if(this.value) {
                    cableInputs.classList.remove('opacity-10', 'pointer-events-none');
                    document.getElementById('port_number').value = selOpt.dataset.nextport || '';

                    if(selOpt.dataset.lat) {
                        let target = L.latLng(parseFloat(selOpt.dataset.lat), parseFloat(selOpt.dataset.lng));
                        map.flyTo(target, 19, {duration: 1.5});
                        
                        // MICRO OFF-SET: Prevent exact overlapping so the user can easily see and drag the red marker 
                        let offsetTarget = L.latLng(target.lat - 0.00015, target.lng + 0.00015);
                        customerMarker.setLatLng(offsetTarget);
                        updateInputs(offsetTarget);
                        window.dispatchEvent(new CustomEvent('toast', { detail: { title: 'ODP DIPILIH', message: 'Silakan tarik titik merah rumah menuju rumah pelanggan.', type: 'info' } }));
                    } else {
                        if(activeLine) map.removeLayer(activeLine);
                        activeLine = null;
                        document.getElementById('cable_length').value = '';
                        window.dispatchEvent(new CustomEvent('toast', { detail: { title: 'KOORDINAT ODP KOSONG', message: 'ODP ini belum memiliki GPS di data. Anda harus mengisi manual.', type: 'warning' } }));
                    }
                } else {
                    cableInputs.classList.add('opacity-10', 'pointer-events-none');
                    if(activeLine) map.removeLayer(activeLine);
                    activeLine = null;
                    document.getElementById('port_number').value = '';
                }
            });
        }

        // --- SEARCH ENGINE HUB (Strict direct fetch) ---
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
                    
                    customerMarker.setLatLng(latlng);
                    updateInputs({lat: latlng[0], lng: latlng[1]});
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

        document.getElementById('btn_fokus_odp').addEventListener('click', () => {
            let selOpt = odpSelect.options[odpSelect.selectedIndex];
            if(selOpt && selOpt.value) {
                if(selOpt.dataset.lat) {
                    let target = L.latLng(parseFloat(selOpt.dataset.lat), parseFloat(selOpt.dataset.lng));
                    map.flyTo(target, 19, {duration: 1.5});
                    if(odpMarkers[selOpt.value]) odpMarkers[selOpt.value].openPopup();
                } else {
                    window.dispatchEvent(new CustomEvent('toast', { detail: { title: 'KOORDINAT ODP KOSONG', message: 'ODP ini belum memiliki GPS di data.', type: 'warning' } }));
                }
            } else {
                window.dispatchEvent(new CustomEvent('toast', { detail: { title: 'TIDAK ADA ODP', message: 'Silakan pilih ODP terlebih dahulu.', type: 'warning' } }));
            }
        });

        L.control.zoom({ position: 'bottomleft' }).addTo(map);
        lucide.createIcons();
        
        // Trigger on load for pre-filled old() values
        if (odpSelect && odpSelect.value) {
            odpSelect.dispatchEvent(new Event('change'));
        }
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/customers/create.blade.php ENDPATH**/ ?>