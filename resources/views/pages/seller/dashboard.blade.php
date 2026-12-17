@php use App\Support\Money; @endphp
<x-layouts.seller title="{{ $profile->shop_name }}">
    <div class="grid gap-3 sm:grid-cols-3">
        <div class="rounded-card bg-white p-5 shadow-soft">
            <p class="text-sm text-ink-muted">Available to withdraw</p>
            <p class="mt-1 font-display text-3xl text-brand">{{ Money::format($available) }}</p>
            <a href="{{ route('seller.earnings') }}" class="mt-2 inline-block text-sm font-medium text-brand underline">Earnings</a>
        </div>
        <div class="rounded-card bg-white p-5 shadow-soft">
            <p class="text-sm text-ink-muted">On the way to you</p>
            <p class="mt-1 font-display text-3xl">{{ Money::format($pending) }}</p>
            <p class="mt-2 text-xs text-ink-muted">Released when buyers receive their parcels</p>
        </div>
        <a href="{{ route('seller.listings.create') }}" class="flex flex-col justify-between rounded-card bg-brand p-5 text-white shadow-soft hover:bg-brand-dark">
            <x-ui.icon name="plus" />
            <span><span class="block font-display text-2xl">List an item</span><span class="text-sm text-white/80">{{ $counts['active'] ?? 0 }} for sale · {{ $counts['sold'] ?? 0 }} sold</span></span>
        </a>
    </div>

    @if ($needsChanges)
        <a href="{{ route('seller.listings', ['status' => 'review']) }}" class="mt-4 flex items-center gap-3 rounded-2xl bg-blush-soft px-4 py-3 text-sm font-medium">
            <x-ui.icon name="tag" size="18" /> {{ $needsChanges }} {{ str('listing')->plural($needsChanges) }} need a small change before going live
        </a>
    @endif

    <h2 class="mt-8 font-sans text-base font-bold">To post</h2>
    @forelse ($toShip as $sale)
        <a href="{{ route('seller.sales') }}#sale-{{ $sale->id }}" class="mt-3 flex items-center justify-between gap-3 rounded-card bg-white p-4 shadow-soft hover:shadow-lift">
            <span class="min-w-0"><span class="block truncate font-medium">{{ $sale->items->pluck('title')->implode(', ') }}</span><span class="text-sm text-ink-muted">to {{ $sale->order->shipping_address['city'] ?? '' }}, {{ $sale->order->shipping_address['state'] ?? '' }} · paid {{ $sale->order->paid_at?->diffForHumans() }}</span></span>
            <span class="shrink-0 rounded-full bg-chalk-light px-3 py-1 text-xs font-bold">Ship now</span>
        </a>
    @empty
        <p class="mt-3 rounded-card bg-white p-5 text-sm text-ink-muted shadow-soft">Nothing to post right now. We'll email you the moment something sells.</p>
    @endforelse
</x-layouts.seller>
