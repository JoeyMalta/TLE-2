<?php

namespace Database\Seeders;

use App\Models\AquariumItem;
use App\Models\Donation;
use App\Models\Item;
use App\Models\Message;
use App\Models\Project;
use App\Models\RecurringDonation;
use App\Models\User;
use App\Models\WishlistItem;
use Illuminate\Database\Seeder;

class DonationSeeder extends Seeder
{
    // Geeft de testgebruiker een paar donaties, een gevulde tank en een verlanglijst.
    // Draai eerst ItemSeeder en ProjectSeeder, deze seeder heeft die data nodig.
    public function run(): void
    {
        $user = User::where('email', 'test@example.com')->first();
        $dieren = Item::where('type', 'dier')->get();
        $project = Project::first();

        // Een diertje kopen = een donatie met item_id, en het diertje komt in je tank.
        foreach ($dieren->take(3) as $dier) {
            Donation::factory()->create([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'item_id' => $dier->id,
                'amount' => $dier->price,
            ]);

            AquariumItem::create(['user_id' => $user->id, 'item_id' => $dier->id, 'in_tank' => true]);
        }

        // Gewone donatie aan een project, zonder item.
        Donation::factory()->create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'project_id' => $project->id,
        ]);

        // Maandelijkse donatie met de eerste afschrijving.
        $maandelijks = RecurringDonation::factory()->create(['user_id' => $user->id, 'frequency' => 'maand']);
        Donation::factory()->create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'recurring_donation_id' => $maandelijks->id,
            'amount' => $maandelijks->amount,
        ]);

        WishlistItem::create(['user_id' => $user->id, 'item_id' => $dieren->last()->id]);

        Message::factory()->count(3)->create(['user_id' => $user->id]);

        // Een paar gasten die zonder account hebben gedoneerd.
        Donation::factory()->count(3)->guest()->create(['project_id' => $project->id]);

        // Dummy data voor de demo: 45 grote donaties van €10.000 = €450.000,
        // zodat de slider en de progress bar op de homepage al een stuk gevuld zijn.
        Donation::factory()->count(45)->guest()->create([
            'project_id' => $project->id,
            'amount' => 10000,
            'status' => 'betaald',
        ]);
    }
}
