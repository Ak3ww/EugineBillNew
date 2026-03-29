<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

App\Models\IntegrationSetting::where('type', 'radius')->update([
    'config' => [
        'host' => '10.10.10.2',
        'port' => '3306',
        'database' => 'radius',
        'username' => 'radius',
        'password' => 'radius'
    ]
]);

config(['database.connections.radius' => [
    'driver' => 'mysql',
    'host' => '10.10.10.2',
    'port' => '3306',
    'database' => 'radius',
    'username' => 'radius',
    'password' => 'radius',
]]);
DB::purge('radius');

try {
    DB::connection('radius')->getPdo();
    echo "Connected perfectly to RADIUS!\n";

    DB::connection('radius')->table('radcheck')->truncate();
    DB::connection('radius')->table('radreply')->truncate();
    DB::connection('radius')->table('radusergroup')->truncate();
    DB::connection('radius')->table('radgroupreply')->truncate();
    DB::connection('radius')->table('radacct')->truncate();

    echo "RADIUS Tables Cleared Successfully!\n";
} catch (\Exception $e) {
    echo "RADIUS Error: " . $e->getMessage() . "\n";
}
