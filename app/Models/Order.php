<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Facades\URL;

#[Fillable([
    'order_no', 'user_id', 'name', 'email', 'phone', 'shipping_address', 'status', 'subtotal', 'shipping_total',
    'discount_total', 'grand_total', 'payment_method', 'payment_status', 'expires_at', 'customer_note',
])]
class Order extends Model
{
    protected function casts(): array
    {
        return [
            'shipping_address' => 'array',
            'status' => OrderStatus::class,
            'payment_method' => PaymentMethod::class,
            'payment_status' => PaymentStatus::class,
            'paid_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'completed_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'order_no';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sellerOrders(): HasMany
    {
        return $this->hasMany(SellerOrder::class);
    }

    public function items(): HasManyThrough
    {
        return $this->hasManyThrough(OrderItem::class, SellerOrder::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === PaymentStatus::Paid;
    }

    /** Private link to the order status page (works for guests too; used in emails). */
    public function statusUrl(): string
    {
        return URL::signedRoute('order.status', $this);
    }

    public function formattedAddress(): string
    {
        $a = $this->shipping_address;

        return collect([$a['line1'] ?? null, $a['line2'] ?? null, trim(($a['postcode'] ?? '').' '.($a['city'] ?? '')), $a['state'] ?? null])
            ->filter()->implode(', ');
    }
}
