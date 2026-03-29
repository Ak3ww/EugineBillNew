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

    echo "Koneksi ke Mikrotik Puri berhasil...\n";

    // Gunakan iterator/limit jika print terlalu besar untuk 1 kali request
    $qFetch = new Query('/ppp/secret/print');
    $qFetch->equal('.proplist', '.id,name,comment,disabled');
    $secrets = $client->query($qFetch)->read();
    
    $cleaned = 0;
    foreach ($secrets as $s) {
        $comment = $s['comment'] ?? '';
        if (strpos($comment, '[UID:') !== false || strpos($comment, '[RADIUS-FALLBACK]') !== false) {
            
            // Bersihkan Tag EugineBill
            $newComment = preg_replace('/\[UID:.*?\].*?\[RADIUS-FALLBACK\]/', '', $comment);
            $newComment = str_replace('[RADIUS-FALLBACK]', '', $newComment);
            $newComment = preg_replace('/\[NAS:.*?\]/', '', $newComment);
            $newComment = preg_replace('/\[UID:.*?\]/', '', $newComment);
            $newComment = trim($newComment);

            $qSet = new Query('/ppp/secret/set');
            $qSet->equal('.id', $s['.id']);
            $qSet->equal('comment', $newComment);
            $qSet->equal('disabled', 'no'); 
            
            try {
                $client->query($qSet)->read();
                $cleaned++;
                echo "Reverted {$s['name']}...\n";
            } catch (\Exception $e) {
                echo "Failed to revert {$s['name']}: " . $e->getMessage() . "\n";
            }
        }
    }
    
    echo "=> Selesai! Berhasil membersihkan dan meng-enable $cleaned secret yang ngaco di Mikrotik Puri. 😎\n";
    
} catch (\Exception $e) {
    echo "Gagal konek ke Puri: " . $e->getMessage() . "\n";
}
