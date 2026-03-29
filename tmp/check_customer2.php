<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$custs = \App\Models\Customer::latest('id')->limit(5)->get();
foreach($custs as $c) {
    echo "ID: {$c->id} | Name: {$c->name} | UID: {$c->pppoe_username} | Router: {$c->router_id} \n";
}
