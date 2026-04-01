<?php $__env->startSection('content'); ?>
<div class="flex min-h-screen bg-[#F8FAFC] font-plus-jakarta selection:bg-brand-indigo/10 selection:text-brand-indigo">
    <!-- Premium Sidebar Rail (Desktop) -->
    <aside class="hidden lg:flex flex-col w-24 bg-white border-r border-slate-200/60 py-10 items-center justify-between sticky top-0 h-screen z-50">
        <div class="space-y-12 flex flex-col items-center">
            <div class="w-12 h-12 rounded-2xl bg-brand-indigo flex items-center justify-center shadow-layered-indigo hover:scale-110 transition-transform cursor-pointer">
                <i data-lucide="zap" class="w-6 h-6 text-white"></i>
            </div>
            
            <nav class="flex flex-col gap-8">
                <a href="<?php echo e(route('customer.dashboard')); ?>" class="group relative flex flex-col items-center">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-300 <?php echo e(request()->routeIs('customer.dashboard') ? 'bg-brand-indigo/5 text-brand-indigo' : 'text-slate-300 hover:text-brand-indigo hover:bg-slate-50'); ?>">
                        <i data-lucide="layout-dashboard" class="w-5 h-5 <?php echo e(request()->routeIs('customer.dashboard') ? '' : 'group-hover:scale-110'); ?>"></i>
                    </div>
                    <?php if(request()->routeIs('customer.dashboard')): ?>
                        <span class="absolute -right-0 top-1/2 -translate-y-1/2 w-1 h-4 bg-brand-indigo rounded-full"></span>
                    <?php endif; ?>
                </a>

                <a href="<?php echo e(route('customer.invoices')); ?>" class="group relative flex flex-col items-center">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-300 <?php echo e(request()->routeIs('customer.invoices*') ? 'bg-brand-indigo/5 text-brand-indigo' : 'text-slate-300 hover:text-brand-indigo hover:bg-slate-50'); ?>">
                        <i data-lucide="receipt" class="w-5 h-5 <?php echo e(request()->routeIs('customer.invoices*') ? '' : 'group-hover:scale-110'); ?>"></i>
                    </div>
                </a>

                <a href="<?php echo e(route('customer.usage')); ?>" class="group relative flex flex-col items-center">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-300 <?php echo e(request()->routeIs('customer.usage') ? 'bg-brand-indigo/5 text-brand-indigo' : 'text-slate-300 hover:text-brand-indigo hover:bg-slate-50'); ?>">
                        <i data-lucide="activity" class="w-5 h-5 <?php echo e(request()->routeIs('customer.usage') ? '' : 'group-hover:scale-110'); ?>"></i>
                    </div>
                </a>

                <a href="<?php echo e(route('customer.tickets')); ?>" class="group relative flex flex-col items-center">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-300 <?php echo e(request()->routeIs('customer.tickets*') ? 'bg-brand-indigo/5 text-brand-indigo' : 'text-slate-300 hover:text-brand-indigo hover:bg-slate-50'); ?>">
                        <i data-lucide="help-circle" class="w-5 h-5 <?php echo e(request()->routeIs('customer.tickets*') ? '' : 'group-hover:scale-110'); ?>"></i>
                    </div>
                </a>
            </nav>
        </div>

        <div class="space-y-8 flex flex-col items-center">
            <a href="<?php echo e(route('customer.profile')); ?>" class="group flex flex-col items-center">
                 <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-300 <?php echo e(request()->routeIs('customer.profile') ? 'bg-brand-indigo/5 text-brand-indigo' : 'text-slate-300 hover:text-brand-indigo hover:bg-slate-50'); ?>">
                    <i data-lucide="user" class="w-5 h-5"></i>
                </div>
            </a>
            
            <form action="<?php echo e(route('customer.logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-10 h-10 text-slate-300 hover:text-danger-rose transition-colors">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Flow -->
    <main class="flex-grow flex flex-col min-w-0 pb-28 lg:pb-0 h-screen overflow-y-auto">
        <!-- Top Orchestration Bar -->
        <header class="h-20 lg:h-24 px-6 lg:px-10 flex items-center justify-between sticky top-0 z-40 bg-white/70 backdrop-blur-2xl border-b border-slate-200/50">
            <div class="flex items-center gap-5">
                <!-- Mobile Logo -->
                <div class="lg:hidden flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-brand-indigo flex items-center justify-center shadow-layered-indigo">
                        <i data-lucide="zap" class="w-5 h-5 text-white"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[12px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight leading-none">EUGINE</span>
                        <span class="text-[8px] font-montserrat font-bold text-brand-indigo uppercase tracking-widest leading-none mt-1">LIGHT_PORTAL</span>
                    </div>
                </div>
                
                <!-- Page Breadcrumb (Desktop) -->
                <div class="hidden lg:block space-y-1">
                    <h2 class="text-xl font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight"><?php echo $__env->yieldContent('page-title', 'Protocol_Home'); ?></h2>
                    <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest">Gateway Status: Operational</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <!-- Wallet/Balance (Optional but premium) -->
                <div class="hidden md:flex items-center gap-4 px-5 py-3 bg-slate-50 border border-slate-200/60 rounded-2xl shadow-sm/soft">
                    <div class="flex flex-col items-end">
                        <span class="text-[8px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none mb-1">BALANCE</span>
                        <span class="text-[14px] font-plus-jakarta font-black text-saas-text-heading tabular-nums leading-none font-tabular">Rp0</span>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-brand-indigo shadow-sm/soft">
                        <i data-lucide="wallet" class="w-4 h-4"></i>
                    </div>
                </div>

                <!-- Profile Popover -->
                <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
                    <div class="flex flex-col items-end text-right hidden sm:flex">
                         <span class="text-[11px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight truncate max-w-[120px]"><?php echo e(auth()->user()->name ?? 'Primary_User'); ?></span>
                         <span class="text-[8px] font-montserrat font-bold text-slate-400 uppercase tracking-widest leading-none mt-1">UID_<?php echo e(auth()->id() ?? '000'); ?></span>
                    </div>
                    <div class="w-12 h-12 rounded-[1.25rem] bg-slate-50 border border-slate-200 p-0.5 shadow-sm/soft">
                        <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(auth()->user()->name ?? 'User')); ?>&background=6366f1&color=ffffff&bold=true" class="w-full h-full rounded-[1.15rem] object-cover" alt="User">
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Content Engine -->
        <div class="p-4 sm:p-6 lg:p-12 space-y-10 max-w-7xl mx-auto w-full">
            <?php echo $__env->yieldContent('customer-content'); ?>
        </div>
    </main>

    <!-- Tactical Bottom Navigation (Mobile-First Controller) -->
    <nav class="lg:hidden fixed bottom-0 left-0 right-0 h-20 bg-white/90 backdrop-blur-3xl border-t border-slate-200/60 flex items-center justify-around px-6 z-50 rounded-t-[2.5rem] shadow-layered-indigo/10">
        <a href="<?php echo e(route('customer.dashboard')); ?>" class="flex flex-col items-center gap-1.5 transition-all <?php echo e(request()->routeIs('customer.dashboard') ? 'text-brand-indigo' : 'text-slate-300'); ?>">
            <div class="p-1 rounded-xl transition-all <?php echo e(request()->routeIs('customer.dashboard') ? 'bg-brand-indigo/10 scale-110' : ''); ?>">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
            </div>
            <span class="text-[8px] font-montserrat font-black uppercase tracking-widest">Home</span>
        </a>

        <a href="<?php echo e(route('customer.invoices')); ?>" class="flex flex-col items-center gap-1.5 transition-all <?php echo e(request()->routeIs('customer.invoices*') ? 'text-brand-indigo' : 'text-slate-300'); ?>">
            <div class="p-1 rounded-xl transition-all <?php echo e(request()->routeIs('customer.invoices*') ? 'bg-brand-indigo/10 scale-110' : ''); ?>">
                <i data-lucide="receipt" class="w-5 h-5"></i>
            </div>
            <span class="text-[8px] font-montserrat font-black uppercase tracking-widest">Invoices</span>
        </a>

        <!-- Center Action Button -->
        <div class="relative -mt-16">
            <button class="w-16 h-16 bg-brand-indigo rounded-[2rem] flex items-center justify-center text-white shadow-layered-indigo border-[6px] border-[#F8FAFC] active:scale-90 transition-all">
                <i data-lucide="zap" class="w-7 h-7"></i>
            </button>
        </div>

        <a href="<?php echo e(route('customer.usage')); ?>" class="flex flex-col items-center gap-1.5 transition-all <?php echo e(request()->routeIs('customer.usage') ? 'text-brand-indigo' : 'text-slate-300'); ?>">
            <div class="p-1 rounded-xl transition-all <?php echo e(request()->routeIs('customer.usage') ? 'bg-brand-indigo/10 scale-110' : ''); ?>">
                <i data-lucide="activity" class="w-5 h-5"></i>
            </div>
            <span class="text-[8px] font-montserrat font-black uppercase tracking-widest">Stats</span>
        </a>

        <a href="<?php echo e(route('customer.profile')); ?>" class="flex flex-col items-center gap-1.5 transition-all <?php echo e(request()->routeIs('customer.profile') ? 'text-brand-indigo' : 'text-slate-300'); ?>">
            <div class="p-1 rounded-xl transition-all <?php echo e(request()->routeIs('customer.profile') ? 'bg-brand-indigo/10 scale-110' : ''); ?>">
                <i data-lucide="user" class="w-5 h-5"></i>
            </div>
            <span class="text-[8px] font-montserrat font-black uppercase tracking-widest">Account</span>
        </a>
    </nav>
</div>

<!-- Global Notification Engine -->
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

<!-- Lucide Icon Hydration -->
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/layouts/enterprise/customer.blade.php ENDPATH**/ ?>