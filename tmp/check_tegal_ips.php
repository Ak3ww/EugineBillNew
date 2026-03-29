<?php
require __DIR__.'/../vendor/autoload.php';
$c = new \RouterOS\Client(['host'=>'172.168.1.1','user'=>'admin','pass'=>'admin','port'=>8728]);

$qIP = new \RouterOS\Query('/ip/address/print');
$ips = $c->query($qIP)->read();
foreach($ips as $ip) {
    echo "Interface: {$ip['interface']} | Address: {$ip['address']} | Network: {$ip['network']}\n";
}

$qPing = new \RouterOS\Query('/ping');
$qPing->equal('address', '10.10.10.2');
$qPing->equal('count', '3');
$pings = $c->query($qPing)->read();
print_r($pings);
