@php use App\Enums\SellerOrderStatus; use App\Support\Money; @endphp
<x-layouts.seller title="Sales to ship">
    <p class="-mt-2 text-sm text-ink-muted">Pack nicely, post within 3 working days, then add the tracking number here. The buyer is emailed automatically.</p>
    <div class="mt-5 space-y-4">
        @forelse ($sales as $sale)
            @php $a = $sale->order->shipping_address; $bag = 'ship'.$sale->id; $open = $sale->status === SellerOrderStatus::AwaitingShipment; @endphp
            <section id="sale-{{ $sale->id }}" class="rounded-card bg-white p-5 shadow-soft" x-data="{ edit: {{ $errors->getBag($bag)->any() ? 'true' : 'false' }} }">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-sm font-bold">{{ $sale->order->order_no }} <span class="font-normal text-ink-muted">· {{ $sale->order->paid_at?->format('j M') }}</span></p>
                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $open ? 'bg-blush-soft' : 'bg-chalk-light' }}">{{ str($sale->status->name)->headline() }}</span>
                </div>
                <ul class="mt-3 space-y-2">
                    @foreach ($sale->items as $item)
                        <li class="flex items-center gap-3 text-sm"><img src="{{ $item->imageUrl() }}" alt="" class="size-12 rounded-lg object-cover"><span class="flex-1">{{ $item->title }}</span><span>{{ Money::format($item->price) }}</span></li>
                    @endforeach
                </ul>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-chalk-light p-4 text-sm">
                        <p class="text-xs font-medium uppercase tracking-wider text-ink-muted">Send to</p>
                        <p class="mt-1 font-medium">{{ $a['recipient_name'] ?? $sale->order->name }}</p>
                        <p>{{ $a['line1'] ?? '' }}@if (! empty($a['line2'])), {{ $a['line2'] }}@endif</p>
                        <p>{{ $a['postcode'] ?? '' }} {{ $a['city'] ?? '' }}, {{ $a['state'] ?? '' }}</p>
                        <p class="mt-1">{{ $a['phone'] ?? $sale->order->phone }}</p>
                    </div>
                    <div class="text-sm">
                        <p class="text-ink-muted">You'll receive</p>
                        <p class="font-display text-2xl text-brand">{{ Money::format($sale->seller_earning) }}</p>
                        <p class="text-xs text-ink-muted">incl. {{ Money::format($sale->shipping_fee) }} for postage</p>
                        @if ($sale->tracking_no)
                            <p class="mt-3"><span class="text-ink-muted">Tracking:</span> {{ $sale->courier }} · <span class="font-bold">{{ $sale->tracking_no }}</span>
                                @if ($sale->status === SellerOrderStatus::Shipped)<button type="button" x-on:click="edit = !edit" class="ml-1 text-brand underline">change</button>@endif</p>
                        @endif
                    </div>
                </div>

                @if (in_array($sale->status, [SellerOrderStatus::AwaitingShipment, SellerOrderStatus::Shipped], true))
                    <form method="post" action="{{ route('seller.sales.ship', $sale) }}" class="mt-4 grid gap-3 border-t border-chalk-light pt-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end" @unless ($open) x-show="edit" x-cloak @endunless>
                        @csrf
                        <div>
                            <label for="courier-{{ $sale->id }}" class="mb-1.5 block text-sm font-medium">Courier</label>
                            <select id="courier-{{ $sale->id }}" name="courier" required class="h-12 w-full rounded-2xl border border-chalk bg-white px-4">
                                <option value="">Choose…</option>
                                @foreach ($couriers as $c)<option @selected(old('courier', $sale->courier) === $c)>{{ $c }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label for="tracking-{{ $sale->id }}" class="mb-1.5 block text-sm font-medium">Tracking number</label>
                            <input id="tracking-{{ $sale->id }}" name="tracking_no" value="{{ old('tracking_no', $sale->tracking_no) }}" required class="h-12 w-full rounded-2xl border bg-white px-4 uppercase {{ $errors->getBag($bag)->has('tracking_no') ? 'border-danger' : 'border-chalk' }}">
                        </div>
                        <x-ui.button type="submit" variant="solid">{{ $open ? 'Mark as shipped' : 'Save' }}</x-ui.button>
                        @if ($errors->getBag($bag)->any())<p class="text-sm text-danger sm:col-span-3">{{ $errors->getBag($bag)->first() }}</p>@endif
                    </form>
                @elseif ($sale->status === SellerOrderStatus::Disputed)
                    <p class="mt-4 rounded-2xl bg-blush-soft px-4 py-3 text-sm">The buyer reported a problem. EK Preloved will contact you. Payment is on hold.</p>
                @endif
            </section>
        @empty
            <p class="rounded-card bg-white p-5 text-sm text-ink-muted shadow-soft">No sales yet. They'll appear here, and we'll email you.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $sales->links() }}</div>
</x-layouts.seller>
