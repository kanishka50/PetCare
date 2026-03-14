<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed admin, pharmacy, and cashier staff users.
     */
    public function run(): void
    {
        $staffUsers = [
            [
                'name' => 'System Admin',
                'email' => 'admin@petcareshop.lk',
                'password' => Hash::make('password'),
                'phone' => '+94 11 234 5678',
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Pharmacy Staff',
                'email' => 'pharmacy@petcareshop.lk',
                'password' => Hash::make('password'),
                'phone' => '+94 11 234 5679',
                'role' => 'pharmacy',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Cashier Staff',
                'email' => 'cashier@petcareshop.lk',
                'password' => Hash::make('password'),
                'phone' => '+94 11 234 5680',
                'role' => 'cashier',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($staffUsers as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                array_merge($user, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }

        $this->command->info('Admin, Pharmacy & Cashier users created.');
    }
}
