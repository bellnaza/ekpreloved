@php
    use App\Support\Money;
    $parcels = $this->parcels;
    $subtotal = $parcels->sum('subtotal');
    $shippingKnown = $parcels->every(fn ($p) => $p['shipping'] !== null);
    $shipping = $parcels->sum('shipping');
    $field = 'h-12 w-full rounded-2xl border bg-white px-4 text-base focus:outline-none focus:ring-2 focus:ring-brand-50 border-chalk focus:border-blush';
@endphp
<div class="container-page pt-6 md:pt-10">
    <a href="{{ route('cart') }}" class="inline-flex items-center gap-1 text-sm text-ink-muted hover:text-brand"><x-ui.icon name="chevron-left" size="16" /> Back to cart</a>
    <h1 class="mt-2 text-3xl text-ink md:text-4xl">Checkout</h1>

    @error('cart')
        <p class="mt-4 rounded-2xl bg-blush-soft px-4 py-3 text-sm text-ink" role="alert">{{ $message }}</p>
    @enderror

    <form wire:submit="placeOrder" class="mt-6 grid gap-6 lg:grid-cols-[1fr_380px] lg:gap-10">
        <div class="space-y-5">
            <section class="rounded-card bg-white p-5 shadow-soft sm:p-6">
                <h2 class="font-sans text-base font-bold">Contact</h2>
                @guest
                    <p class="mt-1 text-sm text-ink-muted">Have an account? <a href="{{ route('login') }}" class="font-medium text-brand underline">Log in</a> to track orders easily.</p>
                @endguest
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach ([['name', 'Full name', 'text', 'name'], ['phone', 'Phone', 'tel', 'tel'], ['email', 'Email (for your receipt)', 'email', 'email']] as [$key, $label, $type, $auto])
                        <div @class(['sm:col-span-2' => $key === 'email'])>
                            <label for="{{ $key }}" class="mb-1.5 block text-sm font-medium">{{ $label }}</label>
                            <input id="{{ $key }}" type="{{ $type }}" wire:model.blur="{{ $key }}" autocomplete="{{ $auto }}" class="{{ $field }} @error($key) !border-danger @enderror" @error($key) aria-invalid="true" @enderror>
                            @error($key)<p class="mt-1.5 text-sm text-danger">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-card bg-white p-5 shadow-soft sm:p-6">
                <h2 class="font-sans text-base font-bold">Delivery address</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="line1" class="mb-1.5 block text-sm font-medium">Address</label>
                        <input id="line1" wire:model.blur="line1" autocomplete="address-line1" placeholder="House no., street" class="{{ $field }} @error('line1') !border-danger @enderror">
                        @error('line1')<p class="mt-1.5 text-sm text-danger">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="line2" class="sr-only">Address line 2</label>
                        <input id="line2" wire:model.blur="line2" autocomplete="address-line2" placeholder="Taman, apartment, unit (optional)" class="{{ $field }}">
                    </div>
                    <div>
                        <label for="postcode" class="mb-1.5 block text-sm font-medium">Postcode</label>
                        <input id="postcode" wire:model.blur="postcode" inputmode="numeric" maxlength="5" autocomplete="postal-code" class="{{ $field }} @error('postcode') !border-danger @enderror">
                        @error('postcode')<p class="mt-1.5 text-sm text-danger">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="city" class="mb-1.5 block text-sm font-medium">City</label>
                        <input id="city" wire:model.blur="city" autocomplete="address-level2" class="{{ $field }} @error('city') !border-danger @enderror">
                        @error('city')<p class="mt-1.5 text-sm text-danger">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="state" class="mb-1.5 block text-sm font-medium">State</label>
                        <select id="state" wire:model.live="state" autocomplete="address-level1" class="{{ $field }} @error('state') !border-danger @enderror">
                            <option value="">Choose your state…</option>
                            @foreach ($states as $s)<option value="{{ $s }}">{{ $s }}</option>@endforeach
                        </select>
                        @error('state')<p class="mt-1.5 text-sm text-danger">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="note" class="mb-1.5 block text-sm font-medium">Note for us <span class="font-normal text-ink-muted">(optional)</span></label>
                        <textarea id="note" wire:model.blur="note" rows="2" class="w-full rounded-2xl border border-chalk bg-white px-4 py-3 text-base focus:border-blush focus:outline-none focus:ring-2 focus:ring-brand-50"></textarea>
                    </div>
                    @auth
                        <label class="flex items-center gap-2 text-sm sm:col-span-2"><input type="checkbox" wire:model="saveAddress" class="size-4 accent-brand"> Save this address for next time</label>
                    @endauth
                </div>
            </section>
        </div>

        <aside class="lg:sticky lg:top-32 lg:self-start">
            <div class="rounded-card bg-white p-5 shadow-soft">
                <h2 class="font-sans text-base font-bold">Your order</h2>
                @foreach ($parcels as $parcel)
                    <div class="mt-4 border-t border-chalk-light pt-4 first-of-type:border-0 first-of-type:pt-0">
                        <p class="text-xs font-medium uppercase tracking-wider text-ink-muted">Parcel from {{ $parcel['from'] }}</p>
                        <ul class="mt-2 space-y-2">
                            @foreach ($parcel['items'] as $p)
                                <li class="flex items-center gap-3 text-sm">
                                    <img src="{{ $p->images->first()?->url() }}" alt="" class="size-12 shrink-0 rounded-lg bg-chalk-light object-cover">
                                    <span class="line-clamp-2 flex-1">{{ $p->title }}</span>
                                    <span class="font-medium">{{ Money::format($p->price) }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <p class="mt-2 flex justify-between text-sm text-ink-muted">
                            <span>Shipping</span>
                            <span>{{ $parcel['shipping'] === null ? 'Choose state' : ($parcel['shipping'] === 0 ? 'FREE' : Money::format($parcel['shipping'])) }}</span>
                        </p>
                    </div>
                @endforeach

                <dl class="mt-4 space-y-1.5 border-t border-chalk pt-4 text-sm">
                    <div class="flex justify-between"><dt class="text-ink-muted">Items</dt><dd>{{ Money::format($subtotal) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink-muted">Shipping</dt><dd>{{ $shippingKnown ? Money::format($shipping) : '—' }}</dd></div>
                    <div class="flex justify-between pt-2 text-base font-bold"><dt>Total</dt><dd class="text-brand">{{ Money::format($subtotal + ($shippingKnown ? $shipping : 0)) }}</dd></div>
                </dl>

                <x-ui.button type="submit" variant="solid" icon="arrow-right" class="mt-5 w-full" wire:loading.attr="disabled" wire:target="placeOrder">
                    <span wire:loading.remove wire:target="placeOrder">Pay with FPX</span>
                    <span wire:loading wire:target="placeOrder">Reserving your items…</span>
                </x-ui.button>
                <p class="mt-3 text-center text-xs text-ink-muted">Your items are held for {{ \App\Models\Setting::get('reservation_minutes') }} minutes while you pay through your bank via SecurePay.</p>
            </div>
        </aside>
    </form>
</div>
