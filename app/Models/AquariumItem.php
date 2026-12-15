<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'item_id', 'pet_name', 'in_tank', 'adoption_date', 'amount_fed'])]
class AquariumItem extends Model
{
    use HasFactory;

    public const ADULT_AT = 5;

    public const ELDER_AT = 15;

    private const STAGE_SPECIES = ['fishy', 'golden-fishy', 'jellyfish', 'stingray', 'hammerhead', 'whaleshark'];

    public static function stageFor(int $meals): string
    {
        return match (true) {
            $meals >= self::ELDER_AT => 'elder',
            $meals >= self::ADULT_AT => 'adult',
            default => 'guppy',
        };
    }

    public static function artworkFor(?string $original): array
    {
        $original ??= 'images/jellyfish.png';
        $species = pathinfo($original, PATHINFO_FILENAME);
        $hasStages = in_array($species, self::STAGE_SPECIES, true);

        return [
            'guppy' => $hasStages ? "images/aquarium/stages/{$species}-guppy.png" : $original,
            'adult' => $original,
            'elder' => $hasStages ? "images/aquarium/stages/{$species}-elder.png" : $original,
        ];
    }

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'in_tank' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
