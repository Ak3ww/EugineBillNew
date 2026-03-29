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
        'username',
        'password',
        'port',
        'is_active',
    ];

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
