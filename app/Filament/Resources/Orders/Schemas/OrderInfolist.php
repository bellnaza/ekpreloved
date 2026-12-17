<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Support\Money;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Buyer')->columnSpan(['lg' => 1])->schema([
                TextEntry::make('name'),
                TextEntry::make('phone')->copyable(),
                TextEntry::make('email')->copyable(),
                TextEntry::make('address')->label('Ship to')->state(fn ($record) => $record->formattedAddress())->copyable(),
                TextEntry::make('customer_note')->label('Buyer’s note')->placeholder('—'),
            ]),
            Section::make('Order')->columnSpan(['lg' => 2])->columns(3)->schema([
                TextEntry::make('order_no')->weight('bold'),
                TextEntry::make('status')->badge(),
                TextEntry::make('payment_status')->label('Payment')->badge(),
                TextEntry::make('subtotal')->label('Items')->formatStateUsing(fn ($state) => Money::format($state)),
                TextEntry::make('shipping_total')->label('Shipping')->formatStateUsing(fn ($state) => Money::format($state)),
                TextEntry::make('grand_total')->label('Total')->weight('bold')->formatStateUsing(fn ($state) => Money::format($state)),
                TextEntry::make('created_at')->label('Placed')->dateTime('j M Y, g:i a'),
                TextEntry::make('paid_at')->label('Paid')->dateTime('j M Y, g:i a')->placeholder('Not paid'),
                TextEntry::make('payments.reference')->label('SecurePay ref')->placeholder('—')->copyable(),
                TextEntry::make('admin_note')->label('Private note')->placeholder('—')->columnSpanFull(),
            ]),
        ]);
    }
}
