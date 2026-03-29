<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$radius = new \App\Services\RadiusService();
if(!$radius->isEnabled()) die("Radius disabled\n");

$customers = \App\Models\Customer::with('package')->whereNotNull('pppoe_username')->get();
$count = 0;
foreach($customers as $c) {
    if($c->package && !empty($c->package->mikrotik_profile)) {
        \Illuminate\Support\Facades\DB::connection('radius')->table('radusergroup')->where('username', $c->pppoe_username)->delete();
        \Illuminate\Support\Facades\DB::connection('radius')->table('radusergroup')->insert([
            'username' => $c->pppoe_username,
            'groupname' => $c->package->mikrotik_profile,
            'priority' => 1
        ]);
        $count++;
    }
}
echo "Successfully synced $count customers into radusergroup!\n";
