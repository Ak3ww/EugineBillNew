<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$mk = app(\App\Services\MikrotikService::class);
$router = App\Models\Router::first();
$mk->setRouter($router);
$client = $mk->getClient();

echo "Fetching Profiles...\n";
$q = new \RouterOS\Query('/ppp/profile/print');
$profiles = $client->query($q)->read();
echo "Found ".count($profiles)." profiles.\n";

echo "Fetching Pools...\n";
$q = new \RouterOS\Query('/ip/pool/print');
$pools = $client->query($q)->read();
echo "Found ".count($pools)." pools.\n";

echo "Fetching Addresses...\n";
$q = new \RouterOS\Query('/ip/address/print');
$addrs = $client->query($q)->read();
echo "Found ".count($addrs)." addrs.\n";
echo "DONE\n";
