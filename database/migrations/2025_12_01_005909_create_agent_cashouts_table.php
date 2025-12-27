<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('agent_cashouts', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('agent_id');             
            $table->unsignedBigInteger('receipt_id');            
            $table->string('sender_full_name');
            $table->string('sender_iban');
            $table->string('receiver_full_name');
            $table->decimal('amount', 10, 2);
            $table->decimal('agent_fee', 10, 2);                
            $table->string('currency', 10);

            $table->timestamps();

            $table->foreign('agent_id')->references('id')->on('money_me_users')->onDelete('cascade');
            $table->foreign('receipt_id')->references('id')->on('receipts')->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_cashouts');
    }
};
