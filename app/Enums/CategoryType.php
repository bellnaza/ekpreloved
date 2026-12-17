<?php

namespace App\Enums;

/** Decides which product fields apply (size for clothing, dimensions for household). */
enum CategoryType: string
{
    case Clothing = 'clothing';
    case Household = 'household';
    case Other = 'other';
}
