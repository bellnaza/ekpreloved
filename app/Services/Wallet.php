<?php

namespace App\Services;

use App\Enums\WalletType;
use App\Models\User;

/**
 * Seller balances are never stored; they are sums over the append-only ledger.
 *  pending   = sales paid but not yet delivered/confirmed
 *  available = released sales − payouts − refunds after release ± adjustments
 */
final class Wallet
{
    public function pending(User $seller): int
    {
        return (int) $seller->walletTransactions()->reorder()->where('type', WalletType::SalePending)->sum('amount');
    }

    public function available(User $seller): int
    {
        return (int) $seller->walletTransactions()->reorder()->where('type', '!=', WalletType::SalePending)->sum('amount');
    }
}
