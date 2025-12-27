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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("money_me_user_id");
            $table->foreign('money_me_user_id')
                ->references('id')
                ->on('money_me_users')
                ->onDelete('cascade');

            $table->string("iban", 34);
            $table->enum("currency", ["USD", "EUR", "LL"]);
            $table->decimal("balance", 15, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
