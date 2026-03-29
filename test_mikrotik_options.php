<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$c = app(App\Http\Controllers\Admin\CustomerController::class);
$r = App\Models\Router::first();

if (!$r) {
    echo "No router found\n";
    exit;
}

try {
    $response = $c->getMikrotikOptions($r);
    echo "Status Code: " . $response->getStatusCode() . "\n";
    echo "Response Content:\n";
    echo $response->getContent();
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
