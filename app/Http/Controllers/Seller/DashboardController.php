<?php

namespace App\Http\Controllers\Seller;

use App\Enums\ProductStatus;
use App\Enums\SellerOrderStatus;
use App\Http\Controllers\Controller;
use App\Services\Wallet;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function __invoke(Request $request, Wallet $wallet): View
    {
        $user = $request->user();

        return view('pages.seller.dashboard', [
            'profile' => $user->sellerProfile,
            'pending' => $wallet->pending($user),
            'available' => $wallet->available($user),
            'toShip' => $user->sellerOrders()->where('status', SellerOrderStatus::AwaitingShipment)->with('order', 'items')->oldest()->get(),
            'counts' => $user->listings()->reorder()->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
            'needsChanges' => $user->listings()->where('status', ProductStatus::NeedsChanges)->count(),
        ]);
    }
}
