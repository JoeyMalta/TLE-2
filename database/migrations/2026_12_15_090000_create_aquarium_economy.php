<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->json('aquarium_helpers')->nullable();
            $table->timestamp('aquarium_seahorse_fed_at')->nullable();
        });

        Schema::create('aquarium_rewards', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 12);
            $table->unsignedSmallInteger('value');
            $table->boolean('snail_collectable')->default(false);
            $table->timestamp('expires_at');
            $table->index(['user_id', 'expires_at']);
        });

        Schema::create('aquarium_decorations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('decoration', 24);
            $table->unsignedTinyInteger('slot')->nullable();
            $table->unique(['user_id', 'decoration']);
            $table->unique(['user_id', 'slot']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aquarium_decorations');
        Schema::dropIfExists('aquarium_rewards');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['aquarium_helpers', 'aquarium_seahorse_fed_at']);
        });
    }
};
