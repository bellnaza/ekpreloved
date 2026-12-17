<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\SellerOrderStatus;
use App\Enums\WalletType;
use App\Models\SellerOrder;
use Illuminate\Support\Facades\DB;

/**
 * Records a refund for one parcel. The money itself is sent back to the buyer
 * by bank transfer (FPX payments can't be reversed automatically); this keeps
 * the books right: the seller's earning is taken back out of their wallet.
 */
final class RefundSellerOrder
{
    public function handle(SellerOrder $sellerOrder, string $reason): bool
    {
        return DB::transaction(function () use ($sellerOrder, $reason): bool {
            $so = SellerOrder::whereKey($sellerOrder->id)->lockForUpdate()->first();
            if (in_array($so->status, [SellerOrderStatus::Refunded, SellerOrderStatus::Cancelled, SellerOrderStatus::AwaitingPayment], true)) {
                return false;
            }
            $wasCompleted = $so->status === SellerOrderStatus::Completed;

            $so->forceFill(['status' => SellerOrderStatus::Refunded, 'dispute_reason' => $so->dispute_reason ?? $reason, 'auto_complete_at' => null])->save();

            if ($so->seller_id && $so->seller_earning > 0) {
                $so->seller->walletTransactions()->create([
                    // Before completion the money is still "pending"; after, it was already withdrawable.
                    'type' => $wasCompleted ? WalletType::RefundReversal : WalletType::SalePending,
                    'amount' => -$so->seller_earning,
                    'seller_order_id' => $so->id,
                    'description' => 'Refund '.$so->order->order_no.': '.$reason,
                ]);
            }

            $order = $so->order;
            if ($order->sellerOrders()->whereNotIn('status', [SellerOrderStatus::Refunded->value, SellerOrderStatus::Cancelled->value])->doesntExist()) {
                $order->forceFill(['status' => OrderStatus::Refunded, 'payment_status' => PaymentStatus::Refunded])->save();
            }

            return true;
        });
    }
}
