@props(['product', 'compact' => false, 'saved' => false])
@php
    $cover = $product->images->get(0);
    $hover = $product->images->get(1);
    $sold = $product->isSold();
    $saving = $product->savingPercent();
@endphp
<article {{ $attributes->merge(['class' => 'group relative flex flex-col']) }}>
    <div class="relative aspect-[4/5] overflow-hidden rounded-card bg-chalk-light">
        @if ($cover)
            <img src="{{ $cover->url() }}" alt="{{ $product->title }}" width="{{ $cover->width ?? 600 }}" height="{{ $cover->height ?? 750 }}"
                 loading="lazy" decoding="async"
                 class="absolute inset-0 h-full w-full object-cover transition duration-300 {{ $hover ? 'md:group-hover:opacity-0' : '' }} {{ $sold ? 'grayscale-[60%] opacity-70' : '' }}">
        @endif
        @if ($hover && ! $sold)
            <img src="{{ $hover->url() }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                 class="absolute inset-0 hidden h-full w-full object-cover opacity-0 transition duration-300 md:block md:group-hover:opacity-100">
        @endif

        <div class="absolute left-2.5 top-2.5 flex flex-col items-start gap-1.5">
            <x-condition-badge :condition="$product->condition" />
            @if ($saving && ! $sold && ! $compact)
                <span class="rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-bold leading-none text-brand">-{{ $saving }}%</span>
            @endif
        </div>

        @unless ($sold)
            <form method="post" action="{{ route('wishlist.toggle', $product) }}" class="absolute right-2 top-2 z-10">
                @csrf
                <button type="submit" aria-pressed="{{ $saved ? 'true' : 'false' }}" aria-label="{{ $saved ? 'Remove' : 'Save' }} {{ $product->title }}"
                        class="grid size-9 place-items-center rounded-full bg-white/90 shadow-soft transition hover:text-brand {{ $saved ? 'text-brand' : 'text-ink' }}">
                    <x-ui.icon name="heart" size="18" class="{{ $saved ? 'fill-current' : '' }}" />
                </button>
            </form>
        @endunless

        @if ($sold)
            <div class="absolute inset-x-0 bottom-0 bg-ink/75 py-2 text-center text-xs font-bold uppercase tracking-[.2em] text-white">Sold</div>
        @endif
    </div>

    <div class="mt-2.5 flex flex-1 flex-col gap-0.5 px-0.5">
        @if ($product->brand)
            <p class="text-[11px] font-medium uppercase tracking-wider text-ink-muted">{{ $product->brand->name }}</p>
        @endif
        <h3 class="line-clamp-2 font-sans text-sm leading-snug text-ink">
            <a href="{{ route('product.show', $product) }}" class="after:absolute after:inset-0">{{ $product->title }}</a>
        </h3>
        @if ($product->size)
            <p class="text-xs text-ink-muted">Size {{ $product->size }}</p>
        @endif
        <x-price :amount="$product->price" :original="$compact ? null : $product->original_price" class="mt-1" />
    </div>
</article>
