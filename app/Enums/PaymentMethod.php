<?php

namespace App\Enums;

enum PaymentMethod: string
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
}
