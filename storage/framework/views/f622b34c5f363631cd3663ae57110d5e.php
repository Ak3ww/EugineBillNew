<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Portal'); ?> - EUGINEBILL</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#020617">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">
    <style>
        [x-cloak] { display: none !important; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 2px solid #020617; }
        .bg-mesh { background-color: #f8fafc; background-image: radial-gradient(at 0% 0%, rgba(37, 99, 235, 0.05) 0px, transparent 50%), radial-gradient(at 100% 0%, rgba(79, 70, 229, 0.05) 0px, transparent 50%); }
        .border-bold { border: 2px solid #020617 !important; }
    </style>
</head>
<body class="bg-mesh text-slate-900 font-sans antialiased min-h-screen" x-data="{ mobileMenu: false }">
    <!-- Navigation Items Array -->
    <?php
        $navs = [
            ['route' => 'customer.dashboard', 'icon' => 'home', 'label' => 'DASHBOARD'],
            ['route' => 'customer.invoices', 'icon' => 'file-text', 'label' => 'TAGIHAN'],
            ['route' => 'customer.usage', 'icon' => 'activity', 'label' => 'LAYANAN'],
            ['route' => 'customer.tickets', 'icon' => 'message-square', 'label' => 'BANTUAN'],
            ['route' => 'customer.profile', 'icon' => 'user', 'label' => 'PROFIL'],
        ];
    ?>

    <!-- Mobile Drawer Overlay -->
    <div x-show="mobileMenu" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-950/40 z-[60] md:hidden"
         @click="mobileMenu = false">
    </div>

    <!-- Sidebar (Desktop & Mobile Drawer) -->
    <aside class="fixed top-0 left-0 h-full bg-slate-950 text-white z-[70] transition-transform duration-500 w-[280px] md:w-64 flex flex-col border-r-2 border-slate-900 shadow-[20px_0_60px_rgba(0,0,0,0.1)]"
           :class="mobileMenu ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">
        <div class="p-10">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center border-2 border-white/20 shadow-2xl">
                    <i data-lucide="zap" class="w-6 h-6 text-white"></i>
                </div>
                <div>
                    <span class="text-2xl font-black tracking-tighter block leading-none">EUGINEBILL</span>
                    <span class="text-[8px] font-black text-slate-500 uppercase tracking-[0.4em]">CUSTOMER CORE</span>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-6 space-y-3 mt-4">
            <?php $__currentLoopData = $navs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nav): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route($nav['route'])); ?>" 
               class="flex items-center px-6 py-4 rounded-[1.5rem] transition-all duration-300 <?php echo e(request()->routeIs($nav['route'].'*') ? 'bg-blue-600 text-white shadow-2xl shadow-blue-600/30' : 'text-slate-500 hover:text-white hover:bg-white/5'); ?>">
                <i data-lucide="<?php echo e($nav['icon']); ?>" class="w-5 h-5 mr-4"></i>
                <span class="text-[10px] font-black uppercase tracking-[0.2em]"><?php echo e($nav['label']); ?></span>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>

        <div class="p-8 border-t border-white/5 bg-black/20">
            <form action="<?php echo e(route('customer.logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="flex items-center w-full px-6 py-4 text-slate-500 hover:text-rose-400 transition-all font-black text-[10px] uppercase tracking-[0.3em] group">
                    <div class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center mr-4 group-hover:bg-rose-500/10">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </div>
                    Keluar Akun
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile Top Header -->
    <header class="md:hidden sticky top-0 z-50 bg-white border-b-2 border-slate-950 flex items-center justify-between px-6 h-24 shadow-sm">
        <?php if (! empty(trim($__env->yieldContent('back_link')))): ?>
        <a href="<?php echo $__env->yieldContent('back_link'); ?>" class="w-14 h-14 bg-slate-50 rounded-2x border-2 border-slate-950 flex items-center justify-center text-slate-900 shadow-sm active:scale-90 transition-transform">
            <i data-lucide="arrow-left" class="w-6 h-6"></i>
        </a>
        <?php else: ?>
        <button @click="mobileMenu = true" class="w-14 h-14 bg-slate-50 rounded-2x border-2 border-slate-950 flex items-center justify-center text-slate-900 shadow-sm active:scale-90 transition-transform">
            <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
        <?php endif; ?>
        
        <div class="flex items-center space-x-3">
            <span class="text-xl font-black tracking-tighter uppercase">EUGINEBILL</span>
        </div>

        <div class="w-14 h-14 bg-white rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.05)] flex items-center justify-center text-slate-400 relative border-2 border-slate-950">
            <i data-lucide="bell" class="w-5 h-5"></i>
            <span class="absolute top-4 right-4 w-2 h-2 bg-rose-500 rounded-full border-2 border-white"></span>
        </div>
    </header>

    <!-- Main Content Area -->
    <div class="md:ml-64 min-h-screen transition-all duration-500">
        <main class="p-6 md:p-12 lg:p-16 max-w-7xl mx-auto">
            <?php if(session('success')): ?>
                <div class="bg-white p-6 rounded-[2.5rem] mb-10 flex items-center shadow-2xl shadow-emerald-500/10 border border-emerald-50/50">
                    <div class="w-10 h-10 bg-emerald-50 text-emerald-500 rounded-xl flex items-center justify-center mr-4 shrink-0">
                        <i data-lucide="check" class="w-5 h-5"></i>
                    </div>
                    <p class="text-[9px] font-black text-slate-800 uppercase tracking-widest"><?php echo e(session('success')); ?></p>
                </div>
            <?php endif; ?>
            
            <?php if(session('error')): ?>
                <div class="bg-white p-6 rounded-[2.5rem] mb-10 flex items-center shadow-2xl shadow-rose-500/10 border border-rose-50/50">
                    <div class="w-10 h-10 bg-rose-50 text-rose-500 rounded-xl flex items-center justify-center mr-4 shrink-0">
                        <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                    </div>
                    <p class="text-[9px] font-black text-slate-800 uppercase tracking-widest"><?php echo e(session('error')); ?></p>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <script>
        lucide.createIcons();
        
        // PWA Service Worker Registration
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js');
            });
        }
    </script>
</body>
</html>
<?php /**PATH /var/www/resources/views/layouts/customer.blade.php ENDPATH**/ ?>