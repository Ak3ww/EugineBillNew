<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$router = \App\Models\Router::find(1);
$c = new \RouterOS\Client(['host' => $router->host, 'user' => $router->username, 'pass' => $router->password, 'port' => (int)$router->port]);
$q = new \RouterOS\Query('/ppp/secret/print');
$secrets = $c->query($q)->read();

$found = false;
foreach($secrets as $s) {
    if (isset($s['name']) && strpos($s['name'], '0234') !== false) {
        echo "MATCH: Name: {$s['name']} | Disabled: {$s['disabled']} | Comment: " . ($s['comment']??'') . "\n";
        $found = true;
    }
}
if (!$found) echo "Absolutely not found.\n";
