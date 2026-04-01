<?php $__env->startSection('title', 'STEP 1: IDENTITY ALIGNMENT'); ?>
<?php $__env->startSection('page-title', 'NAS Profile to Central Package Mapping'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex flex-col lg:flex-row gap-6 animate-in fade-in slide-in-from-bottom-4 duration-500 min-h-[calc(100vh-140px)]">
    
    <!-- Left Column: Migration Orchestrator Sidebar -->
    <?php echo $__env->make('admin.mikrotik.sync.partials.wizard-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Right Column: Viewport Content -->
    <div class="flex-1 flex flex-col space-y-6 w-full">
        <!-- Phase Header (Responsive & Clean) -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between px-6 py-4 border-b border-slate-100 bg-white rounded-3xl shadow-sm relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-brand-indigo"></div>
            <div class="flex items-center gap-5">
                <div class="w-12 h-12 bg-brand-indigo/5 border border-brand-indigo/10 rounded-xl flex items-center justify-center text-brand-indigo shadow-inner-sm shrink-0">
                    <i data-lucide="layers" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-[10px] font-headings font-black text-brand-indigo uppercase tracking-[0.2em] block leading-none mb-1"><?php echo e(__('messages.phase_01')); ?></span>
                    <h2 class="text-xl font-headings font-black text-slate-900 uppercase tracking-tighter leading-none"><?php echo e(__('messages.sync_phase_01')); ?></h2>
                </div>
            </div>
            <div class="mt-4 sm:mt-0 flex items-center gap-4 self-end sm:self-center">
                 <div class="flex flex-col items-end">
                      <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest leading-none mb-1"><?php echo e(__('messages.active_profiles')); ?></span>
                      <span class="text-base font-geist font-black text-slate-900 bg-slate-50 px-3 py-1 rounded-xl border border-slate-200 tracking-widest tabular-nums"><?php echo e(count($mikrotikProfiles)); ?></span>
                 </div>
            </div>
        </div>

        <!-- Telemetry Ribbon (Responsive Grid) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bg-white border border-slate-100 p-5 rounded-3xl flex items-center gap-5 group hover:border-brand-indigo/30 transition-all cursor-default shadow-sm">
                <div class="w-12 h-12 bg-brand-indigo/5 rounded-2xl flex items-center justify-center text-brand-indigo group-hover:scale-110 transition-transform">
                    <i data-lucide="hash" class="w-6 h-6 opacity-60"></i>
                </div>
                <div>
                    <span class="text-[10px] font-headings font-extrabold text-slate-400 uppercase tracking-widest block leading-none mb-1.5"><?php echo e(__('messages.total_profiles')); ?></span>
                    <span class="text-2xl font-geist font-black text-slate-900 tabular-nums leading-none"><?php echo e(count($mikrotikProfiles)); ?></span>
                </div>
            </div>

            <div class="bg-white border border-slate-100 p-5 rounded-3xl flex items-center gap-5 group hover:border-success-emerald/30 transition-all cursor-default shadow-sm">
                <div class="w-12 h-12 bg-success-emerald/5 rounded-2xl flex items-center justify-center text-success-emerald group-hover:scale-110 transition-transform">
                    <i data-lucide="check-check" class="w-6 h-6 opacity-60"></i>
                </div>
                <div>
                    <span class="text-[10px] font-headings font-extrabold text-slate-400 uppercase tracking-widest block leading-none mb-1.5">ALIGNED</span>
                    <?php 
                        $alignedCount = collect($mikrotikProfiles)->where('mapped_to', '!=', null)->count();
                    ?>
                    <span class="text-2xl font-geist font-black text-slate-900 tabular-nums leading-none"><?php echo e($alignedCount); ?></span>
                </div>
            </div>

            <div class="bg-white border border-slate-100 p-5 rounded-3xl flex items-center gap-5 group hover:border-warning-amber/30 transition-all cursor-default shadow-sm sm:col-span-2 lg:col-span-1">
                <div class="w-12 h-12 bg-warning-amber/5 rounded-2xl flex items-center justify-center text-warning-amber group-hover:scale-110 transition-transform">
                    <i data-lucide="alert-circle" class="w-6 h-6 opacity-60"></i>
                </div>
                <div>
                    <span class="text-[10px] font-headings font-extrabold text-slate-400 uppercase tracking-widest block leading-none mb-1.5">PENDING</span>
                    <span class="text-2xl font-geist font-black text-slate-900 tabular-nums leading-none"><?php echo e(count($mikrotikProfiles) - $alignedCount); ?></span>
                </div>
            </div>
        </div>

        <?php if(session('success')): ?>
        <div class="px-6 py-4 bg-success-emerald/5 border border-success-emerald/10 rounded-3xl flex items-center gap-4 animate-in slide-in-from-top-2 duration-300 shadow-sm shrink-0">
            <i data-lucide="check-circle" class="w-5 h-5 text-success-emerald"></i>
            <span class="text-[12px] font-geist font-bold text-success-emerald uppercase italic tracking-tight"><?php echo e(session('success')); ?></span>
        </div>
        <?php endif; ?>

        <!-- Mapping Form Content -->
        <form action="<?php echo e(route('admin.mikrotik.sync.profiles.save')); ?>" method="POST" class="flex-1 flex flex-col min-h-0 bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-sm relative">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="router_id" value="<?php echo e($router_id); ?>">
            
            <div class="px-6 py-3 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                     <div class="w-1.5 h-1.5 bg-brand-indigo rounded-full animate-pulse"></div>
                    <span class="text-[10px] font-outfit font-black uppercase tracking-[0.2em] italic text-slate-400">MAPPING_ORCHESTRATOR</span>
                </div>
            </div>

            <div class="flex-1 overflow-x-auto no-scrollbar">
                <table class="w-full border-separate border-spacing-0 min-w-[800px]">
                    <thead class="bg-slate-50 border-b border-slate-100 sticky top-0 z-10 shadow-sm">
                        <tr>
                            <th class="px-6 py-4 text-[10px] font-outfit font-black text-slate-900 uppercase tracking-widest italic text-left"><?php echo e(__('messages.router_profile')); ?></th>
                            <th class="px-6 py-4 text-[10px] font-outfit font-black text-slate-900 uppercase tracking-widest italic text-left"><?php echo e(__('messages.local_package')); ?></th>
                            <th class="px-6 py-4 text-[10px] font-outfit font-black text-slate-900 uppercase tracking-widest italic text-left w-[200px]"><?php echo e(__('messages.status')); ?></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__empty_1 = true; $__currentLoopData = $mikrotikProfiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="group hover:bg-slate-50/50 transition-all cursor-default">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-900 group-hover:bg-brand-indigo group-hover:text-white group-hover:scale-110 transition-all duration-300 shadow-sm">
                                        <i data-lucide="hash" class="w-4 h-4"></i>
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="text-[12px] font-geist font-black text-slate-900 tracking-tight leading-none mb-1"><?php echo e($profile['name']); ?></span>
                                        <?php if($profile['local_address']): ?>
                                        <span class="text-[8px] font-geist font-black text-slate-400 uppercase tracking-widest truncate"><?php echo e($profile['local_address']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <select name="mappings[<?php echo e($profile['name']); ?>]" 
                                        class="mapping-select w-full max-w-xs bg-white border border-slate-200 text-slate-900 rounded-xl h-10 px-4 outline-none focus:border-brand-indigo focus:ring-4 focus:ring-brand-indigo/5 transition-all font-outfit font-black text-[11px] uppercase tracking-widest italic hover:border-brand-indigo/30 cursor-pointer"
                                        data-profile="<?php echo e($profile['name']); ?>"
                                        <?php echo e($profile['mapped_to'] ? 'disabled' : ''); ?>>
                                    <option value="">-- <?php echo e(__('messages.package_selection')); ?> --</option>
                                    <?php $__currentLoopData = $localPackages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($package->id); ?>" 
                                                <?php echo e($profile['mapped_package_id'] == $package->id ? 'selected' : ''); ?>>
                                            <?php echo e($package->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-start min-w-[150px]">
                                    <?php if($profile['mapped_to']): ?>
                                    <div class="flex items-center gap-1.5 bg-success-emerald/5 text-success-emerald px-3 py-1.5 rounded-xl border border-success-emerald/10 shadow-sm ring-1 ring-success-emerald/5">
                                        <i data-lucide="check-check" class="w-3.5 h-3.5"></i>
                                        <span class="text-[10px] font-black uppercase tracking-widest italic">ALIGNED_LINK</span>
                                    </div>
                                    <?php else: ?>
                                    <div class="flex items-center gap-3">
                                        <div class="flex items-center gap-2 pr-3 border-r border-slate-100">
                                            <input type="checkbox" name="create_new[]" value="<?php echo e($profile['name']); ?>" 
                                                   class="create-new-checkbox w-4 h-4 rounded-lg border-slate-300 text-brand-indigo focus:ring-brand-indigo transition-all cursor-pointer"
                                                   data-profile="<?php echo e($profile['name']); ?>">
                                            <span class="text-[10px] font-black text-slate-900 uppercase italic tracking-widest ml-1 cursor-pointer">NEW</span>
                                        </div>
                                        <div class="relative w-24">
                                            <span class="absolute left-2 top-1/2 -translate-y-1/2 text-[10px] font-black text-slate-400 italic">Rp</span>
                                            <input type="number" name="prices[<?php echo e($profile['name']); ?>]" 
                                                   class="price-input w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl pl-6 pr-2 h-9 outline-none focus:border-success-emerald focus:ring-4 focus:ring-success-emerald/5 transition-all font-geist font-black text-[11px] text-right"
                                                   placeholder="0" data-profile="<?php echo e($profile['name']); ?>" disabled>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="3" class="px-6 py-24 text-center">
                                <div class="flex flex-col items-center gap-4">
                                    <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-300 border border-slate-100 shadow-inner-sm">
                                        <i data-lucide="layers-2" class="w-8 h-8"></i>
                                    </div>
                                    <span class="text-[12px] font-black text-slate-400 uppercase italic tracking-[0.2em]"><?php echo e(__('messages.no_profiles_found')); ?></span>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Sticky Action Footer (Always Visible CTA) -->
            <div class="sticky bottom-0 bg-white/100 border-t border-slate-100 p-6 flex flex-col sm:flex-row items-center justify-between gap-6 z-20 shadow-[0_-4px_20px_-10px_rgba(0,0,0,0.05)]">
                <div class="flex items-center gap-5">
                    <div class="w-12 h-12 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-center text-brand-indigo shrink-0">
                        <i data-lucide="save" class="w-6 h-6 opacity-60"></i>
                    </div>
                    <div>
                         <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-[0.2em] block mb-1"><?php echo e(__('messages.alignment_status')); ?></span>
                         <span class="text-[9px] font-geist font-medium text-slate-400 leading-snug lg:max-w-xs block"><?php echo e(__('messages.alignment_desc')); ?></span>
                    </div>
                </div>
                
                <button type="submit" class="w-full sm:w-auto relative group/btn overflow-hidden cursor-pointer active:scale-95 transition-all">
                    <div class="absolute inset-0 bg-brand-indigo translate-y-full group-hover/btn:translate-y-0 transition-transform duration-500 ease-out"></div>
                    <div class="relative bg-brand-indigo text-white rounded-2xl py-4 px-10 flex items-center justify-center gap-4 border border-brand-indigo/10 shadow-glow-indigo group-hover/btn:border-transparent transition-all">
                        <span class="text-[12px] font-headings font-black uppercase tracking-[0.2em] group-hover/btn:text-white transition-colors"><?php echo e(__('messages.save_mapping')); ?></span>
                        <div class="w-7 h-7 rounded-xl bg-white/20 flex items-center justify-center group-hover/btn:rotate-12 group-hover/btn:bg-white transition-all">
                            <i data-lucide="chevron-right" class="w-4 h-4 text-white group-hover/btn:text-brand-indigo"></i>
                        </div>
                    </div>
                </button>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle price input when create new checkbox is checked
    document.querySelectorAll('.create-new-checkbox').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            const profile = this.dataset.profile;
            const priceInput = document.querySelector(`.price-input[data-profile="${profile}"]`);
            const mappingSelect = document.querySelector(`.mapping-select[data-profile="${profile}"]`);
            
            if (this.checked) {
                if (priceInput) {
                    priceInput.disabled = false;
                    priceInput.removeAttribute('disabled');
                    priceInput.classList.remove('bg-slate-50', 'text-slate-400', 'cursor-not-allowed');
                    priceInput.classList.add('bg-white', 'text-slate-900', 'border-success-emerald', 'shadow-sm');
                    priceInput.focus();
                }
                if (mappingSelect) {
                    mappingSelect.disabled = true;
                    mappingSelect.classList.add('opacity-30', 'grayscale', 'cursor-not-allowed');
                    mappingSelect.value = '';
                }
            } else {
                if (priceInput) {
                    priceInput.disabled = true;
                    priceInput.setAttribute('disabled', 'disabled');
                    priceInput.classList.add('bg-slate-50', 'text-slate-400', 'cursor-not-allowed');
                    priceInput.classList.remove('bg-white', 'text-slate-900', 'border-success-emerald', 'shadow-sm');
                    priceInput.value = '';
                }
                if (mappingSelect) {
                    mappingSelect.disabled = false;
                    mappingSelect.removeAttribute('disabled');
                    mappingSelect.classList.remove('opacity-30', 'grayscale', 'cursor-not-allowed');
                }
            }
        });
    });

    // Disable create new when mapping is selected
    document.querySelectorAll('.mapping-select').forEach(function(select) {
        select.addEventListener('change', function() {
            const profile = this.dataset.profile;
            const createNewCheckbox = document.querySelector(`.create-new-checkbox[data-profile="${profile}"]`);
            
            if (this.value !== '') {
                if (createNewCheckbox) {
                    createNewCheckbox.disabled = true;
                    createNewCheckbox.closest('div').classList.add('opacity-30', 'grayscale');
                }
            } else {
                if (createNewCheckbox) {
                    createNewCheckbox.disabled = false;
                    createNewCheckbox.closest('div').classList.remove('opacity-30', 'grayscale');
                }
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/mikrotik/sync/profiles.blade.php ENDPATH**/ ?>