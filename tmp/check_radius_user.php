<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$radius = new \App\Services\RadiusService();
if(!$radius->isEnabled()) die("Radius disabled\n");

$u = 'EMG26030007';
echo "--- radcheck ---\n";
foreach(\Illuminate\Support\Facades\DB::connection('radius')->table('radcheck')->where('username', $u)->get() as $row) {
    echo "{$row->attribute} {$row->op} {$row->value}\n";
}
echo "--- radreply ---\n";
foreach(\Illuminate\Support\Facades\DB::connection('radius')->table('radreply')->where('username', $u)->get() as $row) {
    echo "{$row->attribute} {$row->op} {$row->value}\n";
}
echo "--- radusergroup ---\n";
foreach(\Illuminate\Support\Facades\DB::connection('radius')->table('radusergroup')->where('username', $u)->get() as $row) {
    echo "Group: {$row->groupname}\n";
}
