<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Houdt bij wie wat deed: de supporter zelf of een support-medewerker namens hem.
// Gebruik: ActionLog::schrijf($supporter, 'pauze') na een actie.
#[Fillable(['user_id', 'done_by', 'action'])]
class ActionLog extends Model
{
    const UPDATED_AT = null;

    public static function schrijf(User $supporter, string $action): self
    {
        return static::create([
            'user_id' => $supporter->id,
            'done_by' => auth()->id(),
            'action' => $action,
        ]);
    }

    // true als iemand anders (support) het namens de supporter deed
    public function namens(): bool
    {
        return $this->done_by !== null && $this->done_by !== $this->user_id;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function doneBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'done_by');
    }
}
