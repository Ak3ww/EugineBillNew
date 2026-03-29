<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$r = \App\Models\Router::find(1);
$c = new \RouterOS\Client([
    'host' => $r->host,
    'user' => $r->username,
    'pass' => $r->password,
    'port' => (int)$r->port
]);

$qAdd = new \RouterOS\Query('/ppp/secret/add');
$qAdd->equal('name', 'test_bad_req');
$qAdd->equal('password', '1234');
$qAdd->equal('profile', 'UNKNOWN_PROFILE_ERROR');
$res = $c->query($qAdd)->read();

print_r($res);
