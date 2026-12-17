@php $compact = $compact ?? false; @endphp
@if ($compact)
    <div class="min-w-0 flex-1">
        <p class="truncate text-xs text-ink-muted">{{ $product->title }}</p>
        <p class="font-bold text-brand">{{ \App\Support\Money::format($product->price) }}</p>
    </div>
@endif

<form method="post" action="{{ route('wishlist.toggle', $product) }}">
    @csrf
    <button type="submit" aria-pressed="{{ $inWishlist ? 'true' : 'false' }}" aria-label="{{ $inWishlist ? 'Remove from saved items' : 'Save item' }}"
            class="grid size-13 place-items-center rounded-full border border-chalk bg-white transition hover:border-blush {{ $inWishlist ? 'text-brand' : 'text-ink' }}">
        <x-ui.icon name="heart" size="20" class="{{ $inWishlist ? 'fill-current' : '' }}" />
    </button>
</form>

@if ($sold)
    <x-ui.button variant="secondary" :href="route('shop.category', $product->category)" class="{{ $compact ? '' : 'flex-1' }}">Find similar items</x-ui.button>
@elseif ($product->status !== \App\Enums\ProductStatus::Active)
    <x-ui.button variant="secondary" disabled class="{{ $compact ? '' : 'flex-1' }}">Reserved</x-ui.button>
@elseif ($inCart)
    <x-ui.button :href="route('cart')" icon="arrow-right" class="{{ $compact ? '' : 'flex-1' }}">In your cart</x-ui.button>
@else
    <form method="post" action="{{ route('cart.add', $product) }}" class="{{ $compact ? '' : 'flex-1' }}">
        @csrf
        <x-ui.button type="submit" variant="solid" icon="bag" class="w-full">Add to cart</x-ui.button>
    </form>
@endif
