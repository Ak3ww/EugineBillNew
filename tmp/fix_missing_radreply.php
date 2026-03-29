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

    $customers = \App\Models\Customer::with('package')->where('status', 'active')->whereNotNull('pppoe_username')->get();
    
    foreach ($customers as $c) {
        $profile = $c->package->mikrotik_profile ?? 'default';
        
        \Illuminate\Support\Facades\DB::connection('radius')->table('radusergroup')
            ->updateOrInsert(
                ['username' => $c->pppoe_username],
                ['groupname' => $profile, 'priority' => 1]
            );

        \Illuminate\Support\Facades\DB::connection('radius')->table('radreply')
            ->updateOrInsert(
                ['username' => $c->pppoe_username, 'attribute' => 'Mikrotik-Group'],
                ['op' => ':=', 'value' => $profile]
            );
    }
    echo "Fixed missing radreply and radusergroup for " . count($customers) . " clients!\n";
}
