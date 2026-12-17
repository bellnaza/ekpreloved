<?php

namespace App\Actions\Sellers;

use App\Enums\PayoutStatus;
use App\Enums\WalletType;
use App\Models\Payout;
use App\Notifications\PayoutProcessed;
use Illuminate\Support\Facades\DB;

/** Admin side of a payout. The money left the wallet when it was requested. */
final class ResolvePayout
{
    public function paid(Payout $payout, string $reference, ?string $proofPath = null): void
    {
        DB::transaction(function () use ($payout, $reference, $proofPath) {
            $p = Payout::whereKey($payout->id)->lockForUpdate()->first();
            if ($p->status !== PayoutStatus::Requested) {
                return;
            }
            $p->forceFill(['status' => PayoutStatus::Paid, 'reference_no' => $reference, 'proof_path' => $proofPath, 'processed_by' => auth()->id(), 'processed_at' => now()])->save();
        });

        $payout->refresh()->seller->notify(new PayoutProcessed($payout));
    }

    public function reject(Payout $payout, string $note): void
    {
        DB::transaction(function () use ($payout, $note) {
            $p = Payout::whereKey($payout->id)->lockForUpdate()->first();
            if ($p->status !== PayoutStatus::Requested) {
                return;
            }
            $p->forceFill(['status' => PayoutStatus::Rejected, 'note' => $note, 'processed_by' => auth()->id(), 'processed_at' => now()])->save();
            $p->seller->walletTransactions()->create([
                'type' => WalletType::Adjustment, 'amount' => $p->amount, 'payout_id' => $p->id, 'description' => 'Payout request returned: '.$note,
            ]);
        });

        $payout->refresh()->seller->notify(new PayoutProcessed($payout));
    }
}
