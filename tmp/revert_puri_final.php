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
        'timeout' => 30
    ]);

    // Ambil SEMUA data, pake PROPLIST biar enteng dan ngga Timeout!
    $qFetch = new Query('/ppp/secret/print');
    $qFetch->equal('.proplist', '.id,comment,name');
    
    echo "Fetching dari Puri...\n";
    $secrets = $client->query($qFetch)->read();
    
    $count = 0;
    foreach ($secrets as $s) {
        $comment = $s['comment'] ?? '';
        
        // Cek jika comment mengandung kata UID atau NAS bawaan EugineBill
        if (strpos($comment, '[UID') !== false || strpos($comment, 'RADIUS-FALLBACK') !== false) {
            
            // Regex Pembersih Super Aman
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
                $count++;
            } catch (\Exception $e) {}
        }
    }
    
    echo "BERHASIL MEMBERSIHKAN $count COMMENT & ENABLE SEMUA!\n";
    
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
