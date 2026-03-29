<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$router = App\Models\Router::find(1);
$m = app()->make(App\Services\MikrotikService::class);
$m->setRouter($router);
$c = $m->getClient();

// Dummy customers for test
$customers = App\Models\Customer::where('router_id', 1)->whereNotNull('pppoe_username')->take(2)->get();
$lines = [];
foreach ($customers as $cust) {
    $lines[] = "/ppp/secret set [find name=\"{$cust->pppoe_username}\"] comment=\"[TEST-TINKER: {$cust->username}]\"";
}
$scriptBody = implode("\n", $lines);
$scriptName = 'test_euginebill_run_' . time();

echo "1. Adding script $scriptName...\n";
$addScript = new \RouterOS\Query('/system/script/add');
$addScript->equal('name', $scriptName);
$addScript->equal('source', $scriptBody);
$c->query($addScript)->read();

echo "2. Running script $scriptName...\n";
$runScript = new \RouterOS\Query('/system/script/run');
$runScript->equal('.id', $scriptName); 
$c->query($runScript)->read();

echo "3. Removing script $scriptName...\n";
$removeScript = new \RouterOS\Query('/system/script/remove');
$removeScript->equal('.id', $scriptName);
$c->query($removeScript)->read();

echo "All done! Did secrets get commented?\n";
