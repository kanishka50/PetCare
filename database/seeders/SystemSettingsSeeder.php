<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['setting_key' => 'shop_name', 'setting_value' => 'Pet Care Shop'],
            ['setting_key' => 'shop_address', 'setting_value' => 'Colombo, Sri Lanka'],
            ['setting_key' => 'shop_phone', 'setting_value' => '+94 11 234 5678'],
            ['setting_key' => 'shop_email', 'setting_value' => 'info@petcareshop.lk'],
            ['setting_key' => 'channeling_fee', 'setting_value' => '500.00'],
            ['setting_key' => 'advance_booking_days', 'setting_value' => '30'],
            ['setting_key' => 'cancellation_hours_limit', 'setting_value' => '24'],
            ['setting_key' => 'delivery_fee', 'setting_value' => '350.00'],
            ['setting_key' => 'prescription_validity_days', 'setting_value' => '30'],
            ['setting_key' => 'payment_gateway_mode', 'setting_value' => 'sandbox'],
            ['setting_key' => 'currency', 'setting_value' => 'LKR'],
        ];

        foreach ($settings as $setting) {
            DB::table('system_settings')->updateOrInsert(
                ['setting_key' => $setting['setting_key']],
                array_merge($setting, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
