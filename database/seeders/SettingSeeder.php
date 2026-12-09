<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    // Zet alle schakelaars op hun standaardstand (zie Setting::STANDAARD).
    public function run(): void
    {
        foreach (Setting::STANDAARD as $key => $enabled) {
            Setting::zet($key, $enabled);
        }
    }
}
