<?php
/**
 * ONE-TIME SCRIPT: Sync existing Customers → RADIUS radcheck
 * Jalankan: php tmp/sync_radius_from_customers.php
 * 
 * Aman: tidak menyentuh Mikrotik, tidak mengubah comment apapun.
 * Hanya menulis ke tabel radcheck & radusergroup di database RADIUS.
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Customer;
use App\Models\Package;
use App\Services\RadiusService;
use Illuminate\Support\Facades\DB;

$radius = new RadiusService();

if (!$radius->isEnabled()) {
    echo "❌ RADIUS tidak aktif. Cek pengaturan di /admin/settings/radius\n";
    exit(1);
}

// Ambil semua customer yang punya pppoe_username (hasil import Mikrotik)
$customers = Customer::whereNotNull('pppoe_username')
    ->whereNotNull('pppoe_password')
    ->with('package')
    ->get();

echo "📦 Ditemukan {$customers->count()} customer PPPoE untuk disync ke RADIUS...\n\n";

$success = 0;
$failed  = 0;
$skipped = 0;

foreach ($customers as $customer) {
    $username = $customer->pppoe_username;
    $password = $customer->pppoe_password;

    if (empty($username) || empty($password)) {
        echo "  ⚠️  SKIP {$username}: username/password kosong\n";
        $skipped++;
        continue;
    }

    try {
        // Hapus entry lama (biar tidak duplikat)
        $radius->deleteUser($username);

        // Buat user baru di radcheck
        $radius->createUser($username, $password);

        // Assign ke group bandwidth sesuai package
        $profileName = $customer->package?->pppoe_profile ?? null;
        if ($profileName) {
            $radius->assignGroup($username, $profileName);
            echo "  ✅ {$username} → group: {$profileName}\n";
        } else {
            echo "  ✅ {$username} (no package group)\n";
        }

        $success++;
    } catch (\Exception $e) {
        echo "  ❌ GAGAL {$username}: " . $e->getMessage() . "\n";
        $failed++;
    }
}

echo "\n";
echo "========================================\n";
echo "✅ Berhasil  : {$success} user\n";
echo "⚠️  Dilewati : {$skipped} user\n";
echo "❌ Gagal     : {$failed} user\n";
echo "========================================\n";
echo "\nDone! Sekarang coba paksa disconnect 1 user dan lihat apakah RADIUS muncul di log Mikrotik.\n";
