<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Router extends Model
{
    protected $fillable = [
        'name',
        'host',
        'ros_version',
        'has_public_ip',
        'vpn_ip',
        'vpn_protocol',
        'vpn_status',
        'vpn_details',
        'vpn_secret',
        'username',
        'password',
        'port',
        'is_active',
        'has_api_access',
        'api_username',
        'api_password',
        'api_port',
    ];

    /**
     * AUTO-SYNC TRIGGER: Every save or delete will update the VPN book.
     */
    protected static function booted()
    {
        static::saved(function ($router) {
            app(\App\Services\VpnService::class)->syncVpnSecrets();
        });

        static::deleted(function ($router) {
            app(\App\Services\VpnService::class)->syncVpnSecrets();
        });
    }

    protected $casts = [
        'is_active' => 'boolean',
        'has_public_ip' => 'boolean',
        'port' => 'integer',
        'password' => 'encrypted',
        'vpn_details' => 'array',
    ];

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }
}
