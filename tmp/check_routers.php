<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$rs = \App\Models\Router::all();
foreach($rs as $r) {
    echo "ID: {$r->id} | Name: {$r->name} | Host: {$r->host} | Port: {$r->port}\n";
}
