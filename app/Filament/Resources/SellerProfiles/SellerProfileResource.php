<?php

namespace App\Filament\Resources\SellerProfiles;

use App\Enums\SellerStatus;
use App\Filament\Resources\SellerProfiles\Pages\EditSellerProfile;
use App\Filament\Resources\SellerProfiles\Pages\ListSellerProfiles;
use App\Filament\Resources\SellerProfiles\Pages\ViewSellerProfile;
use App\Filament\Resources\SellerProfiles\Schemas\SellerProfileForm;
use App\Filament\Resources\SellerProfiles\Schemas\SellerProfileInfolist;
use App\Filament\Resources\SellerProfiles\Tables\SellerProfilesTable;
use App\Models\SellerProfile;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SellerProfileResource extends Resource
{
    protected static ?string $model = SellerProfile::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Sellers';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Sellers';

    protected static ?string $modelLabel = 'seller';

    protected static ?string $recordTitleAttribute = 'shop_name';

    public static function getNavigationBadge(): ?string
    {
        $n = SellerProfile::where('status', SellerStatus::Pending)->count();

        return $n ? (string) $n : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false; // people apply from the website
    }

    public static function form(Schema $schema): Schema
    {
        return SellerProfileForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SellerProfileInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SellerProfilesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSellerProfiles::route('/'),
            'view' => ViewSellerProfile::route('/{record}'),
            'edit' => EditSellerProfile::route('/{record}/edit'),
        ];
    }
}
