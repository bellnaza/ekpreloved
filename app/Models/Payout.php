<?php

namespace App\Models;

use App\Enums\PayoutStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['seller_id', 'amount', 'status', 'bank_details', 'reference_no', 'proof_path', 'note'])]
class Payout extends Model
{
    protected function casts(): array
    {
        return ['status' => PayoutStatus::class, 'bank_details' => 'encrypted:array', 'processed_at' => 'datetime'];
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
