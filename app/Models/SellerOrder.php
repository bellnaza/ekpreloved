<?php

namespace App\Models;

use App\Enums\SellerOrderStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['order_id', 'seller_id', 'status', 'subtotal', 'shipping_fee', 'commission_amount', 'seller_earning', 'courier', 'tracking_no'])]
class SellerOrder extends Model
{
    protected function casts(): array
    {
        return [
            'status' => SellerOrderStatus::class,
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
            'completed_at' => 'datetime',
            'auto_complete_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isStoreOwned(): bool
    {
        return $this->seller_id === null;
    }

    public function sellerName(): string
    {
        return $this->seller?->sellerProfile?->shop_name ?? 'EK Preloved';
    }
}
