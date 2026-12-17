<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        return view('pages.account.wishlist', [
            'products' => $request->user()->wishlist()->with(['images', 'brand'])->latest('wishlists.created_at')->get(),
        ]);
    }

    public function toggle(Request $request, Product $product): RedirectResponse
    {
        $result = $request->user()->wishlist()->toggle($product->id);

        return back()->with('success', $result['attached'] ? 'Saved to your favourites.' : 'Removed from your favourites.');
    }
}
