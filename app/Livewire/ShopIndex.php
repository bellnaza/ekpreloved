<?php

namespace App\Livewire;

use App\Enums\Condition;
use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Shop grid with filters. Every filter lives in the URL query string,
 * so a filtered page can be shared or bookmarked.
 */
class ShopIndex extends Component
{
    use WithPagination;

    public ?int $categoryId = null;

    #[Url(except: '')]
    public string $q = '';

    #[Url(except: [])]
    public array $sizes = [];

    #[Url(except: [])]
    public array $conditions = [];

    #[Url(except: null)]
    public ?int $min = null;

    #[Url(except: null)]
    public ?int $max = null;

    #[Url(except: 'newest')]
    public string $sort = 'newest';

    #[Url(except: true)]
    public bool $hideSold = true;

    #[Url(except: false)]
    public bool $featured = false;

    public function mount(?Category $category = null): void
    {
        $this->categoryId = $category?->id;
    }

    public function updated(string $property): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['sizes', 'conditions', 'min', 'max', 'featured']);
        $this->hideSold = true;
        $this->resetPage();
    }

    #[Computed]
    public function category(): ?Category
    {
        return $this->categoryId ? Category::with(['children' => fn ($q) => $q->active(), 'parent'])->find($this->categoryId) : null;
    }

    /** IDs of this category and all its subcategories. */
    private function categoryIds(): array
    {
        $category = $this->category;
        if (! $category) {
            return [];
        }

        $ids = [$category->id];
        $level = [$category->id];
        while ($level) {
            $level = Category::whereIn('parent_id', $level)->pluck('id')->all();
            $ids = array_merge($ids, $level);
        }

        return $ids;
    }

    private function baseQuery(): Builder
    {
        return Product::query()
            ->visible()
            ->when($this->categoryId, fn (Builder $q) => $q->whereIn('category_id', $this->categoryIds()))
            ->when(trim($this->q) !== '', function (Builder $q): void {
                $term = '%'.str_replace(['%', '_'], ['\%', '\_'], trim($this->q)).'%';
                $q->where(fn (Builder $w) => $w
                    ->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('colour', 'like', $term)
                    ->orWhereHas('brand', fn (Builder $b) => $b->where('name', 'like', $term)));
            });
    }

    #[Computed]
    public function availableSizes(): array
    {
        return $this->baseQuery()->whereNotNull('size')->distinct()->orderBy('size')->pluck('size')->all();
    }

    #[Computed]
    public function products()
    {
        $query = $this->baseQuery()
            ->with(['images', 'brand'])
            ->when($this->sizes, fn (Builder $q) => $q->whereIn('size', $this->sizes))
            ->when($this->conditions, fn (Builder $q) => $q->whereIn('condition', $this->conditions))
            ->when($this->min, fn (Builder $q) => $q->where('price', '>=', $this->min * 100))
            ->when($this->max, fn (Builder $q) => $q->where('price', '<=', $this->max * 100))
            ->when($this->hideSold, fn (Builder $q) => $q->where('status', '!=', ProductStatus::Sold))
            ->when($this->featured, fn (Builder $q) => $q->where('is_featured', true));

        match ($this->sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default => $query->latest('published_at'),
        };

        return $query->paginate(24);
    }

    public function activeFilterCount(): int
    {
        return count($this->sizes) + count($this->conditions) + ($this->min ? 1 : 0) + ($this->max ? 1 : 0) + ($this->featured ? 1 : 0) + ($this->hideSold ? 0 : 1);
    }

    public function render(): View
    {
        return view('livewire.shop-index', [
            'conditionOptions' => Condition::cases(),
        ]);
    }
}
