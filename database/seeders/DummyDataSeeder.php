<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Technician;
use App\Models\Agent;
use App\Models\Customer;
use App\Models\Package;
use App\Models\Router;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Core Infrastructure
        $package = Package::updateOrCreate(
            ['name' => 'Eugine High-Speed'],
            [
                'price' => 350000,
                'speed' => '50M',
                'description' => 'Premium High-Speed Fiber for SaaS Testing',
                'is_active' => true,
            ]
        );

        $router = Router::updateOrCreate(
            ['host' => '10.10.10.1'],
            [
                'name' => 'Main Edge NAS',
                'username' => 'admin',
                'password' => 'admin123',
                'port' => 8728,
                'is_active' => true,
            ]
        );

        // 2. Admin Account
        User::updateOrCreate(
            ['email' => 'adming@gembox.com'],
            [
                'name' => 'System Architect',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // 3. Technician Account
        $techUser = User::updateOrCreate(
            ['email' => 'technician@gembox.com'],
            [
                'name' => 'Field Operative 01',
                'password' => Hash::make('tech123'),
                'role' => 'technician',
            ]
        );

        Technician::updateOrCreate(
            ['email' => 'technician@gembox.com'],
            [
                'user_id' => $techUser->id,
                'name' => 'Field Operative 01',
                'username' => 'tech01',
                'password' => Hash::make('tech123'),
                'phone' => '628111222333',
                'role' => 'senior',
                'is_active' => true,
                'join_date' => Carbon::now(),
            ]
        );

        // 4. Agent Account
        $agentUser = User::updateOrCreate(
            ['email' => 'agent@gembox.com'],
            [
                'name' => 'Enterprise Agent Alpha',
                'password' => Hash::make('agent123'),
                'role' => 'agent',
            ]
        );

        Agent::updateOrCreate(
            ['email' => 'agent@gembox.com'],
            [
                'user_id' => $agentUser->id,
                'name' => 'Enterprise Agent Alpha',
                'username' => 'agent01',
                'password' => Hash::make('agent123'),
                'phone' => '628222333444',
                'balance' => 1000000,
                'status' => 'active',
            ]
        );

        // 5. Customer Account
        $custUser = User::updateOrCreate(
            ['email' => 'customer@gembox.com'],
            [
                'name' => 'Alexander Pierce',
                'password' => Hash::make('cust123'),
                'role' => 'customer',
            ]
        );

        Customer::updateOrCreate(
            ['email' => 'customer@gembox.com'],
            [
                'user_id' => $custUser->id,
                'name' => 'Alexander Pierce',
                'username' => 'cust01',
                'pppoe_username' => 'cust01_pppoe',
                'pppoe_password' => 'pass123',
                'password' => Hash::make('cust123'),
                'portal_pin' => '1234',
                'phone' => '628333444555',
                'package_id' => $package->id,
                'router_id' => $router->id,
                'status' => 'active',
                'join_date' => Carbon::now(),
            ]
        );
    }
}
