@php use App\Enums\SellerStatus; use App\Support\Money; @endphp
<x-layouts.app title="Sell with EK" description="Turn clothes and home items you no longer use into cash. List free, we review, you ship, get paid to your bank.">
    <section class="bg-sage-light">
        <div class="container-page grid gap-8 py-12 md:grid-cols-2 md:items-center md:py-20">
            <div>
                <p class="text-sm font-medium uppercase tracking-wider text-olive-dark">Sell with EK Preloved</p>
                <h1 class="mt-3 text-4xl text-ink md:text-6xl">Give your things a second home</h1>
                <p class="mt-4 max-w-md text-lg text-ink-muted">Clothes the kids outgrew, dresses worn once, kitchenware you never use. List them free and get paid to your bank when they sell.</p>

                <div class="mt-7">
                    @if (! auth()->check())
                        <x-ui.button :href="route('register')" variant="solid" icon="arrow-right" size="lg">Create an account to start</x-ui.button>
                        <p class="mt-3 text-sm text-ink-muted">Already have one? <a href="{{ route('login') }}" class="font-medium text-brand underline">Log in</a></p>
                    @elseif (! $profile)
                        <x-ui.button :href="route('sell.apply')" variant="solid" icon="arrow-right" size="lg">Apply to sell</x-ui.button>
                    @elseif ($profile->status === SellerStatus::Pending)
                        <p class="inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-4 font-medium shadow-soft"><x-ui.icon name="badge-check" class="text-olive" /> Thanks, {{ $profile->shop_name }}! We're reviewing your application.</p>
                    @else
                        <p class="rounded-2xl bg-white px-5 py-4 text-sm shadow-soft">Your seller account isn't active right now. Please <a href="{{ route('contact') }}" class="font-medium text-brand underline">contact us</a> if you have questions.</p>
                    @endif
                </div>
            </div>
            <ol class="grid gap-3 sm:grid-cols-2">
                @foreach ([['tag', 'List free', 'Photos, size, condition, any flaws. Takes 3 minutes.'], ['badge-check', 'We check it', 'Every listing is reviewed so buyers trust the shop.'], ['truck', 'It sells, you post', 'Post within 3 days and add the tracking number.'], ['wallet', 'Get paid', 'Withdraw to your bank from '.Money::format($minimum).'.']] as $i => [$icon, $head, $text])
                    <li class="rounded-card bg-white p-5 shadow-soft">
                        <span class="flex items-center gap-2 text-brand"><span class="grid size-7 place-items-center rounded-full bg-brand-50 text-sm font-bold">{{ $i + 1 }}</span><x-ui.icon :name="$icon" size="18" /></span>
                        <p class="mt-3 font-bold">{{ $head }}</p>
                        <p class="mt-1 text-sm text-ink-muted">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
    <section class="container-page max-w-3xl py-12 md:py-16">
        <h2 class="text-3xl">What you earn</h2>
        <p class="mt-3 text-ink-muted">Listing is free. When something sells, EK Preloved keeps {{ rtrim(rtrim(number_format((float) $commission, 2), '0'), '.') }}% of the item price. You get the rest, <strong class="text-ink">plus the shipping fee</strong> the buyer paid, to cover your postage.</p>
        <div class="mt-6 rounded-card bg-white p-5 text-sm shadow-soft sm:p-6">
            @php $example = 4000; $cut = (int) round($example * $commission / 100); @endphp
            <dl class="space-y-2">
                <div class="flex justify-between"><dt class="text-ink-muted">You sell a dress for</dt><dd>{{ Money::format($example) }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink-muted">EK commission ({{ rtrim(rtrim(number_format((float) $commission, 2), '0'), '.') }}%)</dt><dd>− {{ Money::format($cut) }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink-muted">Shipping paid by the buyer</dt><dd>+ {{ Money::format(800) }}</dd></div>
                <div class="flex justify-between border-t border-chalk pt-2 text-base font-bold"><dt>You receive</dt><dd class="text-brand">{{ Money::format($example - $cut + 800) }}</dd></div>
            </dl>
        </div>
        <p class="mt-6 text-sm text-ink-muted">Read <a href="{{ route('page.show', 'how-to-sell') }}" class="font-medium text-brand underline">how selling works</a> for the full rules.</p>
    </section>
</x-layouts.app>
