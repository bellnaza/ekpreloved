@php
    $images = $product->images;
    $sold = $product->isSold();
    $available = $product->status === \App\Enums\ProductStatus::Active;
    $inCart = app(\App\Services\CartService::class)->has($product);
    $saving = $product->savingPercent();
    $category = $product->category;
    $measureLabels = ['chest' => 'Chest (pit to pit)', 'length' => 'Length', 'waist' => 'Waist', 'hip' => 'Hip', 'sleeve' => 'Sleeve', 'inseam' => 'Inseam'];
@endphp
<x-layouts.app :title="$product->title" :description="\App\Support\Money::format($product->price).' · '.str($product->description)->limit(130)" :image="$product->images->first()?->url()">
    <div class="container-page pt-4 md:pt-8">
        <nav aria-label="Breadcrumb" class="text-xs text-ink-muted">
            <ol class="flex flex-wrap items-center gap-1">
                <li><a href="{{ route('home') }}" class="hover:text-brand">Home</a></li>
                @if ($category?->parent)
                    <li aria-hidden="true">/</li><li><a href="{{ route('shop.category', $category->parent) }}" class="hover:text-brand">{{ $category->parent->name }}</a></li>
                @endif
                @if ($category)
                    <li aria-hidden="true">/</li><li><a href="{{ route('shop.category', $category) }}" class="hover:text-brand">{{ $category->name }}</a></li>
                @endif
            </ol>
        </nav>

        <div class="mt-4 grid gap-6 md:grid-cols-2 md:gap-10 lg:gap-14">
            {{-- Gallery --}}
            <div x-data="{ active: 0, count: {{ $images->count() }},
                    go(i) { this.active = i; this.$refs.track.scrollTo({ left: this.$refs.track.clientWidth * i, behavior: 'smooth' }) } }"
                 class="md:sticky md:top-32 md:self-start">
                <div class="relative -mx-4 sm:mx-0">
                    <div x-ref="track" @scroll.debounce.50ms="active = Math.round($el.scrollLeft / $el.clientWidth)"
                         class="flex snap-x snap-mandatory overflow-x-auto sm:rounded-card [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
                         aria-label="Product photos" tabindex="0">
                        @forelse ($images as $i => $img)
                            <img src="{{ $img->url() }}" alt="{{ $product->title }} — photo {{ $i + 1 }}" width="{{ $img->width ?? 600 }}" height="{{ $img->height ?? 750 }}"
                                 class="aspect-[4/5] w-full shrink-0 snap-center object-cover {{ $sold ? 'grayscale-[50%]' : '' }}" @if ($i > 0) loading="lazy" @else fetchpriority="high" @endif>
                        @empty
                            <div class="grid aspect-[4/5] w-full place-items-center bg-chalk-light text-ink-muted">No photo yet</div>
                        @endforelse
                    </div>
                    @if ($sold)
                        <div class="absolute inset-x-0 bottom-0 bg-ink/75 py-2.5 text-center text-sm font-bold uppercase tracking-[.25em] text-white sm:rounded-b-card">Sold</div>
                    @endif
                    @if ($images->count() > 1)
                        <div class="absolute bottom-3 left-1/2 flex -translate-x-1/2 gap-1.5 md:hidden" aria-hidden="true">
                            @foreach ($images as $i => $img)
                                <span class="h-1.5 rounded-full bg-white/90 transition-all" :class="active === {{ $i }} ? 'w-5' : 'w-1.5 opacity-60'"></span>
                            @endforeach
                        </div>
                    @endif
                </div>
                @if ($images->count() > 1)
                    <div class="mt-3 hidden grid-cols-5 gap-2 md:grid">
                        @foreach ($images as $i => $img)
                            <button type="button" @click="go({{ $i }})" aria-label="Show photo {{ $i + 1 }}"
                                    class="overflow-hidden rounded-xl ring-2 ring-offset-2 ring-offset-paper transition" :class="active === {{ $i }} ? 'ring-brand' : 'ring-transparent hover:ring-chalk'">
                                <img src="{{ $img->url() }}" alt="" class="aspect-[4/5] w-full object-cover" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Details --}}
            <div>
                @if ($product->brand)
                    <p class="text-xs font-medium uppercase tracking-[.18em] text-ink-muted">{{ $product->brand->name }}</p>
                @endif
                <h1 class="mt-1 text-[28px] leading-tight text-ink md:text-4xl">{{ $product->title }}</h1>

                <div class="mt-3 flex flex-wrap items-center gap-3">
                    <x-price :amount="$product->price" :original="$product->original_price" size="lg" />
                    @if ($saving && ! $sold)
                        <span class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-bold text-brand-dark">Save {{ $saving }}%</span>
                    @endif
                </div>

                <dl class="mt-5 grid grid-cols-2 gap-px overflow-hidden rounded-card bg-chalk text-sm">
                    <div class="bg-white p-3.5"><dt class="text-xs text-ink-muted">Condition</dt><dd class="mt-1"><x-condition-badge :condition="$product->condition" /></dd></div>
                    <div class="bg-white p-3.5"><dt class="text-xs text-ink-muted">Size</dt><dd class="mt-1 font-medium">{{ $product->size ?? '—' }}</dd></div>
                    <div class="bg-white p-3.5"><dt class="text-xs text-ink-muted">Colour</dt><dd class="mt-1 font-medium">{{ $product->colour ?? '—' }}</dd></div>
                    <div class="bg-white p-3.5"><dt class="text-xs text-ink-muted">Material</dt><dd class="mt-1 font-medium">{{ $product->material ?? '—' }}</dd></div>
                </dl>
                <p class="mt-2 text-xs text-ink-muted">{{ $product->condition->label() }}: {{ $product->condition->description() }}</p>

                @if ($product->flaws)
                    <div class="mt-4 flex gap-3 rounded-card bg-chalk-light p-4 text-sm">
                        <x-ui.icon name="badge-check" size="20" class="text-brand" />
                        <div><p class="font-bold">Honest note</p><p class="mt-0.5 text-ink-muted">{{ $product->flaws }}</p></div>
                    </div>
                @endif

                {{-- Actions (desktop; mobile uses the sticky bar below) --}}
                <div class="mt-6 hidden gap-3 md:flex">
                    @include('pages.product.partials.actions')
                </div>
                @if ($available)
                    <p class="mt-3 hidden items-center gap-2 text-sm text-ink-muted md:flex"><x-ui.icon name="tag" size="16" /> One of a kind — only 1 available</p>
                @endif

                <div class="mt-8 divide-y divide-chalk border-y border-chalk">
                    @if ($product->description)
                        <details class="group py-4" open>
                            <summary class="flex cursor-pointer list-none items-center justify-between font-bold">Description <x-ui.icon name="chevron-down" size="18" class="transition group-open:rotate-180" /></summary>
                            <div class="mt-3 whitespace-pre-line text-[15px] leading-relaxed text-ink-muted">{{ $product->description }}</div>
                        </details>
                    @endif
                    @if ($product->measurements || $product->dimensions)
                        <details class="group py-4">
                            <summary class="flex cursor-pointer list-none items-center justify-between font-bold">Measurements <x-ui.icon name="chevron-down" size="18" class="transition group-open:rotate-180" /></summary>
                            <dl class="mt-3 grid grid-cols-2 gap-2 text-sm">
                                @foreach (($product->measurements ?? []) + ($product->dimensions ?? []) as $k => $v)
                                    <dt class="text-ink-muted">{{ $measureLabels[$k] ?? ucfirst($k) }}</dt><dd class="font-medium">{{ $v }} cm</dd>
                                @endforeach
                            </dl>
                        </details>
                    @endif
                    <details class="group py-4">
                        <summary class="flex cursor-pointer list-none items-center justify-between font-bold">Shipping &amp; returns <x-ui.icon name="chevron-down" size="18" class="transition group-open:rotate-180" /></summary>
                        <div class="mt-3 space-y-2 text-sm text-ink-muted">
                            <p>Ships from {{ $product->isStoreOwned() ? 'EK Preloved' : ($product->seller?->sellerProfile?->pickup_state ?? 'the seller') }} within 3 working days, with tracking.</p>
                            <p>West Malaysia from {{ \App\Support\Money::format(\App\Models\Setting::get('shipping_west_first_kg')) }} · East Malaysia from {{ \App\Support\Money::format(\App\Models\Setting::get('shipping_east_first_kg')) }}.</p>
                            <p>Wrong or damaged item? Report it in your account within 3 days of delivery. <a href="{{ route('page.show', 'returns') }}" class="text-brand underline">Returns policy</a></p>
                        </div>
                    </details>
                </div>

                @unless ($product->isStoreOwned())
                    <div class="mt-6 flex items-center gap-3 rounded-card bg-white p-4 shadow-soft">
                        <span class="grid size-11 place-items-center rounded-full bg-sage-light font-display text-lg text-ink">{{ str($product->seller?->sellerProfile?->shop_name ?? 'S')->substr(0, 1) }}</span>
                        <div class="text-sm">
                            <p class="text-ink-muted">Sold by</p>
                            <p class="font-bold">{{ $product->seller?->sellerProfile?->shop_name ?? 'Community seller' }}</p>
                        </div>
                        <span class="ml-auto rounded-full bg-sage-light px-2.5 py-1 text-[11px] font-medium">Approved by EK</span>
                    </div>
                @endunless
            </div>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-16" aria-labelledby="related-heading">
                <x-section-heading title="You may also like" id="related-heading" :href="$category ? route('shop.category', $category) : null" />
                <div class="grid grid-cols-2 gap-x-3 gap-y-7 sm:grid-cols-4 md:gap-x-5">
                    @foreach ($related as $item)
                        <x-product-card :product="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- Mobile sticky action bar (sits above the bottom tab bar) --}}
    <div class="fixed inset-x-0 bottom-[calc(4rem+env(safe-area-inset-bottom))] z-30 border-t border-chalk bg-paper/95 px-4 py-3 backdrop-blur md:hidden">
        <div class="flex items-center gap-3">
            @include('pages.product.partials.actions', ['compact' => true])
        </div>
    </div>
    <div class="h-20 md:hidden" aria-hidden="true"></div>

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org', '@type' => 'Product', 'name' => $product->title,
            'image' => $images->map->url()->values(), 'description' => $product->description, 'sku' => $product->sku,
            'brand' => $product->brand ? ['@type' => 'Brand', 'name' => $product->brand->name] : null,
            'itemCondition' => $product->condition === \App\Enums\Condition::NewWithTags ? 'https://schema.org/NewCondition' : 'https://schema.org/UsedCondition',
            'offers' => ['@type' => 'Offer', 'priceCurrency' => 'MYR', 'price' => number_format($product->price / 100, 2, '.', ''),
                'availability' => $available ? 'https://schema.org/InStock' : 'https://schema.org/SoldOut', 'url' => url()->current()],
        ], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
    </script>
</x-layouts.app>
