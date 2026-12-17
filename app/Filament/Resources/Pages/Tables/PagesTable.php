<?php

namespace App\Filament\Resources\Pages\Tables;

use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable(),
                TextColumn::make('slug')->label('Address')->prefix('/page/'),
                IconColumn::make('is_published')->label('Live')->boolean(),
                TextColumn::make('updated_at')->label('Edited')->since(),
            ])
            ->recordActions([
                Action::make('open')->icon('heroicon-o-arrow-top-right-on-square')->color('gray')
                    ->url(fn ($record) => route('page.show', $record->slug), shouldOpenInNewTab: true),
                EditAction::make(),
            ]);
    }
}
