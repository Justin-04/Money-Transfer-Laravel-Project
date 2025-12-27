<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();

            // Sender (MoneyMe user)
            $table->foreignId('money_me_user_id')
                  ->constrained('money_me_users')
                  ->onDelete('cascade');

            // Sender information
            $table->string('sender_full_name');
            $table->string('sender_iban');

            // Receiver information
            $table->string('receiver_full_name');
            $table->string('receiver_email');

            // Money info
            $table->decimal('amount', 12, 2);
            $table->string('currency');

            // Unique Transfer Code (MTC)
            $table->string('mtc_code')->unique();

            // Whether the agent delivered the money
            $table->enum('status', ['pending', 'claimed'])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
