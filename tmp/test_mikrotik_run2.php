<?php
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$router = App\Models\Router::find(1);
$m = app()->make(App\Services\MikrotikService::class);
$m->setRouter($router);
$c = $m->getClient();

$scriptName = 'test_euginebill_run_' . time();
$scriptBody = ":foreach i in=[/ppp/secret find name=\"EMG26030018\"] do={ /ppp/secret set \$i comment=\"[TEST-FOREACH-WORKS]\" disabled=yes }";

$addScript = new \RouterOS\Query('/system/script/add');
$addScript->equal('name', $scriptName);
$addScript->equal('source', $scriptBody);
$c->query($addScript)->read();

$printScript = new \RouterOS\Query('/system/script/print');
$printScript->where('name', $scriptName);
$scriptData = $c->query($printScript)->read();
$realId = $scriptData[0]['.id'];

$runScript = new \RouterOS\Query('/system/script/run');
$runScript->equal('.id', $realId); 
$c->query($runScript)->read();

$removeScript = new \RouterOS\Query('/system/script/remove');
$removeScript->equal('.id', $realId);
$c->query($removeScript)->read();

$verify = new \RouterOS\Query('/ppp/secret/print');
$verify->where('name', 'EMG26030018');
$ans = $c->query($verify)->read();
echo "Changed to: " . ($ans[0]['comment'] ?? 'FAILED');
