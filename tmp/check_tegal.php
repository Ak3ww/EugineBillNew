<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$router = \App\Models\Router::find(1);
$c = new \RouterOS\Client([
    'host' => $router->host,
    'user' => $router->username,
    'pass' => $router->password,
    'port' => (int)$router->port
]);

$q = new \RouterOS\Query('/ppp/secret/print');
$q->where('name', 'EMG-0233');
$secrets = $c->query($q)->read();

echo "Found " . count($secrets) . " secrets matching EMG-0233\n";
foreach($secrets as $s) {
    echo "Name: " . ($s['name'] ?? '') . " | Disabled: " . ($s['disabled'] ?? '') . " | Comment: " . ($s['comment'] ?? '') . "\n";
}
