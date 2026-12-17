<?php

namespace App\Http\Controllers;

use App\Enums\ProductStatus;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ProductController extends Controller
{
    public function show(Request $request, Product $product): View
    {
        // Shoppers only see published items; the seller and admins can preview their own drafts.
        $user = $request->user();
        $canPreview = $user && ($user->is_admin || $user->id === $product->seller_id);
        abort_unless(
            $canPreview || (in_array($product->status, ProductStatus::publiclyVisible(), true) && $product->published_at),
            404,
        );

        if (! $canPreview) {
            $product->increment('views_count');
        }

        $product->load(['images', 'brand', 'category.parent', 'seller.sellerProfile']);

        $related = Product::visible()->buyable()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->with(['images', 'brand'])
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('pages.product.show', [
            'product' => $product,
            'related' => $related,
            'inWishlist' => $user?->wishlist()->whereKey($product->id)->exists() ?? false,
        ]);
    }
}
