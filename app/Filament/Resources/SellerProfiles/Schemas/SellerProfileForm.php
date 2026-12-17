<?php

namespace App\Filament\Resources\SellerProfiles\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SellerProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextInput::make('shop_name')->required()->maxLength(60),
                TextInput::make('commission_rate')->label('Commission for this seller')->numeric()->suffix('%')->minValue(0)->maxValue(50)
                    ->helperText('Leave empty to use the standard rate in Settings.'),
                TextInput::make('bank_name'),
                TextInput::make('bank_account_name'),
                TextInput::make('bank_account_no')->label('New account number')->password()->revealable()
                    ->placeholder('Unchanged')->dehydrated(fn ($state) => filled($state))
                    ->helperText('Stored encrypted. Only type here to change it.'),
                Textarea::make('admin_note')->label('Private note')->rows(3)->columnSpanFull(),
            ]),
        ]);
    }
}
