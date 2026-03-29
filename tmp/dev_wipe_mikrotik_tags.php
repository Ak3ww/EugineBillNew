<?php
/**
 * WIPE MIKROTIK COMMENTS: Menghapus stamp [UID: ...] [NAS: ...] [RADIUS-FALLBACK]
 * sehingga rahasia kembali bersih (bisa di-import ulang dari awal) 
 */

echo "🚀 Memulai Pembersihan Tag Mikrotik...\n";
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Jalankan juga Full Wipe di Database Local (termasuk Tickets dll)
\Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
\App\Models\Customer::truncate();
try {
    \Illuminate\Support\Facades\DB::connection('radius')->table('radcheck')->truncate();
    \Illuminate\Support\Facades\DB::connection('radius')->table('radreply')->truncate();
    \Illuminate\Support\Facades\DB::connection('radius')->table('radusergroup')->truncate();
    \Illuminate\Support\Facades\DB::connection('radius')->table('radacct')->truncate();
} catch (\Exception $e) {}
\Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');
echo "✅ Database Local & RADIUS telah dibersihkan.\n";

$routers = \App\Models\Router::where('is_active', true)->get();

if ($routers->isEmpty()) {
    echo "❌ Tidak ada router aktif ditemukan!\n";
    exit(1);
}

foreach ($routers as $router) {
    echo "\n============================================\n";
    echo "Pembersihan Router: {$router->name} (ID: {$router->id})\n";
    echo "============================================\n";

    $svc = new \App\Services\MikrotikService();
    $svc->setRouter($router);

    if (!$svc->isConnected()) {
        echo "❌ Tidak bisa konek ke {$router->name}!\n";
        continue;
    }

    $client = $svc->getClient();

    try {
        echo "👉 Menghapus Tagging FALLBACK dan UID pada secrets...\n";
        $secrets = $client->query(new \RouterOS\Query('/ppp/secret/print'))->read();
        $cleaned = 0;
        foreach($secrets as $s) {
            if(isset($s['comment'])) {
                // Hapus string [UID: *] dan [NAS: *] dan [RADIUS-FALLBACK]
                $comment = $s['comment'];
                $comment = preg_replace('/\[UID:\s*.*?\]/', '', $comment);
                $comment = preg_replace('/\[NAS:\s*.*?\]/', '', $comment);
                $comment = str_replace('[RADIUS-FALLBACK]', '', $comment);
                $comment = trim($comment);
                
                // Jika isinya beda dengan awalnya, berarti kita bersihkan
                if ($comment !== trim($s['comment']) || $s['disabled'] === 'true') {
                    $upd = new \RouterOS\Query('/ppp/secret/set');
                    $upd->equal('.id', $s['.id']);
                    // Jika kosong, kita tetapkan string kosong
                    $upd->equal('comment', $comment);
                    // Bikin user kembali aktif! Seolah tak pernah tersentuh RADIUS
                    $upd->equal('disabled', 'no');
                    $client->query($upd)->read();
                    $cleaned++;
                }
            }
        }

        echo "\n✅ SELESAI! $cleaned user telah dibersihkan tag-nya & diaktifkan ulang rahasia lokalnya.\n";

    } catch (\Exception $e) {
        echo "❌ ERROR saat memproses {$router->name}: " . $e->getMessage() . "\n";
    }
}
echo "\nSemua proses Wipe (DB Lokal + Tag Mikrotik) selesai!\n";
