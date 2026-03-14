<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed sample customer accounts for testing.
     */
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Dilshan Wickramasinghe',
                'email' => 'dilshan@example.com',
                'password' => Hash::make('password'),
                'phone' => '+94 77 123 4567',
                'address' => '34 Temple Road, Dehiwala',
                'role' => 'customer',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Sachini Ratnayake',
                'email' => 'sachini@example.com',
                'password' => Hash::make('password'),
                'phone' => '+94 77 234 5678',
                'address' => '67 School Lane, Mount Lavinia',
                'role' => 'customer',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Kasun Bandara',
                'email' => 'kasun@example.com',
                'password' => Hash::make('password'),
                'phone' => '+94 77 345 6789',
                'address' => '12 Station Road, Maharagama',
                'role' => 'customer',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Nimali Perera',
                'email' => 'nimali@example.com',
                'password' => Hash::make('password'),
                'phone' => '+94 77 456 7890',
                'address' => '45 Garden Street, Kotte',
                'role' => 'customer',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($customers as $customer) {
            DB::table('users')->updateOrInsert(
                ['email' => $customer['email']],
                array_merge($customer, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }

        $this->command->info('4 customer accounts created.');
    }
}
