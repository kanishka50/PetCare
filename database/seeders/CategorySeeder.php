<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Dog Food',
                'description' => 'Premium quality dog food including dry kibble, wet food, and treats for all breeds and ages.',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Cat Food',
                'description' => 'Nutritious cat food options including dry food, wet food, and specialty diets.',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Pet Accessories',
                'description' => 'Collars, leashes, beds, toys, and other essential accessories for your pets.',
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Pet Healthcare',
                'description' => 'Vitamins, supplements, flea treatments, and general healthcare products.',
                'display_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Grooming Supplies',
                'description' => 'Shampoos, brushes, nail clippers, and grooming tools for pet care.',
                'display_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Prescription Medicines',
                'description' => 'Veterinary prescribed medications. Requires valid prescription to purchase.',
                'display_order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Bird Supplies',
                'description' => 'Food, cages, toys, and accessories for pet birds.',
                'display_order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'Fish & Aquarium',
                'description' => 'Fish food, aquarium accessories, filters, and decorations.',
                'display_order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['name' => $category['name']],
                array_merge($category, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
