<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Router extends Model
{
    protected $fillable = [
        'name',
        'host',
        'vpn_ip',
        'username',
        'password',
        'port',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'port' => 'integer',
        'password' => 'encrypted', // Useful for laravel 10/11 encrypted casting
    ];

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }
}
