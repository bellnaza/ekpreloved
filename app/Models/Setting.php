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
        'marketplace_enabled' => false, // off: people sell their items to EK instead of listing them
        'bank_transfer_enabled' => false,
        'bank_details' => '',
        'contact_email' => 'hello@ekpreloved.com',
        'contact_whatsapp' => '',
        'instagram_url' => 'https://www.instagram.com/ekpreloved',
        'facebook_url' => 'https://www.facebook.com/ekpreloved',
        'tiktok_url' => 'https://www.tiktok.com/@ekpreloved',
        'threads_url' => 'https://www.threads.com/@ekpreloved',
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

        // A text setting that was saved empty stays empty (e.g. hiding the announcement bar);
        // only settings never saved fall back to their default.
        if (array_key_exists($key, $all) && $all[$key] === null && is_string(self::DEFAULTS[$key] ?? null)) {
            return '';
        }

        return $all[$key] ?? $default ?? (self::DEFAULTS[$key] ?? null);
    }

    /** Customers can open their own seller shop (marketplace). Off = "Sell to EK" mode. */
    public static function marketplaceOn(): bool
    {
        return (bool) static::get('marketplace_enabled');
    }

    /** Official social accounts for the footer and emails; an empty field falls back to the @ekpreloved default. */
    public static function socialLinks(): array
    {
        $links = [];
        foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'threads' => 'Threads'] as $key => $label) {
            $links[$key] = ['label' => $label, 'url' => static::get($key.'_url') ?: self::DEFAULTS[$key.'_url']];
        }

        return $links;
    }

    public static function put(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('settings');
    }
}
