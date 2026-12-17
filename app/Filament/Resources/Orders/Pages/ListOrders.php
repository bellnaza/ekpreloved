<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Filament\Resources\Orders\OrderResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    public function getTabs(): array
    {
        return [
            'paid' => Tab::make('Paid orders')->modifyQueryUsing(fn (Builder $query) => $query->where('payment_status', '!=', PaymentStatus::Pending->value)->where('status', '!=', OrderStatus::Cancelled->value)),
            'to_ship' => Tab::make('To ship')->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', [OrderStatus::Paid, OrderStatus::Processing])),
            'unpaid' => Tab::make('Unpaid / cancelled')->modifyQueryUsing(fn (Builder $query) => $query->where(fn ($q) => $q->where('payment_status', PaymentStatus::Pending->value)->orWhere('status', OrderStatus::Cancelled->value))),
        ];
    }
}
