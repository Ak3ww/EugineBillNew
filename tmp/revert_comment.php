<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

function revertRouter($routerId) {
    echo "Reverting Router $routerId...\n";
    $router = App\Models\Router::find($routerId);
    if (!$router) return;
    
    $m = app()->make(App\Services\MikrotikService::class);
    $m->setRouter($router);
    try {
        $c = $m->getClient();
        $qActive = new \RouterOS\Query('/ppp/active/print');
        $actives = $c->query($qActive)->read();
        
        $revertedCount = 0;
        foreach($actives as $act) {
            if(isset($act['name']) && isset($act['comment'])) {
                $username = $act['name'];
                $oldComment = $act['comment'];
                
                // Cek if old comment hasn't been overwritten in active yet
                if (strpos($oldComment, '[UID:') !== false && strpos($oldComment, 'RADIUS-FALLBACK') !== false) {
                    continue; // This connection was established AFTER our overwrite!
                }

                $qSet = new \RouterOS\Query('/ppp/secret/set');
                $qSet->equal('numbers', $username);
                $qSet->equal('comment', $oldComment);
                $qSet->equal('disabled', 'no');
                try {
                    $c->query($qSet)->read();
                    $revertedCount++;
                } catch(\Exception $e) {}
            }
        }
        
        // Also revert those who were disconnected or didn't have active connections:
        // By replacing the whole text with just the name or nothing?
        // Since database only has "name", maybe we fall back to database name if they have no active connection
        $customers = App\Models\Customer::where('router_id', $routerId)->get();
        $fallbackCount = 0;
        foreach ($customers as $cust) {
            $qPrint = new \RouterOS\Query('/ppp/secret/print');
            $qPrint->where('name', $cust->pppoe_username);
            $sec = $c->query($qPrint)->read();
            if (isset($sec[0]) && strpos($sec[0]['comment'] ?? '', '[UID:') !== false) {
                // Secret is still the overwritten one, meaning it wasn't fixed by active list
                $qSet = new \RouterOS\Query('/ppp/secret/set');
                $qSet->equal('numbers', $cust->pppoe_username);
                $qSet->equal('comment', $cust->name); // fallback is just their clean name
                $qSet->equal('disabled', 'no');
                try {
                    $c->query($qSet)->read();
                    $fallbackCount++;
                } catch (\Exception $e) {}
            }
        }

        echo "=> Reverted $revertedCount secrets from Active cache, and $fallbackCount secrets from Database Name fallback.\n";
    } catch (\Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}

revertRouter(1);
revertRouter(2);
echo "Revert complete!\n";
