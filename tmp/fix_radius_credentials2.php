<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$setting = \App\Models\IntegrationSetting::where('type', 'radius')->first();
if ($setting) {
    if (isset($setting->is_active)) unset($setting->is_active);
    $config = $setting->config;
    $config['host'] = '127.0.0.1';
    $config['username'] = 'radius';
    $config['password'] = 'radius';
    $setting->config = $config;
    $setting->save();
    echo "RADIUS DB config updated to localhost!\n";
} else {
    echo "NO RADIUS SETTING FOUND!\n";
}
