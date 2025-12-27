<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Beneficiary;

class BeneficiarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Beneficiary::insert([
            [
                'money_me_user_id' => 1, // owner of the beneficiary
                'nickname' => 'John Doe',
            ],
            [
                'money_me_user_id' => 2,
                'nickname' => 'Jane Smith',
            ],[
                'money_me_user_id' => 1,
                'nickname' => 'Max Orwell',
            ]
        ]);
    }
}
