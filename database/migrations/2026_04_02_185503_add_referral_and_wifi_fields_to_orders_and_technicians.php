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
        // Add referral_code to technicians
        Schema::table('technicians', function (Blueprint $table) {
            if (!Schema::hasColumn('technicians', 'referral_code')) {
                $table->string('referral_code')->nullable()->unique()->after('username');
            }
        });

        // Add marketing and wifi fields to orders
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'referral_code')) {
                $table->string('referral_code')->nullable()->after('customer_notes');
            }
            if (!Schema::hasColumn('orders', 'detected_source')) {
                $table->string('detected_source')->nullable()->after('referral_code');
            }
            if (!Schema::hasColumn('orders', 'wifi_ssid')) {
                $table->string('wifi_ssid')->nullable()->after('detected_source');
            }
            if (!Schema::hasColumn('orders', 'wifi_password')) {
                $table->string('wifi_password')->nullable()->after('wifi_ssid');
            }
            if (!Schema::hasColumn('orders', 'utm_source')) {
                $table->string('utm_source')->nullable()->after('wifi_password');
            }
            if (!Schema::hasColumn('orders', 'utm_medium')) {
                $table->string('utm_medium')->nullable()->after('utm_source');
            }
            if (!Schema::hasColumn('orders', 'utm_campaign')) {
                $table->string('utm_campaign')->nullable()->after('utm_medium');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('technicians', function (Blueprint $table) {
            $table->dropColumn('referral_code');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'referral_code',
                'detected_source',
                'wifi_ssid',
                'wifi_password',
                'utm_source',
                'utm_medium',
                'utm_campaign'
            ]);
        });
    }
};
