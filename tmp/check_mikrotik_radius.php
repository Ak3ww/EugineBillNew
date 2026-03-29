<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $routers = \App\Models\Router::where('is_active', true)->get();
    foreach ($routers as $router) {
        echo "Router: {$router->name}\n";
        $svc = new \App\Services\MikrotikService();
        $svc->setRouter($router);
        if (!$svc->isConnected()) {
            echo "  Not connected\n";
            continue;
        }
        $client = $svc->getClient();
        
        $q = new \RouterOS\Query('/radius/print');
        $res = $client->query($q)->read();
        echo "  Radius Servers: " . json_encode($res) . "\n";
        
        $q2 = new \RouterOS\Query('/ppp/aaa/print');
        $res2 = $client->query($q2)->read();
        echo "  PPP AAA: " . json_encode($res2) . "\n";
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
