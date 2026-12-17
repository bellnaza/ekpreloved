@props(['title', 'href' => null, 'linkText' => 'View all', 'kicker' => null])
<div {{ $attributes->merge(['class' => 'mb-4 flex items-end justify-between gap-4 md:mb-6']) }}>
    <div>
        @if ($kicker)<p class="mb-1 text-xs font-medium uppercase tracking-[.18em] text-ink-muted">{{ $kicker }}</p>@endif
        <h2 class="text-2xl text-ink md:text-3xl">{{ $title }}</h2>
    </div>
    @if ($href)
        <a href="{{ $href }}" class="inline-flex shrink-0 items-center gap-1 text-sm font-medium text-brand hover:underline">
            {{ $linkText }} <x-ui.icon name="arrow-right" size="16" />
        </a>
    @endif
</div>
