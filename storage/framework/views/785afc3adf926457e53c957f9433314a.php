<?php $__env->startSection('title', 'Order Pipeline Architecture'); ?>
<?php $__env->startSection('page-title-prefix', 'Order'); ?>
<?php $__env->startSection('page-title-suffix', 'Pipeline'); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <div class="flex items-center gap-6">
        <div class="flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-warning-amber animate-pulse"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Pending:</span>
            <span class="text-[11px] font-mono font-bold text-saas-text-heading leading-none"><?php echo e($stats['pending']); ?></span>
        </div>
        <div class="h-4 w-px bg-slate-200"></div>
        <div class="flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-success-emerald"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Ready:</span>
            <span class="text-[11px] font-mono font-bold text-saas-text-heading leading-none"><?php echo e($stats['completed']); ?></span>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-12 animate-in pb-24">

<div class="w-full bg-white border border-slate-200 rounded-[2.5rem] shadow-sm overflow-hidden p-10">
    <!-- Intelligence Center -->
    <div class="mb-10">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-6 items-end">
            <div class="md:col-span-2 space-y-2">
                <label class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest ml-1">Universal Scout</label>
                <div class="relative group">
                    <i data-lucide="search" class="absolute left-5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 group-focus-within:text-brand-indigo transition-colors"></i>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Order identity, name, or phone..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-12 py-3.5 text-[12px] font-bold text-saas-text-heading focus:bg-white focus:border-brand-indigo transition-all outline-none uppercase tracking-tight">
                </div>
            </div>
            <div class="space-y-2">
                <label class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest ml-1">Pipeline Phase</label>
                <div class="relative">
                    <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-3.5 text-[11px] font-black text-saas-text-heading focus:bg-white focus:border-brand-indigo transition-all outline-none appearance-none cursor-pointer uppercase">
                        <option value="">ALL_STAGES</option>
                        <?php $__currentLoopData = ['pending', 'confirmed', 'scheduled', 'installing', 'completed', 'cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($st); ?>" <?php echo e(request('status') == $st ? 'selected' : ''); ?>><?php echo e(strtoupper($st)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <i data-lucide="chevron-down" class="absolute right-5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                </div>
            </div>
            <div class="space-y-2">
                <label class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest ml-1">Density</label>
                <div class="relative">
                    <select name="per_page" onchange="this.form.submit()" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-3.5 text-[11px] font-black text-saas-text-heading focus:bg-white focus:border-brand-indigo transition-all outline-none appearance-none cursor-pointer">
                        <option value="20" <?php echo e(request('per_page') == 20 ? 'selected' : ''); ?>>PAGE_20</option>
                        <option value="50" <?php echo e(request('per_page') == 50 ? 'selected' : ''); ?>>PAGE_50</option>
                        <option value="100" <?php echo e(request('per_page') == 100 ? 'selected' : ''); ?>>PAGE_100</option>
                    </select>
                    <i data-lucide="chevron-down" class="absolute right-5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                </div>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="flex-1 py-3.5 bg-brand-indigo text-white rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-glow-indigo hover:scale-[1.02] active:scale-98 transition-all">
                    COMMIT
                </button>
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="w-12 h-12 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 transition-all shadow-sm">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Dispatch Ledger -->
    <div class="border border-slate-100 rounded-[2.5rem] overflow-hidden bg-white shadow-sm">
        <?php if (isset($component)) { $__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.data-table','data' => ['headers' => ['Order #', 'Customer', 'Plan', 'Payment', 'Status', 'Action']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Order #', 'Customer', 'Plan', 'Payment', 'Status', 'Action'])]); ?>
            <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="group hover:bg-white/5 transition-all border-b border-white/5 last:border-0 relative">
                <td class="px-8 py-6">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center text-slate-500 group-hover:text-warning-amber transition-all shadow-inner">
                            <i data-lucide="package" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="text-[12px] font-black text-white hover:text-signal-blue block uppercase italic font-mono tracking-tight"><?php echo e($order->order_number); ?></a>
                            <p class="text-[8px] font-black text-slate-600 uppercase tracking-widest mt-0.5"><?php echo e($order->created_at->format('M d, Y')); ?> — <?php echo e($order->created_at->format('H:i')); ?></p>
                        </div>
                    </div>
                </td>
                <td class="px-8 py-6">
                    <div>
                        <span class="text-xs font-black text-white uppercase italic"><?php echo e($order->customer_name); ?></span>
                        <p class="text-[9px] font-bold text-slate-500 mt-1 uppercase tracking-tighter"><?php echo e($order->customer_phone); ?></p>
                    </div>
                </td>
                <td class="px-8 py-6">
                    <div>
                        <span class="text-xs font-black text-signal-blue uppercase italic"><?php echo e($order->package->name); ?></span>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="w-1 h-1 bg-slate-500 rounded-full"></span>
                            <span class="text-[9px] font-black text-slate-500 uppercase"><?php echo e($order->connection_type); ?></span>
                        </div>
                    </div>
                </td>
                <td class="px-8 py-6">
                    <div class="flex flex-col">
                        <span class="text-sm font-black text-white font-mono tracking-tighter">Rp<?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></span>
                        <div class="mt-2">
                             <?php $pay = $order->payment_status_badge; ?>
                             <span class="px-3 py-1 bg-<?php echo e($pay['color']); ?>/10 text-<?php echo e($pay['color']); ?> rounded-full text-[7px] font-black uppercase tracking-widest border border-<?php echo e($pay['color']); ?>/20 italic">
                                <?php echo e(strtoupper($pay['label'])); ?>

                             </span>
                        </div>
                    </div>
                </td>
                <td class="px-8 py-6">
                     <?php $badge = $order->status_badge; ?>
                     <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-<?php echo e($badge['color']); ?> shadow-glow-<?php echo e($badge['color'] == 'yellow' ? 'amber' : ($badge['color'] == 'blue' ? 'blue' : ($badge['color'] == 'green' ? 'emerald' : 'rose'))); ?>"></div>
                        <span class="text-[10px] font-black text-white uppercase italic tracking-tighter"><?php echo e(strtoupper($badge['label'])); ?></span>
                     </div>
                </td>
                <td class="px-8 py-6">
                    <div class="flex items-center gap-2">
                         <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="w-10 h-10 bg-white/5 hover:bg-white hover:text-obsidian border border-white/5 rounded-xl flex items-center justify-center text-slate-400 transition-all shadow-lg active:scale-90">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </a>
                        <?php if($order->payment_status === 'pending'): ?>
                        <button onclick="confirmPayment(<?php echo e($order->id); ?>)" class="w-10 h-10 bg-success-emerald/20 hover:bg-success-emerald text-success-emerald hover:text-obsidian border border-success-emerald/10 rounded-xl flex items-center justify-center transition-all shadow-lg active:scale-90">
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr class="opacity-30 italic">
                <td colspan="6" class="px-8 py-32 text-center">
                    <div class="flex flex-col items-center gap-6">
                        <i data-lucide="inbox" class="w-16 h-16 text-slate-700"></i>
                        <span class="text-[10px] font-black uppercase tracking-[0.5em]">No orders found</span>
                    </div>
                </td>
            </tr>
            <?php endif; ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0)): ?>
<?php $attributes = $__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0; ?>
<?php unset($__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0)): ?>
<?php $component = $__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0; ?>
<?php unset($__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0); ?>
<?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function confirmPayment(orderId) {
    Swal.fire({
        background: '#020617',
        color: '#94a3b8',
        title: '<span style="color:white; font-family:\'Geist Sans\'; font-weight:900; font-size:18px; text-transform:uppercase; letter-spacing:0.1em; italic">Confirm Payment?</span>',
        html: '<p style="font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.05em">Record this payment in the system.</p>',
        icon: 'question',
        iconColor: '#38bdf8',
        showCancelButton: true,
        confirmButtonColor: '#38bdf8',
        cancelButtonColor: '#1e293b',
        confirmButtonText: 'Confirm',
        cancelButtonText: 'Cancel',
        customClass: {
            popup: 'rounded-[1.5rem] border border-white/10 shadow-2xl backdrop-blur-3xl',
            confirmButton: 'rounded-xl text-[10px] font-black uppercase tracking-widest px-8 py-4',
            cancelButton: 'rounded-xl text-[10px] font-black uppercase tracking-widest px-8 py-4'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/admin/orders/${orderId}/confirm-payment`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                }
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        background: '#020617',
                        icon: 'success',
                        title: 'Payment Saved',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => location.reload());
                } else {
                    Swal.fire({ background: '#020617', icon: 'error', title: 'Error', text: data.message });
                }
            });
        }
    });
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/orders/index.blade.php ENDPATH**/ ?>