<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    \Illuminate\Support\Facades\DB::connection('radius')->statement('ALTER TABLE radacct ADD COLUMN acctupdatetime datetime NULL DEFAULT NULL');
    echo "Added acctupdatetime\n";
} catch (\Exception $e) {
    echo "Error 1: " . $e->getMessage() . "\n";
}

try {
    \Illuminate\Support\Facades\DB::connection('radius')->statement('ALTER TABLE radacct ADD COLUMN connectinfo_stop varchar(128) NULL DEFAULT NULL');
    echo "Added connectinfo_stop\n";
} catch (\Exception $e) {
    echo "Error 2: " . $e->getMessage() . "\n";
}
