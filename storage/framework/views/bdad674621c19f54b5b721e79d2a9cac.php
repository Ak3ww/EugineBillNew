<?php $__env->startSection('title', 'Order Integrity: ' . $order->order_number); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <div class="flex items-center gap-4">
        <?php if (isset($component)) { $__componentOriginale5ca541831c72a09f823693a4ea64b1e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5ca541831c72a09f823693a4ea64b1e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.back-button','data' => ['route' => 'admin.orders.index']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.back-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'admin.orders.index']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5ca541831c72a09f823693a4ea64b1e)): ?>
<?php $attributes = $__attributesOriginale5ca541831c72a09f823693a4ea64b1e; ?>
<?php unset($__attributesOriginale5ca541831c72a09f823693a4ea64b1e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5ca541831c72a09f823693a4ea64b1e)): ?>
<?php $component = $__componentOriginale5ca541831c72a09f823693a4ea64b1e; ?>
<?php unset($__componentOriginale5ca541831c72a09f823693a4ea64b1e); ?>
<?php endif; ?>
        <div class="h-4 w-px bg-slate-200"></div>
        <div class="flex flex-col">
            <h1 class="text-[12px] font-headings font-black text-saas-text-heading uppercase tracking-tight leading-none"><?php echo e($order->order_number); ?></h1>
            <p class="text-[8px] font-headings font-bold text-slate-400 uppercase tracking-widest mt-1"><?php echo e($order->created_at->format('d M Y | H:i')); ?></p>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <div class="flex items-center gap-3">
        <?php $badge = $order->status_badge; ?>
        <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $badge['color'] == 'blue' ? 'info' : ($badge['color'] == 'green' ? 'success' : ($badge['color'] == 'yellow' ? 'warning' : 'danger')),'size' => 'sm','class' => 'px-4 py-1.5 font-black uppercase tracking-widest text-[9px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($badge['color'] == 'blue' ? 'info' : ($badge['color'] == 'green' ? 'success' : ($badge['color'] == 'yellow' ? 'warning' : 'danger'))),'size' => 'sm','class' => 'px-4 py-1.5 font-black uppercase tracking-widest text-[9px]']); ?>
            <?php echo e(strtoupper($badge['label'])); ?>

         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $attributes = $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $component = $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
        <div class="h-4 w-px bg-slate-200 mx-1"></div>
        <a href="https://wa.me/<?php echo e(preg_replace('/^0/', '62', $order->customer_phone)); ?>" target="_blank" class="w-9 h-9 bg-white border border-slate-200 text-slate-400 hover:text-success-emerald hover:border-success-emerald/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Contact via WhatsApp">
            <i data-lucide="message-circle" class="w-4 h-4"></i>
        </a>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">


            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Info -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Customer Info -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4"><i class="fas fa-user mr-2 text-cyan-600"></i>Data Pelanggan</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Nama</p>
                                <p class="font-medium"><?php echo e($order->customer_name); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Telepon</p>
                                <p class="font-medium">
                                    <a href="https://wa.me/<?php echo e(preg_replace('/^0/', '62', $order->customer_phone)); ?>" target="_blank" class="text-green-600 hover:underline">
                                        <i class="fab fa-whatsapp mr-1"></i><?php echo e($order->customer_phone); ?>

                                    </a>
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Email</p>
                                <p class="font-medium"><?php echo e($order->customer_email ?? '-'); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">NIK</p>
                                <p class="font-medium"><?php echo e($order->customer_nik ?? '-'); ?></p>
                            </div>
                            <div class="col-span-2">
                                <p class="text-sm text-gray-500">Alamat</p>
                                <p class="font-medium"><?php echo e($order->customer_address); ?></p>
                                <?php if($order->latitude && $order->longitude): ?>
                                <a href="https://maps.google.com/?q=<?php echo e($order->latitude); ?>,<?php echo e($order->longitude); ?>" target="_blank" class="text-sm text-cyan-600 hover:underline">
                                    <i class="fas fa-map-marker-alt mr-1"></i>Lihat di Maps
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Package Info -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4"><i class="fas fa-box mr-2 text-cyan-600"></i>Detail Paket</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Paket</p>
                                <p class="font-medium"><?php echo e($order->package->name); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Kecepatan</p>
                                <p class="font-medium"><?php echo e($order->package->speed); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Tipe Koneksi</p>
                                <p class="font-medium"><?php echo e(strtoupper($order->connection_type)); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Harga Paket</p>
                                <p class="font-medium">Rp <?php echo e(number_format($order->package_price, 0, ',', '.')); ?>/bulan</p>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Info -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4"><i class="fas fa-credit-card mr-2 text-cyan-600"></i>Pembayaran</h3>
                        <?php $payBadge = $order->payment_status_badge; ?>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Status</p>
                                <span class="px-2 py-1 text-xs rounded-full bg-<?php echo e($payBadge['color']); ?>-100 text-<?php echo e($payBadge['color']); ?>-800"><?php echo e($payBadge['label']); ?></span>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Metode</p>
                                <p class="font-medium"><?php echo e(ucfirst($order->payment_method)); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Biaya Paket</p>
                                <p class="font-medium">Rp <?php echo e(number_format($order->package_price, 0, ',', '.')); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Biaya Pemasangan</p>
                                <p class="font-medium">Rp <?php echo e(number_format($order->installation_fee, 0, ',', '.')); ?></p>
                            </div>
                            <div class="col-span-2">
                                <p class="text-sm text-gray-500">Total</p>
                                <p class="text-2xl font-bold text-cyan-600">Rp <?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></p>
                            </div>
                            <?php if($order->paid_at): ?>
                            <div>
                                <p class="text-sm text-gray-500">Tanggal Bayar</p>
                                <p class="font-medium"><?php echo e($order->paid_at->format('d M Y H:i')); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if($order->customer_notes): ?>
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4"><i class="fas fa-sticky-note mr-2 text-cyan-600"></i>Catatan Pelanggan</h3>
                        <p class="text-gray-700"><?php echo e($order->customer_notes); ?></p>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Actions Sidebar -->
                <div class="space-y-6">
                    <!-- Update Status -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Update Status</h3>
                        <form id="statusForm" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status Pesanan</label>
                                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                                    <option value="pending" <?php echo e($order->status == 'pending' ? 'selected' : ''); ?>>Pending</option>
                                    <option value="confirmed" <?php echo e($order->status == 'confirmed' ? 'selected' : ''); ?>>Dikonfirmasi</option>
                                    <option value="scheduled" <?php echo e($order->status == 'scheduled' ? 'selected' : ''); ?>>Dijadwalkan</option>
                                    <option value="installing" <?php echo e($order->status == 'installing' ? 'selected' : ''); ?>>Pemasangan</option>
                                    <option value="completed" <?php echo e($order->status == 'completed' ? 'selected' : ''); ?>>Selesai</option>
                                    <option value="cancelled" <?php echo e($order->status == 'cancelled' ? 'selected' : ''); ?>>Dibatalkan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pemasangan</label>
                                <input type="date" name="installation_date" value="<?php echo e($order->installation_date?->format('Y-m-d')); ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Waktu</label>
                                <select name="installation_time" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                                    <option value="">Pilih Waktu</option>
                                    <option value="08:00-10:00" <?php echo e($order->installation_time == '08:00-10:00' ? 'selected' : ''); ?>>08:00 - 10:00</option>
                                    <option value="10:00-12:00" <?php echo e($order->installation_time == '10:00-12:00' ? 'selected' : ''); ?>>10:00 - 12:00</option>
                                    <option value="13:00-15:00" <?php echo e($order->installation_time == '13:00-15:00' ? 'selected' : ''); ?>>13:00 - 15:00</option>
                                    <option value="15:00-17:00" <?php echo e($order->installation_time == '15:00-17:00' ? 'selected' : ''); ?>>15:00 - 17:00</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Teknisi</label>
                                <select name="technician_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                                    <option value="">Pilih Teknisi</option>
                                    <?php $__currentLoopData = $technicians; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tech): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($tech->id); ?>" <?php echo e($order->technician_id == $tech->id ? 'selected' : ''); ?>><?php echo e($tech->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Admin</label>
                                <textarea name="admin_notes" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg"><?php echo e($order->admin_notes); ?></textarea>
                            </div>
                            <button type="submit" class="w-full bg-cyan-600 text-white py-2 rounded-lg hover:bg-cyan-700">
                                <i class="fas fa-save mr-2"></i>Simpan
                            </button>
                        </form>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Aksi Cepat</h3>
                        <div class="space-y-2">
                            <?php if($order->payment_status === 'pending'): ?>
                            <button onclick="confirmPayment()" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700">
                                <i class="fas fa-check-circle mr-2"></i>Konfirmasi Pembayaran
                            </button>
                            <?php endif; ?>
                            
                            <?php if($order->status === 'installing' && $order->payment_status === 'paid'): ?>
                            <button onclick="completeOrder()" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                                <i class="fas fa-user-plus mr-2"></i>Selesai & Buat Pelanggan
                            </button>
                            <?php endif; ?>

                            <a href="https://wa.me/<?php echo e(preg_replace('/^0/', '62', $order->customer_phone)); ?>" target="_blank" class="block w-full bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 text-center">
                                <i class="fab fa-whatsapp mr-2"></i>Hubungi via WA
                            </a>
                        </div>
                    </div>

                    <?php if($order->customer_id): ?>
                    <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                        <p class="text-green-800 font-medium"><i class="fas fa-check-circle mr-2"></i>Sudah jadi pelanggan</p>
                        <a href="<?php echo e(route('admin.customers.show', $order->customer_id)); ?>" class="text-sm text-green-600 hover:underline">Lihat data pelanggan →</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.getElementById('statusForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    Swal.fire({
        title: 'Update Status?',
        text: 'Apakah Anda yakin ingin mengupdate status pesanan?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0891b2',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Update!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            showLoading('Menyimpan...');
            fetch('<?php echo e(route("admin.orders.update-status", $order)); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify(Object.fromEntries(formData))
            })
            .then(r => r.json())
            .then(data => {
                Swal.close();
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => location.reload());
                } else {
                    showError(data.message || 'Terjadi kesalahan');
                }
            })
            .catch(() => {
                Swal.close();
                showError('Terjadi kesalahan jaringan');
            });
        }
    });
});

function confirmPayment() {
    Swal.fire({
        title: 'Konfirmasi Pembayaran?',
        text: 'Apakah Anda yakin pembayaran sudah diterima?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Konfirmasi!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            showLoading('Memproses...');
            fetch('<?php echo e(route("admin.orders.confirm-payment", $order)); ?>', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' }
            })
            .then(r => r.json())
            .then(data => {
                Swal.close();
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Pembayaran Dikonfirmasi!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => location.reload());
                } else {
                    showError(data.message || 'Terjadi kesalahan');
                }
            })
            .catch(() => {
                Swal.close();
                showError('Terjadi kesalahan jaringan');
            });
        }
    });
}

function completeOrder() {
    Swal.fire({
        title: 'Selesaikan Pesanan?',
        html: 'Pesanan akan diselesaikan dan <strong>akun pelanggan baru</strong> akan dibuat secara otomatis.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: 'blue-500',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Selesaikan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            showLoading('Membuat akun pelanggan...');
            fetch('<?php echo e(route("admin.orders.complete", $order)); ?>', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' }
            })
            .then(r => r.json())
            .then(data => {
                Swal.close();
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Pesanan Selesai!',
                        text: data.message,
                        showConfirmButton: true,
                        confirmButtonColor: '#0891b2'
                    }).then(() => location.reload());
                } else {
                    showError(data.message || 'Terjadi kesalahan');
                }
            })
            .catch(() => {
                Swal.close();
                showError('Terjadi kesalahan jaringan');
            });
        }
    });
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/orders/show.blade.php ENDPATH**/ ?>