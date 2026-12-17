<?php

namespace App\Services;

use App\Enums\ProductStatus;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * One cart per shopper: logged-in users by user_id, guests by session id.
 * Items are unique preloved pieces, so there is no quantity — an item is in the cart or not.
 */
final class CartService
{
    private ?Cart $cart = null;

    public function cart(bool $create = false): ?Cart
    {
        if ($this->cart) {
            return $this->cart;
        }

        $user = auth()->user();
        // Guests: the cart id is kept inside the session data, which survives the
        // session-id regeneration that happens at login.
        $this->cart = $user
            ? Cart::where('user_id', $user->id)->first()
            : Cart::whereNull('user_id')->find(session('cart_id'));

        if (! $this->cart && $create) {
            $this->cart = Cart::create($user ? ['user_id' => $user->id] : ['session_id' => session()->getId()]);
            if (! $user) {
                session(['cart_id' => $this->cart->id]);
            }
        }

        return $this->cart;
    }

    /** @return Collection<int, CartItem> */
    public function items(): Collection
    {
        return $this->cart()?->items()->with(['product.images', 'product.brand', 'product.seller.sellerProfile'])->latest()->get() ?? collect();
    }

    public function count(): int
    {
        return $this->cart()?->items()->count() ?? 0;
    }

    public function has(Product $product): bool
    {
        return (bool) $this->cart()?->items()->where('product_id', $product->id)->exists();
    }

    /** @return string|null error message, or null when added */
    public function add(Product $product): ?string
    {
        if ($product->status !== ProductStatus::Active) {
            return $product->isSold() ? 'Sorry, this item has just been sold.' : 'This item is not available right now.';
        }

        if ($product->seller_id && ! $product->seller?->isApprovedSeller()) {
            return 'This item is not available right now.';
        }

        if (auth()->id() && $product->seller_id === auth()->id()) {
            return 'You can’t buy your own listing.';
        }

        $this->cart(create: true)->items()->firstOrCreate(
            ['product_id' => $product->id],
            ['added_price' => $product->price],
        );

        return null;
    }

    public function remove(Product|int $product): void
    {
        $this->cart()?->items()->where('product_id', $product instanceof Product ? $product->id : $product)->delete();
    }

    public function clear(): void
    {
        $this->cart()?->items()->delete();
    }

    /** Called after login: move the guest cart's items into the user's cart. */
    public function mergeGuestCart(User $user): void
    {
        $guest = Cart::whereNull('user_id')->find(session()->pull('cart_id'));
        if (! $guest) {
            return;
        }

        $userCart = Cart::firstOrCreate(['user_id' => $user->id]);
        foreach ($guest->items as $item) {
            $userCart->items()->firstOrCreate(['product_id' => $item->product_id], ['added_price' => $item->added_price]);
        }
        $guest->delete();
        $this->cart = null;
    }

    /** Cart items grouped by seller (null key = EK Preloved's own stock). */
    public function groupedBySeller(Collection $items): Collection
    {
        return $items->groupBy(fn (CartItem $i) => $i->product?->seller_id ?? 0);
    }
}
