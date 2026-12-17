<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ProductStatus;
use App\Enums\SellerOrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\ShippingCalculator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Turns the cart into an order. Preloved items are one of a kind, so the
 * products are locked (SELECT … FOR UPDATE) to stop two buyers checking out
 * the same piece at the same moment. Totals are always recalculated here —
 * nothing price-related is trusted from the browser.
 */
final class PlaceOrder
{
    public function __construct(private ShippingCalculator $shipping) {}

    /**
     * @param  array<int>  $productIds
     * @param  array{name:string,email:string,phone:string,address:array,note?:?string}  $contact
     */
    public function handle(array $productIds, array $contact, PaymentMethod $method, ?User $user): Order
    {
        return DB::transaction(function () use ($productIds, $contact, $method, $user): Order {
            $products = Product::whereKey($productIds)->lockForUpdate()->get();

            $unavailable = $products->filter(fn (Product $p) => $p->status !== ProductStatus::Active
                || ($p->seller_id && ! $p->seller?->isApprovedSeller()));
            if ($products->isEmpty() || $unavailable->isNotEmpty() || $products->count() !== count(array_unique($productIds))) {
                throw ValidationException::withMessages([
                    'cart' => $unavailable->isNotEmpty()
                        ? 'Sorry — '.$unavailable->pluck('title')->implode(', ').' was just bought by someone else. Please review your cart.'
                        : 'Your cart has changed. Please review it and try again.',
                ]);
            }

            $minutes = $method === PaymentMethod::BankTransfer ? 24 * 60 : (int) Setting::get('reservation_minutes');
            $state = $contact['address']['state'];
            $globalRate = (float) Setting::get('commission_rate');

            $groups = $products->groupBy(fn (Product $p) => $p->seller_id ?? 0);
            $plans = $groups->map(function ($items, $sellerId) use ($state, $globalRate) {
                $subtotal = $items->sum('price');
                $storeOwned = (int) $sellerId === 0;
                $rate = $storeOwned ? 0.0 : (float) ($items->first()->seller?->sellerProfile?->commission_rate ?? $globalRate);

                return [
                    'seller_id' => $storeOwned ? null : (int) $sellerId,
                    'items' => $items,
                    'subtotal' => $subtotal,
                    'shipping' => $this->shipping->quote($items->sum('weight_grams'), $state, $subtotal, $storeOwned),
                    'rate' => $rate,
                ];
            });

            $subtotal = $plans->sum('subtotal');
            $shippingTotal = $plans->sum('shipping');

            $order = Order::create([
                'order_no' => 'TMP-'.bin2hex(random_bytes(6)),
                'user_id' => $user?->id,
                'name' => $contact['name'],
                'email' => $contact['email'],
                'phone' => $contact['phone'],
                'shipping_address' => $contact['address'],
                'status' => OrderStatus::PendingPayment,
                'subtotal' => $subtotal,
                'shipping_total' => $shippingTotal,
                'grand_total' => $subtotal + $shippingTotal,
                'payment_method' => $method,
                'payment_status' => PaymentStatus::Pending,
                'expires_at' => now()->addMinutes($minutes),
                'customer_note' => $contact['note'] ?? null,
            ]);
            $order->update(['order_no' => 'EK'.now()->format('ym').'-'.str_pad((string) $order->id, 4, '0', STR_PAD_LEFT)]);

            foreach ($plans as $plan) {
                $commission = (int) $plan['items']->sum(fn (Product $p) => round($p->price * $plan['rate'] / 100));
                $sellerOrder = $order->sellerOrders()->create([
                    'seller_id' => $plan['seller_id'],
                    'status' => SellerOrderStatus::AwaitingPayment,
                    'subtotal' => $plan['subtotal'],
                    'shipping_fee' => $plan['shipping'],
                    'commission_amount' => $commission,
                    // The seller pays the courier, so they receive the shipping fee too.
                    'seller_earning' => $plan['seller_id'] ? $plan['subtotal'] - $commission + $plan['shipping'] : 0,
                ]);

                foreach ($plan['items'] as $product) {
                    $sellerOrder->items()->create([
                        'product_id' => $product->id,
                        'title' => $product->title,
                        'sku' => $product->sku,
                        'size' => $product->size,
                        'condition' => $product->condition,
                        'image_path' => $product->images()->value('path'),
                        'price' => $product->price,
                        'commission_rate' => $plan['rate'],
                    ]);
                }
            }

            Product::whereKey($products->modelKeys())->update([
                'status' => ProductStatus::Reserved,
                'reserved_until' => $order->expires_at,
            ]);

            return $order->refresh();
        });
    }
}
