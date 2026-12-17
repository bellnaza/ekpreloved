@php use App\Support\Money; @endphp
<x-layouts.app title="Pay for {{ $order->order_no }}">
    <section class="container-page flex min-h-[55vh] items-center justify-center py-12 text-center">
        <div class="w-full max-w-md rounded-card bg-white p-7 shadow-soft">
            <span class="mx-auto grid size-14 place-items-center rounded-full bg-brand-50 text-brand"><x-ui.icon name="wallet" /></span>
            <h1 class="mt-4 text-2xl">Pay {{ Money::format($order->grand_total) }}</h1>
            <p class="mt-1 text-sm text-ink-muted">Order {{ $order->order_no }} · items held until {{ $order->expires_at->format('g:i a') }}</p>

            @if ($configured)
                <form id="securepay" method="post" action="{{ $action }}" class="mt-6">
                    @foreach ($fields as $name => $value)
                        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                    @endforeach
                    <x-ui.button type="submit" variant="solid" icon="arrow-right" class="w-full">Continue to your bank</x-ui.button>
                </form>
                <p class="mt-3 text-xs text-ink-muted">Taking you to SecurePay FPX… choose your bank and log in there.</p>
                <script>setTimeout(() => document.getElementById('securepay').submit(), 800)</script>
            @else
                <p class="mt-6 rounded-2xl bg-chalk-light px-4 py-3 text-sm">Online payment isn't switched on yet. Please contact us to complete this order.</p>
                @if (app()->isLocal())
                    <form method="post" action="{{ route('payment.simulate', $order) }}" class="mt-4">
                        @csrf
                        <x-ui.button type="submit" variant="secondary" class="w-full">Simulate payment (local only)</x-ui.button>
                    </form>
                @endif
            @endif

            <a href="{{ URL::signedRoute('payment.securepay.cancel', $order) }}" class="mt-5 inline-block text-sm text-ink-muted underline">Cancel and return to cart</a>
        </div>
    </section>
</x-layouts.app>
