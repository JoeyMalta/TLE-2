<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Briefing iO p. 4: naast supporter en beheerder is er ook een support-medewerker.
    // Adres is nullable: we vragen het pas als iemand een jaarbon wil (progressive profiling).
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['supporter', 'support', 'beheerder'])->default('supporter')->change();
        });

        // apart, anders vallen de nieuwe kolommen weg bij SQLite (tests)
        Schema::table('users', function (Blueprint $table) {
            $table->string('street')->nullable()->after('avatar');
            $table->string('postal_code', 10)->nullable()->after('street');
            $table->string('city')->nullable()->after('postal_code');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['street', 'postal_code', 'city']);
        });

        // support-medewerkers worden weer gewone supporters, anders past de oude rol-lijst niet
        DB::table('users')->where('role', 'support')->update(['role' => 'supporter']);

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['supporter', 'beheerder'])->default('supporter')->change();
        });
    }
};
