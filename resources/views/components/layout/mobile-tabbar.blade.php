{{-- App-style bottom navigation on phones only --}}
@php
$tabs = [
    ['home', 'Home', 'home'],
    ['shop.index', 'Shop', 'grid'],
    ['sell', 'Sell', 'plus'],
    ['wishlist', 'Saved', 'heart'],
    ['account', 'Account', 'user'],
];
@endphp
<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-chalk bg-paper/95 backdrop-blur md:hidden" style="padding-bottom: env(safe-area-inset-bottom)" aria-label="Main">
    <ul class="grid grid-cols-5">
        @foreach ($tabs as [$route, $label, $icon])
            @php $active = request()->routeIs($route); @endphp
            <li>
                <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif
                   class="flex h-16 flex-col items-center justify-center gap-0.5 text-[11px] font-medium {{ $active ? 'text-brand' : 'text-ink-muted' }}">
                    @if ($icon === 'plus')
                        <span class="grid size-8 place-items-center rounded-full bg-brand text-white shadow-soft"><x-ui.icon name="plus" size="18" /></span>
                    @else
                        <span class="grid size-8 place-items-center"><x-ui.icon :name="$icon" size="22" /></span>
                    @endif
                    {{ $label }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
