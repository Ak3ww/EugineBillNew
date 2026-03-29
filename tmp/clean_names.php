<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $customers = App\Models\Customer::all();
    $updatedCount = 0;

    foreach ($customers as $c) {
        $oldName = $c->name;
        
        // Cek apakah namanya diawali dengan kata "Pelanggan " (case-insensitive)
        if (preg_match('/^Pelanggan\s+(.*)/i', $oldName, $matches)) {
            // Ambil sisanya saja (Full Name aslinya)
            $newName = trim($matches[1]);
            
            // Simpan perubahan ke database
            $c->name = $newName;
            $c->save();
            
            $updatedCount++;
            echo "- Dibersihkan: '$oldName' => '$newName'\n";
        }
    }

    echo "\n=> MANTAP! Sebanyak $updatedCount nama pelanggan berhasil dicuci bersih dari embel-embel 'Pelanggan'.\n";

} catch (\Exception $e) {
    echo "Terjadi Error: " . $e->getMessage() . "\n";
}
