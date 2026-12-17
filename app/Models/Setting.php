<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Key/value site settings edited in the admin panel.
 * Read with Setting::get('commission_rate', 15).
 */
#[Fillable(['key', 'value'])]
class Setting extends Model
{
    public const DEFAULTS = [
        'commission_rate' => 15,            // percent
        'payout_minimum' => 5000,           // sen
        'free_shipping_threshold' => 15000, // sen, EK stock only
        'shipping_west_first_kg' => 800,    // sen
        'shipping_east_first_kg' => 1500,
        'shipping_extra_kg' => 300,
        'reservation_minutes' => 15,
        'auto_complete_days' => 3,
        'guest_checkout' => true,
        'bank_transfer_enabled' => false,
        'bank_details' => '',
        'contact_email' => 'hello@ekpreloved.com',
        'contact_whatsapp' => '',
        'instagram_url' => '',
        'facebook_url' => '',
        'tiktok_url' => '',
        'announcement' => 'Free shipping on orders above RM150 · West Malaysia',
        'pickup_state' => 'Selangor',
    ];

    protected function casts(): array
    {
        return ['value' => 'json'];
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = Cache::rememberForever('settings', fn () => static::query()->pluck('value', 'key')->all());

        return $all[$key] ?? $default ?? (self::DEFAULTS[$key] ?? null);
    }

    public static function put(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('settings');
    }
}
