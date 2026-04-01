<?php $__env->startSection('title', 'STEP 3: HOTSPOT CONVERGENCE'); ?>
<?php $__env->startSection('page-title', 'WiFi Voucher & Multi-Profile Migration'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex flex-col lg:flex-row gap-6 animate-in fade-in slide-in-from-bottom-4 duration-500 min-h-[calc(100vh-140px)]">
    
    <!-- Left Column: Migration Orchestrator Sidebar -->
    <?php echo $__env->make('admin.mikrotik.sync.partials.wizard-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Right Column: Viewport Content -->
    <div class="flex-1 flex flex-col space-y-6 w-full">
        <!-- Phase Header (Responsive & Sharp) -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between px-6 py-4 border-b border-slate-100 bg-white rounded-3xl shadow-sm relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-warning-amber"></div>
            <div class="flex items-center gap-5">
                <div class="w-12 h-12 bg-warning-amber/5 border border-warning-amber/10 rounded-xl flex items-center justify-center text-warning-amber shadow-inner-sm shrink-0">
                    <i data-lucide="zap" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-[10px] font-headings font-black text-warning-amber uppercase tracking-[0.2em] block leading-none mb-1"><?php echo e(__('messages.phase_03')); ?></span>
                    <h2 class="text-xl font-headings font-black text-slate-900 uppercase tracking-tighter leading-none"><?php echo e(__('messages.sync_phase_03')); ?></h2>
                </div>
            </div>
            <div class="mt-4 sm:mt-0 flex items-center gap-4 self-end sm:self-center">
                 <div class="flex flex-col items-end">
                      <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest leading-none mb-1"><?php echo e(__('messages.total_accounts')); ?></span>
                      <span class="text-base font-geist font-black text-slate-900 bg-slate-50 px-3 py-1 rounded-xl border border-slate-200 tracking-widest tabular-nums"><?php echo e($stats['hotspot_users']); ?></span>
                 </div>
            </div>
        </div>

        <?php if(session('success')): ?>
        <div class="px-6 py-4 bg-success-emerald/5 border border-success-emerald/10 rounded-3xl flex items-center gap-4 animate-in slide-in-from-top-2 duration-300 shadow-sm shrink-0">
             <i data-lucide="check-circle" class="w-5 h-5 text-success-emerald"></i>
            <span class="text-[12px] font-geist font-bold text-success-emerald uppercase italic tracking-tight"><?php echo e(session('success')); ?></span>
        </div>
        <?php endif; ?>

        <!-- Telemetry Ribbon (Responsive grid) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white border border-slate-100 p-5 rounded-3xl flex items-center gap-5 group hover:border-warning-amber/30 transition-all cursor-default shadow-sm">
                <div class="w-12 h-12 bg-warning-amber/5 rounded-2xl flex items-center justify-center text-warning-amber group-hover:scale-110 transition-transform">
                    <i data-lucide="router" class="w-6 h-6 opacity-60"></i>
                </div>
                <div>
                    <span class="text-[10px] font-headings font-extrabold text-slate-400 uppercase tracking-widest block leading-none mb-1.5"><?php echo e(__('messages.router_data')); ?></span>
                    <span class="text-2xl font-geist font-black text-saas-text-heading tabular-nums leading-none"><?php echo e($stats['hotspot_users']); ?></span>
                </div>
            </div>

            <div class="bg-white border border-slate-100 p-5 rounded-3xl flex items-center gap-5 group hover:border-success-emerald/30 transition-all cursor-default shadow-sm">
                <div class="w-12 h-12 bg-success-emerald/5 rounded-2xl flex items-center justify-center text-success-emerald group-hover:scale-110 transition-transform">
                    <i data-lucide="plus" class="w-6 h-6 opacity-60"></i>
                </div>
                <div>
                    <span class="text-[10px] font-headings font-extrabold text-slate-400 uppercase tracking-widest block leading-none mb-1.5"><?php echo e(__('messages.ready_to_import')); ?></span>
                    <span class="text-2xl font-geist font-black text-saas-text-heading tabular-nums leading-none"><?php echo e(count($toImport)); ?></span>
                </div>
            </div>

            <div class="bg-white border border-slate-100 p-5 rounded-3xl flex items-center gap-5 group hover:border-slate-300 transition-all cursor-default shadow-sm text-slate-900">
                <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-400 group-hover:scale-110 transition-transform">
                    <i data-lucide="check-circle" class="w-6 h-6 opacity-60"></i>
                </div>
                <div>
                    <span class="text-[10px] font-headings font-extrabold text-slate-400 uppercase tracking-widest block leading-none mb-1.5"><?php echo e(__('messages.registered')); ?></span>
                    <span class="text-2xl font-geist font-black text-saas-text-heading tabular-nums leading-none"><?php echo e(count($existing)); ?></span>
                </div>
            </div>
        </div>

        <form action="<?php echo e(route('admin.mikrotik.sync.hotspot.import')); ?>" method="POST" id="ingestForm" class="flex-1 flex flex-col gap-6">
            <?php echo csrf_field(); ?>
            
            <!-- Parameters (Responsive Executive) -->
            <div class="bg-slate-50 border border-slate-200 p-6 rounded-3xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 w-full lg:w-auto">
                    <div class="flex flex-col gap-2 w-full sm:w-64">
                        <label class="text-[10px] font-black text-slate-400 uppercase italic tracking-widest leading-none"><?php echo e(__('messages.package_selection')); ?></label>
                        <select name="default_package_id" class="bg-white border border-slate-200 text-saas-text-heading rounded-2xl h-11 px-4 outline-none focus:border-warning-amber focus:ring-4 focus:ring-warning-amber/5 transition-all font-outfit font-black text-[12px] uppercase tracking-widest italic w-full hover:border-warning-amber/30 cursor-pointer shadow-sm">
                            <option value="">-- <?php echo e(__('messages.package_selection')); ?> --</option>
                            <?php $__currentLoopData = $localPackages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($package->id); ?>"><?php echo e($package->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <label class="group flex items-center gap-4 cursor-pointer pt-2 sm:pt-6">
                        <input type="checkbox" name="skip_existing" value="1" checked class="w-5 h-5 rounded-xl border-slate-300 text-success-emerald focus:ring-success-emerald transition-all">
                        <span class="text-[12px] font-black text-saas-text-heading uppercase italic tracking-widest group-hover:text-success-emerald transition-colors">DE-DUPLICATION</span>
                    </label>
                </div>
            </div>

            <!-- Ingestion Queue -->
            <div class="flex-1 flex flex-col min-h-0 bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-sm relative">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shrink-0">
                    <div class="flex items-center gap-3">
                         <div class="w-2 h-2 bg-warning-amber rounded-full animate-pulse"></div>
                        <span class="text-[10px] font-outfit font-black text-slate-900 uppercase tracking-[0.2em] italic"><?php echo e(count($toImport)); ?> <?php echo e(__('messages.queued')); ?></span>
                    </div>
                    <div class="flex items-center gap-8">
                        <button type="button" onclick="selectAll(true)" class="text-[10px] font-black text-warning-amber uppercase italic hover:scale-105 transition-transform tracking-widest">SELECT_ALL</button>
                        <span class="text-slate-200 font-black text-xs hidden sm:block">|</span>
                        <button type="button" onclick="selectAll(false)" class="text-[10px] font-black text-slate-400 uppercase italic hover:scale-105 transition-transform tracking-widest">CLEAR_ALL</button>
                    </div>
                </div>
                
                <div class="flex-1 overflow-x-auto no-scrollbar">
                    <table class="w-full border-separate border-spacing-0 min-w-[800px]">
                        <thead class="bg-slate-50/80 border-b border-slate-200 sticky top-0 z-10 backdrop-blur-md shadow-sm">
                            <tr>
                                <th class="px-6 py-4 text-left w-16"></th>
                                <th class="px-6 py-4 text-[10px] font-outfit font-black text-slate-900 uppercase tracking-widest italic text-left"><?php echo e(__('messages.user')); ?></th>
                                <th class="px-6 py-4 text-[10px] font-outfit font-black text-slate-900 uppercase tracking-widest italic text-left"><?php echo e(__('messages.pin_password')); ?></th>
                                <th class="px-6 py-4 text-[10px] font-outfit font-black text-slate-900 uppercase tracking-widest italic text-center"><?php echo e(__('messages.usage_limits')); ?></th>
                                <th class="px-6 py-4 text-[10px] font-outfit font-black text-slate-900 uppercase tracking-widest italic text-right"><?php echo e(__('messages.status')); ?></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php $__empty_1 = true; $__currentLoopData = $toImport; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="group hover:bg-slate-50/30 transition-all cursor-default">
                                <td class="px-6 py-4">
                                    <input type="checkbox" name="users[]" value="<?php echo e($user['name']); ?>" 
                                           class="user-checkbox w-4 h-4 rounded-lg border-slate-300 text-warning-amber focus:ring-warning-amber transition-all cursor-pointer" checked>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-500 group-hover:bg-warning-amber group-hover:text-white transition-all">
                                            <i data-lucide="wifi" class="w-4 h-4"></i>
                                        </div>
                                        <span class="text-[12px] font-geist font-black text-slate-900 italic font-mono truncate block tracking-tight"><?php echo e($user['name']); ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div x-data="{ tooltip: false }" @mouseenter="tooltip = true" @mouseleave="tooltip = false" class="flex items-center gap-3 bg-white border border-slate-200 rounded-xl px-4 py-2 w-fit group/vault transition-all hover:border-warning-amber/30 shadow-inner-sm cursor-help relative">
                                        <i data-lucide="lock" class="w-4 h-4 text-slate-400 group-hover/vault:text-warning-amber transition-colors"></i>
                                        <span class="password-hidden text-[10px] font-geist font-black text-slate-300 tracking-[0.3em] font-mono leading-none">••••</span>
                                        <span class="password-visible hidden text-[12px] font-geist font-black text-slate-900 leading-none font-mono tracking-tight"><?php echo e($user['password']); ?></span>
                                        <button type="button" onclick="togglePassword(this)" class="text-[8px] font-black text-warning-amber uppercase italic ml-4 opacity-60 hover:opacity-100 transition-opacity cursor-pointer tracking-widest">VIEW</button>
                                        
                                        <div x-show="tooltip" 
                                             x-transition:enter="transition ease-out duration-200"
                                             x-transition:enter-start="opacity-0 translate-y-1"
                                             x-transition:enter-end="opacity-100 translate-y-0"
                                             class="absolute bottom-full mb-2 px-2 py-1 bg-slate-900 text-white text-[9px] font-black uppercase tracking-widest rounded-lg shadow-xl whitespace-nowrap z-30">
                                            Account Credentials
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                     <div class="flex items-center justify-center gap-6">
                                        <!-- Uptime Tooltip -->
                                        <?php if($user['limit_uptime']): ?>
                                             <div x-data="{ tooltip: false }" @mouseenter="tooltip = true" @mouseleave="tooltip = false" class="relative flex flex-col items-center cursor-help">
                                                 <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">UPTIME</span>
                                                 <span class="text-[11px] font-geist font-black text-slate-700 italic tabular-nums leading-none tracking-tight"><?php echo e($user['limit_uptime']); ?></span>
                                                 
                                                 <div x-show="tooltip" 
                                                      x-transition:enter="transition ease-out duration-200"
                                                      x-transition:enter-start="opacity-0 translate-y-1"
                                                      x-transition:enter-end="opacity-100 translate-y-0"
                                                      class="absolute bottom-full mb-2 px-2 py-1 bg-slate-900 text-white text-[9px] font-black uppercase tracking-widest rounded-lg shadow-xl whitespace-nowrap z-30">
                                                     Maximum Session Duration
                                                 </div>
                                             </div>
                                        <?php endif; ?>
                                        <!-- Data Tooltip -->
                                        <?php if($user['limit_bytes_total']): ?>
                                             <div x-data="{ tooltip: false }" @mouseenter="tooltip = true" @mouseleave="tooltip = false" class="relative flex flex-col items-center cursor-help">
                                                 <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">QUOTA</span>
                                                 <span class="text-[11px] font-geist font-black text-slate-700 italic tabular-nums leading-none tracking-tight"><?php echo e(formatBytes($user['limit_bytes_total'])); ?></span>

                                                 <div x-show="tooltip" 
                                                      x-transition:enter="transition ease-out duration-200"
                                                      x-transition:enter-start="opacity-0 translate-y-1"
                                                      x-transition:enter-end="opacity-100 translate-y-0"
                                                      class="absolute bottom-full mb-2 px-2 py-1 bg-slate-900 text-white text-[9px] font-black uppercase tracking-widest rounded-lg shadow-xl whitespace-nowrap z-30">
                                                     Total Data Allowance
                                                 </div>
                                             </div>
                                        <?php endif; ?>
                                     </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <?php if($user['disabled']): ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded-lg bg-danger-rose/5 text-danger-rose border border-danger-rose/10 text-[9px] font-black italic uppercase tracking-widest">OFFLINE</span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded-lg bg-success-emerald/5 text-success-emerald border border-success-emerald/10 text-[9px] font-black italic uppercase tracking-widest">ACTIVE</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="px-10 py-24 text-center grayscale opacity-40">
                                     <div class="w-16 h-16 bg-slate-100 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-inner-sm">
                                        <i data-lucide="wifi-off" class="w-8 h-8 text-slate-300"></i>
                                    </div>
                                    <p class="text-[14px] font-outfit font-black text-slate-400 uppercase italic tracking-widest"><?php echo e(__('messages.empty_queue')); ?></p>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
 
                <?php if(count($toImport) > 0): ?>
                <!-- Sticky Import Footer -->
                <div class="sticky bottom-0 bg-white border-t border-slate-100 p-6 flex flex-col sm:flex-row items-center justify-between gap-6 z-20 shadow-[0_-4px_20px_-10px_rgba(0,0,0,0.05)]">
                    <div class="flex items-center gap-5">
                        <div class="w-14 h-14 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-center text-warning-amber font-geist font-black text-xl italic shadow-inner-sm" id="selectedCountDisplay">00</div>
                    </div>
                    
                    <button type="submit" class="w-full sm:w-auto relative group/btn overflow-hidden cursor-pointer active:scale-95 transition-all">
                        <div class="absolute inset-0 bg-brand-indigo translate-y-full group-hover/btn:translate-y-0 transition-transform duration-500 ease-out"></div>
                        <div class="relative bg-brand-indigo text-white rounded-2xl py-4 px-10 flex items-center justify-center gap-4 border border-brand-indigo/10 shadow-glow-indigo group-hover/btn:border-transparent transition-all">
                            <span class="text-[12px] font-outfit font-black uppercase italic tracking-[0.2em] group-hover/btn:text-white transition-colors"><?php echo e(__('messages.import_data')); ?></span>
                            <div class="w-7 h-7 rounded-xl bg-white/20 flex items-center justify-center group-hover/btn:rotate-12 group-hover/btn:bg-white transition-all">
                                <i data-lucide="zap" class="w-4 h-4 text-white group-hover/btn:text-brand-indigo fill-current"></i>
                            </div>
                        </div>
                    </button>
                </div>
                <?php endif; ?>
            </div>

            <?php if(count($existing) > 0): ?>
            <!-- Collapsible History Log (Responsive Elegant) -->
            <div x-data="{ showHistory: false }" class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm group">
                <button type="button" @click="showHistory = !showHistory" class="flex items-center justify-between w-full text-[11px] font-black uppercase text-slate-400 hover:text-brand-indigo transition-all px-2 italic tracking-widest">
                     <span class="flex items-center gap-4"><i data-lucide="history" class="w-5 h-5 opacity-50"></i> <?php echo e(__('messages.sync_history')); ?> (<?php echo e(count($existing)); ?> ACCOUNTS)</span>
                     <i data-lucide="chevron-down" class="w-6 h-6 transition-transform duration-500" :class="showHistory ? 'rotate-180 text-brand-indigo' : ''"></i>
                </button>
                <div x-show="showHistory" x-cloak 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="mt-6 overflow-x-auto no-scrollbar border-t border-slate-50 pt-6">
                     <table class="w-full text-left min-w-[600px]">
                        <tbody class="divide-y divide-slate-50">
                             <?php $__currentLoopData = $existing; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                             <tr class="group/log">
                                 <td class="py-4 px-6 text-[14px] font-mono text-slate-600 italic font-black group-hover/log:text-brand-indigo transition-colors tracking-tight"><?php echo e($user['name']); ?></td>
                                 <td class="py-4 px-6 text-[11px] font-mono text-slate-400 italic tracking-widest uppercase"><?php echo e($user['profile']); ?></td>
                                 <td class="py-4 px-6 text-right">
                                     <span class="px-3 py-1 rounded-xl bg-success-emerald/5 text-[10px] font-black text-success-emerald/60 italic uppercase border border-success-emerald/10 tracking-widest">PERFECT_SYNC</span>
                                 </td>
                             </tr>
                             <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                     </table>
                </div>
            </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function selectAll(checked) {
    document.querySelectorAll('.user-checkbox').forEach(function(checkbox) {
        checkbox.checked = checked;
    });
    updateSelectedCount();
}

function togglePassword(btn) {
    const parent = btn.parentElement;
    const hidden = parent.querySelector('.password-hidden');
    const visible = parent.querySelector('.password-visible');
    
    if (hidden.classList.contains('hidden')) {
        hidden.classList.remove('hidden');
        visible.classList.add('hidden');
        btn.textContent = 'VIEW';
    } else {
        hidden.classList.add('hidden');
        visible.classList.remove('hidden');
        btn.textContent = 'HIDE';
    }
}

function updateSelectedCount() {
    const count = document.querySelectorAll('.user-checkbox:checked').length;
    const display = document.getElementById('selectedCountDisplay');
    if (display) {
        display.textContent = count.toString().padStart(2, '0');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.user-checkbox').forEach(function(checkbox) {
        checkbox.addEventListener('change', updateSelectedCount);
    });
    updateSelectedCount();
});
</script>
<?php $__env->stopPush(); ?>

<?php
if (!function_exists('formatBytes')) {
    function formatBytes($bytes, $precision = 2) {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/mikrotik/sync/hotspot.blade.php ENDPATH**/ ?>