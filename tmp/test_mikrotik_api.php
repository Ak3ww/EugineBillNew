<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Router;
use \RouterOS\Client;
use RouterOS\Query;

$routers = Router::all();
foreach ($routers as $router) {
    echo "Testing router ID {$router->id} ({$router->name}) at {$router->host}\n";
    try {
        $client = new Client([
            'host' => $router->host,
            'user' => $router->username,
            'pass' => $router->password,
            'port' => (int)$router->port,
            'timeout' => 5, // shortened timeout for test
        ]);
        
        $query = (new Query('/system/resource/print'));
        $resource = $client->query($query)->read();
        if (!empty($resource)) {
            echo "✅ Connected! Uptime: " . $resource[0]['uptime'] . "\n";
        } else {
            echo "❌ Connected, but no resource data returned.\n";
        }
    } catch (\Exception $e) {
        echo "❌ Connection failed: " . $e->getMessage() . "\n";
    }
    echo "--------------------------\n";
}
