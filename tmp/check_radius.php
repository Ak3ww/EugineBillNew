<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$radiusService = app(\App\Services\RadiusService::class);
if ($radiusService->isEnabled()) {
    $checks = \Illuminate\Support\Facades\DB::connection('radius')->table('radcheck')->orderBy('id', 'desc')->limit(5)->get();
    echo "===== RADCHECK =====\n";
    foreach($checks as $c) {
        echo "{$c->username} | {$c->attribute} {$c->op} {$c->value}\n";
    }

    echo "\n===== RADREPLY =====\n";
    $replies = \Illuminate\Support\Facades\DB::connection('radius')->table('radreply')->orderBy('id', 'desc')->limit(5)->get();
    foreach($replies as $r) {
        echo "{$r->username} | {$r->attribute} {$r->op} {$r->value}\n";
    }
} else {
    echo "Radius is not enabled in settings.\n";
}
