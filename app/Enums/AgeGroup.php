<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum AgeGroup: string implements HasLabel
{
    case Women = 'women';
    case Men = 'men';
    case Unisex = 'unisex';
    case Baby = 'baby';
    case Girls = 'girls';
    case Boys = 'boys';
    case Kids = 'kids';
    case None = 'none';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function getLabel(): string
    {
        return $this->label();
    }
}
