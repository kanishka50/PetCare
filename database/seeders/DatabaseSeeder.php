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
            // 1. System Configuration
            SystemSettingsSeeder::class,

            // 2. Staff Users (Admin, Pharmacy, Cashier)
            AdminUserSeeder::class,

            // 3. Customer Accounts
            UserSeeder::class,

            // 4. Vets, Services, Vet Profiles, Schedules & Assignments
            VetsAndServicesSeeder::class,

            // 5. Product Catalog (Categories, Brands, Products, Variants, Images)
            SampleDataSeeder::class,
            AdditionalProductImagesSeeder::class,

            // 6. Medicine Catalog (Categories, Medicines, Variants)
            MedicineSeeder::class,

            // 7. Customer Pets
            PetSeeder::class,
        ]);
    }
}
