<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Briefing iO p. 6-7: supporter past zelf betaalmethode, betaaldatum en pauze aan.
    public function up(): void
    {
        Schema::table('recurring_donations', function (Blueprint $table) {
            $table->string('payment_method', 30)->default('ideal')->after('frequency');
            // dag van de maand waarop afgeschreven wordt (1 t/m 28, zodat het elke maand bestaat)
            $table->unsignedTinyInteger('pay_day')->default(1)->after('payment_method');
            // gepauzeerd tot en met deze datum, daarna weer actief
            $table->date('paused_until')->nullable()->after('status');
            // sinds wanneer iemand vast doneert (nullable: bestaande rijen hebben nog geen datum)
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('recurring_donations', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'pay_day', 'paused_until', 'created_at']);
        });
    }
};
