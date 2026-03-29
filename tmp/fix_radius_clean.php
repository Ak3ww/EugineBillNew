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

    // Hapus setting Framed-Pool karena salah nama (case-sensitive)
    // Dan biarkan Mikrotik yang ngatur IP secara mandiri pakai Profile = Mikrotik-Group
    DB::connection('radius')->table('radgroupreply')
        ->where('attribute', 'Framed-Pool')
        ->delete();

    // Hapus juga Framed-IP-Address yang static IP tadi dari radreply,
    // karena ternyata user ini gak punya static IP dan harusnya pakai POOL
    DB::connection('radius')->table('radreply')
        ->where('attribute', 'Framed-IP-Address')
        ->where('value', 'pool-pppoe') // just in case it was incorrectly saved
        ->delete();

    echo "RADIUS Attributes cleaned! Now depending purely on Mikrotik-Group Profile natively.\n";
} else {
    echo "No radius setting\n";
}
