@php
    use App\Enums\ProductStatus;
    use App\Support\Money;
    $subtotal = $available->sum(fn ($i) => $i->product->price);
@endphp
<x-layouts.app title="Your cart">
    <div class="container-page pt-6 md:pt-10">
        <h1 class="text-3xl text-ink md:text-4xl">Your cart</h1>

        @if ($groups->isEmpty())
            <div class="mt-6 rounded-card bg-white px-6 py-14 text-center shadow-soft">
                <span class="mx-auto grid size-14 place-items-center rounded-full bg-brand-50 text-brand"><x-ui.icon name="bag" /></span>
                <p class="mt-4 font-display text-xl">Your cart is empty</p>
                <p class="mt-1 text-sm text-ink-muted">Every piece is one of a kind — when you see something you love, grab it.</p>
                <x-ui.button :href="route('shop.index')" icon="arrow-right" class="mt-6">Start shopping</x-ui.button>
            </div>
        @else
            @if ($unavailableCount)
                <p class="mt-4 rounded-2xl bg-chalk-light px-4 py-3 text-sm" role="alert">
                    {{ $unavailableCount }} {{ str('item')->plural($unavailableCount) }} in your cart {{ $unavailableCount > 1 ? 'are' : 'is' }} no longer available and won't be included in checkout.
                </p>
            @endif

            <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_360px] lg:gap-10">
                <div class="space-y-5">
                    @foreach ($groups as $sellerId => $items)
                        @php $first = $items->first()->product; @endphp
                        <section class="rounded-card bg-white p-4 shadow-soft sm:p-5" aria-label="Items from {{ $first?->seller?->sellerProfile?->shop_name ?? 'EK Preloved' }}">
                            <p class="flex items-center gap-2 text-xs font-medium uppercase tracking-wider text-ink-muted">
                                <x-ui.icon name="truck" size="15" /> Ships from {{ $sellerId ? ($first?->seller?->sellerProfile?->shop_name ?? 'seller') : 'EK Preloved' }}
                            </p>
                            <ul class="mt-3 divide-y divide-chalk-light">
                                @foreach ($items as $item)
                                    @php $p = $item->product; $ok = $p && $p->status === ProductStatus::Active; @endphp
                                    <li class="flex gap-3 py-3 sm:gap-4">
                                        <a href="{{ $p ? route('product.show', $p) : '#' }}" class="w-20 shrink-0 sm:w-24">
                                            <img src="{{ $p?->images->first()?->url() }}" alt="" class="aspect-[4/5] w-full rounded-xl bg-chalk-light object-cover {{ $ok ? '' : 'opacity-50 grayscale' }}">
                                        </a>
                                        <div class="flex min-w-0 flex-1 flex-col">
                                            @if ($p?->brand)<p class="text-[11px] font-medium uppercase tracking-wider text-ink-muted">{{ $p->brand->name }}</p>@endif
                                            <a href="{{ $p ? route('product.show', $p) : '#' }}" class="line-clamp-2 text-sm font-medium leading-snug hover:text-brand">{{ $p?->title ?? 'Item removed' }}</a>
                                            <p class="mt-0.5 text-xs text-ink-muted">{{ collect([$p?->size ? 'Size '.$p->size : null, $p?->condition?->label()])->filter()->implode(' · ') }}</p>
                                            @unless ($ok)
                                                <p class="mt-1 text-xs font-bold text-danger">{{ $p?->isSold() ? 'Sold' : 'Not available' }}</p>
                                            @endunless
                                            <div class="mt-auto flex items-end justify-between pt-2">
                                                <p class="font-bold text-brand">{{ Money::format($p?->price) }}</p>
                                                @if ($p)
                                                    <form method="post" action="{{ route('cart.remove', $p) }}">
                                                        @csrf @method('delete')
                                                        <button type="submit" class="text-xs font-medium text-ink-muted underline hover:text-danger">Remove</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endforeach
                </div>

                <aside class="lg:sticky lg:top-32 lg:self-start">
                    <div class="rounded-card bg-white p-5 shadow-soft">
                        <h2 class="font-sans text-base font-bold">Order summary</h2>
                        <dl class="mt-4 space-y-2 text-sm">
                            <div class="flex justify-between"><dt class="text-ink-muted">Items ({{ $available->count() }})</dt><dd>{{ Money::format($subtotal) }}</dd></div>
                            <div class="flex justify-between"><dt class="text-ink-muted">Shipping</dt><dd class="text-ink-muted">At checkout</dd></div>
                        </dl>
                        <div class="mt-4 flex justify-between border-t border-chalk pt-4 font-bold"><span>Subtotal</span><span class="text-brand">{{ Money::format($subtotal) }}</span></div>
                        @if ($available->isNotEmpty())
                            <x-ui.button :href="route('checkout')" variant="solid" icon="arrow-right" class="mt-5 w-full">Checkout</x-ui.button>
                        @endif
                        <p class="mt-3 flex items-center justify-center gap-1.5 text-xs text-ink-muted"><x-ui.icon name="badge-check" size="14" /> Secure FPX payment via SecurePay</p>
                    </div>
                </aside>
            </div>
        @endif
    </div>
</x-layouts.app>
