<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->string('full_name')->after('money_me_user_id');
            $table->string('email')->after('full_name');
            $table->string('nickname')->nullable()->change(); // if not already nullable
            $table->string('currency', 3)->after('nickname'); // USD / EUR / LL
        });
    }

    public function down(): void
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->dropColumn(['full_name', 'email', 'currency']);
        });
    }
};
