<?php

namespace App\Filament\Resources\Products\Pages;

use App\Enums\ProductStatus;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Add item')];
    }

    public function getTabs(): array
    {
        $tab = fn (string $label, array $statuses) => Tab::make($label)
            ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', $statuses))
            ->badge(fn () => Product::whereIn('status', $statuses)->count() ?: null);

        return [
            'all' => Tab::make('All'),
            'review' => $tab('To review', [ProductStatus::PendingReview])->badgeColor('warning'),
            'live' => $tab('For sale', [ProductStatus::Active, ProductStatus::Reserved]),
            'sold' => $tab('Sold', [ProductStatus::Sold]),
            'hidden' => $tab('Hidden', [ProductStatus::Draft, ProductStatus::NeedsChanges, ProductStatus::Rejected, ProductStatus::Archived]),
        ];
    }
}
