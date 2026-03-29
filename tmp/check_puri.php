<?php
require __DIR__ . '/../vendor/autoload.php';

use RouterOS\Client;
use RouterOS\Query;

try {
    $client = new Client([
        'host' => '103.157.79.178',
        'port' => 8520,
        'user' => 'euginebill-api',
        'pass' => '@eugine0909',
        'timeout' => 5
    ]);

    $qFetch = new Query('/ppp/secret/print');
    $secrets = $client->query($qFetch)->read();
    
    echo "Sampel 5 Comment dari Mikrotik Puri:\n";
    $count = 0;
    foreach ($secrets as $s) {
        if (!empty($s['comment'])) {
            echo "- " . $s['name'] . ": " . $s['comment'] . "\n";
            $count++;
            if ($count >= 5) break; 
        }
    }
    
    if ($count == 0) echo "Puri: Belum ada yang pakai comment sama sekali.\n";
    
} catch (\Exception $e) {
    echo "Error Puri: " . $e->getMessage() . "\n";
}
