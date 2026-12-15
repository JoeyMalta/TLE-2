<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'avatar', 'street', 'postal_code', 'city', 'wants_news'])]
#[Hidden(['remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // zoveel voer krijg je elke dag in je aquarium
    const DAILY_FOOD = 5;

    const AQUARIUM_HELPER_COST = 500;

    const AQUARIUM_EGG_PIECE = 100;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_blocked' => 'boolean',
            'wants_news' => 'boolean',
            'food_claimed_on' => 'date',
            'aquarium_helpers' => 'array',
            'aquarium_egg_coins' => 'integer',
            'aquarium_seahorse_fed_at' => 'datetime',
        ];
    }

    // Heb je je voer van vandaag al opgehaald?
    public function voerOpgehaald(): bool
    {
        return $this->food_claimed_on !== null && $this->food_claimed_on->isToday();
    }

    public function isBeheerder(): bool
    {
        return $this->role === 'beheerder';
    }

    public function isSupport(): bool
    {
        return $this->role === 'support';
    }

    // Support-medewerker of beheerder: mag supporters opzoeken en helpen.
    public function isMedewerker(): bool
    {
        return $this->isSupport() || $this->isBeheerder();
    }

    // Adres is nodig voor de jaarbon, we vragen het pas als het nodig is.
    public function heeftAdres(): bool
    {
        return filled($this->street) && filled($this->postal_code) && filled($this->city);
    }

    public function cancellations(): HasMany
    {
        return $this->hasMany(Cancellation::class);
    }

    public function actionLogs(): HasMany
    {
        return $this->hasMany(ActionLog::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function recurringDonations(): HasMany
    {
        return $this->hasMany(RecurringDonation::class);
    }

    public function loginCodes(): HasMany
    {
        return $this->hasMany(LoginCode::class);
    }

    public function nextAquariumHelper(): ?string
    {
        $unlocked = $this->aquarium_helpers ?? [];

        foreach (array_keys(config('aquarium.helpers')) as $helper) {
            if (! in_array($helper, $unlocked, true)) {
                return $helper;
            }
        }

        return null;
    }

    public function aquariumDecorations(): HasMany
    {
        return $this->hasMany(AquariumDecoration::class);
    }

    public function aquariumItems(): HasMany
    {
        return $this->hasMany(AquariumItem::class);
    }

    public function wishlistItems(): HasMany
    {
        return $this->hasMany(WishlistItem::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    // De items in je tank, met in_tank erbij.
    public function aquarium(): BelongsToMany
    {
        return $this->belongsToMany(Item::class, 'aquarium_items')->withPivot('in_tank');
    }

    public function wishlist(): BelongsToMany
    {
        return $this->belongsToMany(Item::class, 'wishlist_items');
    }
}
