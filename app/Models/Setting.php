<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

// Een schakelaar die de beheerder aan of uit zet.
// Gebruik: Setting::aan('opzeggen') of Setting::aan('aquarium_spel').
#[Fillable(['key', 'enabled'])]
class Setting extends Model
{
    public $timestamps = false;

    // De schakelaars die er zijn, met de stand als er nog niks in de database staat.
    const STANDAARD = [
        'opzeggen' => true,
        'aquarium_spel' => false,
    ];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
        ];
    }

    public static function aan(string $key): bool
    {
        $setting = static::where('key', $key)->first();

        return $setting ? $setting->enabled : (self::STANDAARD[$key] ?? false);
    }

    public static function zet(string $key, bool $enabled): void
    {
        static::updateOrCreate(['key' => $key], ['enabled' => $enabled]);
    }
}
