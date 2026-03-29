<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$radius = new \App\Services\RadiusService();
if(!$radius->isEnabled()) die("Radius disabled");

$entries = \Illuminate\Support\Facades\DB::connection('radius')->table('radreply')->orderBy('id', 'desc')->limit(10)->get();
foreach($entries as $e) {
    echo "{$e->username} | {$e->attribute} | {$e->value}\n";
}
