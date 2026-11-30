<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Wat een supporter bezit. in_tank = staat het nu in de tank of niet.
    public function up(): void
    {
        Schema::create('aquarium_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->boolean('in_tank')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aquarium_items');
    }
};
