<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Staff Members
        $staffMembers = [
            [
                'name' => 'Nimal Perera',
                'email' => 'staff1@petcareshop.lk',
                'phone' => '+94 77 123 4567',
                'address' => '45 Galle Road, Colombo 03',
                'role' => 'staff',
            ],
            [
                'name' => 'Kamani Silva',
                'email' => 'staff2@petcareshop.lk',
                'phone' => '+94 77 234 5678',
                'address' => '78 Main Street, Nugegoda',
                'role' => 'staff',
            ],
        ];

        // Veterinarians
        $veterinarians = [
            [
                'name' => 'Dr. Saman Kumara',
                'email' => 'dr.saman@petcareshop.lk',
                'phone' => '+94 77 345 6789',
                'address' => '123 Hospital Road, Colombo 08',
                'role' => 'vet',
            ],
            [
                'name' => 'Dr. Anjali Fernando',
                'email' => 'dr.anjali@petcareshop.lk',
                'phone' => '+94 77 456 7890',
                'address' => '56 Park Avenue, Colombo 05',
                'role' => 'vet',
            ],
            [
                'name' => 'Dr. Ravi Jayawardena',
                'email' => 'dr.ravi@petcareshop.lk',
                'phone' => '+94 77 567 8901',
                'address' => '89 Lake Road, Battaramulla',
                'role' => 'vet',
            ],
        ];

        // Sample Customers
        $customers = [
            [
                'name' => 'Dilshan Wickramasinghe',
                'email' => 'dilshan@example.com',
                'phone' => '+94 77 678 9012',
                'address' => '34 Temple Road, Dehiwala',
                'role' => 'customer',
            ],
            [
                'name' => 'Sachini Ratnayake',
                'email' => 'sachini@example.com',
                'phone' => '+94 77 789 0123',
                'address' => '67 School Lane, Mount Lavinia',
                'role' => 'customer',
            ],
            [
                'name' => 'Kasun Bandara',
                'email' => 'kasun@example.com',
                'phone' => '+94 77 890 1234',
                'address' => '12 Station Road, Maharagama',
                'role' => 'customer',
            ],
            [
                'name' => 'Nimali Perera',
                'email' => 'nimali@example.com',
                'phone' => '+94 77 901 2345',
                'address' => '45 Garden Street, Kotte',
                'role' => 'customer',
            ],
        ];

        // Insert all users
        $allUsers = array_merge($staffMembers, $veterinarians, $customers);

        foreach ($allUsers as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                array_merge($user, [
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
