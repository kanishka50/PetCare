<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@petcareshop.lk'],
            [
                'name' => 'System Admin',
                'email' => 'admin@petcareshop.lk',
                'password' => Hash::make('password'),
                'phone' => '+94 11 234 5678',
                'role' => 'admin',
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
