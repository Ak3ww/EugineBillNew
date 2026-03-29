<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('routers', function (Blueprint $table) {
            $table->string('os_version')->nullable()->after('host'); // v6, v7
            $table->string('vpn_protocol')->default('none')->after('os_version'); // sstp, wireguard, none
            $table->string('vpn_status')->default('unprovisioned')->after('vpn_protocol'); // unprovisioned, provisioning, linked, error
            $table->json('vpn_details')->nullable()->after('vpn_status'); // Keys, specific settings
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('routers', function (Blueprint $table) {
            $table->dropColumn(['os_version', 'vpn_protocol', 'vpn_status', 'vpn_details']);
        });
    }
};
