<?php

namespace App\Http\Controllers;

use App\Actions\Orders\CompleteSellerOrder;
use App\Enums\SellerOrderStatus;
use App\Models\Address;
use App\Models\Order;
use App\Models\SellerOrder;
use App\Models\User;
use App\Notifications\OrderDisputed;
use App\Support\Malaysia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('pages.account.index', [
            'user' => $user,
            'recentOrders' => $user->orders()->latest()->take(3)->get(),
            'savedCount' => $user->wishlist()->count(),
        ]);
    }

    public function orders(Request $request): View
    {
        return view('pages.account.orders', [
            'orders' => $request->user()->orders()->with('sellerOrders.items')->latest()->paginate(10),
        ]);
    }

    public function showOrder(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return view('pages.account.order', ['order' => $order->load('sellerOrders.items', 'sellerOrders.seller.sellerProfile')]);
    }

    public function received(Request $request, SellerOrder $sellerOrder, CompleteSellerOrder $complete): RedirectResponse
    {
        abort_unless($sellerOrder->order->user_id === $request->user()->id, 404);
        $complete->handle($sellerOrder);

        return back()->with('success', 'Thank you! Glad it arrived safely.');
    }

    public function dispute(Request $request, SellerOrder $sellerOrder): RedirectResponse
    {
        abort_unless($sellerOrder->order->user_id === $request->user()->id, 404);
        abort_unless(in_array($sellerOrder->status, [SellerOrderStatus::Shipped, SellerOrderStatus::Delivered], true), 403);

        $data = $request->validate(['reason' => ['required', 'string', 'min:10', 'max:1000']]);
        $sellerOrder->forceFill(['status' => SellerOrderStatus::Disputed, 'dispute_reason' => $data['reason'], 'auto_complete_at' => null])->save();
        Notification::send(User::where('is_admin', true)->get(), new OrderDisputed($sellerOrder));

        return back()->with('success', 'Thanks for telling us. We will contact you within 1 working day.');
    }

    public function addresses(Request $request): View
    {
        return view('pages.account.addresses', ['addresses' => $request->user()->addresses()->latest()->get(), 'states' => Malaysia::STATES]);
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^[0-9+\s-]{9,20}$/'],
            'line1' => ['required', 'string', 'max:150'],
            'line2' => ['nullable', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:80'],
            'postcode' => ['required', 'digits:5'],
            'state' => ['required', Rule::in(Malaysia::STATES)],
        ]);

        $user = $request->user();
        $user->addresses()->create($data + ['country' => 'Malaysia', 'is_default' => ! $user->addresses()->exists()]);

        return back()->with('success', 'Address saved.');
    }

    public function destroyAddress(Request $request, Address $address): RedirectResponse
    {
        abort_unless($address->user_id === $request->user()->id, 404);
        $address->delete();

        return back()->with('success', 'Address removed.');
    }

    public function profile(Request $request): View
    {
        return view('pages.account.profile', ['user' => $request->user()]);
    }
}
