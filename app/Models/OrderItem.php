<?php

namespace App\Models;

use App\Enums\Condition;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['seller_order_id', 'product_id', 'title', 'sku', 'size', 'condition', 'image_path', 'price', 'commission_rate'])]
class OrderItem extends Model
{
    protected function casts(): array
    {
        return ['condition' => Condition::class, 'commission_rate' => 'decimal:2'];
    }

    public function sellerOrder(): BelongsTo
    {
        return $this->belongsTo(SellerOrder::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function imageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        return str_starts_with($this->image_path, 'demo/') ? asset($this->image_path) : \Storage::disk('public')->url($this->image_path);
    }
}
