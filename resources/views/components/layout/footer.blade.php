<footer class="mt-16 bg-olive-dark text-white/90">
    <div class="container-page grid gap-10 py-12 md:grid-cols-4 md:py-16">
        <div class="md:col-span-1">
            <p class="flex items-baseline gap-1.5"><span class="font-display text-3xl text-white">EK</span><span class="text-[11px] font-medium uppercase tracking-[.32em]">Preloved</span></p>
            <p class="mt-3 max-w-xs text-sm leading-relaxed text-white/80">Loved once, loved again. Quality-checked preloved fashion and home finds, delivered across Malaysia.</p>
            <div class="mt-5 flex gap-2">
                @foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'music' => 'TikTok'] as $icon => $label)
                    <a href="#" class="grid size-10 place-items-center rounded-full bg-white/10 hover:bg-white/20" aria-label="{{ $label }}"><x-ui.icon :name="$icon" size="18" /></a>
                @endforeach
            </div>
        </div>
        @php
        $cols = [
            'Shop' => ['Women' => route('shop.category', 'women'), 'Men' => route('shop.category', 'men'), 'Kids' => route('shop.category', 'kids'), 'Household' => route('shop.category', 'household')],
            'Help' => ['FAQ' => route('page.show', 'faq'), 'Shipping' => route('page.show', 'shipping'), 'Returns' => route('page.show', 'returns'), 'How to sell' => route('page.show', 'how-to-sell')],
            'EK Preloved' => ['About us' => route('page.show', 'about'), 'Contact' => route('page.show', 'contact'), 'Terms' => route('page.show', 'terms'), 'Privacy' => route('page.show', 'privacy')],
        ];
        @endphp
        <div class="grid grid-cols-2 gap-8 sm:grid-cols-3 md:col-span-3">
            @foreach ($cols as $heading => $links)
                <div>
                    <h2 class="font-sans text-xs font-bold uppercase tracking-[.18em] text-white">{{ $heading }}</h2>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        @foreach ($links as $label => $url)
                            <li><a href="{{ $url }}" class="text-white/80 hover:text-white hover:underline">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
    <div class="border-t border-white/15">
        <div class="container-page flex flex-col gap-2 py-5 text-xs text-white/70 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ date('Y') }} EK Preloved. All rights reserved.</p>
            <p>Secure payment with FPX online banking via SecurePay</p>
        </div>
    </div>
</footer>
