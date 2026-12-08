<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'amount', 'frequency', 'payment_method', 'pay_day', 'status', 'paused_until'])]
class RecurringDonation extends Model
{
    use HasFactory;

    // alleen created_at (sinds wanneer iemand vast doneert)
    const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'pay_day' => 'integer',
            'paused_until' => 'date',
        ];
    }

    public function cancellations(): HasMany
    {
        return $this->hasMany(Cancellation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Elke keer dat er afgeschreven wordt, komt er een donatie bij.
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}
