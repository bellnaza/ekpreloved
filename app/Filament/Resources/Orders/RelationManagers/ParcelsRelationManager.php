<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use App\Actions\Orders\CompleteSellerOrder;
use App\Actions\Orders\RefundSellerOrder;
use App\Actions\Orders\ShipSellerOrder;
use App\Enums\SellerOrderStatus;
use App\Models\SellerOrder;
use App\Support\Money;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ParcelsRelationManager extends RelationManager
{
    protected static string $relationship = 'sellerOrders';

    protected static ?string $title = 'Parcels';

    public const COURIERS = ['J&T Express', 'Pos Laju', 'Ninja Van', 'DHL eCommerce', 'City-Link', 'SPX Express', 'GDEX', 'Lalamove', 'Other'];

    public function isReadOnly(): bool
    {
        return false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['items', 'seller.sellerProfile']))
            ->columns([
                TextColumn::make('from')->label('Ships from')->state(fn (SellerOrder $r) => $r->sellerName())->weight('bold'),
                TextColumn::make('items.title')->label('Items')->listWithLineBreaks()->wrap(),
                TextColumn::make('subtotal')->formatStateUsing(fn ($state) => Money::format($state)),
                TextColumn::make('status')->badge(),
                TextColumn::make('tracking_no')->label('Tracking')->description(fn (SellerOrder $r) => $r->courier)->placeholder('—')->copyable(),
                TextColumn::make('seller_earning')->label('Seller gets')->formatStateUsing(fn ($state, SellerOrder $r) => $r->seller_id ? Money::format($state) : '—')
                    ->visible(fn () => $this->getOwnerRecord()->sellerOrders()->whereNotNull('seller_id')->exists()),
                TextColumn::make('dispute_reason')->label('Problem')->wrap()->placeholder('—')->color('danger')
                    ->visible(fn () => $this->getOwnerRecord()->sellerOrders()->whereNotNull('dispute_reason')->exists()),
            ])
            ->recordActions([
                Action::make('ship')
                    ->label(fn (SellerOrder $r) => $r->status === SellerOrderStatus::Shipped ? 'Edit tracking' : 'Mark shipped')
                    ->icon('heroicon-o-truck')
                    ->color('primary')
                    ->visible(fn (SellerOrder $r) => in_array($r->status, [SellerOrderStatus::AwaitingShipment, SellerOrderStatus::Shipped], true))
                    ->fillForm(fn (SellerOrder $r) => ['courier' => $r->courier, 'tracking_no' => $r->tracking_no])
                    ->schema([
                        Select::make('courier')->options(array_combine(self::COURIERS, self::COURIERS))->required(),
                        TextInput::make('tracking_no')->label('Tracking number')->required()->maxLength(60),
                    ])
                    ->action(function (SellerOrder $r, array $data) {
                        app(ShipSellerOrder::class)->handle($r, $data['courier'], $data['tracking_no']);
                        Notification::make()->title('Buyer emailed with tracking number')->success()->send();
                    }),
                Action::make('complete')
                    ->label('Mark received')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (SellerOrder $r) => in_array($r->status, [SellerOrderStatus::Shipped, SellerOrderStatus::Delivered, SellerOrderStatus::Disputed], true))
                    ->requiresConfirmation()
                    ->modalDescription('Completes the parcel. For a seller’s parcel, their earning becomes available to withdraw.')
                    ->action(function (SellerOrder $r) {
                        if ($r->status === SellerOrderStatus::Disputed) {
                            $r->forceFill(['status' => SellerOrderStatus::Delivered])->save(); // problem resolved in the seller's favour
                        }
                        app(CompleteSellerOrder::class)->handle($r);
                    }),
                Action::make('refund')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('danger')
                    ->visible(fn (SellerOrder $r) => ! in_array($r->status, [SellerOrderStatus::Refunded, SellerOrderStatus::Cancelled, SellerOrderStatus::AwaitingPayment], true))
                    ->requiresConfirmation()
                    ->modalDescription(fn (SellerOrder $r) => 'First send '.Money::format($r->subtotal + $r->shipping_fee).' back to the buyer by bank transfer. This then records the refund and takes the amount back from the seller’s wallet.')
                    ->schema([Textarea::make('reason')->required()->rows(2)])
                    ->action(fn (SellerOrder $r, array $data) => app(RefundSellerOrder::class)->handle($r, $data['reason'])),
            ])
            ->paginated(false);
    }
}
