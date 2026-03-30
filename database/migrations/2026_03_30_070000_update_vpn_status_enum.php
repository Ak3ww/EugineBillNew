<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // For MySQL, we use a raw query to ensure ENUM update works properly
        DB::statement("ALTER TABLE routers MODIFY COLUMN vpn_status ENUM('idle', 'provisioning', 'pending', 'linked', 'disconnected', 'error') DEFAULT 'idle'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE routers MODIFY COLUMN vpn_status ENUM('idle', 'provisioning', 'linked', 'error') DEFAULT 'idle'");
    }
};
