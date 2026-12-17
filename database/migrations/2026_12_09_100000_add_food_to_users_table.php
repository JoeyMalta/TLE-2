<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Het aquarium-spelletje zonder gokken (feedback opdrachtgever 08-12):
    // elke dag haal je voer op, voor elk brokje dat je geeft mag je één munt opvangen,
    // en met genoeg munten open je het ei. Je ziet van tevoren welk diertje erin zit.
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // voer dat je nog kan geven
            $table->unsignedInteger('food')->default(0);
            // de dag waarop je voor het laatst je dagelijkse voer hebt opgehaald
            $table->date('food_claimed_on')->nullable();
            // munten die je nog mag opvangen: één per brokje voer dat je hebt gegeven
            $table->unsignedInteger('coins_waiting')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['food', 'food_claimed_on', 'coins_waiting']);
        });
    }
};
