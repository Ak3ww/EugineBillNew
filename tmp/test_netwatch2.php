<?php
require __DIR__.'/../vendor/autoload.php';
$c = new \RouterOS\Client(['host'=>'172.168.1.1','user'=>'admin','pass'=>'admin','port'=>8728]);

$qRun = new \RouterOS\Query('/system/script/run');
$qRun->equal('.id', 'test_netwatch');
$c->query($qRun)->read();

sleep(6); // Wait for pings to finish

$qDel = new \RouterOS\Query('/system/script/remove');
$qDel->equal('.id', 'test_netwatch');
$c->query($qDel)->read();

// Print the latest logs
$qLog = new \RouterOS\Query('/log/print');
$logs = $c->query($qLog)->read();

$last_logs = array_slice($logs, -10);
foreach($last_logs as $log) {
    echo "[{$log['time']}] [{$log['topics']}] {$log['message']}\n";
}
