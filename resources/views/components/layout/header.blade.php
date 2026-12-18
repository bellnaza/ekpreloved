
<header class="sticky top-0 z-40 bg-paper/95 backdrop-blur supports-[backdrop-filter]:bg-paper/80">
    {{-- Announcement bar: Admin → Settings → Shop. Empty = hidden. --}}
    @if (filled($announcement = \App\Models\Setting::get('announcement')))
        <div class="bg-brand text-white">
            <p class="container-page flex min-h-8 items-center justify-center gap-2 py-1 text-center text-[12px] tracking-wide">
                <x-ui.icon name="truck" size="15" class="shrink-0" /> {{ $announcement }}
            </p>
        </div>
    @endif

    <div class="border-b border-chalk">
        <div class="container-page flex h-16 items-center gap-3 md:h-20 md:gap-6">
            {{-- Mobile: menu button --}}
            <button type="button" class="-ml-2 grid size-11 place-items-center rounded-full md:hidden" @click="menuOpen = true" aria-label="Open menu">
                <x-ui.icon name="menu" />
            </button>

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex flex-1 items-center justify-center md:flex-none md:justify-start" aria-label="EK Preloved home">
                <img src="{{ asset('images/logo.png') }}" alt="EK Preloved" width="889" height="307" class="h-11 w-auto md:h-12">
            </a>

            {{-- Desktop: category nav --}}
            <nav class="hidden items-center gap-1 lg:flex" aria-label="Categories">
                @foreach ($navCategories as $cat)
                    <div class="group relative">
                        <a href="{{ route("shop.category", $cat["slug"]) }}" class="inline-flex h-10 items-center gap-1 rounded-full px-3.5 text-[15px] font-medium hover:bg-chalk-light">
                            {{ $cat["name"] }}
                        </a>
                        @if (! empty($cat["children"]))
                            <div class="invisible absolute left-0 top-full z-50 w-56 translate-y-1 pt-2 opacity-0 transition group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                                <ul class="rounded-card bg-white p-2 shadow-lift">
                                    @foreach ($cat["children"] as $child)
                                        <li><a href="{{ route("shop.category", $child["slug"]) }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-chalk-light">{{ $child["name"] }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @endforeach
            </nav>

            {{-- Desktop: search --}}
            <form action="{{ route('shop.index') }}" method="get" role="search" class="relative ml-auto hidden md:block md:w-64 xl:w-80">
                <label for="q-desktop" class="sr-only">Search items</label>
                <x-ui.icon name="search" size="18" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-muted" />
                <input id="q-desktop" name="q" type="search" placeholder="Search dresses, baju kurung, mugs…"
                       class="h-11 w-full rounded-full border border-chalk bg-white pl-11 pr-4 text-sm placeholder:text-ink-muted/80 focus:border-blush focus:outline-none focus:ring-2 focus:ring-brand-50">
            </form>

            {{-- Actions --}}
            <div class="-mr-2 flex items-center md:mr-0 md:gap-1">
                <button type="button" class="grid size-11 place-items-center rounded-full md:hidden" @click="searchOpen = !searchOpen" :aria-expanded="searchOpen" aria-label="Search">
                    <x-ui.icon name="search" />
                </button>
                <a href="{{ route('sell') }}" class="mr-1 hidden h-10 items-center rounded-full border border-blush px-4 text-sm font-medium text-brand hover:bg-brand-50 xl:inline-flex">{{ \App\Models\Setting::marketplaceOn() ? 'Sell with us' : 'Sell to us' }}</a>
                <a href="{{ auth()->check() ? route('account') : route('login') }}" class="hidden size-11 place-items-center rounded-full hover:bg-chalk-light md:grid" aria-label="{{ auth()->check() ? 'My account' : 'Log in' }}"><x-ui.icon name="user" /></a>
                <a href="{{ route('wishlist') }}" class="hidden size-11 place-items-center rounded-full hover:bg-chalk-light md:grid" aria-label="Wishlist"><x-ui.icon name="heart" /></a>
                <a href="{{ route('cart') }}" class="relative grid size-11 place-items-center rounded-full hover:bg-chalk-light" aria-label="Cart, {{ $cartCount }} items">
                    <x-ui.icon name="bag" />
                    @if ($cartCount)<span class="absolute right-1 top-1 grid min-w-[18px] place-items-center rounded-full bg-brand px-1 text-[10px] font-bold leading-[18px] text-white">{{ $cartCount }}</span>@endif
                </a>
            </div>
        </div>

        {{-- Mobile: search drawer --}}
        <div x-show="searchOpen" x-cloak x-transition.opacity class="container-page pb-3 md:hidden">
            <form action="{{ route('shop.index') }}" method="get" role="search" class="relative">
                <label for="q-mobile" class="sr-only">Search items</label>
                <x-ui.icon name="search" size="18" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-muted" />
                <input id="q-mobile" name="q" type="search" placeholder="Search preloved items…" x-ref="mobileSearch"
                       x-effect="searchOpen && $nextTick(() => $refs.mobileSearch.focus())"
                       class="h-12 w-full rounded-full border border-chalk bg-white pl-11 pr-4 text-base focus:border-blush focus:outline-none focus:ring-2 focus:ring-brand-50">
            </form>
        </div>
    </div>
</header>
