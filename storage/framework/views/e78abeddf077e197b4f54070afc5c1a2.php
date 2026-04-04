<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin Hub'); ?> — EugineBill Infrastructure</title>

    <!-- Typography (REVERTED: Plus Jakarta Sans for Headings, Geist for UI & Data) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Geist:wght@100..900&family=Geist+Mono:wght@100..900&display=swap" rel="stylesheet">

    <!-- UI Core -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <?php echo $__env->yieldPushContent('styles'); ?>
    
    <style>
        :root {
            /* HIGH CONTRAST COLORS */
            --saas-slate-muted: #64748b; 
            --saas-slate-dark: #334155;  
            --saas-slate-border: #cbd5e1; 
        }

        body { font-family: 'Geist', sans-serif !important; letter-spacing: -0.01em; }
        .font-headings, .font-title, .font-montserrat, .font-plus-jakarta { font-family: 'Plus Jakarta Sans', sans-serif !important; }
        .font-ui, .font-lexend, .font-outfit, .font-geist { font-family: 'Geist', sans-serif !important; }
        .font-mono, .font-geist-mono, .font-roboto-mono, .font-fira-code { font-family: 'Geist Mono', monospace !important; letter-spacing: -0.05em; }
        
        /* ZERO ITALIC GLOBAL OVERRIDE */
        .italic, i, em { font-style: normal !important; }
        
        /* CONTRAST ENHANCEMENTS */
        .text-slate-400 { color: var(--saas-slate-muted) !important; }
        .text-slate-500 { color: var(--saas-slate-dark) !important; }
        .border-slate-100, .border-slate-200 { border-color: var(--saas-slate-border) !important; }
        .divide-slate-100 > * + * { border-color: var(--saas-slate-border) !important; }

        /* UNIFIED ICON STYLE */
        canvas, svg { stroke-width: 2.5 !important; }
        
        /* LOGO STYLE */
        .brand-logo { letter-spacing: -0.05em; font-weight: 900; }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#f8fafc] text-saas-text-body antialiased selection:bg-brand-indigo/10 selection:text-brand-indigo overflow-x-hidden" 
      x-data="{ sidebarCollapsed: window.innerWidth < 1280, mobileMenuOpen: false }">
    
    <!-- Navigation Sidebar (Desktop Rail) -->
    <aside class="fixed inset-y-0 left-0 z-50 bg-white border-r border-slate-200 transition-all duration-500 ease-in-out hidden lg:flex flex-col group overflow-hidden shadow-layered"
           :class="sidebarCollapsed ? 'w-20' : 'w-72'">
        
        <!-- Brand Header -->
        <div class="h-20 flex items-center px-6 shrink-0 relative overflow-hidden border-b border-slate-50">
            <div class="flex items-center gap-3 relative z-10 w-full transition-all" :class="sidebarCollapsed ? 'justify-center' : ''">
                <div class="w-10 h-10 bg-brand-indigo rounded-xl flex items-center justify-center shadow-glow-indigo shrink-0 transition-transform duration-300" 
                     :class="sidebarCollapsed ? 'scale-110' : ''">
                    <i data-lucide="shield-check" class="w-5 h-5 text-white"></i>
                </div>
                <div class="transition-all duration-300" x-show="!sidebarCollapsed" x-transition:enter="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">
                    <h1 class="text-[17px] font-headings font-extrabold text-saas-text-heading brand-logo">Eugine<span class="text-brand-indigo">Bill</span></h1>
                    <p class="text-[9px] font-bold text-slate-500 tracking-[0.2em] uppercase leading-none mt-1">SaaS Infrastructure</p>
                </div>
            </div>
        </div>

        <!-- Navigation Rail -->
        <nav class="flex-1 px-3 py-6 space-y-6 overflow-y-auto no-scrollbar">
            
            <!-- Group: Operations -->
            <div class="space-y-1">
                <p x-cloak x-show="!sidebarCollapsed" class="px-4 text-[10px] font-bold text-saas-text-muted uppercase tracking-[0.2em] mb-3 opacity-60"><?php echo e(__('messages.nav_operations')); ?></p>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'layout-dashboard','label' => ''.e(__('messages.dashboard')).'','route' => 'admin.dashboard','active' => request()->routeIs('admin.dashboard'),'collapsed' => 'sidebarCollapsed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'layout-dashboard','label' => ''.e(__('messages.dashboard')).'','route' => 'admin.dashboard','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.dashboard')),'collapsed' => 'sidebarCollapsed']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'users','label' => ''.e(__('messages.nav_subscribers')).'','route' => 'admin.customers.index','active' => request()->routeIs('admin.customers.*'),'collapsed' => 'sidebarCollapsed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'users','label' => ''.e(__('messages.nav_subscribers')).'','route' => 'admin.customers.index','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.customers.*')),'collapsed' => 'sidebarCollapsed']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'file-text','label' => ''.e(__('messages.nav_billing')).'','route' => 'admin.invoices.index','active' => request()->routeIs('admin.invoices.*'),'collapsed' => 'sidebarCollapsed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'file-text','label' => ''.e(__('messages.nav_billing')).'','route' => 'admin.invoices.index','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.invoices.*')),'collapsed' => 'sidebarCollapsed']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'package','label' => ''.e(__('messages.nav_packages')).'','route' => 'admin.packages.index','active' => request()->routeIs('admin.packages.*'),'collapsed' => 'sidebarCollapsed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'package','label' => ''.e(__('messages.nav_packages')).'','route' => 'admin.packages.index','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.packages.*')),'collapsed' => 'sidebarCollapsed']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'megaphone','label' => 'Marketing & UTM','route' => 'admin.marketing.dashboard','active' => request()->routeIs('admin.marketing.*'),'collapsed' => 'sidebarCollapsed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'megaphone','label' => 'Marketing & UTM','route' => 'admin.marketing.dashboard','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.marketing.*')),'collapsed' => 'sidebarCollapsed']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
            </div>

            <!-- Group: Infrastructure -->
            <div class="space-y-1">
                <p x-cloak x-show="!sidebarCollapsed" class="px-4 text-[10px] font-bold text-saas-text-muted uppercase tracking-[0.2em] mb-3 opacity-60"><?php echo e(__('messages.nav_infrastructure')); ?></p>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'router','label' => ''.e(__('messages.nav_mikrotik')).'','route' => 'admin.mikrotik.index','active' => request()->routeIs('admin.mikrotik.*'),'collapsed' => 'sidebarCollapsed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'router','label' => ''.e(__('messages.nav_mikrotik')).'','route' => 'admin.mikrotik.index','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.mikrotik.*')),'collapsed' => 'sidebarCollapsed']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'network','label' => ''.e(__('messages.nav_olt_onu')).'','route' => 'admin.olt.index','active' => request()->routeIs('admin.olt.*'),'collapsed' => 'sidebarCollapsed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'network','label' => ''.e(__('messages.nav_olt_onu')).'','route' => 'admin.olt.index','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.olt.*')),'collapsed' => 'sidebarCollapsed']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'box','label' => ''.e(__('messages.nav_odp') ?? 'ODP Management').'','route' => 'admin.network.odps.index','active' => request()->routeIs('admin.network.odps.*'),'collapsed' => 'sidebarCollapsed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'box','label' => ''.e(__('messages.nav_odp') ?? 'ODP Management').'','route' => 'admin.network.odps.index','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.network.odps.*')),'collapsed' => 'sidebarCollapsed']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'map','label' => ''.e(__('messages.nav_map') ?? 'Network Map').'','route' => 'admin.network.map','active' => request()->routeIs('admin.network.map'),'collapsed' => 'sidebarCollapsed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'map','label' => ''.e(__('messages.nav_map') ?? 'Network Map').'','route' => 'admin.network.map','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.network.map')),'collapsed' => 'sidebarCollapsed']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'database','label' => ''.e(__('messages.nav_radius')).'','route' => 'admin.radius.index','active' => request()->routeIs('admin.radius.*'),'collapsed' => 'sidebarCollapsed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'database','label' => ''.e(__('messages.nav_radius')).'','route' => 'admin.radius.index','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.radius.*')),'collapsed' => 'sidebarCollapsed']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
            </div>

            <!-- Group: System -->
            <div class="space-y-1">
                <p x-cloak x-show="!sidebarCollapsed" class="px-4 text-[10px] font-bold text-saas-text-muted uppercase tracking-[0.2em] mb-3 opacity-60"><?php echo e(__('messages.nav_system')); ?></p>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'layout-template','label' => 'Konten Beranda','route' => 'admin.settings.homepage','active' => request()->routeIs('admin.settings.homepage'),'collapsed' => 'sidebarCollapsed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'layout-template','label' => 'Konten Beranda','route' => 'admin.settings.homepage','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.settings.homepage')),'collapsed' => 'sidebarCollapsed']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'settings-2','label' => ''.e(__('messages.nav_integrations')).'','route' => 'admin.settings.integrations','active' => request()->routeIs('admin.settings.integrations'),'collapsed' => 'sidebarCollapsed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'settings-2','label' => ''.e(__('messages.nav_integrations')).'','route' => 'admin.settings.integrations','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.settings.integrations')),'collapsed' => 'sidebarCollapsed']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'shield-alert','label' => ''.e(__('messages.nav_security')).'','route' => 'admin.settings','active' => request()->routeIs('admin.settings'),'collapsed' => 'sidebarCollapsed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'shield-alert','label' => ''.e(__('messages.nav_security')).'','route' => 'admin.settings','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.settings')),'collapsed' => 'sidebarCollapsed']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
            </div>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 bg-slate-50/80 border-t border-slate-100 shrink-0">
            <div class="flex items-center gap-3 p-2 rounded-xl bg-white shadow-sm ring-1 ring-slate-200 group relative transition-all duration-300"
                 :class="sidebarCollapsed ? 'justify-center p-0 h-12 w-12 mx-auto' : ''">
                <!-- User Avatar -->
                <div class="w-8 h-8 rounded-lg bg-brand-indigo/10 flex items-center justify-center shrink-0 border border-brand-indigo/10 shadow-sm relative group">
                    <span class="text-[11px] font-bold text-brand-indigo uppercase">
                         <?php echo e(substr(auth()->user()->username ?? 'A', 0, 1)); ?>

                    </span>
                    <!-- Online indicator -->
                    <div class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 bg-success-emerald border-2 border-white rounded-full"></div>
                </div>

                <div x-show="!sidebarCollapsed" x-cloak class="flex-1 overflow-hidden">
                    <p class="text-[12px] font-bold text-saas-text-heading truncate leading-none mb-1">
                        <?php echo e(auth()->user()->username ?? 'Admin'); ?>

                    </p>
                    <p class="text-[9px] font-bold text-saas-text-muted uppercase tracking-wider leading-none">Super Administrator</p>
                </div>

                <form action="<?php echo e(route('admin.logout')); ?>" method="POST" id="logout-form" class="hidden"><?php echo csrf_field(); ?></form>
                <button type="button" 
                        @click="$dispatch('open-confirm', { 
                            title: '<?php echo e(__('messages.logout_confirm_title')); ?>', 
                            message: '<?php echo e(__('messages.logout_confirm_msg')); ?>',
                            variant: 'danger',
                            confirmText: '<?php echo e(__('messages.logout_btn')); ?>',
                            onConfirm: () => document.getElementById('logout-form').submit()
                        })"
                        x-show="!sidebarCollapsed" x-cloak class="p-1.5 text-slate-400 hover:text-danger-rose transition-colors duration-200">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                </button>
            </div>
            
            <!-- Collapse Trigger -->
            <button @click="sidebarCollapsed = !sidebarCollapsed" 
                    class="mt-4 w-full flex items-center justify-center p-2 rounded-lg text-slate-400 hover:text-brand-indigo hover:bg-white transition-all shadow-sm border border-transparent hover:border-slate-100">
                <i data-lucide="chevron-left" class="w-4 h-4 transition-transform duration-500" :class="sidebarCollapsed ? 'rotate-180' : ''"></i>
            </button>
        </div>
    </aside>

    <!-- Main Content wrapper -->
    <main class="transition-all duration-500 ease-in-out <?php if(View::hasSection('full-height')): ?> h-screen overflow-hidden flex flex-col <?php else: ?> min-h-screen <?php endif; ?>"
          :class="sidebarCollapsed ? 'lg:pl-20' : 'lg:pl-72'">
        
        <!-- Global Topbar (Premium Glass) -->
        <header class="sticky top-0 z-40 h-20 bg-white/60 backdrop-blur-3xl border-b border-slate-200/80 px-8 flex items-center justify-between shadow-soft">
            <div class="flex items-center gap-5">
                <!-- Mobile Menu Trigger -->
                <button @click="mobileMenuOpen = true" class="lg:hidden p-2.5 bg-slate-100 rounded-xl text-saas-text-muted hover:bg-slate-200 transition-all">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <!-- Breadcrumb Title System (Conditional: Root Pages Only) -->
                <?php if(View::hasSection('page-title-prefix')): ?>
                <div class="hidden sm:flex items-center gap-3 animate-in fade-in slide-in-from-left-4 duration-500">
                    <div class="flex items-center gap-2 px-3 py-1 bg-slate-100/50 rounded-lg border border-slate-200/40">
                         <i data-lucide="layout" class="w-3.5 h-3.5 text-slate-400"></i>
                         <span class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Admin</span>
                    </div>
                    <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300"></i>
                    <div class="flex items-center gap-1.5">
                        <h2 class="text-[17px] font-headings font-black text-slate-900 tracking-tight uppercase leading-none">
                            <?php echo $__env->yieldContent('page-title-prefix'); ?>
                        </h2>
                        <h2 class="text-[17px] font-headings font-black text-brand-indigo tracking-tight uppercase leading-none">
                            <?php echo $__env->yieldContent('page-title-suffix'); ?>
                        </h2>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="flex-1 max-w-xl px-12 hidden lg:block">
                <div class="flex items-center gap-4">
                    <button @click="$dispatch('toggle-command-palette')" 
                            class="w-full flex items-center justify-between bg-slate-100/80 hover:bg-white hover:ring-4 hover:ring-brand-indigo/10 border border-slate-200/60 rounded-xl px-4 py-2.5 transition-all group">
                        <div class="flex items-center gap-3">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 group-hover:text-brand-indigo transition-colors"></i>
                            <span class="text-[13px] font-bold text-slate-400 group-hover:text-slate-900 transition-colors"><?php echo e(__('messages.omni_search')); ?></span>
                        </div>
                        <kbd class="px-2 py-0.5 bg-white shadow-xs border border-slate-200 rounded-lg text-[10px] font-bold text-slate-400 group-hover:text-brand-indigo transition-all">⌘K</kbd>
                    </button>

                    <!-- Language Switcher (Premium Pill) -->
                    <div class="flex items-center bg-slate-100/80 p-1 rounded-xl border border-slate-200/50">
                        <a href="<?php echo e(route('language.switch', 'id')); ?>" 
                           class="px-3 py-1.5 rounded-lg text-[10px] font-black tracking-tighter transition-all <?php echo e(App::getLocale() == 'id' ? 'bg-white text-brand-indigo shadow-sm ring-1 ring-slate-200' : 'text-slate-400 hover:text-slate-600'); ?>">ID</a>
                        <a href="<?php echo e(route('language.switch', 'en')); ?>" 
                           class="px-3 py-1.5 rounded-lg text-[10px] font-black tracking-tighter transition-all <?php echo e(App::getLocale() == 'en' ? 'bg-white text-brand-indigo shadow-sm ring-1 ring-slate-200' : 'text-slate-400 hover:text-slate-600'); ?>">EN</a>
                    </div>
                </div>
            </div>

            <!-- 3. Right: Control Hub -->
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <!-- Notifications -->
                    <button class="w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 hover:text-brand-indigo hover:bg-brand-indigo/5 transition-all relative">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                        <span class="absolute top-2.5 right-3 w-1.5 h-1.5 bg-danger-rose rounded-full ring-2 ring-white"></span>
                    </button>
                    
                    <div class="w-[1px] h-6 bg-slate-200 mx-2"></div>
                    
                    <!-- Quick Profile -->
                    <div class="flex items-center gap-3 group cursor-pointer">
                        <div class="text-right hidden xl:block">
                             <p class="text-[11px] font-headings font-black text-slate-900 group-hover:text-brand-indigo transition-colors leading-none mb-1"><?php echo e(auth()->user()->username ?? 'ADMIN'); ?></p>
                             <p class="text-[8px] font-bold text-slate-500 uppercase tracking-widest">Active Node</p>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-slate-100 p-0.5 border border-slate-200 shadow-sm transition-transform group-hover:scale-105 group-hover:ring-4 group-hover:ring-brand-indigo/10 overflow-hidden">
                             <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(auth()->user()->username ?? 'A')); ?>&background=f8fafc&color=4F46E5&size=100&bold=true" class="w-full h-full object-cover rounded-lg">
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Sub-Header Utility (Stats & Context Actions) - FIXED UNIFIED FEEL -->
        <?php if(View::hasSection('topbar-stats') || View::hasSection('topbar-actions')): ?>
        <div class="sticky top-20 z-30 h-14 bg-white/40 backdrop-blur-xl border-b border-slate-200/80 px-8 flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-8 overflow-x-auto no-scrollbar scroll-smooth pr-4">
                <?php echo $__env->yieldContent('topbar-stats'); ?>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <?php echo $__env->yieldContent('topbar-actions'); ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Main Content Viewport -->
        <main class="animate-in fade-in duration-1000 <?php if(View::hasSection('full-height')): ?> flex-1 overflow-hidden flex flex-col <?php else: ?> p-8 lg:p-12 <?php endif; ?> <?php echo $__env->yieldContent('content-class'); ?>">
            <?php echo $__env->yieldContent('content'); ?>
            <?php echo $__env->yieldContent('admin-content'); ?> <!-- Support legacy yield if any -->
        </main>
    </main>

    <!-- Global Component Hub -->
    <?php if (isset($component)) { $__componentOriginal1dddaba090c1b2de292a426007329f07 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1dddaba090c1b2de292a426007329f07 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.confirm-dialog','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.confirm-dialog'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1dddaba090c1b2de292a426007329f07)): ?>
<?php $attributes = $__attributesOriginal1dddaba090c1b2de292a426007329f07; ?>
<?php unset($__attributesOriginal1dddaba090c1b2de292a426007329f07); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1dddaba090c1b2de292a426007329f07)): ?>
<?php $component = $__componentOriginal1dddaba090c1b2de292a426007329f07; ?>
<?php unset($__componentOriginal1dddaba090c1b2de292a426007329f07); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginald93cb11a72c045cdaddc9e448b1c9b44 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald93cb11a72c045cdaddc9e448b1c9b44 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.toast','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.toast'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald93cb11a72c045cdaddc9e448b1c9b44)): ?>
<?php $attributes = $__attributesOriginald93cb11a72c045cdaddc9e448b1c9b44; ?>
<?php unset($__attributesOriginald93cb11a72c045cdaddc9e448b1c9b44); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald93cb11a72c045cdaddc9e448b1c9b44)): ?>
<?php $component = $__componentOriginald93cb11a72c045cdaddc9e448b1c9b44; ?>
<?php unset($__componentOriginald93cb11a72c045cdaddc9e448b1c9b44); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalf8c978e234b489383ec499b9463a51dc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8c978e234b489383ec499b9463a51dc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.command-palette','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.command-palette'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8c978e234b489383ec499b9463a51dc)): ?>
<?php $attributes = $__attributesOriginalf8c978e234b489383ec499b9463a51dc; ?>
<?php unset($__attributesOriginalf8c978e234b489383ec499b9463a51dc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8c978e234b489383ec499b9463a51dc)): ?>
<?php $component = $__componentOriginalf8c978e234b489383ec499b9463a51dc; ?>
<?php unset($__componentOriginalf8c978e234b489383ec499b9463a51dc); ?>
<?php endif; ?>

    <!-- Mobile Navigation Menu -->
    <div x-show="mobileMenuOpen" 
         x-cloak
         class="fixed inset-0 z-[100] lg:hidden">
        
        <!-- Backdrop -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileMenuOpen = false"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-md"></div>
        
        <!-- Sidebar Drawer -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="ease-out duration-500"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="ease-in duration-300"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="relative w-full max-w-xs h-full bg-white shadow-layered flex flex-col p-8">
             
             <div class="flex items-center justify-between mb-12">
                <div>
                    <h1 class="text-xl font-headings font-extrabold text-saas-text-heading tracking-tight">Eugine<span class="text-brand-indigo">Bill</span></h1>
                    <p class="text-[9px] font-bold text-saas-text-muted uppercase tracking-widest mt-1">Management Mobile Hub</p>
                </div>
                <button @click="mobileMenuOpen = false" class="p-3 bg-slate-100 rounded-xl text-slate-500">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
             </div>

             <div class="flex-1 space-y-2 overflow-y-auto no-scrollbar">
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'layout-dashboard','label' => ''.e(__('messages.dashboard')).'','route' => 'admin.dashboard','active' => request()->routeIs('admin.dashboard'),'collapsed' => 'false']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'layout-dashboard','label' => ''.e(__('messages.dashboard')).'','route' => 'admin.dashboard','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.dashboard')),'collapsed' => 'false']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'users','label' => ''.e(__('messages.nav_subscribers')).'','route' => 'admin.customers.index','active' => request()->routeIs('admin.customers.*'),'collapsed' => 'false']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'users','label' => ''.e(__('messages.nav_subscribers')).'','route' => 'admin.customers.index','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.customers.*')),'collapsed' => 'false']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'file-text','label' => ''.e(__('messages.nav_billing')).'','route' => 'admin.invoices.index','active' => request()->routeIs('admin.invoices.*'),'collapsed' => 'false']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'file-text','label' => ''.e(__('messages.nav_billing')).'','route' => 'admin.invoices.index','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.invoices.*')),'collapsed' => 'false']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'router','label' => ''.e(__('messages.nav_mikrotik')).'','route' => 'admin.mikrotik.index','active' => request()->routeIs('admin.mikrotik.*'),'collapsed' => 'false']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'router','label' => ''.e(__('messages.nav_mikrotik')).'','route' => 'admin.mikrotik.index','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.mikrotik.*')),'collapsed' => 'false']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['icon' => 'settings-2','label' => ''.e(__('messages.nav_integrations')).'','route' => 'admin.settings.integrations','active' => request()->routeIs('admin.settings.integrations'),'collapsed' => 'false']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'settings-2','label' => ''.e(__('messages.nav_integrations')).'','route' => 'admin.settings.integrations','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('admin.settings.integrations')),'collapsed' => 'false']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $attributes = $__attributesOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__attributesOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab59b7d39682146ae990242dc67cca5a)): ?>
<?php $component = $__componentOriginalab59b7d39682146ae990242dc67cca5a; ?>
<?php unset($__componentOriginalab59b7d39682146ae990242dc67cca5a); ?>
<?php endif; ?>
             </div>

             <div class="mt-auto pt-8 border-t border-slate-100">
                <button @click="document.getElementById('logout-form').submit()" 
                        class="w-full flex items-center justify-center p-4 bg-danger-rose/10 text-danger-rose rounded-2xl font-outfit font-bold uppercase tracking-widest text-[11px]">
                    Tutup Sesi
                </button>
             </div>
        </div>
    </div>

    <!-- Global Loading Overlay (Hardened Safety) -->
    <div x-cloak
         x-data="{ 
            loading: false,
            timeout: null,
            show() {
                this.loading = true;
                if(this.timeout) clearTimeout(this.timeout);
                this.timeout = setTimeout(() => { this.hide(); }, 6000); // 6s Final Safety Kill
            },
            hide() {
                this.loading = false;
                if(this.timeout) clearTimeout(this.timeout);
            }
         }" 
         @app:show-loading.window="show()" 
         @app:hide-loading.window="hide()"
         @turbo:load.window="hide()"
         x-show="loading"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[10000] bg-slate-900/60 backdrop-blur-md flex items-center justify-center p-4 xl:pl-64"
         :class="loading ? 'pointer-events-auto' : 'pointer-events-none'">
         
         <div class="bg-white/95 p-12 rounded-[2.5rem] shadow-premium flex flex-col items-center gap-8 min-w-[320px] border border-white/20 relative animate-in fade-in zoom-in duration-300">
             <!-- Manual Emergency Kill -->
             <button @click="hide()" class="absolute -top-3 -right-3 w-10 h-10 bg-slate-900 text-white rounded-full flex items-center justify-center shadow-xl hover:bg-black transition-all group">
                 <i data-lucide="x" class="w-5 h-5 transition-transform group-hover:rotate-90"></i>
             </button>

             <div class="relative">
                 <div class="absolute inset-0 bg-brand-indigo/20 blur-2xl rounded-full scale-150 animate-pulse"></div>
                 <?php if (isset($component)) { $__componentOriginal24d1de566416065b996a1efd3c4678c6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal24d1de566416065b996a1efd3c4678c6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.loading-spinner','data' => ['size' => 'xl','color' => 'brand-indigo','class' => 'relative z-10']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.loading-spinner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['size' => 'xl','color' => 'brand-indigo','class' => 'relative z-10']); ?>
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
             </div>

             <div class="text-center space-y-3">
                 <p class="text-[13px] font-headings font-black text-brand-indigo uppercase tracking-[0.3em] animate-pulse">Processing Infrastructure</p>
                 <div class="flex items-center justify-center gap-2">
                     <span class="w-1.5 h-1.5 rounded-full bg-success-emerald animate-bounce"></span>
                     <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Optimizing Node Geometry</p>
                 </div>
             </div>
         </div>
    </div>
    <?php echo $__env->yieldPushContent('modals'); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => { if (typeof lucide !== 'undefined') lucide.createIcons({ strokeWidth: 2.5 }); });
        document.addEventListener('turbo:load', () => { if (typeof lucide !== 'undefined') lucide.createIcons({ strokeWidth: 2.5 }); });

        // Global Session Toasts
        <?php if(session('success')): ?>
            setTimeout(() => {
                window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', title: 'Berhasil', message: '<?php echo addslashes(session('success')); ?>' } }));
            }, 500);
        <?php endif; ?>
        <?php if(session('error')): ?>
            setTimeout(() => {
                window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'danger', title: 'Gagal', message: '<?php echo addslashes(session('error')); ?>' } }));
            }, 500);
        <?php endif; ?>
        <?php if($errors->any()): ?>
            setTimeout(() => {
                window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'danger', title: 'Validasi Gagal', message: 'Terdapat kesalahan pada formulir, silakan periksa kembali input Anda.' } }));
            }, 500);
        <?php endif; ?>

        window.copyToClipboard = function(text, label = 'Data') {
            if (!text) return;
            
            const triggerToast = (msg, type = 'success') => {
                window.dispatchEvent(new CustomEvent('toast', { 
                    detail: { 
                        title: 'Clipboard',
                        message: msg, 
                        type: type 
                    } 
                }));
            };

            // Modern API with strict secure context & existence check
            if (window.isSecureContext && navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                navigator.clipboard.writeText(text).then(() => {
                    triggerToast(`${label} copied to clipboard`);
                }).catch(err => {
                    console.error('Async Copy Error:', err);
                    fallbackCopy(text, label);
                });
            } else {
                fallbackCopy(text, label);
            }

            function fallbackCopy(text, label) {
                try {
                    const textArea = document.createElement("textarea");
                    textArea.value = text;
                    textArea.style.position = "fixed";
                    textArea.style.left = "-9999px";
                    textArea.style.top = "0";
                    document.body.appendChild(textArea);
                    textArea.focus();
                    textArea.select();
                    const successful = document.execCommand('copy');
                    document.body.removeChild(textArea);
                    
                    if (successful) {
                        triggerToast(`${label} copied to clipboard`);
                    } else {
                        triggerToast('Unable to copy data', 'danger');
                    }
                } catch (err) {
                    console.error('Fallback Copy Error:', err);
                    triggerToast('Copy failed', 'danger');
                }
            }
        };
    </script>
</body>
</html>
<?php /**PATH /var/www/resources/views/layouts/enterprise/admin.blade.php ENDPATH**/ ?>