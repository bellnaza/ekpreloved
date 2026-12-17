<?php

namespace App\Enums;

enum OrderStatus: string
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
}
