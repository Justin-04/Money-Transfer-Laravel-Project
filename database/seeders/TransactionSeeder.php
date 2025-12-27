<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        // Example 1: wallet-to-wallet transfer
        Transaction::create([
            'sender_account_id'   => 1,
            'receiver_account_id' => 2,
            'reference_id'        => 'TXN-' . strtoupper(uniqid()),
            'type'                => 'wtw-transfer',
            'amount'              => 250.00,
            'currency'            => 'USD',
            'status'              => 'completed',
            'exchange_rate'       => 1.0000,
            'fee'                 => 2.50,
        ]);

        // Example 2: wallet-to-physical transfer (MoneyMe to external agent)
        Transaction::create([
            'sender_account_id'   => 2,
            'receiver_account_id' => null, // sent out to an external party
            'reference_id'        => 'TXN-' . strtoupper(uniqid()),
            'type'                => 'wtp-transfer',
            'amount'              => 100.00,
            'currency'            => 'EUR',
            'status'              => 'pending',
            'exchange_rate'       => 1.1000,
            'fee'                 => 1.00,
        ]);

        // Example 3: deposit to an account
        Transaction::create([
            'sender_account_id'   => null, // deposit from outside
            'receiver_account_id' => 3,
            'reference_id'        => 'TXN-' . strtoupper(uniqid()),
            'type'                => 'deposit',
            'amount'              => 500000.00,
            'currency'            => 'LL',
            'status'              => 'completed',
            'exchange_rate'       => 0.0007, // LL to USD for record purposes
            'fee'                 => 0.00,
        ]);
    }
}
