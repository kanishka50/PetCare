<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SystemSetting extends Model
{
    protected $fillable = [
        'setting_key',
        'setting_value',
    ];

    // Get a setting value by key
    public static function getValue(string $key, $default = null)
    {
        return Cache::remember("setting_{$key}", 3600, function () use ($key, $default) {
            $setting = self::where('setting_key', $key)->first();
            return $setting ? $setting->setting_value : $default;
        });
    }

    // Set a setting value
    public static function setValue(string $key, $value): void
    {
        self::updateOrCreate(
            ['setting_key' => $key],
            ['setting_value' => $value]
        );

        Cache::forget("setting_{$key}");
    }

    // Get multiple settings at once
    public static function getMany(array $keys): array
    {
        $settings = self::whereIn('setting_key', $keys)->pluck('setting_value', 'setting_key')->toArray();

        $result = [];
        foreach ($keys as $key) {
            $result[$key] = $settings[$key] ?? null;
        }

        return $result;
    }

    // Helper methods for common settings
    public static function getShopName(): string
    {
        return self::getValue('shop_name', 'Pet Care Shop');
    }

    public static function getChannelingFee(): float
    {
        return (float) self::getValue('channeling_fee', 500.00);
    }

    public static function getDeliveryFee(): float
    {
        return (float) self::getValue('delivery_fee', 350.00);
    }

    public static function getAdvanceBookingDays(): int
    {
        return (int) self::getValue('advance_booking_days', 30);
    }

    public static function getCancellationHoursLimit(): int
    {
        return (int) self::getValue('cancellation_hours_limit', 24);
    }

    public static function getPrescriptionValidityDays(): int
    {
        return (int) self::getValue('prescription_validity_days', 30);
    }

    public static function getCurrency(): string
    {
        return self::getValue('currency', 'LKR');
    }
}
