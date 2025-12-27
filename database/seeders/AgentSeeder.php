<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Agent;

class AgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Agent::insert([
            [
                "money_me_user_id" => 1,
                "location" => "Downtown Branch",
                "commission_rate" => 0.02,
                "active" => true,
            ],
            [
                "money_me_user_id" => 2,
                "location" => "Uptown Branch",
                "commission_rate" => 0.025,
                "active" => true,
            ],
        ]);
    }
}
