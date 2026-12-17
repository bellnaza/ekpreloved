<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum SellerOrderStatus: string implements HasColor, HasLabel
{
    case AwaitingPayment = 'awaiting_payment';
    case AwaitingShipment = 'awaiting_shipment';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Completed = 'completed';
    case Disputed = 'disputed';
    case Cancelled = 'cancelled';
    case Refunded = 'refunded';

    public function label(): string
    {
        return ucfirst(str_replace('_', ' ', $this->value));
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::AwaitingPayment => 'bg-chalk-light text-ink',
            self::AwaitingShipment => 'bg-brand-50 text-brand-dark',
            self::Shipped, self::Delivered => 'bg-sage-light text-ink',
            self::Completed => 'bg-brand text-white',
            self::Disputed => 'bg-danger/10 text-danger',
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
            self::AwaitingPayment => 'gray',
            self::AwaitingShipment => 'warning',
            self::Shipped => 'info',
            self::Delivered => 'success',
            self::Completed => 'success',
            self::Disputed => 'danger',
            self::Cancelled => 'gray',
            self::Refunded => 'danger',
        };
    }
}
