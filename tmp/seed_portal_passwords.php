<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$customers = \App\Models\Customer::whereNull('portal_pin')->get();
$count = 0;

foreach ($customers as $customer) {
    if (empty($customer->portal_pin)) {
        // Generate random 6 digit pin
        $portalPin = sprintf("%06d", mt_rand(100000, 999999));
        $customer->portal_pin = $portalPin;
        $customer->password = \Illuminate\Support\Facades\Hash::make($portalPin);
        $customer->save();
        $count++;
    }
}

echo "Successfully migrated and generated Portal PIN for {$count} customers!\n";
