<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$cust = \App\Models\Customer::find(239);
$router = \App\Models\Router::find($cust->router_id);

$mikrotik = app(\App\Services\MikrotikService::class);
$mikrotik->setRouter($router);

if ($mikrotik->isConnected()) {
    echo "Is connected: TRUE\n";
    $c = $mikrotik->getClient();
    $qAdd = new \RouterOS\Query('/ppp/secret/add');
    $qAdd->equal('name', $cust->pppoe_username . '-test');
    $qAdd->equal('password', $cust->pppoe_password);
    $qAdd->equal('profile', 'default'); // Mocking profile
    // omitting local/remote address to avoid pool issues
    $qAdd->equal('disabled', 'yes');
    $qAdd->equal('comment', "{$cust->name} [NAS: {$router->name}] [RADIUS-FALLBACK]");
    
    try {
        echo "Executing push to Mikrotik...\n";
        $res = $c->query($qAdd)->read();
        echo "Push Success! Response: \n";
        print_r($res);
    } catch (\Exception $e) {
        echo "Mikrotik Exception Caught: " . $e->getMessage() . "\n";
    }
} else {
    echo "Is connected: FALSE\n";
}
