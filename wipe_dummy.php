<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

DB::statement('SET FOREIGN_KEY_CHECKS=0');

// All tables to be wiped so the GUI is a "Blank Canvas"
$tablesToWipe = [
    'customers',
    'packages',
    'invoices',
    'payments',
    'technicians',
    'collectors',
    'agents',
    'agent_balances',
    'agent_transactions',
    'agent_vouchers',
    'agent_monthly_payments',
    'agent_balance_requests',
    'agent_notifications',
    'odps',
    'network_segments',
    'cable_routes',
    'onu_devices',
    'cable_maintenance_logs',
    'tickets',
    'ticket_replies',
    'voucher_pricings',
    'voucher_purchases',
    'voucher_delivery_logs',
    'hotspot_profiles',
    'hotspot_users',
    'olt_devices',
    'monthly_summaries',
    'whatsapp_logs',
    'orders',
];

$cleared = 0;
foreach ($tablesToWipe as $table) {
    if (Schema::hasTable($table)) {
        DB::table($table)->truncate();
        $cleared++;
        echo "Laci tabel '$table' berhasil dibersihkan.\n";
    }
}

DB::statement('SET FOREIGN_KEY_CHECKS=1');

echo "\n--- SUCCESS! ---\n";
echo "Sebanyak $cleared Tabel Dummy berhasil dicuci bersih 100% tanpa menyentuh strukturnya atau konfigurasi bawaan (AppSettings & Users tetap aman).\n";
