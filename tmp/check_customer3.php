<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$c = \App\Models\Customer::find(241);
echo "Local: '{$c->local_address}'\n";
echo "Remote: '{$c->remote_address}'\n";
var_dump($c->remote_address === null);
var_dump($c->remote_address === '');
