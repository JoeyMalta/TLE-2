<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Extra velden voor de supporter uit de ERD.
    // Het wachtwoord van Breeze blijft voorlopig staan tot inloggen met een code (#45, #57) af is.
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar')->nullable()->after('email');
            $table->enum('role', ['supporter', 'beheerder'])->default('supporter')->after('avatar');
            $table->boolean('is_blocked')->default(false)->after('role');
            $table->boolean('wants_news')->default(false)->after('is_blocked');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['avatar', 'role', 'is_blocked', 'wants_news']);
        });
    }
};
