<?php
require __DIR__ . '/../vendor/autoload.php';

use RouterOS\Client;
use RouterOS\Query;

try {
    $client = new Client([
        'host' => '172.168.1.1',
        'port' => 8728,
        'user' => 'admin',
        'pass' => 'admin',
        'timeout' => 5
    ]);

    echo "Koneksi ke Tegal untuk Operasi Penyelamatan (Rescue)...\n";

    // 1. Tarik Data Tersembunyi (Cache) di Kumpulan Client Aktif
    $qActive = new Query('/ppp/active/print');
    $actives = $client->query($qActive)->read();
    
    $recovered = 0;
    foreach($actives as $act) {
        if(isset($act['name']) && isset($act['comment'])) {
            $username = $act['name'];
            $oldComment = $act['comment']; // Ini berisi string murni saat dia online duluan!
            
            // Bypass string kosong
            if (empty(trim($oldComment))) continue;
            // Kalau masih ada sisa UID EugineBill, kita bersihkan dulu
            $cleanComment = preg_replace('/\[UID:.*?\].*?\[RADIUS-FALLBACK\]/', '', $oldComment);
            $cleanComment = preg_replace('/\[NAS:.*?\]/', '', $cleanComment);
            $cleanComment = str_replace('[RADIUS-FALLBACK]', '', $cleanComment);
            $cleanComment = trim($cleanComment);

            $qSet = new Query('/ppp/secret/set');
            $qSet->equal('numbers', $username);
            $qSet->equal('comment', $cleanComment); // Balikin comment murni yang terselamatkan
            
            try {
                $client->query($qSet)->read();
                $recovered++;
            } catch(\Exception $e) {}
        }
    }

    echo "=> Misi Rescue Selesai. Diselamatkan: $recovered Comments Asli Peninggalan dari /ppp/active Cache!\n";
    
} catch (\Exception $e) {
    echo "Operasi Gagal: " . $e->getMessage() . "\n";
}
