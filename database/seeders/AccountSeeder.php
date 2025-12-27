<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Account;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        Account::create([
            'money_me_user_id' => 1,
            'iban' => 'LB0011223344556677',
            'currency' => 'USD',
            'balance' => 2500.75,
        ]);

        Account::create([
            'money_me_user_id' => 2,
            'iban' => 'LB9988776655443322',
            'currency' => 'EUR',
            'balance' => 480.00,
        ]);

        Account::create([
            'money_me_user_id' => 3,
            'iban' => 'LB1122334455667788',
            'currency' => 'LL',
            'balance' => 1_000_000.00,
        ]);
    }
}
