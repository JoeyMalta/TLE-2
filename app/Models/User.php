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

#[Fillable(['name', 'email', 'password', 'avatar', 'wants_news'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // zoveel munten heb je nodig voordat je ei kan uitkomen
    const EGG_COINS = 25;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_blocked' => 'boolean',
            'wants_news' => 'boolean',
        ];
    }

    public function isBeheerder(): bool
    {
        return $this->role === 'beheerder';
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
