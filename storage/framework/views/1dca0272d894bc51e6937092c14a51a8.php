<?php $__env->startSection('content'); ?>
<div class="flex min-h-screen bg-slate-50 text-saas-text-body font-plus-jakarta selection:bg-brand-indigo/10 selection:text-brand-indigo">
    <!-- Desktop Side Navigation Rail — Eugine Light (Agent Variant) -->
    <aside class="hidden lg:flex flex-col w-28 bg-white border-r border-slate-200/60 py-12 items-center justify-between sticky top-0 h-screen shadow-sm group/sidebar">
        <div class="flex flex-col items-center gap-14">
            <!-- Brand Hub (Agent/Revenue Pulse) -->
            <div class="w-14 h-14 rounded-[1.5rem] bg-brand-indigo flex items-center justify-center shadow-layered-indigo group hover:rotate-6 transition-all duration-500 scale-110">
                <i data-lucide="ticket-check" class="w-7 h-7 text-white"></i>
            </div>
            
            <nav class="flex flex-col gap-8">
                <?php if (isset($component)) { $__componentOriginalab59b7d39682146ae990242dc67cca5a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab59b7d39682146ae990242dc67cca5a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['route' => 'agent.dashboard','icon' => 'layout-dashboard','label' => 'COMMAND','active' => request()->routeIs('agent.dashboard')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'agent.dashboard','icon' => 'layout-dashboard','label' => 'COMMAND','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('agent.dashboard'))]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['route' => 'agent.vouchers.sell','icon' => 'ticket-plus','label' => 'EMIT_PACKET','active' => request()->routeIs('agent.vouchers.sell')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'agent.vouchers.sell','icon' => 'ticket-plus','label' => 'EMIT_PACKET','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('agent.vouchers.sell'))]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['route' => 'agent.topup','icon' => 'plus-circle','label' => 'TOPUP_BAL','active' => request()->routeIs('agent.topup')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'agent.topup','icon' => 'plus-circle','label' => 'TOPUP_BAL','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('agent.topup'))]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.nav-item','data' => ['route' => 'agent.transactions','icon' => 'receipt','label' => 'TRANSLOG','active' => request()->routeIs('agent.transactions')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'agent.transactions','icon' => 'receipt','label' => 'TRANSLOG','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->routeIs('agent.transactions'))]); ?>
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
            <a href="<?php echo e(route('agent.profile')); ?>" 
               class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-300 group relative <?php echo e(request()->routeIs('agent.profile') ? 'bg-brand-indigo/10 text-brand-indigo' : 'text-slate-400 hover:text-brand-indigo hover:bg-slate-50'); ?>">
                <i data-lucide="user-cog" class="w-5 h-5"></i>
            </a>
            
            <form action="<?php echo e(route('agent.logout')); ?>" method="POST" class="opacity-40 hover:opacity-100 transition-opacity">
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
                    <i data-lucide="ticket" class="w-6 h-6 text-white"></i>
                </div>
                <div class="flex flex-col leading-none">
                    <span class="text-[13px] font-plus-jakarta font-black uppercase tracking-tighter text-saas-text-heading">AGNT<span class="text-brand-indigo">_NODE</span></span>
                    <span class="text-[9px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-1">Voucher_Redistribution</span>
                </div>
            </div>
            
            <!-- Desktop Strategic Title -->
            <div class="hidden lg:block">
                <div class="flex items-center gap-4 py-2 px-4 bg-slate-50 border border-slate-200 rounded-full">
                    <div class="w-2.5 h-2.5 bg-success-emerald rounded-full animate-pulse shadow-glow-emerald"></div>
                    <span class="text-[10px] font-montserrat font-black text-slate-500 uppercase tracking-[0.2em] leading-none"><?php echo $__env->yieldContent('page-title', 'Revenue Portal'); ?> — Hub_Synchronized</span>
                </div>
            </div>

            <!-- Global Balance / Strategic Actions -->
            <div class="flex items-center gap-6">
                <!-- Balance Matrix -->
                <div class="hidden md:flex flex-col items-end leading-none mr-5">
                    <p class="text-[8px] font-montserrat font-black text-slate-400 uppercase tracking-[0.2em] mb-1.5">LEDGER_CREDITS</p>
                    <p class="text-[16px] font-plus-jakarta font-black text-saas-text-heading tabular-nums leading-tight">Rp <?php echo e(number_format(auth()->user()->balance ?? 0, 0, ',', '.')); ?></p>
                </div>

                <a href="<?php echo e(route('agent.topup')); ?>" class="hidden md:flex items-center gap-4 px-8 py-3.5 bg-brand-indigo text-white rounded-2xl hover:scale-[1.02] active:scale-95 transition-all group shadow-layered-indigo">
                    <i data-lucide="plus" class="w-4 h-4 text-white group-hover:rotate-90 transition-transform duration-300"></i>
                    <span class="text-[10px] font-montserrat font-black uppercase tracking-widest text-white leading-none">RELOAD_LEDGER</span>
                </a>

                <!-- Profile Node -->
                <div class="flex items-center gap-5 pl-8 border-l border-slate-100">
                    <div class="h-12 w-12 rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm p-1">
                        <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(auth()->user()->name ?? 'Agent')); ?>&background=f8fafc&color=4f46e5&bold=true&rounded=true" 
                             class="w-full h-full rounded-xl object-cover" alt="Node Avatar">
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Strategic Content -->
        <div class="p-6 lg:p-14 max-w-[1600px] mx-auto w-full">
            <?php echo $__env->yieldContent('agent-content'); ?>
        </div>
    </main>

    <!-- Mobile Tactical Bottom Navigation -->
    <nav class="lg:hidden fixed bottom-8 left-8 right-8 h-20 bg-white/95 backdrop-blur-2xl border border-slate-200/60 rounded-[2.5rem] flex items-center justify-around px-4 z-50 shadow-premium">
        <?php if (isset($component)) { $__componentOriginal7850e3086fcc84a8962f38e28a65d780 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7850e3086fcc84a8962f38e28a65d780 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.mobile-nav-item','data' => ['icon' => 'layout-dashboard','label' => 'CMD','active' => ''.e(request()->routeIs('agent.dashboard')).'','url' => ''.e(route('agent.dashboard')).'','class' => 'scale-90']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('mobile-nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'layout-dashboard','label' => 'CMD','active' => ''.e(request()->routeIs('agent.dashboard')).'','url' => ''.e(route('agent.dashboard')).'','class' => 'scale-90']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.mobile-nav-item','data' => ['icon' => 'ticket-plus','label' => 'SALE','active' => ''.e(request()->routeIs('agent.vouchers.sell')).'','url' => ''.e(route('agent.vouchers.sell')).'','class' => 'scale-90']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('mobile-nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'ticket-plus','label' => 'SALE','active' => ''.e(request()->routeIs('agent.vouchers.sell')).'','url' => ''.e(route('agent.vouchers.sell')).'','class' => 'scale-90']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.mobile-nav-item','data' => ['icon' => 'plus-circle','label' => 'RELOAD','active' => ''.e(request()->routeIs('agent.topup')).'','url' => ''.e(route('agent.topup')).'','class' => 'scale-90']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('mobile-nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'plus-circle','label' => 'RELOAD','active' => ''.e(request()->routeIs('agent.topup')).'','url' => ''.e(route('agent.topup')).'','class' => 'scale-90']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.mobile-nav-item','data' => ['icon' => 'receipt','label' => 'HST','active' => ''.e(request()->routeIs('agent.transactions')).'','url' => ''.e(route('agent.transactions')).'','class' => 'scale-90']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('mobile-nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'receipt','label' => 'HST','active' => ''.e(request()->routeIs('agent.transactions')).'','url' => ''.e(route('agent.transactions')).'','class' => 'scale-90']); ?>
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

<?php echo $__env->make('layouts.enterprise.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/layouts/enterprise/agent.blade.php ENDPATH**/ ?>