<?php

namespace App\Filament\Resources\Products\Tables;

use App\Enums\Condition;
use App\Enums\ProductStatus;
use App\Models\Product;
use App\Notifications\ListingReviewed;
use App\Support\Money;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['coverImage', 'category', 'seller']))
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('cover')
                    ->label('')
                    ->state(fn (Product $record) => $record->coverImage?->url())
                    ->imageSize(56)
                    ->extraImgAttributes(['class' => 'rounded-lg object-cover']),
                TextColumn::make('title')
                    ->searchable(['title', 'sku'])
                    ->description(fn (Product $record) => collect([$record->size, $record->category?->name])->filter()->implode(' · '))
                    ->wrap()
                    ->limit(50),
                TextColumn::make('price')->formatStateUsing(fn ($state) => Money::format($state))->sortable(),
                TextColumn::make('condition')->badge()->color('gray')->toggleable(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('seller.name')->label('Seller')->placeholder('EK Preloved')->toggleable(),
                IconColumn::make('is_featured')->label('Pick')->boolean()->toggleable(),
                TextColumn::make('views_count')->label('Views')->numeric()->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->label('Added')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(ProductStatus::class)->multiple(),
                SelectFilter::make('category')->relationship('category', 'name')->searchable()->preload(),
                SelectFilter::make('condition')->options(Condition::class),
                TernaryFilter::make('seller_id')->label('Owner')->nullable()
                    ->trueLabel('Sellers’ items')->falseLabel('EK Preloved stock'),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn (Product $record) => in_array($record->status, [ProductStatus::PendingReview, ProductStatus::NeedsChanges], true))
                    ->requiresConfirmation()
                    ->action(fn (Product $record) => self::review($record, ProductStatus::Active)),
                Action::make('needsChanges')
                    ->label('Ask for changes')
                    ->icon('heroicon-o-pencil-square')
                    ->color('warning')
                    ->visible(fn (Product $record) => $record->status === ProductStatus::PendingReview)
                    ->schema([Textarea::make('note')->label('What should the seller fix?')->required()])
                    ->action(fn (Product $record, array $data) => self::review($record, ProductStatus::NeedsChanges, $data['note'])),
                Action::make('reject')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->visible(fn (Product $record) => $record->status === ProductStatus::PendingReview)
                    ->schema([Textarea::make('note')->label('Reason (sent to the seller)')->required()])
                    ->action(fn (Product $record, array $data) => self::review($record, ProductStatus::Rejected, $data['note'])),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('feature')->label("Add to Eleana's picks")->icon('heroicon-o-star')
                        ->action(fn (Collection $records) => $records->each->update(['is_featured' => true])),
                    BulkAction::make('unfeature')->label("Remove from picks")->icon('heroicon-o-star')
                        ->action(fn (Collection $records) => $records->each->update(['is_featured' => false])),
                    BulkAction::make('archive')->label('Archive (hide)')->icon('heroicon-o-archive-box')->requiresConfirmation()
                        ->action(fn (Collection $records) => $records->each->update(['status' => ProductStatus::Archived])),
                ]),
            ]);
    }

    public static function review(Product $product, ProductStatus $status, ?string $note = null): void
    {
        $product->forceFill([
            'status' => $status,
            'review_note' => $note,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'published_at' => $status === ProductStatus::Active ? ($product->published_at ?? now()) : $product->published_at,
        ])->save();

        $product->seller?->notify(new ListingReviewed($product));
    }
}
