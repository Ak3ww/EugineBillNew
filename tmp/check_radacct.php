<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    // Reload Config
    $radiusModel = \App\Models\IntegrationSetting::where('type', 'radius')->first();
    if ($radiusModel && !empty($radiusModel->config)) {
        config(['database.connections.radius.host' => $radiusModel->config['host']]);
        config(['database.connections.radius.port' => $radiusModel->config['port'] ?? 3306]);
        config(['database.connections.radius.database' => $radiusModel->config['database']]);
        config(['database.connections.radius.username' => $radiusModel->config['username']]);
        config(['database.connections.radius.password' => $radiusModel->config['password']]);
        \Illuminate\Support\Facades\DB::purge('radius');
    }
    
    // Check RadAcct
    $count = \Illuminate\Support\Facades\DB::connection('radius')->table('radacct')->count();
    echo "Total entries in radacct: $count\n";
    $active = \Illuminate\Support\Facades\DB::connection('radius')->table('radacct')->whereNull('acctstoptime')->count();
    echo "Active entries in radacct: $active\n";
    print_r(\Illuminate\Support\Facades\DB::connection('radius')->table('radacct')->whereNull('acctstoptime')->get()->toArray());
    
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
