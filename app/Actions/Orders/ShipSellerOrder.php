<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Enums\SellerOrderStatus;
use App\Models\SellerOrder;
use App\Models\Setting;
use App\Notifications\OrderShipped;
use Illuminate\Support\Facades\Notification;

final class ShipSellerOrder
{
    public function handle(SellerOrder $sellerOrder, string $courier, string $trackingNo): void
    {
        $wasShipped = $sellerOrder->status === SellerOrderStatus::Shipped;

        $sellerOrder->forceFill([
            'status' => SellerOrderStatus::Shipped,
            'courier' => $courier,
            'tracking_no' => strtoupper(trim($trackingNo)),
            'shipped_at' => $sellerOrder->shipped_at ?? now(),
            // ~7 days in transit + the buyer's window to report a problem
            'auto_complete_at' => now()->addDays(7 + (int) Setting::get('auto_complete_days')),
        ])->save();

        $order = $sellerOrder->order;
        if ($order->sellerOrders()->where('status', SellerOrderStatus::AwaitingShipment->value)->doesntExist()) {
            $order->forceFill(['status' => OrderStatus::Shipped])->save();
        } elseif ($order->status === OrderStatus::Paid) {
            $order->forceFill(['status' => OrderStatus::Processing])->save();
        }

        if (! $wasShipped) {
            Notification::route('mail', [$order->email => $order->name])->notify(new OrderShipped($sellerOrder));
        }
    }
}
