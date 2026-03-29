<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$radiusService = app(\App\Services\RadiusService::class);
if ($radiusService->isEnabled()) {
    \Illuminate\Support\Facades\DB::connection('radius')->table('radcheck')->whereIn('username', ['Lusy', 'EMG-0234'])->delete();
    \Illuminate\Support\Facades\DB::connection('radius')->table('radreply')->whereIn('username', ['Lusy', 'EMG-0234'])->delete();
    echo "Deleted Lusy and EMG-0234 from Radius DB!\n";
} else {
    echo "Radius is not active.\n";
}
