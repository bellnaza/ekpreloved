<?php

namespace App\Support;

/**
 * Prices are stored as integer sen (RM 25.00 = 2500). This is the one place
 * that turns sen into text a shopper reads, so every price looks the same.
 */
final class Money
{
    public static function format(?int $sen): string
    {
        if ($sen === null) {
            return '';
        }

        // Always two decimals with a space: "RM 45.00", "RM 1,250.50" (owner's choice).
        return 'RM '.number_format($sen / 100, 2);
    }
}
