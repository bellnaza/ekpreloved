@php
    // Category tiles: admin-uploaded photo → designed tile (public/images/categories/{slug}.webp) → demo art.
    $tileArt = ['women' => 'dress-1', 'men' => 'tshirt-2', 'kids' => 'romper-1', 'household' => 'lamp-1'];
    $priceBands = [10, 20, 50, 100];
@endphp

<x-layouts.app>
    {{-- 1. Hero: the products are the first thing you see --}}
    <section class="container-page pt-4 md:pt-8">
        <div class="relative isolate overflow-hidden rounded-[1.75rem] bg-chalk-light">
            {{-- Floating leaves behind the product cards: slow drift (CSS) + scroll parallax (app.js) --}}
            <div class="pointer-events-none absolute inset-x-0 bottom-0 top-[45%] -z-10 md:inset-y-0 md:left-auto md:-right-[12%] md:w-[70%]" data-parallax="0.18" aria-hidden="true">
                <img src="{{ asset('images/leaf-effect.webp') }}" alt="" width="1200" height="584" class="leaf-drift absolute top-1/2 w-full md:top-[58%]">
            </div>
            <div class="grid items-center gap-6 p-5 sm:p-8 md:grid-cols-[1.05fr_1fr] md:gap-10 md:p-12">
                <div>
                    <p class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1.5 text-xs font-medium text-brand">
                        <x-ui.icon name="leaf" size="14" /> New pieces added every week
                    </p>
                    <h1 class="mt-4 text-[34px] leading-[1.08] text-ink sm:text-5xl lg:text-6xl">
                        Loved once,<br><span class="text-brand">loved again.</span>
                    </h1>
                    <p class="mt-4 max-w-md text-[15px] leading-relaxed text-ink-muted sm:text-base">
                        Quality-checked preloved fashion for the whole family and home finds with a story — at a fraction of the price.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <x-ui.button :href="route('shop.index')" icon="arrow-right">Shop new arrivals</x-ui.button>
                        <x-ui.button :href="route('sell')" variant="secondary">Sell your items</x-ui.button>
                    </div>
                </div>

                @if ($heroItems->count() === 3)
                    <div class="grid grid-cols-3 gap-2.5 sm:gap-4">
                        @foreach ($heroItems as $i => $item)
                            <a href="{{ route('product.show', $item) }}" class="group relative block {{ $i === 1 ? 'translate-y-4 sm:translate-y-8' : '' }}">
                                <div class="aspect-[4/5] overflow-hidden rounded-2xl bg-white shadow-soft">
                                    <img src="{{ $item->images->first()?->url() }}" alt="{{ $item->title }}" width="600" height="750"
                                         class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" @if ($i === 0) fetchpriority="high" @endif>
                                </div>
                                <span class="absolute bottom-2 left-2 rounded-full bg-white/95 px-2 py-1 text-[11px] font-bold text-brand shadow-soft sm:text-xs">
                                    {{ \App\Support\Money::format($item->price) }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- 1b. Promo banners from Admin → Banners (only live ones; several = swipe row) --}}
    @if ($banners->isNotEmpty())
        <section class="container-page mt-6 md:mt-10" aria-label="Promotions">
            <div class="{{ $banners->count() > 1 ? 'scroll-row' : '' }}">
                @foreach ($banners as $banner)
                    @php $link = $banner->cta_url ?: route('shop.index'); @endphp
                    <a href="{{ $link }}" class="group relative block shrink-0 snap-start overflow-hidden rounded-[1.5rem] bg-brand {{ $banners->count() > 1 ? 'w-[88%] md:w-[70%]' : 'w-full' }}">
                        @if ($banner->imageUrl())
                            <img src="{{ $banner->imageUrl() }}" alt="" loading="lazy" onerror="this.remove()" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-[1.03]">
                        @endif
                        <div class="relative flex aspect-[16/10] flex-col justify-end bg-gradient-to-r from-ink/75 via-ink/35 to-transparent p-6 text-white sm:aspect-[21/8] md:p-10">
                            <h2 class="max-w-md text-2xl leading-tight text-white md:text-4xl">{{ $banner->title }}</h2>
                            @if ($banner->subtitle)
                                <p class="mt-2 max-w-md text-sm text-white/90 md:text-base">{{ $banner->subtitle }}</p>
                            @endif
                            @if ($banner->cta_label)
                                <span class="mt-5 inline-flex w-fit items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-medium text-brand group-hover:bg-chalk-light">
                                    {{ $banner->cta_label }} <x-ui.icon name="arrow-right" size="16" />
                                </span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 2. Shop by category --}}
    <section class="container-page mt-14 md:mt-20" aria-labelledby="cat-heading">
        <x-section-heading title="Shop by category" id="cat-heading" />
        <div class="grid grid-cols-2 gap-3 md:grid-cols-4 md:gap-5">
            @foreach ($categories as $cat)
                <a href="{{ route('shop.category', $cat) }}" class="group relative block overflow-hidden rounded-card bg-chalk-light">
                    <img src="{{ $cat->image_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($cat->image_path) : (file_exists(public_path('images/categories/'.$cat->slug.'.webp')) ? asset('images/categories/'.$cat->slug.'.webp') : asset('demo/'.($tileArt[$cat->slug] ?? 'vase-1').'.svg')) }}"
                         alt="" width="600" height="750" loading="lazy" class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-[1.03] md:aspect-square">
                    <div class="absolute inset-x-2 bottom-2 flex items-center justify-between rounded-xl bg-white/95 px-3 py-2.5 shadow-soft md:inset-x-3 md:bottom-3">
                        <span class="font-display text-lg text-ink md:text-xl">{{ $cat->name }}</span>
                        <x-ui.icon name="arrow-right" size="18" class="text-brand transition group-hover:translate-x-0.5" />
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 3. New arrivals --}}
    <section class="container-page mt-14 md:mt-20" aria-labelledby="new-heading">
        <x-section-heading title="New arrivals" kicker="Just in" :href="route('shop.index')" id="new-heading" />
        @if ($newArrivals->isEmpty())
            <div class="rounded-card bg-white p-10 text-center shadow-soft">
                <p class="font-display text-xl text-ink">New pieces are on their way</p>
                <p class="mt-1 text-sm text-ink-muted">Check back soon — we add items every week.</p>
            </div>
        @else
            <div class="grid grid-cols-2 gap-x-3 gap-y-7 sm:grid-cols-3 md:gap-x-5 lg:grid-cols-4">
                @foreach ($newArrivals as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- 4. Shop by price --}}
    <section class="container-page mt-14 md:mt-20" aria-labelledby="price-heading">
        <div class="rounded-card bg-brand px-5 py-7 text-white md:flex md:items-center md:justify-between md:px-10 md:py-9">
            <div>
                <h2 id="price-heading" class="text-2xl text-white md:text-3xl">Shop by budget</h2>
                <p class="mt-1 text-sm text-white/85">Great finds that don't break the bank.</p>
            </div>
            <div class="scroll-row -mx-5 mt-5 scroll-px-5 px-5 md:mx-0 md:mt-0 md:scroll-px-0 md:px-0">
                @foreach ($priceBands as $max)
                    <a href="{{ route('shop.index', ['max' => $max]) }}" class="shrink-0 snap-start rounded-full bg-white px-5 py-3 text-sm font-bold text-brand transition hover:bg-chalk-light">
                        Under RM{{ $max }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Staff picks --}}
    @if ($featured->isNotEmpty())
        <section class="mt-14 md:mt-20" aria-labelledby="picks-heading">
            <div class="container-page">
                <x-section-heading title="Eleana's picks" kicker="Staff picks" :href="route('shop.index', ['featured' => 1])" id="picks-heading" />
            </div>
            <div class="container-page">
                <div class="scroll-row -mx-4 scroll-px-4 px-4 sm:-mx-6 sm:scroll-px-6 sm:px-6 lg:mx-0 lg:grid lg:grid-cols-5 lg:gap-5 lg:overflow-visible lg:px-0">
                    @foreach ($featured as $product)
                        <x-product-card :product="$product" class="w-[44%] shrink-0 snap-start sm:w-[30%] lg:w-auto" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 6. Why preloved --}}
    <section class="container-page mt-14 md:mt-20" aria-labelledby="why-heading">
        <h2 id="why-heading" class="sr-only">Why shop preloved with EK</h2>
        <div class="grid gap-3 sm:grid-cols-3 md:gap-5">
            @foreach ([
                ['wallet', 'Save up to 80%', 'Brand-name pieces at preloved prices.'],
                ['badge-check', 'Quality-checked', 'Every item is inspected and honestly graded.'],
                ['leaf', 'Kinder to the planet', 'Give good things a second home.'],
            ] as [$icon, $heading, $text])
                <div class="flex items-start gap-4 rounded-card bg-sage-light p-5">
                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-white text-brand"><x-ui.icon :name="$icon" /></span>
                    <div>
                        <h3 class="font-sans text-[15px] font-bold text-ink">{{ $heading }}</h3>
                        <p class="mt-0.5 text-sm text-ink-muted">{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 7. Sell with EK (marketplace) or Sell to us (EK buys the items) --}}
    @php $market = \App\Models\Setting::marketplaceOn(); @endphp
    <section class="container-page mt-14 md:mt-20" aria-labelledby="sell-heading">
        <div class="relative overflow-hidden rounded-[1.75rem] bg-chalk px-6 py-10 md:grid md:grid-cols-[1.2fr_1fr] md:items-center md:px-12 md:py-14">
            <div class="relative z-10">
                <p class="text-xs font-medium uppercase tracking-[.18em] text-ink-muted">{{ $market ? 'Sell with EK' : 'Sell to us' }}</p>
                <h2 id="sell-heading" class="mt-2 text-3xl text-ink md:text-4xl">Turn your wardrobe into extra income</h2>
                <p class="mt-3 max-w-md text-ink-muted">{{ $market ? "Snap a few photos, set your price, and we'll handle the rest. You get paid when your item is delivered." : "Send us the clothes and home items you no longer use. We check every piece and buy the ones in good condition." }}</p>
                <ol class="mt-6 grid gap-3 text-sm sm:grid-cols-3">
                    @foreach ($market ? ['Upload photos', 'We approve it', 'Get paid'] : ['Tell us what you have', 'We check it', 'Get paid'] as $n => $step)
                        <li class="flex items-center gap-3 rounded-xl bg-white/70 px-3 py-2.5">
                            <span class="grid size-7 shrink-0 place-items-center rounded-full bg-brand text-xs font-bold text-white">{{ $n + 1 }}</span>
                            <span class="font-medium text-ink">{{ $step }}</span>
                        </li>
                    @endforeach
                </ol>
                <x-ui.button :href="route('sell')" variant="light" icon="arrow-right" class="mt-7">{{ $market ? 'Start selling' : 'Sell to us' }}</x-ui.button>
            </div>
            <div class="pointer-events-none mt-8 hidden grid-cols-2 gap-3 md:mt-0 md:grid" aria-hidden="true">
                <img src="{{ asset('demo/bag-2.svg') }}" alt="" class="aspect-[4/5] rounded-2xl object-cover shadow-soft" loading="lazy">
                <img src="{{ asset('demo/kurung-1.svg') }}" alt="" class="aspect-[4/5] translate-y-6 rounded-2xl object-cover shadow-soft" loading="lazy">
            </div>
        </div>
    </section>
</x-layouts.app>
