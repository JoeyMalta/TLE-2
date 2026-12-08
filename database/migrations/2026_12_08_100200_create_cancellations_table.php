<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Briefing iO p. 7: bij opzeggen een korte vragenlijst, terug te vinden bij het profiel.
    // De beheerder leest hier de redenen (leren van feedback, p. 4).
    public function up(): void
    {
        Schema::create('cancellations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recurring_donation_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reason');
            // tevredenheid 1 t/m 5, mag leeg blijven
            $table->unsignedTinyInteger('satisfaction')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cancellations');
    }
};
