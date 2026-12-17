<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ProductStatus: string implements HasLabel, HasColor
{
    case Draft = 'draft';
    case PendingReview = 'pending_review';
    case NeedsChanges = 'needs_changes';
    case Active = 'active';
    case Reserved = 'reserved';
    case Sold = 'sold';
    case Rejected = 'rejected';
    case Archived = 'archived';

    public function label(): string
    {
        return str($this->value)->replace('_', ' ')->title()->toString();
    }

    /** Statuses a shopper may see in the shop (sold items stay visible, marked "Sold"). */
    public static function publiclyVisible(): array
    {
        return [self::Active, self::Reserved, self::Sold];
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::PendingReview => 'warning',
            self::NeedsChanges => 'warning',
            self::Active => 'success',
            self::Reserved => 'info',
            self::Sold => 'primary',
            self::Rejected => 'danger',
            self::Archived => 'gray',
        };
    }
}
