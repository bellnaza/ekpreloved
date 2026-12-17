@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'icon' => null])
{{--
    Pill buttons inspired by filamentphp.com: soft tinted background, dark ink text,
    and (when an icon is given) the icon sits in a solid circle on the right.

    <x-ui.button href="/shop" icon="arrow-right">Shop new arrivals</x-ui.button>
    <x-ui.button variant="secondary">Filter</x-ui.button>
    <x-ui.button variant="solid" type="submit">Pay with FPX</x-ui.button>
--}}
@php
$base = 'group relative inline-flex items-center justify-center gap-2 overflow-hidden whitespace-nowrap rounded-full font-medium '
    .'transition duration-300 ease-out active:scale-[.98] disabled:pointer-events-none disabled:opacity-50 '
    .'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 focus-visible:ring-offset-paper';

// [height, padding without icon, padding with icon, text size, circle size, icon size]
$sizes = [
    'sm' => ['h-10', 'px-4', 'pl-4 pr-11', 'text-sm', 'size-8', 15],
    'md' => ['h-13', 'px-6', 'pl-5 pr-14', 'text-base', 'size-11', 18],
    'lg' => ['h-14', 'px-7', 'pl-6 pr-15', 'text-[17px]', 'size-12', 19],
];
[$height, $pad, $padIcon, $text, $circle, $iconSize] = $sizes[$size];

// [button colours, icon-circle colours]
$variants = [
    'primary' => ['bg-blush-soft text-ink hover:bg-blush-soft-hover', 'bg-brand text-white'],
    'secondary' => ['bg-sage-light text-ink hover:bg-sage-soft-hover', 'bg-ink text-white'],
    'solid' => ['bg-brand text-white hover:bg-brand-dark', 'bg-white/15 text-white'],
    'outline' => ['border border-blush text-brand hover:bg-brand-50', 'bg-brand text-white'],
    'light' => ['bg-white text-ink hover:bg-chalk-light', 'bg-brand text-white'],
    'ghost' => ['text-ink hover:bg-chalk-light', 'bg-chalk text-ink'],
];
[$colours, $circleColours] = $variants[$variant];

$classes = implode(' ', [$base, $height, $text, $colours, $icon ? $padIcon.' justify-start' : $pad]);
$tag = $href ? 'a' : 'button';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->merge($href ? ['class' => $classes] : ['type' => 'button', 'class' => $classes]) }}>
    <span class="relative z-10">{{ $slot }}</span>
    @if ($icon)
        <span class="absolute right-1 grid {{ $circle }} place-items-center rounded-full {{ $circleColours }} transition duration-300 ease-out group-hover:scale-105" aria-hidden="true">
            <x-ui.icon :name="$icon" :size="$iconSize" class="transition duration-300 ease-out group-hover:translate-x-0.5" />
        </span>
    @endif
</{{ $tag }}>
