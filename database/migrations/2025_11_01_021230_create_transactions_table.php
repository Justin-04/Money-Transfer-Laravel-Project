<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            // hayde lal 7seb el 3am yb3at ( sender account_id )
            $table->unsignedBigInteger("sender_account_id")->nullable();
            $table->foreign("sender_account_id")
                ->references("id")
                ->on("accounts")
                ->onDelete("set null");
            // hayde lal 7seb el 3am ytla22a ( receiver account_id )
            $table->unsignedBigInteger("receiver_account_id")->nullable();
            $table->foreign("receiver_account_id")
                ->references("id")
                ->on("accounts")
                ->onDelete("set null");
            $table->string("reference_id", 100)->unique(); // this is the proof of transaction
            $table->enum("type", ["wtw-transfer", "wtp-transfer", "deposit"]); // this is the type of transaction
            $table->decimal("amount", 15, 2); // amount in sender's currency
            $table->enum("currency", ["USD", "EUR", "LL"]); // currency of the amount
            $table->enum("status", ["pending", "completed", "failed"]); // status of the transaction
            $table->decimal("exchange_rate", 10, 4); // exchange rate at the time of transaction
            $table->decimal("fee", 10, 2); // fee charged for the transaction

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
