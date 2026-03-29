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

    DB::connection('radius')->table('radgroupreply')->where('attribute', 'Mikrotik-Group')->delete();

    $packages = App\Models\Package::all();
    $inserts = [];
    foreach ($packages as $pkg) {
        if (!empty($pkg->pppoe_profile)) {
            $inserts[] = [
                'groupname' => $pkg->pppoe_profile,
                'attribute' => 'Mikrotik-Group',
                'op' => ':=',
                'value' => $pkg->pppoe_profile
            ];
            // Fix any mistmatched radusergroup names due to typos being fixed
            DB::connection('radius')->table('radusergroup')
                ->whereIn('username', App\Models\Customer::where('package_id', $pkg->id)->pluck('pppoe_username')->toArray())
                ->update(['groupname' => $pkg->pppoe_profile]);
        }
    }
    
    if (!empty($inserts)) {
        DB::connection('radius')->table('radgroupreply')->insert($inserts);
    }
    echo "RADIUS Group attributes updated successfully!\n";
} else {
    echo "No radius setting\n";
}
