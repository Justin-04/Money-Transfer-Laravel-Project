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
    Schema::create('refund_requests', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('transaction_id');
        $table->unsignedBigInteger('user_id'); // who requested refund

        $table->enum('status', ['pending', 'approved', 'declined'])->default('pending');

        $table->timestamps();

        $table->foreign('transaction_id')->references('id')->on('transactions')->onDelete('cascade');
        $table->foreign('user_id')->references('id')->on('money_me_users')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refund_requests');
    }
};
