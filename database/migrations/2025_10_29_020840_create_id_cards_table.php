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
        Schema::create('id_cards', function (Blueprint $table) {
            $table->id();
            $table->string('id_number', 50)->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('date_of_birth')->nullable();
            $table->string('expiry_date')->nullable();
            $table->enum('gender', ['M', 'F'])->nullable();
            $table->string('address', 100)->nullable();
            $table->string('image_path', 100)->nullable();

            // Foreign key to money_me_users
            $table->unsignedBigInteger('money_me_user_id')->nullable();
            $table->foreign('money_me_user_id')
                ->references('id')
                ->on('money_me_users')
                ->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('id_cards');
    }
};
