@props(['order'])
@php $first = $order->sellerOrders->flatMap->items->first(); $count = $order->sellerOrders->flatMap->items->count(); @endphp
<a href="{{ route('account.orders.show', $order) }}" class="flex items-center gap-4 rounded-card bg-white p-4 shadow-soft transition hover:shadow-lift">
    <img src="{{ $first?->imageUrl() }}" alt="" class="size-16 shrink-0 rounded-xl bg-chalk-light object-cover">
    <div class="min-w-0 flex-1">
        <p class="text-sm font-bold">{{ $order->order_no }}</p>
        <p class="truncate text-sm text-ink-muted">{{ $first?->title }}@if ($count > 1) + {{ $count - 1 }} more @endif</p>
        <p class="mt-1 text-xs text-ink-muted">{{ $order->created_at->format('j M Y') }} · {{ \App\Support\Money::format($order->grand_total) }}</p>
    </div>
    <span class="shrink-0 rounded-full px-3 py-1 text-xs font-bold {{ $order->status->badgeClasses() }}">{{ $order->status->label() }}</span>
</a>
