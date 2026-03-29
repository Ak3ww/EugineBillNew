<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

function revertClean($routerId) {
    $router = App\Models\Router::find($routerId);
    if (!$router) {
        echo "Router $routerId not found.\n";
        return;
    }
    
    echo "Cleaning router {$router->name}...\n";
    $m = app()->make(App\Services\MikrotikService::class);
    $m->setRouter($router);
    try {
        $c = $m->getClient();
        $qFetch = new \RouterOS\Query('/ppp/secret/print');
        $secrets = $c->query($qFetch)->read();
        
        $cleaned = 0;
        foreach ($secrets as $s) {
            $comment = $s['comment'] ?? '';
            if (strpos($comment, '[UID:') !== false || strpos($comment, '[RADIUS-FALLBACK]') !== false) {
                // Regex: remove any variants of [UID: xxx] [NAS: yyy] [RADIUS-FALLBACK]
                $newComment = preg_replace('/\[UID:.*?\].*?\[RADIUS-FALLBACK\]/', '', $comment);
                $newComment = trim($newComment);
                // Also clean up stray standalone tags if they exist
                $newComment = preg_replace('/\[UID:.*?\]/', '', $newComment);
                $newComment = preg_replace('/\[NAS:.*?\]/', '', $newComment);
                $newComment = str_replace('[RADIUS-FALLBACK]', '', $newComment);
                $newComment = str_replace('[TEST-TINKER:  ]', '', $newComment);
                $newComment = trim($newComment);

                $qSet = new \RouterOS\Query('/ppp/secret/set');
                $qSet->equal('.id', $s['.id']);
                $qSet->equal('comment', $newComment);
                $qSet->equal('disabled', 'no'); // Enable balik semua local secret!
                
                try {
                    $c->query($qSet)->read();
                    $cleaned++;
                } catch (\Exception $e) {}
            }
        }
        echo "=> Cleaned and Re-enabled $cleaned secrets on {$router->name}!\n";
    } catch (\Exception $e) {
        echo "Error on {$router->name}: " . $e->getMessage() . "\n";
    }
}

revertClean(1); // Tegal
revertClean(2); // Puri
