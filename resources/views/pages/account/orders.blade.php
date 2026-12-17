<x-layouts.account title="My orders">
    <div class="space-y-3">
        @forelse ($orders as $order)
            <x-order-row :order="$order" />
        @empty
            <p class="rounded-card bg-white p-5 text-sm text-ink-muted shadow-soft">No orders yet.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
</x-layouts.account>
