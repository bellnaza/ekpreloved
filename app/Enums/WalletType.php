<?php

namespace App\Enums;

enum WalletType: string
{
    case SalePending = 'sale_pending';     // earning recorded at payment, not yet withdrawable
    case SaleReleased = 'sale_released';   // marker: pending earning became available
    case Payout = 'payout';                // money sent to seller (negative)
    case RefundReversal = 'refund_reversal';
    case Adjustment = 'adjustment';
}
