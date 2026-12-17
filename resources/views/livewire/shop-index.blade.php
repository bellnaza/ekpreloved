@php
    $category = $this->category;
    $products = $this->products;
    $filterCount = $this->activeFilterCount();
@endphp
<div x-data="{ filtersOpen: false }">
    {{-- Heading --}}
    <div class="container-page pt-5 md:pt-8">
        <nav aria-label="Breadcrumb" class="text-xs text-ink-muted">
            <ol class="flex flex-wrap items-center gap-1">
                <li><a href="{{ route('home') }}" class="hover:text-brand">Home</a></li>
                <li aria-hidden="true">/</li>
                @if ($category)
                    <li><a href="{{ route('shop.index') }}" class="hover:text-brand">Shop</a></li>
                    @if ($category->parent)
                        <li aria-hidden="true">/</li>
                        <li><a href="{{ route('shop.category', $category->parent) }}" class="hover:text-brand">{{ $category->parent->name }}</a></li>
                    @endif
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="text-ink">{{ $category->name }}</li>
                @else
                    <li aria-current="page" class="text-ink">Shop</li>
                @endif
            </ol>
        </nav>

        <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-3xl text-ink md:text-4xl">
                    @if ($q !== '') Results for “{{ $q }}”
                    @elseif ($category) {{ $category->parent ? $category->parent->name.' · ' : '' }}{{ $category->name }}
                    @elseif ($featured) Eleana's picks
                    @else New arrivals
                    @endif
                </h1>
                <p class="mt-1 text-sm text-ink-muted">{{ $products->total() }} {{ str('item')->plural($products->total()) }}</p>
            </div>
        </div>

        @if ($category && $category->children->isNotEmpty())
            <div class="scroll-row -mx-4 mt-4 scroll-px-4 px-4 sm:mx-0 sm:flex-wrap sm:px-0">
                @foreach ($category->children as $child)
                    <a href="{{ route('shop.category', $child) }}" class="shrink-0 snap-start rounded-full border border-chalk bg-white px-4 py-2 text-sm font-medium hover:border-blush hover:text-brand">{{ $child->name }}</a>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Toolbar --}}
    <div class="container-page sticky top-[6.05rem] z-30 mt-4 flex items-center justify-between gap-3 border-y border-chalk bg-paper/95 py-2.5 backdrop-blur md:top-[7.05rem] lg:static lg:border-0 lg:bg-transparent lg:py-0">
        <button type="button" @click="filtersOpen = true" class="inline-flex h-10 items-center gap-2 rounded-full bg-white px-4 text-sm font-medium shadow-soft lg:hidden">
            <x-ui.icon name="grid" size="16" /> Filters
            @if ($filterCount)<span class="grid size-5 place-items-center rounded-full bg-brand text-[11px] text-white">{{ $filterCount }}</span>@endif
        </button>
        <span class="hidden text-sm text-ink-muted lg:block"></span>
        <label class="flex items-center gap-2 text-sm">
            <span class="hidden text-ink-muted sm:inline">Sort</span>
            <select wire:model.live="sort" class="h-10 rounded-full border border-chalk bg-white pl-4 pr-9 text-sm focus:border-blush focus:outline-none focus:ring-2 focus:ring-brand-50">
                <option value="newest">Newest</option>
                <option value="price_asc">Price: low to high</option>
                <option value="price_desc">Price: high to low</option>
            </select>
        </label>
    </div>

    <div class="container-page mt-4 lg:mt-6 lg:grid lg:grid-cols-[240px_1fr] lg:gap-8">
        {{-- Filters: sidebar on desktop, bottom sheet on mobile --}}
        <div x-show="filtersOpen" x-cloak class="fixed inset-0 z-50 bg-ink/40 lg:hidden" @click="filtersOpen = false" x-transition.opacity></div>
        <aside :class="filtersOpen ? 'max-lg:translate-y-0' : 'max-lg:invisible max-lg:translate-y-full'"
               class="fixed inset-x-0 bottom-0 z-50 max-h-[85dvh] overflow-y-auto rounded-t-[1.5rem] bg-paper p-5 pb-[calc(1.25rem+env(safe-area-inset-bottom))] shadow-lift transition duration-300 ease-out lg:static lg:z-auto lg:max-h-none lg:translate-y-0 lg:overflow-visible lg:rounded-none lg:bg-transparent lg:p-0 lg:shadow-none"
               aria-label="Filters">
            <div class="mb-4 flex items-center justify-between lg:hidden">
                <h2 class="text-xl">Filters</h2>
                <button type="button" @click="filtersOpen = false" class="grid size-10 place-items-center rounded-full bg-white" aria-label="Close filters"><x-ui.icon name="x" size="18" /></button>
            </div>

            <div class="space-y-6">
                <fieldset>
                    <legend class="text-sm font-bold">Condition</legend>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($conditionOptions as $c)
                            <label class="cursor-pointer">
                                <input type="checkbox" value="{{ $c->value }}" wire:model.live="conditions" class="peer sr-only">
                                <span class="inline-flex h-9 items-center rounded-full border border-chalk bg-white px-3.5 text-sm transition peer-checked:border-brand peer-checked:bg-brand peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-brand">{{ $c->label() }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                @if ($this->availableSizes)
                    <fieldset>
                        <legend class="text-sm font-bold">Size</legend>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($this->availableSizes as $s)
                                <label class="cursor-pointer">
                                    <input type="checkbox" value="{{ $s }}" wire:model.live="sizes" class="peer sr-only">
                                    <span class="inline-flex h-9 min-w-11 items-center justify-center rounded-full border border-chalk bg-white px-3 text-sm transition peer-checked:border-brand peer-checked:bg-brand peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-brand">{{ $s }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endif

                <fieldset>
                    <legend class="text-sm font-bold">Price (RM)</legend>
                    <div class="mt-3 flex items-center gap-2">
                        <label class="sr-only" for="min">Minimum price</label>
                        <input id="min" type="number" min="0" inputmode="numeric" placeholder="Min" wire:model.live.debounce.500ms="min" class="h-10 w-full rounded-xl border border-chalk bg-white px-3 text-sm focus:border-blush focus:outline-none">
                        <span class="text-ink-muted">–</span>
                        <label class="sr-only" for="max">Maximum price</label>
                        <input id="max" type="number" min="0" inputmode="numeric" placeholder="Max" wire:model.live.debounce.500ms="max" class="h-10 w-full rounded-xl border border-chalk bg-white px-3 text-sm focus:border-blush focus:outline-none">
                    </div>
                </fieldset>

                <label class="flex cursor-pointer items-center justify-between gap-3 text-sm font-medium">
                    Hide sold items
                    <input type="checkbox" wire:model.live="hideSold" class="peer sr-only">
                    <span class="relative h-6 w-11 rounded-full bg-chalk transition peer-checked:bg-brand peer-focus-visible:ring-2 peer-focus-visible:ring-brand after:absolute after:left-0.5 after:top-0.5 after:size-5 after:rounded-full after:bg-white after:shadow after:transition peer-checked:after:translate-x-5"></span>
                </label>

                <div class="flex gap-2 pt-1">
                    @if ($filterCount)
                        <x-ui.button variant="ghost" size="sm" wire:click="clearFilters">Clear all</x-ui.button>
                    @endif
                    <x-ui.button size="sm" variant="solid" class="flex-1 lg:hidden" @click="filtersOpen = false">Show {{ $products->total() }} items</x-ui.button>
                </div>
            </div>
        </aside>

        {{-- Results --}}
        <section aria-label="Products" class="relative">
            <div wire:loading.delay class="absolute inset-0 z-10 rounded-card bg-paper/60"></div>
            @if ($products->isEmpty())
                <div class="rounded-card bg-white px-6 py-14 text-center shadow-soft">
                    <span class="mx-auto grid size-14 place-items-center rounded-full bg-sage-light"><x-ui.icon name="search" /></span>
                    <p class="mt-4 font-display text-xl">No items match</p>
                    <p class="mt-1 text-sm text-ink-muted">Try removing a filter or searching for something else.</p>
                    @if ($filterCount)
                        <x-ui.button variant="secondary" class="mt-5" wire:click="clearFilters">Clear filters</x-ui.button>
                    @endif
                </div>
            @else
                <div class="grid grid-cols-2 gap-x-3 gap-y-7 sm:grid-cols-3 md:gap-x-5 xl:grid-cols-4">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" wire:key="p-{{ $product->id }}" />
                    @endforeach
                </div>

                @if ($products->hasPages())
                    <nav class="mt-10 flex items-center justify-center gap-2" aria-label="Pagination">
                        <x-ui.button variant="light" size="sm" wire:click="previousPage" :disabled="$products->onFirstPage()">Previous</x-ui.button>
                        <span class="px-3 text-sm text-ink-muted">Page {{ $products->currentPage() }} of {{ $products->lastPage() }}</span>
                        <x-ui.button variant="light" size="sm" wire:click="nextPage" :disabled="! $products->hasMorePages()">Next</x-ui.button>
                    </nav>
                @endif
            @endif
        </section>
    </div>
</div>
