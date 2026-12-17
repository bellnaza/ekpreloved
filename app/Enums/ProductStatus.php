<?php

namespace App\Enums;

enum ProductStatus: string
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
}
