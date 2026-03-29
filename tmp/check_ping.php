<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$routers = \App\Models\Router::all();
foreach($routers as $r) {
    try {
        $c = new \RouterOS\Client([
            'host'=>$r->host,
            'user'=>$r->username,
            'pass'=>$r->password,
            'port'=>(int)$r->port
        ]);
        $q = new \RouterOS\Query('/ppp/active/print');
        $res = $c->query($q)->read();
        
        $count = count(is_array($res) ? $res : []);
        echo $r->name . ' active PPPoE sessions: ' . $count . "\n";

        // Let's test pinging 8.8.8.8 to see if Mikrotik Puri can ping OUTSIDE,
        // or just ping a known local address 
        $pingQ = new \RouterOS\Query('/ping');
        $pingQ->equal('address', '8.8.8.8');
        $pingQ->equal('count', '1');
        
        $pingRes = $c->query($pingQ)->read();
        $isOnlinePing = false;
        if(is_array($pingRes)) {
            foreach($pingRes as $pr) {
                if(isset($pr['received']) && (int)$pr['received'] > 0) {
                    $isOnlinePing = true; break;
                }
            }
        }
        echo " > Can ping Google? " . ($isOnlinePing ? "Yes" : "No") . "\n";

    } catch(\Exception $e) {
        echo $r->name . ' error: ' . $e->getMessage() . "\n";
    }
}
