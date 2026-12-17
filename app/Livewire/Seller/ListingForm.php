<?php

namespace App\Livewire\Seller;

use App\Enums\Condition;
use App\Enums\ProductStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Notifications\ListingSubmitted;
use App\Support\PhotoStore;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app')]
class ListingForm extends Component
{
    use WithFileUploads;

    public ?Product $product = null;

    public string $title = '';

    public ?int $category_id = null;

    public string $brand = '';

    public string $description = '';

    public string $condition = '';

    public string $size = '';

    public string $flaws = '';

    public string $colour = '';

    public string $price = '';

    public string $original_price = '';

    public int $weight_grams = 500;

    /** @var array<TemporaryUploadedFile> */
    public array $photos = [];

    /** ids of existing photos the seller removed */
    public array $removed = [];

    public const WEIGHTS = [300 => 'Light: top, kids’ clothes (≈300 g)', 500 => 'Normal: dress, jeans (≈500 g)', 1000 => 'Heavy: jacket, shoes (≈1 kg)', 2000 => 'Bulky: bag of clothes, kitchenware (≈2 kg)', 3000 => 'Very bulky (≈3 kg)'];

    public function mount(?Product $product = null): void
    {
        if ($product?->exists) {
            abort_unless($product->seller_id === auth()->id(), 404);
            abort_if(in_array($product->status, [ProductStatus::Sold, ProductStatus::Reserved], true), 403, 'Sold items can’t be edited.');
            $this->product = $product;
            $this->fill([
                'title' => $product->title, 'category_id' => $product->category_id, 'brand' => (string) $product->brand?->name,
                'description' => (string) $product->description, 'condition' => $product->condition?->value ?? '', 'size' => (string) $product->size,
                'flaws' => (string) $product->flaws, 'colour' => (string) $product->colour,
                'price' => number_format($product->price / 100, 2, '.', ''),
                'original_price' => $product->original_price ? number_format($product->original_price / 100, 2, '.', '') : '',
                'weight_grams' => $product->weight_grams ?: 500,
            ]);
        }
    }

    protected function rules(): array
    {
        $existing = $this->product ? $this->product->images()->whereNotIn('id', $this->removed)->count() : 0;

        return [
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'category_id' => ['required', Rule::exists('categories', 'id')->whereNotNull('parent_id')->where('is_active', true)],
            'brand' => ['nullable', 'string', 'max:60'],
            'description' => ['required', 'string', 'min:20', 'max:3000'],
            'condition' => ['required', Rule::enum(Condition::class)],
            'size' => ['nullable', 'string', 'max:30'],
            'flaws' => ['nullable', 'string', 'max:500'],
            'colour' => ['nullable', 'string', 'max:40'],
            'price' => ['required', 'numeric', 'min:1', 'max:50000'],
            'original_price' => ['nullable', 'numeric', 'gt:price', 'max:100000'],
            'weight_grams' => ['required', Rule::in(array_keys(self::WEIGHTS))],
            'photos' => [$existing ? 'nullable' : 'required', 'array', 'max:'.(8 - $existing)],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];
    }

    protected function messages(): array
    {
        return [
            'photos.required' => 'Please add at least one photo.',
            'photos.max' => 'Up to 8 photos per item.',
            'photos.*.max' => 'Each photo must be under 10 MB.',
            'original_price.gt' => 'The original price should be higher than your selling price.',
            'description.min' => 'Tell buyers a little more (at least 20 characters).',
        ];
    }

    public function removeExisting(int $imageId): void
    {
        $this->removed[] = $imageId;
    }

    public function removeNew(int $index): void
    {
        unset($this->photos[$index]);
        $this->photos = array_values($this->photos);
    }

    public function save(): mixed
    {
        $data = $this->validate();
        $brandId = filled($data['brand']) ? Brand::firstOrCreate(['name' => trim($data['brand'])])->id : null;

        $product = $this->product ?? new Product(['seller_id' => auth()->id()]);
        $product->fill([
            'title' => $data['title'], 'category_id' => $data['category_id'], 'brand_id' => $brandId,
            'description' => $data['description'], 'condition' => $data['condition'], 'size' => $data['size'] ?: null,
            'flaws' => $data['flaws'] ?: null, 'colour' => $data['colour'] ?: null,
            'price' => (int) round($data['price'] * 100),
            'original_price' => filled($data['original_price']) ? (int) round($data['original_price'] * 100) : null,
            'weight_grams' => $data['weight_grams'],
        ]);
        $product->seller_id = auth()->id();
        // Every new listing and every edit is checked by EK before it (re)appears in the shop.
        $product->forceFill(['status' => ProductStatus::PendingReview, 'published_at' => null, 'is_featured' => false])->save();

        foreach ($product->images()->whereIn('id', $this->removed)->get() as $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        }
        $sort = (int) $product->images()->max('sort_order');
        foreach ($this->photos as $photo) {
            $product->images()->create(['path' => PhotoStore::store($photo), 'sort_order' => ++$sort]);
        }

        Notification::send(User::where('is_admin', true)->get(), new ListingSubmitted($product));
        session()->flash('success', 'Sent for review! We usually check listings within 1 working day.');

        return $this->redirectRoute('seller.listings');
    }

    public function render()
    {
        return view('livewire.seller.listing-form', [
            'categories' => Category::with(['children' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])->whereNull('parent_id')->where('is_active', true)->orderBy('sort_order')->get(),
            'conditions' => Condition::cases(),
            'existingImages' => $this->product?->images()->whereNotIn('id', $this->removed)->orderBy('sort_order')->get() ?? collect(),
        ])->title($this->product ? 'Edit listing' : 'List an item');
    }
}
