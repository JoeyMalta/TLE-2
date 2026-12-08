<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Schakelaars voor de beheerder (briefing iO p. 4 en p. 7: functies aan/uit, opzeggen aan/uit).
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->boolean('enabled')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
