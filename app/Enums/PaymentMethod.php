<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaymentMethod: string implements HasLabel
{
    case SecurePayFpx = 'securepay_fpx';
    case BankTransfer = 'bank_transfer';

    public function label(): string
    {
        return match ($this) {
            self::SecurePayFpx => 'FPX online banking',
            self::BankTransfer => 'Bank transfer',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }
}
