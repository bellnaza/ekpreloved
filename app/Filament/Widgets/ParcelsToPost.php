<?php

namespace App\Filament\Widgets;

use App\Enums\SellerOrderStatus;
use App\Models\SellerOrder;
use App\Support\Money;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/** EK Preloved's own parcels that are paid and need posting, oldest first. */
class ParcelsToPost extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Your parcels to post';

    public function table(Table $table): Table
    {
        return $table
            ->query(SellerOrder::query()->whereNull('seller_id')->where('status', SellerOrderStatus::AwaitingShipment)->with(['order', 'items'])->oldest())
            ->emptyStateHeading('Nothing to post. Well done!')
            ->emptyStateIcon('heroicon-o-check-badge')
            ->columns([
                TextColumn::make('order.order_no')->label('Order')->weight('bold'),
                TextColumn::make('order.name')->label('Buyer')->description(fn (SellerOrder $record) => $record->order->shipping_address['state'] ?? null),
                TextColumn::make('items.title')->label('Items')->listWithLineBreaks(),
                TextColumn::make('subtotal')->formatStateUsing(fn ($state) => Money::format($state)),
                TextColumn::make('order.paid_at')->label('Paid')->since(),
            ])
            ->recordActions([
                Action::make('open')->label('Open & ship')->icon('heroicon-o-truck')
                    ->url(fn (SellerOrder $record) => route('filament.admin.resources.orders.view', $record->order)),
            ])
            ->paginated([5]);
    }
}
