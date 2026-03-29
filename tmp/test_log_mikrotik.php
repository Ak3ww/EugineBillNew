<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$router = App\Models\Router::find(1);
$m = app()->make(App\Services\MikrotikService::class);
$m->setRouter($router);
$c = $m->getClient();
$q = new \RouterOS\Query('/log/print');
$logs = $c->query($q)->read();
$recent = array_slice($logs, -10);
foreach($recent as $l) {
    if (isset($l['message'])) echo $l['time'] . ' [' . ($l['topics']??'') . '] ' . $l['message'] . "\n";
}
