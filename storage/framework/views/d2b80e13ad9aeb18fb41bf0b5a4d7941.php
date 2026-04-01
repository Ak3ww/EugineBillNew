<?php $__env->startSection('title', 'Collector Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100" x-data="{ sidebarOpen: false }">
    <?php echo $__env->make('admin.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="lg:pl-64">
        <?php echo $__env->make('admin.partials.topbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="p-6">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <a href="<?php echo e(route('admin.collectors.index')); ?>" class="text-gray-600 hover:text-gray-900">
                            <i class="fas fa-arrow-left text-xl"></i>
                        </a>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900"><?php echo e($collector->name); ?></h1>
                            <p class="text-gray-600 mt-1">Collector Details</p>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <a href="<?php echo e(route('admin.collectors.edit', $collector)); ?>" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition">
                            <i class="fas fa-edit mr-2"></i>Edit
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Collector Info -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Collector Information</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Name</p>
                                <p class="font-medium text-gray-900"><?php echo e($collector->name); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Phone</p>
                                <p class="font-medium text-gray-900"><?php echo e($collector->phone ?? '-'); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Email</p>
                                <p class="font-medium text-gray-900"><?php echo e($collector->email ?? '-'); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Commission Rate</p>
                                <p class="font-medium text-gray-900"><?php echo e($collector->commission_rate ?? 0); ?>%</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Status</p>
                                <span class="px-3 py-1 text-sm rounded-full <?php echo e($collector->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?>">
                                    <?php echo e(ucfirst($collector->status)); ?>

                                </span>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Area Coverage</p>
                                <p class="font-medium text-gray-900"><?php echo e($collector->area_coverage ?? '-'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats Card -->
                <div>
                    <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl shadow-md p-6 text-white">
                        <h3 class="text-lg font-semibold mb-4">Collection Stats</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span>Total Collected</span>
                                <span class="font-bold">Rp 0</span>
                            </div>
                            <div class="flex justify-between">
                                <span>This Month</span>
                                <span class="font-bold">Rp 0</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Commission Earned</span>
                                <span class="font-bold">Rp 0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment History -->
            <div class="mt-6 bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Recent Collections</h3>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Date</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Customer</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Invoice</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Amount</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Commission</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php $__empty_1 = true; $__currentLoopData = $collector->payments ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="px-4 py-3 text-gray-600"><?php echo e($payment->created_at->format('d M Y')); ?></td>
                                <td class="px-4 py-3 font-medium text-gray-900"><?php echo e($payment->invoice->customer->name ?? '-'); ?></td>
                                <td class="px-4 py-3 text-gray-600"><?php echo e($payment->invoice->invoice_number ?? '-'); ?></td>
                                <td class="px-4 py-3 font-medium text-gray-900">Rp <?php echo e(number_format($payment->amount ?? 0, 0, ',', '.')); ?></td>
                                <td class="px-4 py-3 text-green-600">Rp <?php echo e(number_format($payment->commission ?? 0, 0, ',', '.')); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-gray-500">No collections yet</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/collectors/show.blade.php ENDPATH**/ ?>