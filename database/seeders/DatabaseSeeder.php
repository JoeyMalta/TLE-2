<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Vaste testgebruiker, zo kan iedereen met hetzelfde account testen.
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            // bijna vol ei, handig voor de demo: haal je voer van vandaag op, voer 3 keer en je kan het ei openen
            'coins' => 22,
        ]);

        // Maak je een nieuwe tabel? Zet de seeder hieronder erbij.
        // Let op de volgorde: eerst tabellen waar een andere tabel naar verwijst
        // (bijv. eerst items, daarna donations).
        // Beheerder om het beheerdersdeel te testen.
        User::factory()->beheerder()->create([
            'name' => 'Beheerder',
            'email' => 'beheerder@example.com',
        ]);

        $this->call([
            ItemSeeder::class,
            ProjectSeeder::class,
            DonationSeeder::class,
            SettingSeeder::class,
            HelpdeskSeeder::class,
        ]);
    }
}
