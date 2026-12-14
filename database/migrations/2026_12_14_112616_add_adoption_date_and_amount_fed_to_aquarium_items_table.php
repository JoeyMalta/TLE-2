<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aquarium_items', function (Blueprint $table) {
            $table->date('adoption_date')->nullable();
            $table->unsignedInteger('amount_fed')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('aquarium_items', function (Blueprint $table) {
            $table->dropColumn(['adoption_date', 'amount_fed']);
        });
    }
};
