<?php $__env->startSection('title', 'CRM Integration'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100" x-data="{ sidebarOpen: false }">
    <?php echo $__env->make('admin.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="lg:pl-64">
        <?php echo $__env->make('admin.partials.topbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">CRM Integration</h1>
                    <p class="text-gray-600">Integrasi dengan sistem CRM eksternal</p>
                </div>
                <a href="<?php echo e(route('admin.integration.accounting')); ?>" class="text-blue-600 hover:text-blue-800">
                    <i class="fas fa-calculator mr-2"></i>Accounting Integration
                </a>
            </div>

            <?php if(!$enabled): ?>
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg">
                <div class="flex">
                    <i class="fas fa-exclamation-triangle text-yellow-400 mr-3 mt-1"></i>
                    <div>
                        <h3 class="text-yellow-800 font-medium">CRM Tidak Aktif</h3>
                        <p class="text-yellow-700 text-sm mt-1">Aktifkan CRM dengan mengatur variabel berikut di file .env:</p>
                        <pre class="mt-2 bg-yellow-100 p-2 rounded text-xs">CRM_ENABLED=true
CRM_PROVIDER=hubspot
CRM_API_KEY=your_api_key</pre>
                    </div>
                </div>
            </div>
            <?php else: ?>

            <!-- Status Card -->
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="p-3 bg-pink-100 rounded-lg">
                            <i class="fas fa-users-cog text-pink-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="font-bold text-gray-800"><?php echo e(ucfirst($provider)); ?></h3>
                            <p class="text-sm text-gray-500">CRM Provider</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Connected</span>
                </div>
            </div>

            <!-- Sync Options -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="font-bold text-gray-800 mb-4"><i class="fas fa-user-plus text-blue-500 mr-2"></i>Sync Customer</h3>
                    <p class="text-sm text-gray-500 mb-4">Sync data customer ke CRM untuk tracking leads.</p>
                    <form action="<?php echo e(route('admin.integration.crm.sync-customer')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <select name="customer_id" required class="w-full rounded-lg border-gray-300 shadow-sm mb-4">
                            <option value="">-- Pilih Customer --</option>
                            <?php $__currentLoopData = \App\Models\Customer::orderBy('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($customer->id); ?>"><?php echo e($customer->name); ?> (<?php echo e($customer->customer_id); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                            <i class="fas fa-sync mr-2"></i>Sync to CRM
                        </button>
                    </form>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="font-bold text-gray-800 mb-4"><i class="fas fa-cogs text-purple-500 mr-2"></i>Test Connection</h3>
                    <p class="text-sm text-gray-500 mb-4">Test koneksi ke CRM provider.</p>
                    <button onclick="testCrmConnection()" class="w-full bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700">
                        <i class="fas fa-plug mr-2"></i>Test Connection
                    </button>
                    <div id="testResult" class="mt-4 hidden"></div>
                </div>
            </div>

            <!-- Features -->
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="font-bold text-gray-800 mb-4">Fitur CRM Integration</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <i class="fas fa-user-plus text-blue-500 text-2xl mb-2"></i>
                        <h4 class="font-medium">Contact Sync</h4>
                        <p class="text-sm text-gray-500">Sync data customer sebagai contact di CRM</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <i class="fas fa-handshake text-green-500 text-2xl mb-2"></i>
                        <h4 class="font-medium">Deal Tracking</h4>
                        <p class="text-sm text-gray-500">Buat deal otomatis saat customer berlangganan</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <i class="fas fa-history text-purple-500 text-2xl mb-2"></i>
                        <h4 class="font-medium">Activity Log</h4>
                        <p class="text-sm text-gray-500">Log aktivitas customer ke CRM</p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function testCrmConnection() {
    fetch('<?php echo e(route("admin.integration.crm.test")); ?>', { method: 'POST', headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' }})
        .then(r => r.json())
        .then(data => {
            const el = document.getElementById('testResult');
            el.classList.remove('hidden');
            el.className = 'mt-4 p-3 rounded-lg ' + (data.success ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800');
            el.innerHTML = '<i class="fas ' + (data.success ? 'fa-check-circle' : 'fa-times-circle') + ' mr-2"></i>' + data.message;
        });
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/integration/crm.blade.php ENDPATH**/ ?>