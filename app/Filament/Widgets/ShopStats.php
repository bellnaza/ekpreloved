<?php

namespace App\Filament\Widgets;

use App\Enums\PaymentStatus;
use App\Enums\PayoutStatus;
use App\Enums\ProductStatus;
use App\Enums\SellerOrderStatus;
use App\Models\Order;
use App\Models\Payout;
use App\Models\Product;
use App\Models\SellerOrder;
use App\Support\Money;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ShopStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        $paid = Order::where('payment_status', PaymentStatus::Paid);
        $month = (clone $paid)->where('paid_at', '>=', now()->startOfMonth());
        $commission = SellerOrder::whereHas('order', fn ($q) => $q->where('payment_status', PaymentStatus::Paid)->where('paid_at', '>=', now()->startOfMonth()))
            ->whereNotIn('status', [SellerOrderStatus::Refunded, SellerOrderStatus::Cancelled])->sum('commission_amount');
        $toShip = SellerOrder::whereNull('seller_id')->where('status', SellerOrderStatus::AwaitingShipment)->count();
        $toReview = Product::where('status', ProductStatus::PendingReview)->count();
        $payouts = Payout::where('status', PayoutStatus::Requested)->sum('amount');

        return [
            Stat::make('Sales this month', Money::format((int) $month->sum('grand_total')))
                ->description($month->count().' orders · '.Money::format((int) $commission).' commission')
                ->icon('heroicon-o-banknotes'),
            Stat::make('Your parcels to post', $toShip)
                ->description($toShip ? 'Post within 3 working days' : 'All posted')
                ->color($toShip ? 'warning' : 'success')
                ->icon('heroicon-o-truck')
                ->url(route('filament.admin.resources.orders.index', ['tab' => 'to_ship'])),
            Stat::make('Listings to review', $toReview)
                ->color($toReview ? 'warning' : 'gray')
                ->icon('heroicon-o-clipboard-document-check')
                ->url(route('filament.admin.resources.products.index', ['tab' => 'review'])),
            Stat::make('Payouts to send', Money::format((int) $payouts))
                ->color($payouts ? 'warning' : 'gray')
                ->icon('heroicon-o-arrow-up-right')
                ->url(route('filament.admin.resources.payouts.index')),
        ];
    }
}
