<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // System Setup
            AdminUserSeeder::class,
            SystemSettingsSeeder::class,

            // Users (Staff, Vets, Customers)
            UserSeeder::class,

            // Vet Profiles and Configuration
            VeterinarianProfileSeeder::class,
            VetScheduleSeeder::class,

            // Product Catalog
            CategorySeeder::class,
            ProductSeeder::class,

            // Services
            ServiceTypeSeeder::class,
            VetServiceSeeder::class,

            // Customer Data
            PetSeeder::class,
        ]);
    }
}
