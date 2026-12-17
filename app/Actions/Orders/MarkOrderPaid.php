<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProductStatus;
use App\Enums\SellerOrderStatus;
use App\Enums\WalletType;
use App\Models\Order;
use App\Models\Product;
use App\Notifications\NewOrderForAdmin;
use App\Notifications\OrderPaid;
use App\Notifications\SellerItemSold;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

/**
 * Idempotent: SecurePay may call back more than once, and the safety-net job may
 * also confirm the same payment. A second call for a paid order does nothing.
 */
final class MarkOrderPaid
{
    public function handle(Order $order, array $paymentData = [], string $gateway = 'securepay'): bool
    {
        $justPaid = DB::transaction(function () use ($order, $paymentData, $gateway): bool {
            $order = Order::whereKey($order->id)->lockForUpdate()->first();
            if ($order->payment_status === PaymentStatus::Paid) {
                return false;
            }

            $order->forceFill([
                'status' => OrderStatus::Paid,
                'payment_status' => PaymentStatus::Paid,
                'paid_at' => now(),
            ])->save();

            $order->payments()->create([
                'gateway' => $gateway,
                'reference' => $paymentData['payment_id'] ?? $paymentData['merchant_reference_number'] ?? null,
                'fpx_transaction_id' => $paymentData['fpx_transaction_id'] ?? null,
                'amount' => $order->grand_total,
                'status' => PaymentStatus::Paid,
                'gateway_receipt_url' => $paymentData['receipt_url'] ?? null,
                'payload' => $paymentData ?: null,
                'paid_at' => now(),
            ]);

            foreach ($order->sellerOrders()->with('items')->get() as $sellerOrder) {
                $sellerOrder->update(['status' => SellerOrderStatus::AwaitingShipment]);

                Product::whereKey($sellerOrder->items->pluck('product_id')->filter())->update([
                    'status' => ProductStatus::Sold,
                    'sold_at' => now(),
                    'reserved_until' => null,
                ]);

                if ($sellerOrder->seller_id) {
                    $sellerOrder->seller->walletTransactions()->create([
                        'type' => WalletType::SalePending,
                        'amount' => $sellerOrder->seller_earning,
                        'seller_order_id' => $sellerOrder->id,
                        'description' => 'Sale '.$order->order_no.' (available after delivery)',
                    ]);
                }
            }

            return true;
        });

        if ($justPaid) {
            $order->refresh();
            Notification::route('mail', [$order->email => $order->name])->notify(new OrderPaid($order));
            foreach ($order->sellerOrders()->whereNotNull('seller_id')->with('seller')->get() as $so) {
                $so->seller->notify(new SellerItemSold($so));
            }
            Notification::send(User::where('is_admin', true)->get(), new NewOrderForAdmin($order));
        }

        return $justPaid;
    }
}
