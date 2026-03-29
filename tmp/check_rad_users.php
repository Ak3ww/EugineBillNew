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

    echo "== RADUSERGROUP ==\n";
    print_r(DB::connection('radius')->table('radusergroup')->where('username', 'EMG26030007')->get()->toArray());
    echo "\n== RADREPLY ==\n";
    print_r(DB::connection('radius')->table('radreply')->where('username', 'EMG26030007')->get()->toArray());
}
