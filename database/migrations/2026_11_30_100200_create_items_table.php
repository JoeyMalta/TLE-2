<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Alles uit de shop: diertjes, decoratie en achtergronden.
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['dier', 'decoratie', 'achtergrond']);
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('tier')->default(1);
            $table->decimal('price', 8, 2);
            $table->boolean('is_limited')->default(false);
            $table->string('image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
