<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Wie deed wat: de supporter zelf of een support-medewerker namens hem.
    // Zo kan de beheerder tellen hoeveel er zelf geregeld wordt (minder helpdeskvragen, briefing p. 3).
    public function up(): void
    {
        Schema::create('action_logs', function (Blueprint $table) {
            $table->id();
            // de supporter om wie het gaat
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // wie het deed; gelijk aan user_id als de supporter het zelf deed
            $table->foreignId('done_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 50);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('action_logs');
    }
};
