<?php

namespace App\Http\Controllers\Seller;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ListingController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        return view('pages.seller.listings', [
            'listings' => $request->user()->listings()->with('coverImage')
                ->when($status === 'live', fn ($q) => $q->whereIn('status', [ProductStatus::Active, ProductStatus::Reserved]))
                ->when($status === 'review', fn ($q) => $q->whereIn('status', [ProductStatus::PendingReview, ProductStatus::NeedsChanges, ProductStatus::Draft]))
                ->when($status === 'sold', fn ($q) => $q->where('status', ProductStatus::Sold))
                ->latest()->paginate(20)->withQueryString(),
            'status' => $status,
        ]);
    }

    /** Take an unsold listing off the shop. */
    public function withdraw(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->seller_id === $request->user()->id, 404);
        abort_if(in_array($product->status, [ProductStatus::Sold, ProductStatus::Reserved], true), 403, 'This item is sold or being paid for.');

        $product->forceFill(['status' => ProductStatus::Archived])->save();

        return back()->with('success', 'Listing removed from the shop.');
    }
}
