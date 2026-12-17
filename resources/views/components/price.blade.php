@props(['amount', 'original' => null, 'size' => 'md'])
@php $big = $size === 'lg'; @endphp
<p {{ $attributes->merge(['class' => 'flex flex-wrap items-baseline gap-x-2']) }}>
    <span class="font-bold text-brand {{ $big ? 'text-2xl' : 'text-[15px]' }}">{{ \App\Support\Money::format($amount) }}</span>
    @if ($original && $original > $amount)
        <span class="text-ink-muted line-through {{ $big ? 'text-base' : 'text-xs' }}">
            <span class="sr-only">Original price</span>{{ \App\Support\Money::format($original) }}
        </span>
    @endif
</p>
