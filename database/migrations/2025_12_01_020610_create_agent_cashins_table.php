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
    Schema::create('agent_cashins', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('agent_id');
        $table->unsignedBigInteger('user_account_id');

        $table->string('user_iban');
        $table->decimal('amount', 10, 2);
        $table->decimal('agent_fee', 10, 2);
        $table->string('currency', 10);

        $table->timestamps();

        $table->foreign('agent_id')->references('id')->on('money_me_users')->onDelete('cascade');
        $table->foreign('user_account_id')->references('id')->on('accounts')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_cashins');
    }
};
