<?php

namespace App\Actions\Sellers;

use App\Enums\PayoutStatus;
use App\Enums\WalletType;
use App\Models\Payout;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\PayoutRequested;
use App\Services\Wallet;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

/**
 * Seller asks for their available balance. The amount leaves the wallet now
 * (so it can't be requested twice); if the admin rejects, it is added back.
 */
final class RequestPayout
{
    public function __construct(private Wallet $wallet) {}

    public function handle(User $seller): Payout
    {
        $payout = DB::transaction(function () use ($seller): Payout {
            User::whereKey($seller->id)->lockForUpdate()->first(); // one request at a time per seller

            $amount = $this->wallet->available($seller);
            $minimum = (int) Setting::get('payout_minimum');
            if ($amount < $minimum) {
                throw ValidationException::withMessages(['payout' => 'You can withdraw once you have at least '.Money::format($minimum).' available.']);
            }
            if (Payout::where('seller_id', $seller->id)->where('status', PayoutStatus::Requested)->exists()) {
                throw ValidationException::withMessages(['payout' => 'You already have a payout on its way. Please wait for it to be paid first.']);
            }

            $profile = $seller->sellerProfile;
            $payout = Payout::create([
                'seller_id' => $seller->id,
                'amount' => $amount,
                'status' => PayoutStatus::Requested,
                'bank_details' => ['bank_name' => $profile->bank_name, 'account_name' => $profile->bank_account_name, 'account_no' => $profile->bank_account_no],
            ]);
            $seller->walletTransactions()->create([
                'type' => WalletType::Payout, 'amount' => -$amount, 'payout_id' => $payout->id, 'description' => 'Payout request #'.$payout->id,
            ]);

            return $payout;
        });

        Notification::send(User::where('is_admin', true)->get(), new PayoutRequested($payout));

        return $payout;
    }
}
