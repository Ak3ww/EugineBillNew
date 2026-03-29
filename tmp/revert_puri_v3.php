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
        'timeout' => 60
    ]);

    $scriptBody = "
:foreach s in=[/ppp/secret find] do={
  /ppp/secret set \$s disabled=no
  :local oldc [/ppp/secret get \$s comment]
  :if ([:len \$oldc] > 0) do={
    :local pos [:find \$oldc \"[UID:\"]
    :if ([:typeof \$pos] = \"num\") do={
        :if (\$pos > 0) do={
            :local newc [:pick \$oldc 0 \$pos]
            /ppp/secret set \$s comment=\$newc
        } else={
            /ppp/secret set \$s comment=\"\"
        }
    }
  }
}";

    $scriptName = 'euginebill_revert_puri_final';
    
    // Hapus script lama jika ada
    try {
        $qDel = new Query('/system/script/remove');
        $qDel->equal('numbers', $scriptName);
        $client->query($qDel)->read();
    } catch(\Exception $e) {}

    // Tambahkan script
    $qAdd = new Query('/system/script/add');
    $qAdd->equal('name', $scriptName);
    $qAdd->equal('source', $scriptBody);
    $client->query($qAdd)->read();
    
    // Jalankan secara internal
    $qRun = new Query('/system/script/run');
    $qRun->equal('numbers', $scriptName);
    $client->query($qRun)->read();
    
    // Hapus script
    $qDel = new Query('/system/script/remove');
    $qDel->equal('numbers', $scriptName);
    $client->query($qDel)->read();

    echo "Revert Comment Puri SUCCESS! Dihajar dari dalam NATIVELY tanpa Timeout!\n";
    
} catch (\Exception $e) {
    echo "Gagal konek ke Puri: " . $e->getMessage() . "\n";
}
