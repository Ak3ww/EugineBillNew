<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\Customer::where('pppoe_username', 'EMG26030007')->orWhere('pppoe_username', 'emg26030007')->first();
if ($user) {
    echo "UID: " . $user->username . "\n";
    $pkg = App\Models\Package::find($user->package_id);
    echo "Package Pppoe Profile: " . ($pkg ? $pkg->pppoe_profile : 'NONE') . "\n";
    $radcheck = DB::connection('radius')->table('radcheck')->where('username', $user->username)->get();
    echo "RADCHECK: " . json_encode($radcheck) . "\n";
    $radusergroup = DB::connection('radius')->table('radusergroup')->where('username', $user->username)->get();
    echo "RADUSERGROUP: " . json_encode($radusergroup) . "\n";
    $radreply = DB::connection('radius')->table('radreply')->where('username', $user->username)->get();
    echo "RADREPLY: " . json_encode($radreply) . "\n";
} else {
    echo "User not found\n";
}
