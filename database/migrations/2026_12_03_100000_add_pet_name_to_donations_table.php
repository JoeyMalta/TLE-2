<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // De naam van je diertje ook bij de donatie opslaan.
    // Doneer je als gast en maak je later een account, dan komt je diertje met deze naam in je aquarium.
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('pet_name', 50)->nullable()->after('item_id');
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn('pet_name');
        });
    }
};
