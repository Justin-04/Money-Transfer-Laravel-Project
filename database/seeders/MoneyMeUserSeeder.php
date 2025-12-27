<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MoneyMeUser;

class MoneyMeUserSeeder extends Seeder
{
    public function run(): void
    {
        // Example admin user
        MoneyMeUser::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@moneyme.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'phone' => '111-222-333',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Example normal user
        MoneyMeUser::create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'user1@moneyme.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
            'phone' => '555-111-222',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Example agent user
        MoneyMeUser::create([
            'first_name' => 'Agent',
            'last_name' => 'Smith',
            'email' => 'agent1@moneyme.com',
            'password' => bcrypt('agentpass'),
            'role' => 'agent',
            'phone' => '999-888-777',
            'is_active' => false,
        ]);
    }
}
