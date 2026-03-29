<?php
// Quick dev-wipe via CLI
chdir(__DIR__ . '/..');
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$DB = \Illuminate\Support\Facades\DB::class;
$DB::statement('SET FOREIGN_KEY_CHECKS=0;');

$tables = ['customers','invoices','payments','orders','tickets','ticket_replies',
           'hotspot_vouchers','voucher_purchases','agent_transactions',
           'whatsapp_logs','network_alerts','packages','integration_settings','routers'];

foreach ($tables as $t) {
    try { $DB::table($t)->truncate(); echo "✅ $t\n"; }
    catch (Exception $e) { echo "⚠️  $t: " . $e->getMessage() . "\n"; }
}

try {
    $DB::connection('radius')->table('radcheck')->truncate();
    $DB::connection('radius')->table('radreply')->truncate();
    $DB::connection('radius')->table('radusergroup')->truncate();
    $DB::connection('radius')->table('radacct')->truncate();
    $DB::connection('radius')->table('nas')->truncate();
    echo "✅ RADIUS tables\n";
} catch (Exception $e) {
    echo "⚠️  RADIUS: " . $e->getMessage() . "\n";
}

$DB::statement('SET FOREIGN_KEY_CHECKS=1;');

echo "\n=== WIPE SELESAI ===\n";
echo "Customers: " . \App\Models\Customer::count() . "\n";
echo "Packages: " . \App\Models\Package::count() . "\n";
echo "IntegrationSettings: " . \App\Models\IntegrationSetting::count() . "\n";
