<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Enums\SellerOrderStatus;
use App\Enums\WalletType;
use App\Models\SellerOrder;
use Illuminate\Support\Facades\DB;

/**
 * A parcel is done (buyer tapped "Received", or the auto-complete date passed
 * with no dispute). The seller's pending earning becomes withdrawable.
 */
final class CompleteSellerOrder
{
    public function handle(SellerOrder $sellerOrder): bool
    {
        return DB::transaction(function () use ($sellerOrder): bool {
            $so = SellerOrder::whereKey($sellerOrder->id)->lockForUpdate()->first();
            if (! in_array($so->status, [SellerOrderStatus::Shipped, SellerOrderStatus::Delivered], true)) {
                return false;
            }

            $so->forceFill(['status' => SellerOrderStatus::Completed, 'delivered_at' => $so->delivered_at ?? now(), 'completed_at' => now()])->save();

            if ($so->seller_id && $so->seller_earning > 0) {
                // Ledger rows are never edited: move the amount from "pending" to "released".
                $so->seller->walletTransactions()->createMany([
                    ['type' => WalletType::SalePending, 'amount' => -$so->seller_earning, 'seller_order_id' => $so->id, 'description' => 'Released: '.$so->order->order_no],
                    ['type' => WalletType::SaleReleased, 'amount' => $so->seller_earning, 'seller_order_id' => $so->id, 'description' => 'Sale completed: '.$so->order->order_no],
                ]);
            }

            $order = $so->order;
            if ($order->sellerOrders()->whereNot('status', SellerOrderStatus::Completed->value)->doesntExist()) {
                $order->forceFill(['status' => OrderStatus::Completed, 'completed_at' => now()])->save();
            }

            return true;
        });
    }
}
