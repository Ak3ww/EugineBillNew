<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $mikrotik = app(\App\Services\MikrotikService::class);
    if (!$mikrotik->isConnected()) {
        echo "Failed to connect to Mikrotik\n";
        exit;
    }
    
    $c = $mikrotik->getClient();
    
    echo "=== IP POOLS ===\n";
    $pools = $c->query(new \RouterOS\Query('/ip/pool/print'))->read();
    foreach ($pools as $p) {
        echo "Name: " . ($p['name'] ?? 'none') . " | Ranges: " . ($p['ranges'] ?? '') . "\n";
    }
    
    echo "\n=== PPP PROFILES ===\n";
    $profiles = $c->query(new \RouterOS\Query('/ppp/profile/print'))->read();
    foreach ($profiles as $p) {
        if ($p['name'] !== 'default' && $p['name'] !== 'default-encryption') {
            echo "Name: " . ($p['name'] ?? 'none') . 
                 " | Local: " . ($p['local-address'] ?? 'none') . 
                 " | Remote: " . ($p['remote-address'] ?? 'none') . "\n";
        }
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
