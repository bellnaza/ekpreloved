<?php

namespace App\Http\Controllers;

use App\Actions\Orders\CancelOrder;
use App\Actions\Orders\MarkOrderPaid;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\CartService;
use App\Services\Payments\SecurePayGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

final class PaymentController extends Controller
{
    public function __construct(private SecurePayGateway $gateway) {}

    /** Auto-submitting form that sends the buyer to SecurePay (signed link). */
    public function pay(Order $order): View|RedirectResponse
    {
        if ($order->payment_status === PaymentStatus::Paid) {
            return redirect($order->statusUrl());
        }
        if ($order->status === OrderStatus::Cancelled || $order->expires_at?->isPast()) {
            return redirect()->route('cart')->with('error', 'That payment session expired. Your items are back on sale — add them again if they are still available.');
        }

        return view('pages.checkout.pay', [
            'order' => $order,
            'configured' => $this->gateway->isConfigured(),
            'action' => $this->gateway->paymentUrl(),
            'fields' => $this->gateway->isConfigured() ? $this->gateway->paymentFields($order) : [],
        ]);
    }

    /**
     * Server-to-server notification from SecurePay. This is the one we trust
     * (after checking the checksum). Must answer quickly with 200.
     */
    public function callback(Request $request, MarkOrderPaid $markPaid, CancelOrder $cancel): Response
    {
        $payload = $request->post();

        if (! $this->gateway->verifyPayload($payload)) {
            Log::warning('SecurePay callback: bad checksum', ['order' => $payload['order_number'] ?? null, 'keys' => array_keys($payload)]);

            return response('Invalid checksum', 400);
        }

        $order = Order::where('order_no', $payload['order_number'] ?? '')->first();
        if (! $order) {
            return response('Unknown order', 404);
        }

        $this->settle($order, $payload, $markPaid, $cancel);

        return response('OK');
    }

    /** Browser comes back from SecurePay. Shown to the buyer; double-checked before marking paid. */
    public function return(Request $request, MarkOrderPaid $markPaid, CancelOrder $cancel): RedirectResponse
    {
        $payload = $request->all();
        $order = Order::where('order_no', $payload['order_number'] ?? '')->first();

        if (! $order) {
            return redirect()->route('home');
        }

        if ($this->gateway->verifyPayload($payload)) {
            $this->settle($order, $payload, $markPaid, $cancel);
        } elseif ($status = $this->gateway->queryStatus($order->order_no)) {
            // Checksum didn't match (format unclear in the docs): ask SecurePay directly instead.
            $this->settle($order, $status['data'] ?? $status, $markPaid, $cancel);
        }

        return redirect($order->refresh()->statusUrl());
    }

    /** Buyer pressed cancel at SecurePay (signed link): release the items and put them back in the cart. */
    public function cancel(Order $order, CancelOrder $cancel, CartService $cart): RedirectResponse
    {
        if ($cancel->handle($order, PaymentStatus::Failed)) {
            foreach ($order->items()->with('product')->get() as $item) {
                if ($item->product) {
                    $cart->add($item->product);
                }
            }
        }

        return redirect()->route('cart')->with('error', 'Payment was cancelled. Your items are back in your cart.');
    }

    /** LOCAL DEVELOPMENT ONLY (route only exists when APP_ENV=local): pretend the bank approved. */
    public function simulate(Order $order, MarkOrderPaid $markPaid): RedirectResponse
    {
        abort_unless(app()->isLocal(), 404);
        $markPaid->handle($order, ['payment_status' => 'true', 'payment_id' => 'SIMULATED'], 'simulated');

        return redirect($order->statusUrl());
    }

    private function settle(Order $order, array $data, MarkOrderPaid $markPaid, CancelOrder $cancel): void
    {
        if (SecurePayGateway::isSuccessful($data)) {
            if ((string) ($data['transaction_amount'] ?? $data['amount'] ?? '') !== ''
                && SecurePayGateway::amount($order->grand_total) !== number_format((float) ($data['transaction_amount'] ?? $data['amount']), 2, '.', '')) {
                Log::error('SecurePay amount mismatch', ['order' => $order->order_no, 'data' => $data]);

                return;
            }
            $markPaid->handle($order, $data);
        } elseif (array_key_exists('payment_status', $data)) {
            $cancel->handle($order, PaymentStatus::Failed);
        }
    }
}
