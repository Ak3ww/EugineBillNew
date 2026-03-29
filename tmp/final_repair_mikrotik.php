<?php
/**
 * REPAIR SCRIPT: Fix Fallback & Stability
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Router;
use App\Services\MikrotikService;
use RouterOS\Query;

$routers = Router::where('is_active', true)->get();

if ($routers->isEmpty()) {
    echo "❌ Tidak ada router aktif ditemukan!\n";
    exit(1);
}

foreach ($routers as $router) {
    echo "\n============================================\n";
    echo "Memproses Router: {$router->name} (ID: {$router->id})\n";
    echo "============================================\n";

    $svc = new MikrotikService();
    $svc->setRouter($router);

    if (!$svc->isConnected()) {
        echo "❌ Tidak bisa konek ke {$router->name}!\n";
        continue;
    }

    $client = $svc->getClientForTest();

    try {
        echo "🚀 Memulai Stabilisasi...\n";

        // 1. Set Interim Update (Accounting) biar gak putus-putus
        echo "👉 Setting Interim Update 2m...\n";
        $q = new Query('/ppp/aaa/set');
        $q->equal('use-radius', 'yes');
        $q->equal('interim-update', '2m');
        $client->query($q)->read();

        // 2. Fix Netwatch Fallback
        echo "👉 Re-deploying Netwatch Fallback...\n";
        
        // Hapus lama kalau ada
        $check = new Query('/tool/netwatch/print');
        $check->where('comment', 'EugineBill Dual-Protocol Fallback');
        $existing = $client->query($check)->read();
        foreach($existing as $e) {
            $del = new Query('/tool/netwatch/remove');
            $del->equal('.id', $e['.id']);
            $client->query($del)->read();
        }

        $radiusIp = '10.10.10.2';
        // Gunakan 'where' agar pencarian regex lebih akurat di RouterOS
        $downScript = '/radius disable [find]; /ppp/secret enable [find where comment~"FALLBACK"]; /log error "[EUGINEBILL] RADIUS DEAD! Local Secrets ACTIVE!";';
        $upScript = '/ppp/secret disable [find where comment~"FALLBACK"]; /radius enable [find]; /log warning "[EUGINEBILL] RADIUS UP! Switching users back to RADIUS..."; :foreach i in=[/ppp/active find] do={ :local activeName [/ppp/active get $i name]; :local secretId [/ppp/secret find name=$activeName]; :if ($secretId != "") do={ :if ([/ppp/secret get $secretId comment]~"FALLBACK") do={ /ppp/active remove $i; :delay 200ms; } } };';

        $add = new Query('/tool/netwatch/add');
        $add->equal('host', $radiusIp);
        $add->equal('interval', '30s');
        $add->equal('timeout', '3s');
        $add->equal('down-script', $downScript);
        $add->equal('up-script', $upScript);
        $add->equal('comment', 'EugineBill Dual-Protocol Fallback');
        $client->query($add)->read();

        // 3. Pastikan Tagging FALLBACK di User
        echo "👉 Memeriksa Tagging FALLBACK pada secrets...\n";
        $secrets = $client->query(new Query('/ppp/secret/print'))->read();
        $tagged = 0;
        foreach($secrets as $s) {
            if(isset($s['comment']) && strpos($s['comment'], 'UID:') !== false && strpos($s['comment'], 'FALLBACK') === false) {
                $upd = new Query('/ppp/secret/set');
                $upd->equal('.id', $s['.id']);
                $upd->equal('comment', $s['comment'] . ' [RADIUS-FALLBACK]');
                $client->query($upd)->read();
                $tagged++;
            }
        }

        echo "\n✅ SELESAI untuk {$router->name}! $tagged user diperkuat tagging-nya.\n";
        echo "✅ Interim Update DISET.\n";
        echo "✅ Netwatch FIXED.\n";

    } catch (\Exception $e) {
        echo "❌ ERROR saat memproses {$router->name}: " . $e->getMessage() . "\n";
    }
}

echo "\nSemua proses selesai! Bapak bisa tidur dengan tenang sekarang! 💤\n";
