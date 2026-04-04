<?php $__env->startSection('title', 'Content Matrix: Landing Page'); ?>
<?php $__env->startSection('page-title-prefix', 'Marketing'); ?>
<?php $__env->startSection('page-title-suffix', 'Landing Page Editor'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <div class="flex items-center gap-3">
        
        <?php if($settings->is_published): ?>
            <span class="px-4 h-8 bg-success-emerald/10 text-success-emerald font-montserrat font-black text-[9px]  tracking-widest rounded-xl flex items-center gap-2">
                <span class="w-2 h-2 bg-success-emerald rounded-full animate-pulse"></span> PUBLISHED
            </span>
        <?php else: ?>
            <span class="px-4 h-8 bg-warning-amber/10 text-warning-amber font-montserrat font-black text-[9px]  tracking-widest rounded-xl flex items-center gap-2">
                <span class="w-2 h-2 bg-warning-amber rounded-full"></span> DRAFT
            </span>
        <?php endif; ?>
        
        <a href="<?php echo e(route('admin.settings.homepage.preview')); ?>" target="_blank" class="px-6 h-9 bg-slate-100 text-slate-700 font-montserrat font-black text-[9px]  tracking-widest rounded-xl hover:bg-slate-200 active:scale-95 transition-all flex items-center gap-2 border border-slate-200">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i> PREVIEW
        </a>
        <button type="button" onclick="document.getElementById('homepage-form').requestSubmit()" class="px-6 h-9 bg-slate-700 text-white font-montserrat font-black text-[9px]  tracking-widest rounded-xl hover:bg-slate-600 active:scale-95 transition-all flex items-center gap-2">
            <i data-lucide="save" class="w-3.5 h-3.5"></i> SIMPAN DRAFT
        </button>
        <button type="button" onclick="publishContent()" class="px-8 h-9 bg-brand-indigo text-white font-montserrat font-black text-[9px]  tracking-widest rounded-xl shadow-glow-indigo hover:scale-105 active:scale-95 transition-all flex items-center gap-2">
            <i data-lucide="rocket" class="w-3.5 h-3.5"></i> PUBLISH
        </button>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">

    
    <div class="p-6 bg-brand-indigo/5 border border-brand-indigo/10 rounded-[2rem] flex items-center gap-5">
        <div class="w-12 h-12 bg-white border border-brand-indigo/10 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm">
            <i data-lucide="layout-template" class="w-6 h-6"></i>
        </div>
        <div>
            <span class="text-[10px] font-montserrat font-black text-brand-indigo  tracking-[0.2em] block leading-none mb-1">Spatie-Powered CMS</span>
            <p class="text-[12px] font-montserrat font-extrabold text-saas-text-heading  tracking-tight">Kelola Konten Landing Page Eugine Media Group — Draft → Preview → Publish</p>
        </div>
    </div>

    <form action="<?php echo e(route('admin.settings.homepage.update')); ?>" method="POST" id="homepage-form" class="space-y-8">
        <?php echo csrf_field(); ?>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            
            
            
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group lg:col-span-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group lg:col-span-2']); ?>
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading tracking-tight  flex items-center gap-3">
                        <i data-lucide="zap" class="w-5 h-5 text-brand-indigo"></i> HERO SECTION
                    </h3>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <span class="text-[9px] font-montserrat font-black text-slate-400  tracking-widest">Visible</span>
                        <input type="checkbox" name="visibility_hero" value="1" <?php echo e(($settings->section_visibility['hero'] ?? true) ? 'checked' : ''); ?>

                            class="w-10 h-5 rounded-full appearance-none bg-slate-200 checked:bg-brand-indigo transition-colors cursor-pointer relative
                            before:content-[''] before:absolute before:w-4 before:h-4 before:rounded-full before:bg-white before:top-0.5 before:left-0.5 before:transition-transform checked:before:translate-x-5 before:shadow-sm">
                    </label>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="space-y-6">
                        <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'HERO BADGE (e.g., \'New: Premium Template Collection\')','name' => 'hero_badge']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'HERO BADGE (e.g., \'New: Premium Template Collection\')','name' => 'hero_badge']); ?>
                            <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'hero_badge','value' => ''.e($settings->hero_badge).'','placeholder' => 'New: Premium Template Collection']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'hero_badge','value' => ''.e($settings->hero_badge).'','placeholder' => 'New: Premium Template Collection']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'HERO TITLE (H1)','name' => 'hero_title']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'HERO TITLE (H1)','name' => 'hero_title']); ?>
                            <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'hero_title','value' => ''.e($settings->hero_title).'','placeholder' => 'Konektivitas Tanpa Batas']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'hero_title','value' => ''.e($settings->hero_title).'','placeholder' => 'Konektivitas Tanpa Batas']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'SUBTITLE / TAGLINE','name' => 'hero_subtitle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'SUBTITLE / TAGLINE','name' => 'hero_subtitle']); ?>
                            <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'hero_subtitle','value' => ''.e($settings->hero_subtitle).'','placeholder' => 'IT and Network Solution']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'hero_subtitle','value' => ''.e($settings->hero_subtitle).'','placeholder' => 'IT and Network Solution']); ?>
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
                    <div class="space-y-6">
                        <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'HERO DESCRIPTION','name' => 'hero_description']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'HERO DESCRIPTION','name' => 'hero_description']); ?>
                            <textarea name="hero_description" rows="4" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-2xl py-3 px-5 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-extrabold text-[11px]  tracking-tight shadow-inner/soft resize-none"><?php echo e($settings->hero_description); ?></textarea>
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
                <i data-lucide="monitor" class="absolute -right-12 -bottom-12 w-40 h-40 text-brand-indigo opacity-[0.02] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 border-slate-200/60 shadow-layered-indigo/5 lg:col-span-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 border-slate-200/60 shadow-layered-indigo/5 lg:col-span-2']); ?>
                <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading tracking-tight  mb-8 flex items-center gap-3">
                    <i data-lucide="image" class="w-5 h-5 text-pink-500"></i> VISUAL ASSETS
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Company Logo -->
                    <div class="space-y-4">
                        <label class="text-[9px] font-montserrat font-black text-slate-400  tracking-widest block">Main Company Logo</label>
                        <div class="relative group">
                            <div class="w-full h-32 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-center overflow-hidden">
                                <img id="preview-logo" src="<?php echo e($settings->logo_path ?? '/logos/default.png'); ?>" class="max-h-20 object-contain">
                            </div>
                            <button type="button" onclick="triggerUpload('logo')" class="absolute inset-0 bg-brand-indigo/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-[10px] font-black  rounded-2xl">
                                Ganti Logo
                            </button>
                        </div>
                        <input type="hidden" name="logo_path" id="input-logo" value="<?php echo e($settings->logo_path); ?>">
                    </div>

                    <!-- Hero Light -->
                    <div class="space-y-4">
                        <label class="text-[9px] font-montserrat font-black text-slate-400  tracking-widest block">Hero Image (Light Mode)</label>
                        <div class="relative group">
                            <div class="w-full h-32 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-center overflow-hidden">
                                <img id="preview-hero-light" src="<?php echo e($settings->hero_image_light ?? '/images/hero-light-placeholder.webp'); ?>" class="w-full h-full object-cover">
                            </div>
                            <button type="button" onclick="triggerUpload('hero_light')" class="absolute inset-0 bg-brand-indigo/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-[10px] font-black  rounded-2xl">
                                Ganti Gambar
                            </button>
                        </div>
                        <input type="hidden" name="hero_image_light" id="input-hero-light" value="<?php echo e($settings->hero_image_light); ?>">
                    </div>

                    <!-- Hero Dark -->
                    <div class="space-y-4">
                        <label class="text-[9px] font-montserrat font-black text-slate-400  tracking-widest block">Hero Image (Dark Mode)</label>
                        <div class="relative group">
                            <div class="w-full h-32 bg-slate-900 border border-slate-800 rounded-2xl flex items-center justify-center overflow-hidden">
                                <img id="preview-hero-dark" src="<?php echo e($settings->hero_image_dark ?? '/images/hero-dark-placeholder.webp'); ?>" class="w-full h-full object-cover">
                            </div>
                            <button type="button" onclick="triggerUpload('hero_dark')" class="absolute inset-0 bg-brand-indigo/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-[10px] font-black  rounded-2xl">
                                Ganti Gambar
                            </button>
                        </div>
                        <input type="hidden" name="hero_image_dark" id="input-hero-dark" value="<?php echo e($settings->hero_image_dark); ?>">
                    </div>
                </div>

                
                <input type="file" id="media-uploader" class="hidden" accept="image/*" onchange="handleFileUpload(this)">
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group']); ?>
                <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading tracking-tight  mb-8 flex items-center gap-3">
                    <i data-lucide="mouse-pointer-2" class="w-5 h-5 text-success-emerald"></i> CALL TO ACTION
                </h3>
                <div class="space-y-6">
                    <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'TOMBOL UTAMA','name' => 'cta_primary_label']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'TOMBOL UTAMA','name' => 'cta_primary_label']); ?>
                        <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'cta_primary_label','value' => ''.e($settings->cta_primary_label).'','placeholder' => 'Lihat Paket Internet']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'cta_primary_label','value' => ''.e($settings->cta_primary_label).'','placeholder' => 'Lihat Paket Internet']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'TOMBOL SEKUNDER','name' => 'cta_secondary_label']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'TOMBOL SEKUNDER','name' => 'cta_secondary_label']); ?>
                        <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'cta_secondary_label','value' => ''.e($settings->cta_secondary_label).'','placeholder' => 'Lacak Pesanan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'cta_secondary_label','value' => ''.e($settings->cta_secondary_label).'','placeholder' => 'Lacak Pesanan']); ?>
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

                    <div class="p-5 bg-slate-50 border border-slate-200 rounded-2xl">
                        <div class="flex items-center gap-2 mb-2">
                            <i data-lucide="info" class="w-3.5 h-3.5 text-slate-400"></i>
                            <span class="text-[9px] font-montserrat font-black text-slate-400  tracking-widest">Routing Info</span>
                        </div>
                        <p class="text-[10px] font-montserrat font-bold text-slate-500 leading-relaxed  opacity-70">
                            Tombol otomatis mengarah ke sistem Paket Internet dan Pelacakan Order yang terintegrasi.
                        </p>
                    </div>
                </div>
                <i data-lucide="navigation" class="absolute -right-10 -bottom-10 w-36 h-36 text-success-emerald opacity-[0.02] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group']); ?>
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading tracking-tight  flex items-center gap-3">
                        <i data-lucide="building-2" class="w-5 h-5 text-blue-500"></i> ABOUT SECTION
                    </h3>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <span class="text-[9px] font-montserrat font-black text-slate-400  tracking-widest">Visible</span>
                        <input type="checkbox" name="visibility_about" value="1" <?php echo e(($settings->section_visibility['about'] ?? true) ? 'checked' : ''); ?>

                            class="w-10 h-5 rounded-full appearance-none bg-slate-200 checked:bg-brand-indigo transition-colors cursor-pointer relative
                            before:content-[''] before:absolute before:w-4 before:h-4 before:rounded-full before:bg-white before:top-0.5 before:left-0.5 before:transition-transform checked:before:translate-x-5 before:shadow-sm">
                    </label>
                </div>
                <div class="space-y-6">
                    <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'ABOUT TITLE','name' => 'about_title']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'ABOUT TITLE','name' => 'about_title']); ?>
                        <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'about_title','value' => ''.e($settings->about_title).'','placeholder' => 'Tentang Eugine Media Group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'about_title','value' => ''.e($settings->about_title).'','placeholder' => 'Tentang Eugine Media Group']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'ABOUT DESCRIPTION','name' => 'about_description']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'ABOUT DESCRIPTION','name' => 'about_description']); ?>
                        <textarea name="about_description" rows="4" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-2xl py-3 px-5 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-extrabold text-[11px]  tracking-tight shadow-inner/soft resize-none"><?php echo e($settings->about_description); ?></textarea>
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
                <i data-lucide="building" class="absolute -right-10 -bottom-10 w-36 h-36 text-blue-500 opacity-[0.02] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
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

        
        
        
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group']); ?>
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading tracking-tight  flex items-center gap-3">
                    <i data-lucide="phone" class="w-5 h-5 text-violet-500"></i> CONTACT SECTION
                </h3>
                <label class="flex items-center gap-3 cursor-pointer">
                    <span class="text-[9px] font-montserrat font-black text-slate-400  tracking-widest">Visible</span>
                    <input type="checkbox" name="visibility_contact" value="1" <?php echo e(($settings->section_visibility['contact'] ?? true) ? 'checked' : ''); ?>

                        class="w-10 h-5 rounded-full appearance-none bg-slate-200 checked:bg-brand-indigo transition-colors cursor-pointer relative
                        before:content-[''] before:absolute before:w-4 before:h-4 before:rounded-full before:bg-white before:top-0.5 before:left-0.5 before:transition-transform checked:before:translate-x-5 before:shadow-sm">
                </label>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'ALAMAT','name' => 'contact_address']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'ALAMAT','name' => 'contact_address']); ?>
                    <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'contact_address','value' => ''.e($settings->contact_address).'','placeholder' => 'Jl. Example No. 123, Kota']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'contact_address','value' => ''.e($settings->contact_address).'','placeholder' => 'Jl. Example No. 123, Kota']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'TELEPON','name' => 'contact_phone']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'TELEPON','name' => 'contact_phone']); ?>
                    <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'contact_phone','value' => ''.e($settings->contact_phone).'','placeholder' => '021-1234567']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'contact_phone','value' => ''.e($settings->contact_phone).'','placeholder' => '021-1234567']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'EMAIL','name' => 'contact_email']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'EMAIL','name' => 'contact_email']); ?>
                    <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'contact_email','value' => ''.e($settings->contact_email).'','placeholder' => 'info@euginemediagroup.com']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'contact_email','value' => ''.e($settings->contact_email).'','placeholder' => 'info@euginemediagroup.com']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'WHATSAPP','name' => 'contact_whatsapp']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'WHATSAPP','name' => 'contact_whatsapp']); ?>
                    <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'contact_whatsapp','value' => ''.e($settings->contact_whatsapp).'','placeholder' => '6281234567890']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'contact_whatsapp','value' => ''.e($settings->contact_whatsapp).'','placeholder' => '6281234567890']); ?>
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
            <i data-lucide="at-sign" class="absolute -right-10 -bottom-10 w-36 h-36 text-violet-500 opacity-[0.02] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group','xData' => '{ testimonials: '.e(json_encode($settings->testimonials)).' }']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group','x-data' => '{ testimonials: '.e(json_encode($settings->testimonials)).' }']); ?>
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading tracking-tight  flex items-center gap-3">
                    <i data-lucide="message-square-quote" class="w-5 h-5 text-warning-amber"></i> TESTIMONIALS
                    <span class="text-[10px] font-montserrat font-bold text-slate-400 normal-case" x-text="'(' + testimonials.length + ' items)'"></span>
                </h3>
                <div class="flex items-center gap-3">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <span class="text-[9px] font-montserrat font-black text-slate-400  tracking-widest">Visible</span>
                        <input type="checkbox" name="visibility_testimonials" value="1" <?php echo e(($settings->section_visibility['testimonials'] ?? true) ? 'checked' : ''); ?>

                            class="w-10 h-5 rounded-full appearance-none bg-slate-200 checked:bg-brand-indigo transition-colors cursor-pointer relative
                            before:content-[''] before:absolute before:w-4 before:h-4 before:rounded-full before:bg-white before:top-0.5 before:left-0.5 before:transition-transform checked:before:translate-x-5 before:shadow-sm">
                    </label>
                </div>
            </div>

            <div class="space-y-4">
                <template x-for="(item, index) in testimonials" :key="index">
                    <div class="p-5 bg-white border border-slate-200/60 rounded-[2rem] shadow-sm">
                        <div class="flex items-start gap-4">
                            <template x-if="item.name">
                                <div class="w-10 h-10 bg-brand-indigo/10 rounded-xl flex items-center justify-center text-brand-indigo font-montserrat font-black text-[11px] shrink-0" x-text="item.name.split(' ').map(n => n[0]).join('')"></div>
                            </template>
                            <div class="flex-1 grid grid-cols-1 lg:grid-cols-3 gap-3">
                                <div>
                                    <label class="text-[8px] font-montserrat font-black text-slate-400  tracking-widest block mb-1">Nama</label>
                                    <input type="text" :name="'testimonials[name][' + index + ']'" x-model="item.name" 
                                        class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-2 px-3 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-extrabold text-[11px]  tracking-tight">
                                </div>
                                <div>
                                    <label class="text-[8px] font-montserrat font-black text-slate-400  tracking-widest block mb-1">Paket / Layanan</label>
                                    <div class="space-y-2">
                                        <select x-model="item.packageName" :name="'testimonials[packageName][' + index + ']'"
                                            class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-2 px-3 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-extrabold text-[11px]  tracking-tight">
                                            <option value="">-- Tanpa Paket --</option>
                                            <?php $__currentLoopData = $availablePackages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pkg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($pkg->name); ?>"><?php echo e($pkg->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <option value="custom">-- Input Manual --</option>
                                        </select>
                                        <template x-if="item.packageName === 'custom'">
                                            <input type="text" x-model="item.customPackage" :name="'testimonials[customPackage][' + index + ']'" placeholder="Misal: Pembelian PC Desktop"
                                                class="w-full bg-white border-2 border-brand-indigo/20 text-saas-text-heading rounded-xl py-2 px-3 outline-none focus:border-brand-indigo transition-all font-montserrat font-extrabold text-[11px]  tracking-tight">
                                        </template>
                                    </div>
                                </div>
                                <div class="flex items-end">
                                    <button type="button" @click="testimonials.splice(index, 1)" class="px-4 h-9 bg-red-50 text-red-500 border border-red-200 font-montserrat font-black text-[8px]  tracking-widest rounded-xl hover:bg-red-100 transition-all flex items-center gap-1.5">
                                        <i data-lucide="trash-2" class="w-3 h-3"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 ml-14">
                            <label class="text-[8px] font-montserrat font-black text-slate-400  tracking-widest block mb-1">Quote</label>
                            <textarea :name="'testimonials[quote][' + index + ']'" x-model="item.quote" rows="2"
                                class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-2 px-3 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-extrabold text-[10px] tracking-tight resize-none"></textarea>
                        </div>
                    </div>
                </template>
            </div>

            <button type="button" @click="testimonials.push({ name: '', packageName: '', customPackage: '', quote: '' })"
                class="mt-4 w-full py-3 border-2 border-dashed border-slate-300 rounded-[2rem] text-slate-400 hover:border-brand-indigo hover:text-brand-indigo transition-all font-montserrat font-black text-[10px]  tracking-widest flex items-center justify-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Testimoni
            </button>
            
            <i data-lucide="quote" class="absolute -right-10 -bottom-10 w-36 h-36 text-warning-amber opacity-[0.02] pointer-events-none rotate-12"></i>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'p-8 border-slate-200/60 shadow-layered-indigo/5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-8 border-slate-200/60 shadow-layered-indigo/5']); ?>
            <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading tracking-tight  mb-6 flex items-center gap-3">
                <i data-lucide="toggle-right" class="w-5 h-5 text-slate-500"></i> SECTION TOGGLES
            </h3>
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                <?php
                    $toggleSections = [
                        'logo-carousel' => ['icon' => 'image', 'label' => 'Logo Carousel', 'color' => 'text-pink-500'],
                    ];
                ?>
                <?php $__currentLoopData = $toggleSections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <i data-lucide="<?php echo e($sec['icon']); ?>" class="w-4 h-4 <?php echo e($sec['color']); ?>"></i>
                            <span class="text-[10px] font-montserrat font-black text-saas-text-heading  tracking-widest"><?php echo e($sec['label']); ?></span>
                        </div>
                        <label class="cursor-pointer">
                            <input type="checkbox" name="visibility_<?php echo e(str_replace('-', '_', $key)); ?>" value="1" <?php echo e(($settings->section_visibility[$key] ?? true) ? 'checked' : ''); ?>

                                class="w-10 h-5 rounded-full appearance-none bg-slate-200 checked:bg-brand-indigo transition-colors cursor-pointer relative
                                before:content-[''] before:absolute before:w-4 before:h-4 before:rounded-full before:bg-white before:top-0.5 before:left-0.5 before:transition-transform checked:before:translate-x-5 before:shadow-sm">
                        </label>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
    </form>

    
    <div class="p-8 bg-slate-900 border border-slate-800 rounded-[2.5rem] relative overflow-hidden group shadow-2xl">
        <div class="flex items-start gap-6 relative z-10">
            <div class="w-12 h-12 bg-brand-indigo/10 border border-brand-indigo/20 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm shrink-0">
                <i data-lucide="rocket" class="w-6 h-6"></i>
            </div>
            <div>
                <h4 class="text-[13px] font-montserrat font-black text-white  tracking-tight mb-2">Draft → Preview → Publish</h4>
                <p class="text-[10px] font-montserrat font-bold text-slate-400 leading-relaxed  opacity-80 max-w-2xl">
                    Simpan Draft untuk menyimpan perubahan tanpa mengubah landing page publik. Gunakan Preview untuk melihat hasilnya di tab baru. Klik Publish untuk menerapkan perubahan ke landing page yang dilihat pengunjung.
                </p>
            </div>
            <button type="button" onclick="publishContent()" class="px-8 h-9 bg-brand-indigo text-white font-montserrat font-black text-[9px]  tracking-widest rounded-xl shadow-glow-indigo hover:scale-105 active:scale-95 transition-all flex items-center gap-2">
                <i data-lucide="rocket" class="w-3.5 h-3.5"></i> PUBLISH
            </button>
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-brand-indigo/[0.03] to-transparent animate-shimmer pointer-events-none"></div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // Show Toast on Success
    <?php if(session('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "<?php echo e(session('success')); ?>",
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false,
            background: '#ffffff',
            color: '#1e293b'
        });
    <?php endif; ?>

    let currentUploadType = null;

    function triggerUpload(type) {
        currentUploadType = type;
        document.getElementById('media-uploader').click();
    }

    async function handleFileUpload(input) {
        if (!input.files || !input.files[0]) return;

        const file = input.files[0];
        const formData = new FormData();
        formData.append('image', file);
        formData.append('collection', currentUploadType);
        formData.append('_token', '<?php echo e(csrf_token()); ?>');

        Swal.fire({
            title: 'Uploading...',
            didOpen: () => { Swal.showLoading(); }
        });

        try {
            // Using FETCH for maximum compatibility across environments
            const response = await fetch("<?php echo e(route('admin.settings.homepage.upload')); ?>", {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                }
            });

            const data = await response.json();

            if (data.success) {
                const typeId = currentUploadType.replace('_', '-');
                const previewImg = document.getElementById(`preview-${typeId}`);
                if (previewImg) previewImg.src = data.url;
                
                const hiddenInput = document.getElementById(`input-${typeId}`);
                if (hiddenInput) hiddenInput.value = data.url;

                Swal.fire({ icon: 'success', title: 'Upload Berhasil', timer: 1500, showConfirmButton: false });
            } else {
                throw new Error(data.message || 'Gagal upload');
            }
        } catch (error) {
            console.error(error);
            Swal.fire({ icon: 'error', title: 'Upload Gagal', text: 'Pastikan ukuran file < 2MB dan format gambar benar.' });
        } finally {
            input.value = '';
        }
    }

    function publishContent() {
        Swal.fire({
            title: 'Publish ke Landing Page?',
            text: 'Konten akan langsung tampil di halaman publik.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Publish!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#6366f1',
        }).then((result) => {
            if (result.isConfirmed) {
                const mainForm = document.getElementById('homepage-form');
                const publishInput = document.createElement('input');
                publishInput.type = 'hidden';
                publishInput.name = 'publish_now';
                publishInput.value = '1';
                mainForm.appendChild(publishInput);
                mainForm.submit();
            }
        });
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/settings/homepage.blade.php ENDPATH**/ ?>