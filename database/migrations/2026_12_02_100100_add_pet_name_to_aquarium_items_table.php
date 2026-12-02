<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // De naam die je je diertje geeft bij het adopteren (bijv. "Gary").
    public function up(): void
    {
        Schema::table('aquarium_items', function (Blueprint $table) {
            $table->string('pet_name', 50)->nullable()->after('item_id');
        });
    }

    public function down(): void
    {
        Schema::table('aquarium_items', function (Blueprint $table) {
            $table->dropColumn('pet_name');
        });
    }
};
