<?php

namespace App\Filament\Support;

use Filament\Forms\Components\TextInput;

/** "45.00" in the form ⇄ 4500 sen in the database. */
final class MoneyInput
{
    public static function make(string $name): TextInput
    {
        return TextInput::make($name)
            ->prefix('RM')
            ->numeric()
            ->minValue(0)
            ->step(0.01)
            ->formatStateUsing(fn ($state) => $state === null ? null : number_format($state / 100, 2, '.', ''))
            ->dehydrateStateUsing(fn ($state) => $state === null || $state === '' ? null : (int) round(((float) $state) * 100));
    }
}
