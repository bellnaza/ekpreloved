<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

final class OrderStatusController extends Controller
{
    /** Signed link: anyone holding it (buyer, from email) can see this one order. */
    public function __invoke(Order $order): View
    {
        return view('pages.order.status', ['order' => $order->load('sellerOrders.items', 'sellerOrders.seller.sellerProfile')]);
    }
}
