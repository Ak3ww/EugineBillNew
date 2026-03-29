<?php
require __DIR__.'/../vendor/autoload.php';
$c = new \RouterOS\Client(['host'=>'172.168.1.1','user'=>'admin','pass'=>'admin','port'=>8728]);

$scriptCode = <<<EOT
:do {
    :local pings [/ping 10.10.10.2 count=5]; 
    :if (\$pings = 0) do={ 
        /log error "RADIUS DEAD! Executing test enable!"; 
        /ppp secret enable [find comment~"FALLBACK"]; 
        /log error "Test enable success!";
    } else={ 
        /log warning "Netwatch sempat drop, tapi Ping Verifikasi sukses (Koneksi Flappy diabaikan). \$pings"; 
    }
} on-error={
    /log error "Netwatch Script failed on enable!";
}
EOT;

$qAdd = new \RouterOS\Query('/system/script/add');
$qAdd->equal('name', 'test_netwatch_3');
$qAdd->equal('source', $scriptCode);
$c->query($qAdd)->read();

$qRun = new \RouterOS\Query('/system/script/run');
$qRun->equal('.id', 'test_netwatch_3');
$c->query($qRun)->read();

sleep(6);

$qLog = new \RouterOS\Query('/log/print');
$logs = $c->query($qLog)->read();

$qDel = new \RouterOS\Query('/system/script/remove');
$qDel->equal('.id', 'test_netwatch_3');
$c->query($qDel)->read();

$last_logs = array_slice($logs, -10);
foreach($last_logs as $log) {
    if(isset($log['time'])) {
        echo "[{$log['time']}] [{$log['topics']}] {$log['message']}\n";
    }
}
