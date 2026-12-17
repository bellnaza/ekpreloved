<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/** Decides which product fields apply (size for clothing, dimensions for household). */
enum CategoryType: string implements HasLabel
{
    case Clothing = 'clothing';
    case Household = 'household';
    case Other = 'other';

    public function getLabel(): string
    {
        return str($this->name)->headline()->toString();
    }
}
