<?php

namespace App\Services;

use App\Models\Setting;
use App\Support\Malaysia;

/**
 * Flat-rate shipping per parcel (one parcel per seller), docs/BACKEND.md §4.6:
 * first kg by zone + extra per additional kg. East Malaysia = Sabah, Sarawak, Labuan.
 */
final class ShippingCalculator
{
    /**
     * @param  int  $weightGrams  total parcel weight
     * @param  int  $subtotal  parcel subtotal in sen (for free shipping on EK stock)
     * @param  bool  $storeOwned  free-shipping promo applies only to EK Preloved's own stock
     */
    public function quote(int $weightGrams, string $destinationState, int $subtotal = 0, bool $storeOwned = false): int
    {
        $east = Malaysia::isEast($destinationState);

        $threshold = (int) Setting::get('free_shipping_threshold');
        if ($storeOwned && ! $east && $threshold > 0 && $subtotal >= $threshold) {
            return 0;
        }

        $first = (int) Setting::get($east ? 'shipping_east_first_kg' : 'shipping_west_first_kg');
        $extraKg = max(0, (int) ceil(max($weightGrams, 1) / 1000) - 1);

        return $first + $extraKg * (int) Setting::get('shipping_extra_kg');
    }
}
