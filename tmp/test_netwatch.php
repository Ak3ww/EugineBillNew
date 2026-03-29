<?php
require __DIR__.'/../vendor/autoload.php';
$c = new \RouterOS\Client(['host'=>'172.168.1.1','user'=>'admin','pass'=>'admin','port'=>8728]);

$scriptCode = <<<EOT
:do {
    :local pings [/ping 10.10.10.2 count=5]; 
    :if (\$pings = 0) do={ 
        /ppp secret enable [find comment~"FALLBACK"]; 
        /log error "RADIUS DEAD! Keadaan Darurat: Membuka Gerbang Local Secrets!"; 
    } else={ 
        /log warning "Netwatch sempat drop, tapi Ping Verifikasi sukses (Koneksi Flappy diabaikan). \$pings"; 
    }
} on-error={
    /log error "Netwatch Script failed!";
}
EOT;

$qAdd = new \RouterOS\Query('/system/script/add');
$qAdd->equal('name', 'test_netwatch');
$qAdd->equal('source', $scriptCode);
$c->query($qAdd)->read();

$qRun = new \RouterOS\Query('/system/script/run');
$qRun->equal('.id', 'test_netwatch');
$c->query($qRun)->read();

$qDel = new \RouterOS\Query('/system/script/remove');
$qDel->equal('.id', 'test_netwatch');
$c->query($qDel)->read();

// Print the last 5 logs to see what happened
$qLog = new \RouterOS\Query('/log/print');
$logs = $c->query($qLog)->read();

$last_logs = array_slice($logs, -5);
foreach($last_logs as $log) {
    $time = $log['time'] ?? '';
    $topics = $log['topics'] ?? '';
    $msg = $log['message'] ?? '';
    echo "[$time] [$topics] $msg\n";
}
