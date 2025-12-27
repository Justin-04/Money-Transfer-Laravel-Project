<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\IdCard;

class IdCardSeeder extends Seeder
{
    public function run(): void
    {
        IdCard::create([
            'id_number' => 'ID001',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'date_of_birth' => '1990-05-12',
            'expiry_date' => '2030-05-12',
            'gender' => 'M',
            'address' => 'Beirut, Hamra',
            'money_me_user_id' => 1, // Admin user
        ]);

        IdCard::create([
            'id_number' => 'ID002',
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'date_of_birth' => '1995-03-21',
            'expiry_date' => '2030-03-21',
            'gender' => 'F',
            'address' => 'Tripoli, El Mina',
            'money_me_user_id' => 2, // Normal user
        ]);
    }
}
