<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$hosts = ['127.0.0.1', '10.10.10.2'];
$workingHost = null;

echo "Checking Radius DB...\n";
foreach ($hosts as $h) {
    try {
        $pdo = new PDO("mysql:host={$h};port=3306;dbname=radius", 'radius', 'radius', [
            PDO::ATTR_TIMEOUT => 2,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        $workingHost = $h;
        echo "Successfully connected to {$h} !!\n";
        break;
    } catch (PDOException $e) {
        echo "Failed to connect to {$h}: " . $e->getMessage() . "\n";
    }
}

if ($workingHost) {
    $setting = \App\Models\IntegrationSetting::where('type', 'radius')->first();
    if ($setting) {
        $config = $setting->config;
        $config['host'] = $workingHost;
        $config['username'] = 'radius';
        $config['password'] = 'radius';
        
        $setting->config = $config;
        $setting->is_active = true;
        $setting->save();
        echo "Integration settings updated successfully with working Host: {$workingHost}\n";
    }
} else {
    echo "Could not connect to RADIUS on either IP. Please check if docker radius is really running and exposes port 3306.\n";
}
