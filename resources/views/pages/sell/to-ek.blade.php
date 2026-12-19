{{-- "Sell to EK" mode (marketplace switched off in Admin → Settings → Sellers). --}}
@php
    $msg = rawurlencode("Hi EK Preloved! I'd like to sell some preloved items.\n\nWhat: \nHow many: \nCondition: \n\n(Attaching photos)");
@endphp
<x-layouts.app title="Sell to EK Preloved" description="Have preloved clothes or household items? Send them to EK Preloved. We check every piece and buy the ones that are ready for a second life.">
    <section class="container-page pt-8 md:pt-14">
        <div class="grid items-center gap-8 overflow-hidden rounded-card bg-sage-light p-6 sm:p-10 md:grid-cols-[1.1fr_1fr]">
            <div>
            <p class="text-sm font-medium uppercase tracking-[.2em] text-olive-dark">Sell to EK</p>
            <h1 class="mt-3 max-w-2xl text-4xl leading-tight md:text-5xl">Turn your preloved pieces into cash.</h1>
            <p class="mt-4 max-w-xl text-ink-muted">Send us clothes or household items you no longer use. Eleana checks every piece by hand and buys the ones in good condition, so you don't need to take photos, write listings or post parcels to buyers.</p>
            <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                @if ($whatsapp)
                    <x-ui.button :href="'https://wa.me/'.$whatsapp.'?text='.$msg" variant="solid" icon="arrow-right" target="_blank" rel="noopener">WhatsApp us your items</x-ui.button>
                @endif
                <x-ui.button :href="route('contact')" :variant="$whatsapp ? 'light' : 'solid'" :icon="$whatsapp ? null : 'arrow-right'">Send us a message</x-ui.button>
            </div>
            </div>
            <img src="{{ asset('images/sell-to-ek.webp') }}" alt="A clothing rail with preloved clothes, bags and shoes and an EK Preloved shopping bag" width="1000" height="538" class="mx-auto w-full max-w-md md:max-w-none">
        </div>
    </section>

    <section class="container-page mt-12 md:mt-16">
        <h2 class="text-2xl md:text-3xl">How it works</h2>
        <ol class="mt-6 grid gap-4 md:grid-cols-4">
            @foreach ([
                ['Tell us what you have', 'Send a few photos on WhatsApp or through the contact form: what it is, the brand and size.'],
                ['Send or drop off', 'If it looks like a fit, we will tell you where to send or drop off your items.'],
                ['We check the quality', 'Every piece is checked by hand for stains, holes, fading and smell.'],
                ['Get paid', 'We offer a price for the pieces we take and pay you by bank transfer. Pieces we can\'t take can be returned or donated.'],
            ] as $i => [$step, $text])
                <li class="rounded-card bg-white p-5 shadow-soft">
                    <span class="grid size-9 place-items-center rounded-full bg-brand font-display text-white">{{ $i + 1 }}</span>
                    <p class="mt-4 font-bold">{{ $step }}</p>
                    <p class="mt-1 text-sm text-ink-muted">{{ $text }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="container-page mt-12 pb-6 md:mt-16">
        <div class="rounded-card bg-white p-6 shadow-soft sm:p-8">
            <h2 class="text-2xl">What we're looking for</h2>
            <ul class="mt-4 grid gap-2 text-sm sm:grid-cols-2">
                @foreach (['Women\'s, men\'s and kids\' clothing in good condition', 'Baju kurung, kebaya and Raya outfits', 'Bags, shoes and accessories', 'Household items: décor, kitchenware, small furniture', 'Clean, no stains, holes or strong smells', 'Brands welcome, but not required'] as $item)
                    <li class="flex gap-2"><x-ui.icon name="badge-check" size="18" class="mt-0.5 text-olive-dark" /> {{ $item }}</li>
                @endforeach
            </ul>
        </div>
    </section>
</x-layouts.app>
