<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', config('app.name', 'EugineBill')); ?></title>

    <!-- Typography (BLUEPRINT: EugineBill Master | Geist for UI, Outfit for Headings) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&family=Outfit:wght@400;500;600;700;800;900&family=Geist+Mono:wght@100..900&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-surface-muted text-saas-text-body font-geist antialiased selection:bg-brand-indigo/10 selection:text-brand-indigo overflow-x-hidden"
      x-data="{ globalLoading: true }"
      x-init="setTimeout(() => globalLoading = false, 1200); 
              document.addEventListener('turbo:before-visit', () => globalLoading = true);
              document.addEventListener('turbo:load', () => { 
                globalLoading = false; 
                lucide.createIcons({ strokeWidth: 1.5 }); 
              });"
>
    <!-- Universal EugineBill SaaS Loader -->
    <div x-show="globalLoading" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-105"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-500"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-[9999] bg-white/90 backdrop-blur-2xl flex flex-col items-center justify-center gap-12 no-scrollbar overflow-hidden">
        
        <div class="relative scale-125">
            <!-- Central Brand Icon -->
            <div class="w-16 h-16 rounded-2xl bg-brand-indigo flex items-center justify-center shadow-glow-indigo animate-pulse relative z-10">
                <i data-lucide="shield-check" class="w-8 h-8 text-white"></i>
            </div>
            
            <!-- Animated Orbit Rings -->
            <div class="absolute -inset-6 border-2 border-dashed border-brand-indigo/10 rounded-[2rem] animate-[spin_12s_linear_infinite]"></div>
            <div class="absolute -inset-12 border border-brand-indigo/5 rounded-[3rem] animate-[spin_18s_linear_infinite_reverse]"></div>
            
            <!-- Soft Pulse Aura -->
            <div class="absolute inset-0 bg-brand-indigo/15 blur-3xl rounded-full scale-150 animate-pulse"></div>
        </div>

        <div class="text-center space-y-3 animate-in fade-in slide-in-from-bottom-4 duration-700">
            <h2 class="text-sm font-plus-jakarta font-black text-saas-text-heading tracking-[0.5em] uppercase">Eugine<span class="text-brand-indigo">Bill</span></h2>
            <div class="flex items-center justify-center gap-3">
                <div class="h-[1px] w-6 bg-slate-200"></div>
                <p class="text-[9px] font-montserrat font-bold text-saas-text-muted uppercase tracking-[0.3em]">Premium Infrastructure</p>
                <div class="h-[1px] w-6 bg-slate-200"></div>
            </div>
        </div>

        <!-- Smooth Progress Bar -->
        <div class="w-56 h-1 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full bg-brand-indigo w-1/3 animate-[progress_1.8s_ease-in-out_infinite] shadow-glow-indigo"></div>
        </div>
    </div>

    <div id="app" class="min-h-screen flex flex-col relative transition-all duration-1000 ease-out" 
         :class="globalLoading ? 'blur-md opacity-40 scale-[0.98]' : 'opacity-100 scale-100'">
        <!-- Global Micro-Progress Bar (Top) -->
        <div class="fixed top-0 left-0 right-0 z-[10000] h-0.5 pointer-events-none">
            <div x-show="globalLoading" class="h-full bg-brand-indigo w-full animate-[progress_2s_linear_infinite]"></div>
        </div>

        <main class="flex-grow">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <!-- Style Overrides -->
    <style>
        @keyframes progress {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(200%); }
        }
        [x-cloak] { display: none !important; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        body { font-family: 'Geist', sans-serif !important; }
        .font-plus-jakarta, .font-lexend, .font-outfit, .font-geist { font-family: 'Geist', sans-serif !important; }
        .font-montserrat, .font-manrope, .font-space-grotesk, .font-headings { font-family: 'Outfit', sans-serif !important; }
        .font-mono, .font-fira-code, .font-roboto-mono, .font-geist-mono { font-family: 'Geist Mono', monospace !important; }
    </style>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /var/www/resources/views/layouts/enterprise/base.blade.php ENDPATH**/ ?>