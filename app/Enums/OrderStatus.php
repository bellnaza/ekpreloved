<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum OrderStatus: string implements HasColor, HasLabel
{
    case PendingPayment = 'pending_payment';
    case Paid = 'paid';
    case Processing = 'processing';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::PendingPayment => 'Awaiting payment',
            default => ucfirst(str_replace('_', ' ', $this->value)),
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::PendingPayment => 'bg-chalk-light text-ink',
            self::Paid, self::Processing => 'bg-brand-50 text-brand-dark',
            self::Shipped, self::Delivered => 'bg-sage-light text-ink',
            self::Completed => 'bg-brand text-white',
            self::Cancelled, self::Refunded => 'bg-ink/10 text-ink-muted',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::PendingPayment => 'gray',
            self::Paid => 'info',
            self::Processing => 'info',
            self::Shipped => 'warning',
            self::Delivered => 'success',
            self::Completed => 'success',
            self::Cancelled => 'gray',
            self::Refunded => 'danger',
        };
    }
}
