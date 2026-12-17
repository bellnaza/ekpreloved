{{-- Slide-in category drawer for phones/tablets --}}
<div x-show="menuOpen" x-cloak class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Menu">
    <div x-show="menuOpen" x-transition.opacity class="absolute inset-0 bg-ink/40" @click="menuOpen = false"></div>
    <nav x-show="menuOpen" x-trap.noscroll="menuOpen"
         x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
         x-transition:leave="transition duration-150 ease-in" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
         class="absolute inset-y-0 left-0 flex w-[86%] max-w-sm flex-col bg-paper shadow-lift">
        <div class="flex h-16 items-center justify-between border-b border-chalk px-4">
            <span class="flex items-baseline gap-1.5"><span class="font-display text-2xl text-brand">EK</span><span class="text-[11px] font-medium uppercase tracking-[.32em]">Preloved</span></span>
            <button type="button" class="-mr-2 grid size-11 place-items-center rounded-full" @click="menuOpen = false" aria-label="Close menu"><x-ui.icon name="x" /></button>
        </div>

        <div class="flex-1 overflow-y-auto px-2 py-3">
            <a href="{{ route('shop.index') }}" class="flex h-12 items-center rounded-xl px-3 font-medium hover:bg-chalk-light">New arrivals</a>
            @foreach ($navCategories as $cat)
                <div x-data="{ open: false }" class="border-t border-chalk-light first:border-0">
                    <button type="button" class="flex h-12 w-full items-center justify-between rounded-xl px-3 text-left font-medium hover:bg-chalk-light" @click="open = !open" :aria-expanded="open">
                        {{ $cat["name"] }}
                        <x-ui.icon name="chevron-down" size="18" class="transition" ::class="open && 'rotate-180'" />
                    </button>
                    <ul x-show="open" x-collapse class="pb-2 pl-3">
                        <li><a href="{{ route("shop.category", $cat["slug"]) }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-brand">Shop all {{ $cat["name"] }}</a></li>
                        @foreach ($cat["children"] as $child)
                            <li><a href="{{ route("shop.category", $child["slug"]) }}" class="block rounded-lg px-3 py-2.5 text-sm text-ink hover:bg-chalk-light">{{ $child["name"] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        <div class="space-y-2 border-t border-chalk p-4">
            <x-ui.button :href="route('sell')" icon="arrow-right" class="w-full">Sell with EK</x-ui.button>
            @auth
                <x-ui.button :href="route('account')" variant="ghost" class="w-full">My account</x-ui.button>
            @else
                <x-ui.button :href="route('login')" variant="ghost" class="w-full">Log in / Register</x-ui.button>
            @endauth
        </div>
    </nav>
</div>
