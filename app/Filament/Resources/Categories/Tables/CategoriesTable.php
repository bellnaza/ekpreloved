<?php

namespace App\Filament\Resources\Categories\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('parent')->withCount('products'))
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('name')->searchable()->description(fn ($record) => $record->parent ? 'in '.$record->parent->name : 'Top level'),
                TextColumn::make('products_count')->label('Items'),
                ToggleColumn::make('is_active')->label('Visible'),
                ToggleColumn::make('is_featured')->label('Homepage'),
            ])
            ->filters([
                SelectFilter::make('parent')->relationship('parent', 'name')->label('Inside'),
            ])
            ->recordActions([EditAction::make()]);
    }
}
