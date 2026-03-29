<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$count = \App\Models\Odp::whereNull('latitude')->orWhereNull('longitude')->count();
echo "Found $count ODPs with missing coordinates.\n";

if ($count > 0) {
    \App\Models\Odp::whereNull('latitude')->orWhereNull('longitude')
        ->update([
            'latitude' => -6.2088,
            'longitude' => 106.8456
        ]);
    echo "Successfully updated coordinates for $count ODPs.\n";
} else {
    echo "No updates needed.\n";
}
