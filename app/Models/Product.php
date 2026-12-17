<?php

namespace App\Models;

use App\Enums\AgeGroup;
use App\Enums\Condition;
use App\Enums\ProductStatus;
use App\Enums\SellerStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

#[Fillable([
    'seller_id', 'category_id', 'brand_id', 'sku', 'title', 'slug', 'description', 'condition', 'flaws',
    'size', 'age_group', 'colour', 'material', 'measurements', 'dimensions', 'price', 'original_price',
    'weight_grams', 'quantity', 'status', 'is_featured', 'published_at',
])]
class Product extends Model
{
    use HasSlug, SoftDeletes;

    protected function casts(): array
    {
        return [
            'condition' => Condition::class,
            'status' => ProductStatus::class,
            'age_group' => AgeGroup::class,
            'measurements' => 'array',
            'dimensions' => 'array',
            'price' => 'integer',
            'original_price' => 'integer',
            'is_featured' => 'boolean',
            'reserved_until' => 'datetime',
            'reviewed_at' => 'datetime',
            'published_at' => 'datetime',
            'sold_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()->generateSlugsFrom('title')->saveSlugsTo('slug');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function coverImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->orderBy('sort_order');
    }

    /** Items shoppers can see in the shop. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->whereIn('status', ProductStatus::publiclyVisible())->whereNotNull('published_at')->fromActiveSellers();
    }

    /** EK stock, or items from sellers who are currently approved (suspended sellers disappear). */
    public function scopeFromActiveSellers(Builder $query): Builder
    {
        return $query->where(fn ($q) => $q->whereNull('seller_id')
            ->orWhereHas('seller.sellerProfile', fn ($p) => $p->where('status', SellerStatus::Approved)));
    }

    public function scopeBuyable(Builder $query): Builder
    {
        return $query->where('status', ProductStatus::Active)->fromActiveSellers();
    }

    public function isSold(): bool
    {
        return $this->status === ProductStatus::Sold;
    }

    public function isStoreOwned(): bool
    {
        return $this->seller_id === null;
    }

    /** Whole-percent saving vs. original retail price, or null. */
    public function savingPercent(): ?int
    {
        if (! $this->original_price || $this->original_price <= $this->price) {
            return null;
        }

        return (int) round(100 - ($this->price / $this->original_price * 100));
    }
}
