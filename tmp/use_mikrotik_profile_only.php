<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$radiusSetting = App\Models\IntegrationSetting::where('type', 'radius')->first();
if ($radiusSetting) {
    config(['database.connections.radius' => [
        'driver' => 'mysql',
        'host' => $radiusSetting->config['host'] ?? '127.0.0.1',
        'port' => $radiusSetting->config['port'] ?? '3306',
        'database' => $radiusSetting->config['database'] ?? 'radius',
        'username' => $radiusSetting->config['username'] ?? 'root',
        'password' => $radiusSetting->config['password'] ?? '',
    ]]);
    DB::purge('radius');

    // Hapus semua Framed-Pool karena menyebabkan bentrok (case-sensitive)
    DB::connection('radius')->table('radgroupreply')
        ->where('attribute', 'Framed-Pool')
        ->delete();
        
    // Hapus juga radreply khusus pengguna jika ada Framed-Pool, supaya murni menggunakan Profile Mikrotik
    DB::connection('radius')->table('radreply')
        ->where('attribute', 'Framed-Pool')
        ->delete();

    echo "Berhasil menghapus konfigurasi Framed-Pool dari RADIUS. Sekarang murni menggunakan pengaturan Profile Mikrotik!\n";
} else {
    echo "Gagal konek ke RADIUS database.\n";
}
