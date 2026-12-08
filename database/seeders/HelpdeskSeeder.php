<?php

namespace Database\Seeders;

use App\Models\ActionLog;
use App\Models\Cancellation;
use App\Models\Donation;
use App\Models\Project;
use App\Models\RecurringDonation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class HelpdeskSeeder extends Seeder
{
    // Testdata voor de helpdesk-casus. Alle personen zijn verzonnen.
    // Draai eerst ProjectSeeder, deze seeder heeft een project nodig.
    public function run(): void
    {
        $project = Project::first();

        // Support-medewerker om supporters op te zoeken en te helpen.
        User::factory()->support()->create([
            'name' => 'Support Medewerker',
            'email' => 'support@example.com',
        ]);

        // Sanne: vaste donatie van €10 per maand sinds januari 2025, nog geen adres.
        // Demo: zij wil haar jaarbon over 2025 en haar donatie 2 maanden pauzeren.
        $sanne = User::factory()->create([
            'name' => 'Sanne de Vries',
            'email' => 'sanne@example.com',
        ]);

        $vast = RecurringDonation::create([
            'user_id' => $sanne->id,
            'amount' => 10,
            'frequency' => 'maand',
            'payment_method' => 'ideal',
            'pay_day' => 1,
            'status' => 'actief',
        ]);
        $vast->created_at = Carbon::create(2025, 1, 1);
        $vast->save();

        // Elke maand een afschrijving, van januari 2025 tot en met de huidige maand.
        $maand = Carbon::create(2025, 1, 1);
        while ($maand->lte(now())) {
            Donation::factory()->create([
                'user_id' => $sanne->id,
                'name' => $sanne->name,
                'email' => $sanne->email,
                'project_id' => $project?->id,
                'recurring_donation_id' => $vast->id,
                'amount' => 10,
                'payment_method' => 'ideal',
                'source' => null,
                'created_at' => $maand->copy(),
            ]);
            $maand->addMonth();
        }

        // Twee supporters die al opgezegd hebben, zodat de beheerder opzegredenen ziet.
        foreach (['Ik doneer liever eenmalig' => 4, 'Ik kan het nu niet missen' => 3] as $reden => $cijfer) {
            $supporter = User::factory()->create();
            $gestopt = RecurringDonation::factory()->create([
                'user_id' => $supporter->id,
                'frequency' => 'maand',
                'status' => 'gestopt',
            ]);
            Cancellation::create([
                'user_id' => $supporter->id,
                'recurring_donation_id' => $gestopt->id,
                'reason' => $reden,
                'satisfaction' => $cijfer,
            ]);
            ActionLog::create(['user_id' => $supporter->id, 'done_by' => $supporter->id, 'action' => 'opzeggen']);
        }
    }
}
