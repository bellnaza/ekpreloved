<?php

namespace App\Http\Controllers\Seller;

use App\Actions\Sellers\RequestPayout;
use App\Enums\WalletType;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\Wallet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class EarningsController extends Controller
{
    public function index(Request $request, Wallet $wallet): View
    {
        $user = $request->user();

        return view('pages.seller.earnings', [
            'profile' => $user->sellerProfile,
            'pending' => $wallet->pending($user),
            'available' => $wallet->available($user),
            'minimum' => (int) Setting::get('payout_minimum'),
            // Hide the internal "move from pending" rows; sellers see each sale once, then payouts.
            'transactions' => $user->walletTransactions()->where(fn ($q) => $q->where('type', '!=', WalletType::SalePending->value)->orWhere('amount', '>', 0))->paginate(20),
            'payouts' => $user->payouts()->take(5)->get(),
        ]);
    }

    public function payout(Request $request, RequestPayout $requestPayout): RedirectResponse
    {
        $requestPayout->handle($request->user());

        return back()->with('success', 'Payout requested. We usually transfer within 2 working days.');
    }
}
