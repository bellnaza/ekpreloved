<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['label', 'recipient_name', 'phone', 'line1', 'line2', 'city', 'postcode', 'state', 'is_default'])]
class Address extends Model
{
    protected function casts(): array
    {
        return ['is_default' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Snapshot stored on orders, so later edits never change an old order. */
    public function toSnapshot(): array
    {
        return $this->only(['recipient_name', 'phone', 'line1', 'line2', 'city', 'postcode', 'state', 'country']);
    }
}
