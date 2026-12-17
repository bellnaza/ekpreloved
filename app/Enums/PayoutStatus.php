<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PayoutStatus: string implements HasLabel, HasColor
{
    case Requested = 'requested';
    case Paid = 'paid';
    case Rejected = 'rejected';

    public function getLabel(): string
    {
        return str($this->name)->headline()->toString();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Requested => 'warning',
            self::Paid => 'success',
            self::Rejected => 'danger',
        };
    }
}
