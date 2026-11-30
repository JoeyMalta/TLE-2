<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recurring_donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 8, 2);
            $table->enum('frequency', ['maand', 'jaar']);
            $table->enum('status', ['actief', 'gepauzeerd', 'gestopt'])->default('actief');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recurring_donations');
    }
};
