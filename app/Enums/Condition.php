<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum Condition: string implements HasLabel
{
    case NewWithTags = 'new_with_tags';
    case LikeNew = 'like_new';
    case Good = 'good';
    case Fair = 'fair';

    public function label(): string
    {
        return match ($this) {
            self::NewWithTags => 'New with tags',
            self::LikeNew => 'Like new',
            self::Good => 'Good',
            self::Fair => 'Fair',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::NewWithTags => 'Never worn or used, tags still attached.',
            self::LikeNew => 'Used once or twice, no flaws.',
            self::Good => 'Light signs of use, nothing damaged.',
            self::Fair => 'Visible wear or small flaws, described in the listing.',
        };
    }

    /** Tailwind classes for the condition badge (ink text on light tints passes AA). */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::NewWithTags => 'bg-brand text-white',
            self::LikeNew => 'bg-brand-50 text-brand-dark',
            self::Good => 'bg-sage-light text-ink',
            self::Fair => 'bg-chalk-light text-ink',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }
}
