<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$radiusSetting = App\Models\IntegrationSetting::where('type', 'radius')->first();
config(['database.connections.radius' => [
    'driver' => 'mysql',
    'host' => $radiusSetting->config['host'] ?? '127.0.0.1',
    'port' => $radiusSetting->config['port'] ?? '3306',
    'database' => $radiusSetting->config['database'] ?? 'radius',
    'username' => $radiusSetting->config['username'] ?? 'root',
    'password' => $radiusSetting->config['password'] ?? '',
]]);
DB::purge('radius');

$user = App\Models\Customer::where('pppoe_username', 'EMG26030007')->orWhere('pppoe_username', 'emg26030007')->first();
if ($user) {
    $radcheck = DB::connection('radius')->table('radcheck')->where('username', $user->pppoe_username)->get();
    echo "RADCHECK: " . json_encode($radcheck, 128) . "\n";
    $raduser = DB::connection('radius')->table('radusergroup')->where('username', $user->pppoe_username)->get();
    echo "RADUSERGROUP: " . json_encode($raduser, 128) . "\n";
    $radreply = DB::connection('radius')->table('radreply')->where('username', $user->pppoe_username)->get();
    echo "RADREPLY: " . json_encode($radreply, 128) . "\n";

    $pkg = App\Models\Package::find($user->package_id);
    echo "PACKAGE ID: " . $user->package_id . " PROFILE: " . ($pkg ? $pkg->pppoe_profile : 'NONE') . "\n";
    echo "PACKAGE GROUP ATTRIBUTES: \n";
    $radgroupreply = DB::connection('radius')->table('radgroupreply')->where('groupname', $pkg->pppoe_profile ?? '')->get();
    echo json_encode($radgroupreply, 128) . "\n";
} else {
    echo "NOT FOUND\n";
}
