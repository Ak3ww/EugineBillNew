<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$groups = \Illuminate\Support\Facades\DB::connection('radius')->table('radgroupreply')
    ->select('groupname')->distinct()->get();

foreach ($groups as $g) {
    \Illuminate\Support\Facades\DB::connection('radius')->table('radgroupreply')->updateOrInsert(
        ['groupname' => $g->groupname, 'attribute' => 'Mikrotik-Group'],
        ['op' => ':=', 'value' => $g->groupname]
    );
    echo "Added Mikrotik-Group = {$g->groupname}\n";
}
