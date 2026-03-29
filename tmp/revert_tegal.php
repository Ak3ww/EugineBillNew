<?php
require __DIR__ . '/../vendor/autoload.php';

use RouterOS\Client;
use RouterOS\Query;

try {
    // Konek manual ke Tegal tanpa perlu database karena db sudah bersih (di-wipe)
    $client = new Client([
        'host' => '172.168.1.1',
        'port' => 8728,
        'user' => 'admin',
        'pass' => 'admin',
        'timeout' => 5
    ]);

    echo "Koneksi ke Mikrotik Tegal berhasil...\n";

    $qFetch = new Query('/ppp/secret/print');
    $secrets = $client->query($qFetch)->read();
    
    $cleaned = 0;
    foreach ($secrets as $s) {
        $comment = $s['comment'] ?? '';
        if (strpos($comment, '[UID:') !== false || strpos($comment, '[RADIUS-FALLBACK]') !== false) {
            
            // Regex untuk membersihkan tag EugineBill
            $newComment = preg_replace('/\[UID:.*?\].*?\[RADIUS-FALLBACK\]/', '', $comment);
            $newComment = trim($newComment);
            $newComment = preg_replace('/\[UID:.*?\]/', '', $newComment);
            $newComment = preg_replace('/\[NAS:.*?\]/', '', $newComment);
            $newComment = str_replace('[RADIUS-FALLBACK]', '', $newComment);
            $newComment = str_replace('[TEST-TINKER:  ]', '', $newComment);
            $newComment = trim($newComment);

            $qSet = new Query('/ppp/secret/set');
            $qSet->equal('.id', $s['.id']);
            $qSet->equal('comment', $newComment);
            $qSet->equal('disabled', 'no'); // Enable balik ke posisi natural
            
            try {
                $client->query($qSet)->read();
                $cleaned++;
            } catch (\Exception $e) {}
        }
    }
    
    echo "=> Selesai! Berhasil membersihkan dan meng-enable kembali $cleaned komentar rahasia di Mikrotik Tegal. 😎\n";
    
} catch (\Exception $e) {
    echo "Gagal konek ke Tegal: " . $e->getMessage() . "\n";
}
