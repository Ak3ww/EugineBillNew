<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$radiusSetting = App\Models\IntegrationSetting::where('type', 'radius')->first();
if ($radiusSetting) {
    config(['database.connections.radius' => [
        'driver' => 'mysql',
        'host' => $radiusSetting->config['host'] ?? '127.0.0.1',
        'port' => $radiusSetting->config['port'] ?? '3306',
        'database' => $radiusSetting->config['database'] ?? 'radius',
        'username' => $radiusSetting->config['username'] ?? 'root',
        'password' => $radiusSetting->config['password'] ?? '',
    ]]);
    DB::purge('radius');

    // Hapus setting Framed-Pool lama (biar gak bentrok)
    DB::connection('radius')->table('radgroupreply')->where('attribute', 'Framed-Pool')->delete();

    // Set pool-pppoe as fallback for all packages
    $packages = App\Models\Package::all();
    $inserts = [];
    foreach ($packages as $pkg) {
        if (!empty($pkg->pppoe_profile)) {
            $inserts[] = [
                'groupname' => $pkg->pppoe_profile,
                'attribute' => 'Framed-Pool',
                'op' => ':=',
                'value' => 'pool-pppoe'
            ];
        }
    }
    
    if (!empty($inserts)) {
        DB::connection('radius')->table('radgroupreply')->insert($inserts);
    }
    echo "RADIUS Group attributes updated successfully with Framed-Pool!\n";
} else {
    echo "No radius setting\n";
}
