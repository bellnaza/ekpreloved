<?php

namespace App\Models;

use App\Enums\WalletType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Append-only seller ledger. Never update or delete rows: correct with a new Adjustment. */
#[Fillable(['seller_id', 'type', 'amount', 'seller_order_id', 'payout_id', 'description'])]
class WalletTransaction extends Model
{
    protected function casts(): array
    {
        return ['type' => WalletType::class, 'amount' => 'integer'];
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function sellerOrder(): BelongsTo
    {
        return $this->belongsTo(SellerOrder::class);
    }
}
