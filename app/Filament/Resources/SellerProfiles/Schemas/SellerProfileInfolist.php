<?php

namespace App\Filament\Resources\SellerProfiles\Schemas;

use App\Services\Wallet;
use App\Support\Money;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SellerProfileInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Seller')->columnSpan(2)->columns(2)->schema([
                TextEntry::make('shop_name')->weight('bold'),
                TextEntry::make('status')->badge(),
                TextEntry::make('user.name')->label('Name'),
                TextEntry::make('user.email')->label('Email')->copyable(),
                TextEntry::make('user.phone')->label('Phone')->copyable()->placeholder('—'),
                TextEntry::make('pickup_state')->label('Ships from')->placeholder('—'),
                TextEntry::make('bio')->columnSpanFull()->placeholder('—'),
                TextEntry::make('admin_note')->label('Private note')->columnSpanFull()->placeholder('—'),
            ]),
            Section::make('Money')->columnSpan(1)->schema([
                TextEntry::make('pending')->label('Pending (not delivered yet)')->state(fn ($record) => Money::format(app(Wallet::class)->pending($record->user))),
                TextEntry::make('available')->label('Available to withdraw')->weight('bold')->state(fn ($record) => Money::format(app(Wallet::class)->available($record->user))),
                TextEntry::make('commission_rate')->label('Commission')->suffix('%')->placeholder('Standard'),
                TextEntry::make('bank')->label('Bank')->state(fn ($record) => trim($record->bank_name.' · '.$record->bank_account_name.' · '.$record->maskedAccount(), ' ·')),
            ]),
        ]);
    }
}
