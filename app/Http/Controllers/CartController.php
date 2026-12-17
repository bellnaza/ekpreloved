<?php

namespace App\Http\Controllers;

use App\Enums\ProductStatus;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

final class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index(): View
    {
        $items = $this->cart->items();

        return view('pages.cart.index', [
            'groups' => $this->cart->groupedBySeller($items),
            'available' => $items->filter(fn ($i) => $i->product?->status === ProductStatus::Active),
            'unavailableCount' => $items->reject(fn ($i) => $i->product?->status === ProductStatus::Active)->count(),
        ]);
    }

    public function add(Product $product): RedirectResponse
    {
        $error = $this->cart->add($product);

        return $error
            ? back()->with('error', $error)
            : back()->with('success', 'Added to your cart.')->with('cart_added', true);
    }

    public function remove(Product $product): RedirectResponse
    {
        $this->cart->remove($product);

        return back()->with('success', 'Removed from your cart.');
    }
}
