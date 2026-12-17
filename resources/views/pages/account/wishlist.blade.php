<x-layouts.app title="Saved items">
    <div class="container-page pt-6 md:pt-10">
        <h1 class="text-3xl text-ink md:text-4xl">Saved items</h1>
        <p class="mt-1 text-sm text-ink-muted">Preloved pieces sell fast — saved items aren't reserved.</p>
        @if ($products->isEmpty())
            <div class="mt-6 rounded-card bg-white px-6 py-14 text-center shadow-soft">
                <span class="mx-auto grid size-14 place-items-center rounded-full bg-brand-50 text-brand"><x-ui.icon name="heart" /></span>
                <p class="mt-4 font-display text-xl">Nothing saved yet</p>
                <p class="mt-1 text-sm text-ink-muted">Tap the heart on any item to keep it here.</p>
                <x-ui.button :href="route('shop.index')" icon="arrow-right" class="mt-6">Browse new arrivals</x-ui.button>
            </div>
        @else
            <div class="mt-6 grid grid-cols-2 gap-x-3 gap-y-7 sm:grid-cols-3 md:gap-x-5 lg:grid-cols-4">
                @foreach ($products as $product)
                    <x-product-card :product="$product" :saved="true" />
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>
