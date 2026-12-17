@php use App\Enums\PayoutStatus; use App\Support\Money; @endphp
<x-layouts.seller title="Earnings">
    <div class="grid gap-3 sm:grid-cols-2">
        <div class="rounded-card bg-white p-5 shadow-soft">
            <p class="text-sm text-ink-muted">Available to withdraw</p>
            <p class="mt-1 font-display text-4xl text-brand">{{ Money::format($available) }}</p>
            <form method="post" action="{{ route('seller.earnings.payout') }}" class="mt-4">
                @csrf
                <x-ui.button type="submit" variant="solid" size="sm" :disabled="$available < $minimum">Withdraw to {{ $profile->bank_name }} {{ $profile->maskedAccount() }}</x-ui.button>
            </form>
            @error('payout')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            @if ($available < $minimum)<p class="mt-2 text-xs text-ink-muted">You can withdraw from {{ Money::format($minimum) }}.</p>@endif
        </div>
        <div class="rounded-card bg-white p-5 shadow-soft">
            <p class="text-sm text-ink-muted">On the way</p>
            <p class="mt-1 font-display text-4xl">{{ Money::format($pending) }}</p>
            <p class="mt-2 text-xs text-ink-muted">From parcels not yet received. Becomes available when the buyer confirms, or {{ \App\Models\Setting::get('auto_complete_days') }} days after delivery.</p>
        </div>
    </div>

    @if ($payouts->isNotEmpty())
        <h2 class="mt-8 font-sans text-base font-bold">Payouts</h2>
        <ul class="mt-3 divide-y divide-chalk-light rounded-card bg-white px-5 shadow-soft">
            @foreach ($payouts as $p)
                <li class="flex items-center justify-between gap-3 py-3 text-sm">
                    <span>{{ $p->created_at->format('j M Y') }} @if ($p->reference_no)<span class="text-ink-muted">· ref {{ $p->reference_no }}</span>@endif</span>
                    <span class="font-bold">{{ Money::format($p->amount) }}</span>
                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $p->status === PayoutStatus::Paid ? 'bg-sage-light' : ($p->status === PayoutStatus::Rejected ? 'bg-blush-soft' : 'bg-chalk-light') }}">{{ $p->status === PayoutStatus::Requested ? 'Processing' : $p->status->getLabel() }}</span>
                </li>
            @endforeach
        </ul>
    @endif

    <h2 class="mt-8 font-sans text-base font-bold">History</h2>
    <ul class="mt-3 divide-y divide-chalk-light rounded-card bg-white px-5 shadow-soft">
        @forelse ($transactions as $t)
            <li class="flex items-center justify-between gap-3 py-3 text-sm">
                <span class="min-w-0"><span class="block truncate">{{ $t->description }}</span><span class="text-xs text-ink-muted">{{ $t->created_at->format('j M Y') }} · {{ $t->type->getLabel() }}</span></span>
                <span class="shrink-0 font-medium {{ $t->amount < 0 ? 'text-ink-muted' : 'text-olive-dark' }}">{{ $t->amount < 0 ? '−' : '+' }} {{ Money::format(abs($t->amount)) }}</span>
            </li>
        @empty
            <li class="py-5 text-sm text-ink-muted">No earnings yet.</li>
        @endforelse
    </ul>
    <div class="mt-4">{{ $transactions->links() }}</div>
</x-layouts.seller>
