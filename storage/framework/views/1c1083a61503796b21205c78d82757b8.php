<?php $__env->startSection('content'); ?>
<div class="flex min-h-screen bg-slate-50 text-saas-text-body font-plus-jakarta selection:bg-brand-indigo/10 selection:text-brand-indigo">
    <!-- Desktop Side Navigation Rail — Eugine Light -->
    <aside class="hidden lg:flex flex-col w-28 bg-white border-r border-slate-200/60 py-12 items-center justify-between sticky top-0 h-screen shadow-sm group/sidebar">
        <div class="flex flex-col items-center gap-14">
            <!-- Brand Hub -->
            <div class="w-14 h-14 rounded-[1.5rem] bg-brand-indigo flex items-center justify-center shadow-layered-indigo group hover:rotate-6 transition-all duration-500 scale-110">
                <i data-lucide="wrench" class="w-7 h-7 text-white"></i>
            </div>
            
            <nav class="flex flex-col gap-8">
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['route' => 'technician.dashboard','icon' => 'layout-dashboard','label' => 'COMMAND','active' => request()->routeIs('technician.dashboard')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'technician.dashboard','icon' => 'layout-dashboard','label' => 'COMMAND','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('technician.dashboard'))]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['route' => 'technician.installations','icon' => 'user-plus','label' => 'PROVISION','active' => request()->routeIs('technician.installations')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'technician.installations','icon' => 'user-plus','label' => 'PROVISION','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('technician.installations'))]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['route' => 'technician.repairs','icon' => 'activity','label' => 'TRIAGE','active' => request()->routeIs('technician.repairs')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'technician.repairs','icon' => 'activity','label' => 'TRIAGE','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('technician.repairs'))]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['route' => 'technician.tasks','icon' => 'clipboard-list','label' => 'MATRIX','active' => request()->routeIs('technician.tasks')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'technician.tasks','icon' => 'clipboard-list','label' => 'MATRIX','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('technician.tasks'))]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['route' => 'technician.map','icon' => 'map','label' => 'GNSS_MAP','active' => request()->routeIs('technician.map')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'technician.map','icon' => 'map','label' => 'GNSS_MAP','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('technician.map'))]); ?>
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
            </nav>
        </div>

        <div class="flex flex-col gap-8 items-center">
            <a href="<?php echo e(route('technician.profile')); ?>" 
               class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-300 group relative <?php echo e(request()->routeIs('technician.profile') ? 'bg-brand-indigo/10 text-brand-indigo' : 'text-slate-400 hover:text-brand-indigo hover:bg-slate-50'); ?>">
                <i data-lucide="user-cog" class="w-5 h-5"></i>
            </a>
            
            <form action="<?php echo e(route('technician.logout')); ?>" method="POST" class="opacity-40 hover:opacity-100 transition-opacity">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-12 h-12 rounded-2xl flex items-center justify-center text-danger-rose hover:bg-danger-rose/5 transition-all">
                    <i data-lucide="power" class="w-5 h-5"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-grow flex flex-col min-w-0 pb-24 lg:pb-0">
        <!-- Top Tactical Header -->
        <header class="h-20 lg:h-24 bg-white/80 backdrop-blur-xl flex items-center justify-between px-8 lg:px-14 sticky top-0 z-40 border-b border-slate-200/60 shadow-sm">
            <!-- Mobile Brand Pulse -->
            <div class="flex items-center gap-5 lg:hidden">
                <div class="w-12 h-12 rounded-2xl bg-brand-indigo flex items-center justify-center shadow-layered-indigo">
                    <i data-lucide="wrench" class="w-6 h-6 text-white"></i>
                </div>
                <div class="flex flex-col leading-none">
                    <span class="text-[13px] font-plus-jakarta font-black uppercase tracking-tighter text-saas-text-heading">FIELD<span class="text-brand-indigo">_OPS</span></span>
                    <span class="text-[9px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-1">Technician_Node</span>
                </div>
            </div>
            
            <!-- Desktop Strategic Title -->
            <div class="hidden lg:block">
                <div class="flex items-center gap-4 py-2 px-4 bg-slate-50 border border-slate-200 rounded-full">
                    <div class="w-2.5 h-2.5 bg-success-emerald rounded-full animate-pulse shadow-glow-emerald"></div>
                    <span class="text-[10px] font-montserrat font-black text-slate-500 uppercase tracking-[0.2em] leading-none"><?php echo $__env->yieldContent('page-title', 'Operation Center'); ?> — Synchronized</span>
                </div>
            </div>

            <!-- Global Strategic Actions -->
            <div class="flex items-center gap-6">
                <!-- Unit Search Diagnostic Tool -->
                <button class="hidden md:flex items-center gap-4 px-6 py-3.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-2xl hover:bg-brand-indigo/10 transition-all group">
                    <i data-lucide="scan-eye" class="w-4.5 h-4.5 text-brand-indigo group-hover:scale-110 transition-transform duration-300"></i>
                    <span class="text-[10px] font-montserrat font-black uppercase tracking-widest text-brand-indigo leading-none">Diagnostic_Search</span>
                </button>

                <!-- Profile Node -->
                <div class="flex items-center gap-5 pl-8 border-l border-slate-100">
                    <div class="text-right hidden lg:block leading-none">
                        <p class="text-[11px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight"><?php echo e(auth()->user()->name ?? 'Op_Agent'); ?></p>
                        <p class="text-[9px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-2 leading-none">TECH_LVL_1</p>
                    </div>
                    <div class="h-12 w-12 rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm p-1">
                        <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(auth()->user()->name ?? 'Tech')); ?>&background=f8fafc&color=4f46e5&bold=true&rounded=true" 
                             class="w-full h-full rounded-xl object-cover" alt="Node Avatar">
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Strategic Content -->
        <div class="p-6 lg:p-14 max-w-[1600px] mx-auto w-full">
            <?php echo $__env->yieldContent('technician-content'); ?>
        </div>
    </main>

    <!-- Mobile Tactical Bottom Navigation -->
    <nav class="lg:hidden fixed bottom-8 left-8 right-8 h-20 bg-white/95 backdrop-blur-2xl border border-slate-200/60 rounded-[2.5rem] flex items-center justify-around px-4 z-50 shadow-premium">
        <?php if (isset($component)) { $__componentOriginal7850e3086fcc84a8962f38e28a65d780 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7850e3086fcc84a8962f38e28a65d780 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.mobile-nav-item','data' => ['icon' => 'layout-dashboard','label' => 'CMD','active' => ''.e(request()->routeIs('technician.dashboard')).'','url' => ''.e(route('technician.dashboard')).'','class' => 'scale-90']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('mobile-nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'layout-dashboard','label' => 'CMD','active' => ''.e(request()->routeIs('technician.dashboard')).'','url' => ''.e(route('technician.dashboard')).'','class' => 'scale-90']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7850e3086fcc84a8962f38e28a65d780)): ?>
<?php $attributes = $__attributesOriginal7850e3086fcc84a8962f38e28a65d780; ?>
<?php unset($__attributesOriginal7850e3086fcc84a8962f38e28a65d780); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7850e3086fcc84a8962f38e28a65d780)): ?>
<?php $component = $__componentOriginal7850e3086fcc84a8962f38e28a65d780; ?>
<?php unset($__componentOriginal7850e3086fcc84a8962f38e28a65d780); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal7850e3086fcc84a8962f38e28a65d780 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7850e3086fcc84a8962f38e28a65d780 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.mobile-nav-item','data' => ['icon' => 'user-plus','label' => 'OPS','active' => ''.e(request()->routeIs('technician.installations')).'','url' => ''.e(route('technician.installations')).'','class' => 'scale-90']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('mobile-nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'user-plus','label' => 'OPS','active' => ''.e(request()->routeIs('technician.installations')).'','url' => ''.e(route('technician.installations')).'','class' => 'scale-90']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7850e3086fcc84a8962f38e28a65d780)): ?>
<?php $attributes = $__attributesOriginal7850e3086fcc84a8962f38e28a65d780; ?>
<?php unset($__attributesOriginal7850e3086fcc84a8962f38e28a65d780); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7850e3086fcc84a8962f38e28a65d780)): ?>
<?php $component = $__componentOriginal7850e3086fcc84a8962f38e28a65d780; ?>
<?php unset($__componentOriginal7850e3086fcc84a8962f38e28a65d780); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal7850e3086fcc84a8962f38e28a65d780 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7850e3086fcc84a8962f38e28a65d780 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.mobile-nav-item','data' => ['icon' => 'activity','label' => 'TRG','active' => ''.e(request()->routeIs('technician.repairs')).'','url' => ''.e(route('technician.repairs')).'','class' => 'scale-90']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('mobile-nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'activity','label' => 'TRG','active' => ''.e(request()->routeIs('technician.repairs')).'','url' => ''.e(route('technician.repairs')).'','class' => 'scale-90']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7850e3086fcc84a8962f38e28a65d780)): ?>
<?php $attributes = $__attributesOriginal7850e3086fcc84a8962f38e28a65d780; ?>
<?php unset($__attributesOriginal7850e3086fcc84a8962f38e28a65d780); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7850e3086fcc84a8962f38e28a65d780)): ?>
<?php $component = $__componentOriginal7850e3086fcc84a8962f38e28a65d780; ?>
<?php unset($__componentOriginal7850e3086fcc84a8962f38e28a65d780); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal7850e3086fcc84a8962f38e28a65d780 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7850e3086fcc84a8962f38e28a65d780 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.mobile-nav-item','data' => ['icon' => 'map','label' => 'MAP','active' => ''.e(request()->routeIs('technician.map')).'','url' => ''.e(route('technician.map')).'','class' => 'scale-90']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('mobile-nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'map','label' => 'MAP','active' => ''.e(request()->routeIs('technician.map')).'','url' => ''.e(route('technician.map')).'','class' => 'scale-90']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7850e3086fcc84a8962f38e28a65d780)): ?>
<?php $attributes = $__attributesOriginal7850e3086fcc84a8962f38e28a65d780; ?>
<?php unset($__attributesOriginal7850e3086fcc84a8962f38e28a65d780); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7850e3086fcc84a8962f38e28a65d780)): ?>
<?php $component = $__componentOriginal7850e3086fcc84a8962f38e28a65d780; ?>
<?php unset($__componentOriginal7850e3086fcc84a8962f38e28a65d780); ?>
<?php endif; ?>
    </nav>
</div>

<!-- Alpine.js Global State for Technical Views (Signals/Syncing) -->
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.store('techOps', {
            isSyncing: false,
            lastSync: new Date().toLocaleTimeString(),
            triggerSync() {
                this.isSyncing = true;
                setTimeout(() => {
                    this.isSyncing = false;
                    this.lastSync = new Date().toLocaleTimeString();
                }, 1500);
            }
        })
    })
</script>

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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/layouts/enterprise/technician.blade.php ENDPATH**/ ?>