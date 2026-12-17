<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProductStatus;
use App\Enums\SellerOrderStatus;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

/** Cancels an UNPAID order and puts its reserved items back on sale. */
final class CancelOrder
{
    public function handle(Order $order, PaymentStatus $reason = PaymentStatus::Expired): bool
    {
        return DB::transaction(function () use ($order, $reason): bool {
            $order = Order::whereKey($order->id)->lockForUpdate()->first();
            if ($order->payment_status === PaymentStatus::Paid || $order->status === OrderStatus::Cancelled) {
                return false;
            }

            $order->forceFill(['status' => OrderStatus::Cancelled, 'payment_status' => $reason, 'cancelled_at' => now()])->save();
            $order->sellerOrders()->update(['status' => SellerOrderStatus::Cancelled]);

            $productIds = $order->items()->pluck('order_items.product_id')->filter();
            Product::whereKey($productIds)->where('status', ProductStatus::Reserved)
                ->update(['status' => ProductStatus::Active, 'reserved_until' => null]);

            return true;
        });
    }
}
