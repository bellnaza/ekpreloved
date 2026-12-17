@php use App\Enums\ProductStatus; use App\Support\Money; @endphp
<x-layouts.seller title="My listings">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <nav class="flex gap-2 text-sm" aria-label="Filter listings">
            @foreach ([null => 'All', 'live' => 'For sale', 'review' => 'In review', 'sold' => 'Sold'] as $key => $label)
                <a href="{{ route('seller.listings', array_filter(['status' => $key])) }}" @class(['rounded-full px-4 py-2 font-medium', 'bg-ink text-white' => $status === $key, 'bg-white shadow-soft hover:text-brand' => $status !== $key])>{{ $label }}</a>
            @endforeach
        </nav>
        <x-ui.button :href="route('seller.listings.create')" variant="solid" size="sm" icon="plus">List an item</x-ui.button>
    </div>

    <ul class="mt-5 space-y-3">
        @forelse ($listings as $item)
            <li class="flex gap-3 rounded-card bg-white p-3 shadow-soft sm:gap-4 sm:p-4">
                <img src="{{ $item->coverImage?->url() }}" alt="" class="aspect-[4/5] w-20 shrink-0 rounded-xl bg-chalk-light object-cover">
                <div class="flex min-w-0 flex-1 flex-col">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <p class="font-medium leading-snug">{{ $item->title }}</p>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ match ($item->status) { ProductStatus::Active => 'bg-sage-light', ProductStatus::Sold => 'bg-brand-50 text-brand', ProductStatus::NeedsChanges, ProductStatus::Rejected => 'bg-blush-soft', default => 'bg-chalk-light' } }}">
                            {{ $item->status === ProductStatus::PendingReview ? 'In review' : $item->status->label() }}
                        </span>
                    </div>
                    <p class="text-sm font-bold text-brand">{{ Money::format($item->price) }}</p>
                    @if ($item->review_note && in_array($item->status, [ProductStatus::NeedsChanges, ProductStatus::Rejected], true))
                        <p class="mt-1 rounded-xl bg-chalk-light px-3 py-2 text-xs">EK: “{{ $item->review_note }}”</p>
                    @endif
                    <div class="mt-auto flex flex-wrap gap-4 pt-2 text-sm">
                        @if ($item->status === ProductStatus::Active)
                            <a href="{{ route('product.show', $item) }}" class="font-medium text-ink-muted underline hover:text-brand">View</a>
                        @endif
                        @unless (in_array($item->status, [ProductStatus::Sold, ProductStatus::Reserved], true))
                            <a href="{{ route('seller.listings.edit', $item) }}" class="font-medium text-brand underline">Edit</a>
                            @if ($item->status !== ProductStatus::Archived)
                                <form method="post" action="{{ route('seller.listings.withdraw', $item) }}" onsubmit="return confirm('Remove this listing from the shop?')">
                                    @csrf
                                    <button class="font-medium text-ink-muted underline hover:text-danger">Remove</button>
                                </form>
                            @endif
                        @endunless
                    </div>
                </div>
            </li>
        @empty
            <li class="rounded-card bg-white px-6 py-12 text-center shadow-soft">
                <p class="font-display text-xl">No listings here yet</p>
                <x-ui.button :href="route('seller.listings.create')" icon="plus" class="mt-4">List your first item</x-ui.button>
            </li>
        @endforelse
    </ul>
    <div class="mt-6">{{ $listings->links() }}</div>
</x-layouts.seller>
