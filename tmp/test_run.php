<?php
$router = App\Models\Router::find(1);
$m = app()->make(App\Services\MikrotikService::class);
$m->setRouter($router);
$c = $m->getClient();

// test add script
$scName = 'test_tinker_sync';
$addScript = new \RouterOS\Query('/system/script/add');
$addScript->equal('name', $scName);
$addScript->equal('source', "/log error \"Test script via tinker works!\";");
$c->query($addScript)->read();

// run it directly
$run = new \RouterOS\Query('/system/script/run');
$run->equal('.id', $scName);
$c->query($run)->read();

// delete
$del = new \RouterOS\Query('/system/script/remove');
$del->equal('.id', $scName);
$c->query($del)->read();

echo "Done running script instantly!\n";
