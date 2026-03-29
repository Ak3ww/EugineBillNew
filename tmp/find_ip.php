<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$c = App\Models\Customer::where('pppoe_username', 'EMG26030007')->orWhere('pppoe_username', 'emg26030007')->first();
echo "Static IP: " . ($c ? ($c->static_ip ?? 'NULL') : 'NOT FOUND') . "\n";
