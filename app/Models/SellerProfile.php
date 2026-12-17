<?php

namespace App\Models;

use App\Enums\ProductStatus;
use App\Enums\SellerStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'shop_name', 'username', 'bio', 'avatar_path', 'commission_rate', 'bank_name', 'bank_account_name', 'bank_account_no', 'pickup_state', 'admin_note'])]
#[Hidden(['bank_account_no'])]
class SellerProfile extends Model
{
    protected function casts(): array
    {
        return [
            'status' => SellerStatus::class,
            'commission_rate' => 'decimal:2',
            'bank_account_no' => 'encrypted',
            'approved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Product::class, 'seller_id', 'user_id');
    }

    public function soldListings(): HasMany
    {
        return $this->listings()->where('status', ProductStatus::Sold);
    }

    public function isApproved(): bool
    {
        return $this->status === SellerStatus::Approved;
    }

    /** "•••• 1234" for display; never show the full account number. */
    public function maskedAccount(): string
    {
        $no = (string) $this->bank_account_no;

        return $no === '' ? '' : '•••• '.substr($no, -4);
    }
}
