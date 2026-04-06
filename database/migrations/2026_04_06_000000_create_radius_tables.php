<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creating the standard FreeRADIUS schema for MySQL
     */
    public function up(): void
    {
        // 1. radcheck: User passwords and standard attributes
        Schema::create('radcheck', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->string('username', 64)->default('')->index();
            $blueprint->string('attribute', 64)->default('');
            $blueprint->string('op', 2)->default('==');
            $blueprint->string('value', 253)->default('');
        });

        // 2. radreply: Attributes sent back to the NAS (e.g. Profile name)
        Schema::create('radreply', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->string('string', 64)->default('')->index(); // This is 'username' in traditional schema
            $blueprint->string('attribute', 64)->default('');
            $blueprint->string('op', 2)->default('=');
            $blueprint->string('value', 253)->default('');
        });

        // 3. radusergroup: Linking users to groups (profiles)
        Schema::create('radusergroup', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->string('username', 64)->default('')->index();
            $blueprint->string('groupname', 64)->default('');
            $blueprint->integer('priority')->default(1);
        });

        // 4. radpostauth: Logging authentication attempts
        Schema::create('radpostauth', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->string('username', 64)->default('');
            $blueprint->string('pass', 64)->default('');
            $blueprint->string('reply', 32)->default('');
            $blueprint->timestamp('authdate')->default(DB::raw('CURRENT_TIMESTAMP'));
        });

        // 5. nas: Management of RADIUS clients (Mikrotik routers)
        Schema::create('nas', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->string('nasname', 128)->index();
            $blueprint->string('shortname', 32)->nullable();
            $blueprint->string('type', 30)->default('other');
            $blueprint->integer('ports')->nullable();
            $blueprint->string('secret', 60)->default('secret');
            $blueprint->string('server', 64)->nullable();
            $blueprint->string('community', 50)->nullable();
            $blueprint->string('description', 200)->default('RADIUS Client');
        });
        
        // Traditional Fix: Some radius plugins use 'username' column in radcheck/radreply
        // Since Laravel uses ID as primary, we keep it but ensure the indexes are correct.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('radcheck');
        Schema::dropIfExists('radreply');
        Schema::dropIfExists('radusergroup');
        Schema::dropIfExists('radpostauth');
        Schema::dropIfExists('nas');
    }
};
