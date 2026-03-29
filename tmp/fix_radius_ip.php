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

    $customers = App\Models\Customer::whereNotNull('static_ip')->get();
    $inserts = [];
    foreach ($customers as $c) {
        $inserts[] = [
            'username' => $c->pppoe_username,
            'attribute' => 'Framed-IP-Address',
            'op' => ':=',
            'value' => $c->static_ip
        ];
    }

    if (!empty($inserts)) {
        // Hapus IP lama supaya gak bentrok
        DB::connection('radius')->table('radreply')->where('attribute', 'Framed-IP-Address')->delete();
        DB::connection('radius')->table('radreply')->insert($inserts);
    }
    
    // Default Pool check? Some might not have static IP and rely on Profile Pool. But if Profile pool is missing, they still won't get IP.
    
    echo "Static IPs have been synced to RADIUS as Framed-IP-Address!\n";
} else {
    echo "No radius setting\n";
}
