<x-layouts.account title="Hi, {{ str($user->name)->before(' ') }}">
    <div class="grid gap-3 sm:grid-cols-3">
        <a href="{{ route('account.orders') }}" class="rounded-card bg-white p-5 shadow-soft hover:shadow-lift"><x-ui.icon name="bag" class="text-brand" /><p class="mt-3 font-bold">My orders</p><p class="text-sm text-ink-muted">Track and confirm delivery</p></a>
        <a href="{{ route('wishlist') }}" class="rounded-card bg-white p-5 shadow-soft hover:shadow-lift"><x-ui.icon name="heart" class="text-brand" /><p class="mt-3 font-bold">Saved items</p><p class="text-sm text-ink-muted">{{ $savedCount }} {{ str('item')->plural($savedCount) }}</p></a>
        <a href="{{ route('sell') }}" class="rounded-card bg-sage-light p-5 hover:shadow-lift"><x-ui.icon name="tag" /><p class="mt-3 font-bold">{{ \App\Models\Setting::marketplaceOn() ? 'Sell with EK' : 'Sell to us' }}</p><p class="text-sm text-ink-muted">Turn your wardrobe into cash</p></a>
    </div>
    <h2 class="mt-8 font-sans text-base font-bold">Recent orders</h2>
    <div class="mt-3 space-y-3">
        @forelse ($recentOrders as $order)
            <x-order-row :order="$order" />
        @empty
            <p class="rounded-card bg-white p-5 text-sm text-ink-muted shadow-soft">No orders yet. <a href="{{ route('shop.index') }}" class="font-medium text-brand underline">Find something you love</a>.</p>
        @endforelse
    </div>
</x-layouts.account>
