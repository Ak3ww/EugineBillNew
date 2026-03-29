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
            $table->enum('ros_version', ['v6', 'v7'])->default('v6')->after('is_active');
            $table->boolean('has_public_ip')->default(true)->after('ros_version');
            $table->string('vpn_ip')->nullable()->after('has_public_ip');
            $table->string('vpn_protocol')->nullable()->after('vpn_ip');
            $table->enum('vpn_status', ['idle', 'provisioning', 'linked', 'error'])->default('idle')->after('vpn_protocol');
            $table->json('vpn_details')->nullable()->after('vpn_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('routers', function (Blueprint $table) {
            $table->dropColumn(['ros_version', 'has_public_ip', 'vpn_ip', 'vpn_protocol', 'vpn_status', 'vpn_details']);
        });
    }
};
