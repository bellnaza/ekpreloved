<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['order_id', 'gateway', 'reference', 'fpx_transaction_id', 'amount', 'status', 'gateway_receipt_url', 'receipt_path', 'payload', 'paid_at'])]
class Payment extends Model
{
    protected function casts(): array
    {
        return ['status' => PaymentStatus::class, 'payload' => 'array', 'paid_at' => 'datetime'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
