@php
    use App\Enums\PaymentStatus;
    use App\Support\Money;
    $paid = $order->payment_status === PaymentStatus::Paid;
    $pending = $order->payment_status === PaymentStatus::Pending;
@endphp
<x-layouts.app title="Order {{ $order->order_no }}">
    <div class="container-page max-w-2xl pt-8 md:pt-12">
        <div class="text-center">
            <span @class(['mx-auto grid size-16 place-items-center rounded-full', 'bg-sage-light text-ink' => $paid, 'bg-chalk-light text-ink' => $pending, 'bg-blush-soft text-brand' => ! $paid && ! $pending])>
                <x-ui.icon :name="$paid ? 'badge-check' : ($pending ? 'wallet' : 'x')" size="28" />
            </span>
            @if ($paid)
                <h1 class="mt-4 text-3xl md:text-4xl">Thank you, {{ str($order->name)->before(' ') }}!</h1>
                <p class="mt-2 text-ink-muted">Payment received. We've emailed your receipt to {{ $order->email }}.</p>
            @elseif ($pending)
                <h1 class="mt-4 text-3xl">Waiting for your bank…</h1>
                <p class="mt-2 text-ink-muted">This usually takes a few seconds. This page refreshes by itself.</p>
                <meta http-equiv="refresh" content="8">
            @else
                <h1 class="mt-4 text-3xl">Payment not completed</h1>
                <p class="mt-2 text-ink-muted">No money was taken. Your items went back on sale.</p>
                <x-ui.button :href="route('cart')" class="mt-5">Back to cart</x-ui.button>
            @endif
        </div>

        <div class="mt-8 rounded-card bg-white p-5 shadow-soft sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="font-bold">Order {{ $order->order_no }}</p>
                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $order->status->badgeClasses() }}">{{ $order->status->label() }}</span>
            </div>
            @foreach ($order->sellerOrders as $parcel)
                <div class="mt-4 border-t border-chalk-light pt-4">
                    <p class="flex flex-wrap justify-between gap-2 text-xs font-medium uppercase tracking-wider text-ink-muted">
                        <span>Parcel from {{ $parcel->sellerName() }}</span>
                        @if ($parcel->tracking_no)<span class="normal-case tracking-normal text-ink">{{ $parcel->courier }} · {{ $parcel->tracking_no }}</span>@endif
                    </p>
                    <ul class="mt-2 space-y-2">
                        @foreach ($parcel->items as $item)
                            <li class="flex items-center gap-3 text-sm">
                                <img src="{{ $item->imageUrl() }}" alt="" class="size-12 rounded-lg bg-chalk-light object-cover">
                                <span class="flex-1">{{ $item->title }} @if ($item->size)<span class="text-ink-muted">· {{ $item->size }}</span>@endif</span>
                                <span>{{ Money::format($item->price) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
            <dl class="mt-4 space-y-1 border-t border-chalk pt-4 text-sm">
                <div class="flex justify-between"><dt class="text-ink-muted">Items</dt><dd>{{ Money::format($order->subtotal) }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink-muted">Shipping</dt><dd>{{ Money::format($order->shipping_total) }}</dd></div>
                <div class="flex justify-between pt-1 font-bold"><dt>Total</dt><dd class="text-brand">{{ Money::format($order->grand_total) }}</dd></div>
            </dl>
            <p class="mt-4 text-sm text-ink-muted"><span class="font-medium text-ink">Delivering to:</span> {{ $order->name }}, {{ $order->formattedAddress() }}</p>
        </div>

        @if ($paid)
            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-center">
                <x-ui.button :href="route('shop.index')" icon="arrow-right">Keep shopping</x-ui.button>
                @auth<x-ui.button :href="route('account.orders')" variant="outline">My orders</x-ui.button>@endauth
            </div>
        @endif
    </div>
</x-layouts.app>
