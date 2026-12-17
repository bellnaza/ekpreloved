<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\OrderStatus;
use App\Support\Money;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn ($query) => $query->with('sellerOrders.items'))
            ->columns([
                TextColumn::make('order_no')->label('Order')->searchable()->weight('bold'),
                TextColumn::make('name')->label('Buyer')->searchable(['name', 'email', 'phone'])->description(fn ($record) => $record->shipping_address['state'] ?? null),
                TextColumn::make('items_count')->label('Items')->state(fn ($record) => $record->sellerOrders->sum(fn ($so) => $so->items->count())),
                TextColumn::make('grand_total')->label('Total')->formatStateUsing(fn ($state) => Money::format($state))->sortable(),
                TextColumn::make('status')->badge(),
                TextColumn::make('payment_status')->label('Payment')->badge()->toggleable(),
                TextColumn::make('created_at')->label('Placed')->dateTime('j M, g:i a')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(OrderStatus::class)->multiple(),
            ])
            ->recordActions([ViewAction::make()])
            ->recordUrl(fn ($record) => route('filament.admin.resources.orders.view', $record));
    }
}
