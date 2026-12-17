@props(['title', 'links' => null])
@php
    $links ??= [
        ['account', 'Overview', 'home'], ['account.orders', 'My orders', 'bag'], ['wishlist', 'Saved items', 'heart'],
        ['account.addresses', 'Addresses', 'truck'], ['account.profile', 'Profile & password', 'user'],
        ...(auth()->user()?->isApprovedSeller() ? [['seller.dashboard', 'Seller home', 'tag']] : []),
    ];
@endphp
<x-layouts.app :title="$title">
    <div class="container-page pt-6 md:pt-10">
        <div class="grid gap-6 md:grid-cols-[220px_1fr] md:gap-10">
            <nav aria-label="Account" class="-mx-4 overflow-x-auto px-4 [scrollbar-width:none] md:mx-0 md:px-0 [&::-webkit-scrollbar]:hidden">
                <ul class="flex gap-2 md:flex-col md:gap-1">
                    @foreach ($links as [$route, $label, $icon])
                        @php $active = request()->routeIs($route) || (in_array($route, ['account.orders', 'seller.listings'], true) && request()->routeIs($route.'.*')); @endphp
                        <li class="shrink-0">
                            <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif
                               class="flex items-center gap-2.5 whitespace-nowrap rounded-full px-4 py-2.5 text-sm font-medium transition md:rounded-2xl {{ $active ? 'bg-brand text-white' : 'bg-white text-ink shadow-soft hover:text-brand md:bg-transparent md:shadow-none md:hover:bg-white' }}">
                                <x-ui.icon :name="$icon" size="17" /> {{ $label }}
                            </a>
                        </li>
                    @endforeach
                    <li class="shrink-0">
                        <form method="post" action="{{ route('logout') }}">
                            @csrf
                            <button class="flex items-center gap-2.5 whitespace-nowrap rounded-full px-4 py-2.5 text-sm font-medium text-ink-muted hover:text-danger md:rounded-2xl">
                                <x-ui.icon name="arrow-right" size="17" /> Log out
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
            <div class="min-w-0">
                <h1 class="text-3xl text-ink md:text-4xl">{{ $title }}</h1>
                <div class="mt-5">{{ $slot }}</div>
            </div>
        </div>
    </div>
</x-layouts.app>
