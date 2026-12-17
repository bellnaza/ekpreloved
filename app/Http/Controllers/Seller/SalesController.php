<?php

namespace App\Http\Controllers\Seller;

use App\Actions\Orders\ShipSellerOrder;
use App\Enums\SellerOrderStatus;
use App\Filament\Resources\Orders\RelationManagers\ParcelsRelationManager;
use App\Http\Controllers\Controller;
use App\Models\SellerOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class SalesController extends Controller
{
    public function index(Request $request): View
    {
        return view('pages.seller.sales', [
            'sales' => $request->user()->sellerOrders()
                ->whereNotIn('status', [SellerOrderStatus::AwaitingPayment, SellerOrderStatus::Cancelled])
                ->with(['order', 'items'])
                ->orderByRaw("case when status = 'awaiting_shipment' then 0 else 1 end")
                ->latest()->paginate(15),
            'couriers' => ParcelsRelationManager::COURIERS,
        ]);
    }

    public function ship(Request $request, SellerOrder $sellerOrder, ShipSellerOrder $ship): RedirectResponse
    {
        abort_unless($sellerOrder->seller_id === $request->user()->id, 404);
        abort_unless(in_array($sellerOrder->status, [SellerOrderStatus::AwaitingShipment, SellerOrderStatus::Shipped], true), 403);

        $data = $request->validateWithBag('ship'.$sellerOrder->id, [
            'courier' => ['required', Rule::in(ParcelsRelationManager::COURIERS)],
            'tracking_no' => ['required', 'string', 'min:6', 'max:60'],
        ]);
        $ship->handle($sellerOrder, $data['courier'], $data['tracking_no']);

        return back()->with('success', 'Marked as shipped. The buyer has been emailed the tracking number.');
    }
}
