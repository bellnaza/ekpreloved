<?php

namespace App\Filament\Resources\Banners\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class BannersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('image_path')->label('')->disk('public')->imageHeight(48),
                TextColumn::make('title')->description(fn ($record) => $record->subtitle),
                TextColumn::make('starts_at')->label('From')->date('j M')->placeholder('Now'),
                TextColumn::make('ends_at')->label('Until')->date('j M')->placeholder('No end'),
                ToggleColumn::make('is_active')->label('On'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
