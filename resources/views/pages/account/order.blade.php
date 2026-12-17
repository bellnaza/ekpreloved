@php use App\Enums\SellerOrderStatus; use App\Support\Money; @endphp
<x-layouts.account title="Order {{ $order->order_no }}">
    <div class="flex flex-wrap items-center gap-3 text-sm text-ink-muted">
        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $order->status->badgeClasses() }}">{{ $order->status->label() }}</span>
        Placed {{ $order->created_at->format('j M Y, g:i a') }}
    </div>

    <div class="mt-5 space-y-4">
        @foreach ($order->sellerOrders as $parcel)
            <section class="rounded-card bg-white p-5 shadow-soft" x-data="{ problem: false }">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-xs font-medium uppercase tracking-wider text-ink-muted">Parcel from {{ $parcel->sellerName() }}</p>
                    <p class="text-xs font-bold">{{ str($parcel->status->name)->headline() }}</p>
                </div>
                @if ($parcel->tracking_no)
                    <p class="mt-2 rounded-2xl bg-chalk-light px-4 py-2.5 text-sm"><x-ui.icon name="truck" size="15" class="inline" /> {{ $parcel->courier }} · <span class="font-bold">{{ $parcel->tracking_no }}</span></p>
                @endif
                <ul class="mt-3 space-y-2">
                    @foreach ($parcel->items as $item)
                        <li class="flex items-center gap-3 text-sm">
                            <img src="{{ $item->imageUrl() }}" alt="" class="size-14 rounded-lg bg-chalk-light object-cover">
                            <span class="flex-1">{{ $item->title }}</span>
                            <span>{{ Money::format($item->price) }}</span>
                        </li>
                    @endforeach
                </ul>

                @if (in_array($parcel->status, [SellerOrderStatus::Shipped, SellerOrderStatus::Delivered], true))
                    <div class="mt-4 flex flex-col gap-2 border-t border-chalk-light pt-4 sm:flex-row sm:items-center">
                        <form method="post" action="{{ route('account.parcels.received', $parcel) }}">
                            @csrf
                            <x-ui.button type="submit" variant="solid" size="sm" class="w-full sm:w-auto">I've received it</x-ui.button>
                        </form>
                        <button type="button" x-on:click="problem = !problem" class="text-sm font-medium text-ink-muted underline hover:text-danger">Report a problem</button>
                    </div>
                    <form x-show="problem" x-cloak method="post" action="{{ route('account.parcels.dispute', $parcel) }}" class="mt-3 space-y-3">
                        @csrf
                        <x-ui.input type="textarea" label="What went wrong?" name="reason" rows="3" hint="E.g. item not as described, damaged, wrong item. Photos can be sent by WhatsApp." />
                        <x-ui.button type="submit" variant="outline" size="sm">Send to EK Preloved</x-ui.button>
                    </form>
                    @if ($parcel->auto_complete_at)
                        <p class="mt-3 text-xs text-ink-muted">If we don't hear from you, this parcel will be marked received on {{ $parcel->auto_complete_at->format('j M') }}.</p>
                    @endif
                @elseif ($parcel->status === SellerOrderStatus::Disputed)
                    <p class="mt-4 rounded-2xl bg-blush-soft px-4 py-3 text-sm">We're looking into your report: “{{ $parcel->dispute_reason }}”</p>
                @endif
            </section>
        @endforeach
    </div>

    <div class="mt-4 rounded-card bg-white p-5 text-sm shadow-soft">
        <dl class="space-y-1">
            <div class="flex justify-between"><dt class="text-ink-muted">Items</dt><dd>{{ Money::format($order->subtotal) }}</dd></div>
            <div class="flex justify-between"><dt class="text-ink-muted">Shipping</dt><dd>{{ Money::format($order->shipping_total) }}</dd></div>
            <div class="flex justify-between pt-1 font-bold"><dt>Total paid</dt><dd class="text-brand">{{ Money::format($order->grand_total) }}</dd></div>
        </dl>
        <p class="mt-3 text-ink-muted"><span class="font-medium text-ink">Delivering to:</span> {{ $order->name }}, {{ $order->formattedAddress() }}</p>
    </div>
</x-layouts.account>
