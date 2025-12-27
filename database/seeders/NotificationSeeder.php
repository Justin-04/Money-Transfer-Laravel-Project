<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notification;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Notification::insert([
            [
                'money_me_user_id' => 1,
                'message' => 'Your wallet has been credited with 200 USD.',
                'is_read' => false,
            ],
            [
                'money_me_user_id' => 2,
                'message' => 'You have received 100 USD from Hadi.',
                'is_read' => false,
            ],
            [
                'money_me_user_id' => 3,
                'message' => 'A user has initiated a cash-out request at your agent location.',
                'is_read' => false,
            ],
        ]);
    }
}
