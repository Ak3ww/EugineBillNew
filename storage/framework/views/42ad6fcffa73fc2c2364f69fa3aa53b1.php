<div class="w-full max-w-md">
    <div class="bg-eugine-slate/50 backdrop-blur-xl border border-white/10 rounded-3xl p-8 sm:p-12 shadow-2xl relative overflow-hidden group">
        <!-- Accent Gradient Layer -->
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-eugine-signal/10 blur-3xl rounded-full opacity-50 group-hover:opacity-100 transition-opacity"></div>
        
        <div class="relative z-10 flex flex-col items-center">
            <!-- Logo Holder -->
            <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mb-8 shadow-xl">
                <i data-lucide="shield-check" class="text-eugine-obsidian w-8 h-8"></i>
            </div>
            
            <h1 class="text-3xl font-black tracking-tight text-white mb-2"><?php echo e($title ?? 'Welcome Back'); ?></h1>
            <p class="text-eugine-silver text-sm font-medium mb-10 text-center"><?php echo e($subtitle ?? 'Please enter your credentials to access the portal.'); ?></p>

            <form <?php echo e($attributes->merge(['class' => 'w-full space-y-6'])); ?>>
                <?php echo e($slot); ?>

            </form>
            
            <?php if(isset($footer)): ?>
                <div class="mt-8 pt-8 border-t border-white/5 w-full text-center">
                    <?php echo e($footer); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <p class="mt-8 text-center text-eugine-silver text-xs font-medium tracking-widest uppercase">
        &copy; <?php echo e(date('Y')); ?> Eugine Media Group &bull; Secure Portal
    </p>
</div>
<?php /**PATH /var/www/resources/views/components/molecules/auth-card.blade.php ENDPATH**/ ?>