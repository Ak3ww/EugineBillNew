<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$radius = new \App\Services\RadiusService();
if(!$radius->isEnabled()) die("Radius disabled\n");

echo "--- radgroupreply ---\n";
foreach(\Illuminate\Support\Facades\DB::connection('radius')->table('radgroupreply')->get() as $row) {
    echo "{$row->groupname} | {$row->attribute} {$row->op} {$row->value}\n";
}
