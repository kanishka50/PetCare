<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');

        $products = [
            // Dog Food
            [
                'category' => 'Dog Food',
                'name' => 'Royal Canin Adult Dog Food 10kg',
                'description' => 'Complete nutrition for adult dogs. Contains balanced nutrients for healthy skin, coat, and digestion. Suitable for dogs aged 1-7 years.',
                'price' => 12500.00,
                'stock_quantity' => 50,
                'low_stock_threshold' => 10,
                'prescription_required' => false,
            ],
            [
                'category' => 'Dog Food',
                'name' => 'Pedigree Puppy Chicken & Milk 3kg',
                'description' => 'Specially formulated for puppies with DHA for brain development. Rich in chicken and milk for growing puppies.',
                'price' => 3200.00,
                'stock_quantity' => 75,
                'low_stock_threshold' => 15,
                'prescription_required' => false,
            ],
            [
                'category' => 'Dog Food',
                'name' => 'Drools Focus Adult Super Premium 12kg',
                'description' => 'Super premium dog food with real chicken. High protein content for active dogs.',
                'price' => 8900.00,
                'stock_quantity' => 40,
                'low_stock_threshold' => 8,
                'prescription_required' => false,
            ],
            [
                'category' => 'Dog Food',
                'name' => 'Cesar Wet Dog Food Variety Pack',
                'description' => 'Gourmet wet food in convenient trays. Pack of 12 assorted flavors.',
                'price' => 4500.00,
                'stock_quantity' => 60,
                'low_stock_threshold' => 12,
                'prescription_required' => false,
            ],

            // Cat Food
            [
                'category' => 'Cat Food',
                'name' => 'Whiskas Adult Ocean Fish 7kg',
                'description' => 'Delicious ocean fish flavored cat food. Complete and balanced nutrition for adult cats.',
                'price' => 6800.00,
                'stock_quantity' => 55,
                'low_stock_threshold' => 10,
                'prescription_required' => false,
            ],
            [
                'category' => 'Cat Food',
                'name' => 'Royal Canin Kitten Food 2kg',
                'description' => 'Tailored nutrition for kittens up to 12 months. Supports immune system development.',
                'price' => 4200.00,
                'stock_quantity' => 45,
                'low_stock_threshold' => 10,
                'prescription_required' => false,
            ],
            [
                'category' => 'Cat Food',
                'name' => 'Me-O Persian Cat Food 7kg',
                'description' => 'Specially designed for Persian cats. Helps prevent hairballs and supports skin health.',
                'price' => 5500.00,
                'stock_quantity' => 35,
                'low_stock_threshold' => 8,
                'prescription_required' => false,
            ],
            [
                'category' => 'Cat Food',
                'name' => 'Fancy Feast Wet Cat Food 24 Pack',
                'description' => 'Premium wet cat food in gravy. Assorted gourmet flavors.',
                'price' => 7200.00,
                'stock_quantity' => 40,
                'low_stock_threshold' => 10,
                'prescription_required' => false,
            ],

            // Pet Accessories
            [
                'category' => 'Pet Accessories',
                'name' => 'Adjustable Dog Collar with LED Light',
                'description' => 'Reflective collar with LED light for night visibility. USB rechargeable. Available in multiple sizes.',
                'price' => 1800.00,
                'stock_quantity' => 100,
                'low_stock_threshold' => 20,
                'prescription_required' => false,
            ],
            [
                'category' => 'Pet Accessories',
                'name' => 'Premium Dog Bed - Large',
                'description' => 'Orthopedic memory foam dog bed. Waterproof cover, machine washable. Size: 90x70cm.',
                'price' => 8500.00,
                'stock_quantity' => 25,
                'low_stock_threshold' => 5,
                'prescription_required' => false,
            ],
            [
                'category' => 'Pet Accessories',
                'name' => 'Cat Scratching Post with Toy',
                'description' => 'Multi-level cat scratching post with hanging toy. Height: 60cm. Sisal wrapped.',
                'price' => 4500.00,
                'stock_quantity' => 30,
                'low_stock_threshold' => 6,
                'prescription_required' => false,
            ],
            [
                'category' => 'Pet Accessories',
                'name' => 'Retractable Dog Leash 5m',
                'description' => 'Heavy-duty retractable leash with comfort grip. Suitable for dogs up to 30kg.',
                'price' => 2200.00,
                'stock_quantity' => 80,
                'low_stock_threshold' => 15,
                'prescription_required' => false,
            ],

            // Pet Healthcare
            [
                'category' => 'Pet Healthcare',
                'name' => 'Frontline Plus Flea Treatment - Dogs',
                'description' => 'Monthly flea and tick treatment for dogs. Pack of 3 pipettes. For dogs 10-20kg.',
                'price' => 3500.00,
                'stock_quantity' => 60,
                'low_stock_threshold' => 12,
                'prescription_required' => false,
            ],
            [
                'category' => 'Pet Healthcare',
                'name' => 'Pet Multivitamin Supplements',
                'description' => 'Daily vitamin supplements for dogs and cats. Supports overall health. 120 tablets.',
                'price' => 2800.00,
                'stock_quantity' => 45,
                'low_stock_threshold' => 10,
                'prescription_required' => false,
            ],
            [
                'category' => 'Pet Healthcare',
                'name' => 'Wound Care Spray for Pets',
                'description' => 'Antiseptic spray for minor cuts and wounds. Safe if licked. 100ml bottle.',
                'price' => 1500.00,
                'stock_quantity' => 70,
                'low_stock_threshold' => 15,
                'prescription_required' => false,
            ],

            // Grooming Supplies
            [
                'category' => 'Grooming Supplies',
                'name' => 'Pet Grooming Brush Set',
                'description' => 'Complete grooming set with slicker brush, comb, and nail clipper. Suitable for all coat types.',
                'price' => 2500.00,
                'stock_quantity' => 55,
                'low_stock_threshold' => 10,
                'prescription_required' => false,
            ],
            [
                'category' => 'Grooming Supplies',
                'name' => 'Oatmeal Dog Shampoo 500ml',
                'description' => 'Gentle oatmeal shampoo for sensitive skin. Moisturizing formula. Paraben-free.',
                'price' => 1200.00,
                'stock_quantity' => 80,
                'low_stock_threshold' => 15,
                'prescription_required' => false,
            ],
            [
                'category' => 'Grooming Supplies',
                'name' => 'Professional Pet Hair Dryer',
                'description' => 'Low noise pet hair dryer with adjustable temperature. 2000W power.',
                'price' => 12000.00,
                'stock_quantity' => 15,
                'low_stock_threshold' => 3,
                'prescription_required' => false,
            ],

            // Prescription Medicines
            [
                'category' => 'Prescription Medicines',
                'name' => 'Amoxicillin 250mg Tablets (30)',
                'description' => 'Antibiotic for bacterial infections in pets. Requires veterinary prescription.',
                'price' => 1800.00,
                'stock_quantity' => 40,
                'low_stock_threshold' => 10,
                'prescription_required' => true,
            ],
            [
                'category' => 'Prescription Medicines',
                'name' => 'Metacam Oral Suspension 50ml',
                'description' => 'Anti-inflammatory pain relief for dogs. Requires veterinary prescription.',
                'price' => 3200.00,
                'stock_quantity' => 25,
                'low_stock_threshold' => 5,
                'prescription_required' => true,
            ],
            [
                'category' => 'Prescription Medicines',
                'name' => 'Apoquel 16mg Tablets (30)',
                'description' => 'Treatment for allergic dermatitis in dogs. Requires veterinary prescription.',
                'price' => 8500.00,
                'stock_quantity' => 20,
                'low_stock_threshold' => 5,
                'prescription_required' => true,
            ],
            [
                'category' => 'Prescription Medicines',
                'name' => 'Vetmedin 5mg Capsules (50)',
                'description' => 'Heart medication for dogs with congestive heart failure. Requires veterinary prescription.',
                'price' => 12000.00,
                'stock_quantity' => 15,
                'low_stock_threshold' => 3,
                'prescription_required' => true,
            ],

            // Bird Supplies
            [
                'category' => 'Bird Supplies',
                'name' => 'Premium Bird Seed Mix 2kg',
                'description' => 'Nutritious seed mix for parrots and parakeets. Contains sunflower, millet, and safflower.',
                'price' => 1500.00,
                'stock_quantity' => 50,
                'low_stock_threshold' => 10,
                'prescription_required' => false,
            ],
            [
                'category' => 'Bird Supplies',
                'name' => 'Bird Cage Large - Chrome',
                'description' => 'Spacious bird cage with removable tray. Size: 60x40x80cm. Includes perches and feeders.',
                'price' => 15000.00,
                'stock_quantity' => 12,
                'low_stock_threshold' => 3,
                'prescription_required' => false,
            ],

            // Fish & Aquarium
            [
                'category' => 'Fish & Aquarium',
                'name' => 'Tropical Fish Flakes 100g',
                'description' => 'Premium flake food for tropical fish. Enhanced color formula.',
                'price' => 800.00,
                'stock_quantity' => 90,
                'low_stock_threshold' => 20,
                'prescription_required' => false,
            ],
            [
                'category' => 'Fish & Aquarium',
                'name' => 'Aquarium Filter - 50 Gallon',
                'description' => 'Powerful external filter for aquariums up to 50 gallons. Silent operation.',
                'price' => 6500.00,
                'stock_quantity' => 20,
                'low_stock_threshold' => 4,
                'prescription_required' => false,
            ],
        ];

        foreach ($products as $product) {
            $categoryId = $categories[$product['category']] ?? null;

            if ($categoryId) {
                DB::table('products')->updateOrInsert(
                    ['name' => $product['name']],
                    [
                        'category_id' => $categoryId,
                        'name' => $product['name'],
                        'description' => $product['description'],
                        'price' => $product['price'],
                        'stock_quantity' => $product['stock_quantity'],
                        'prescription_required' => $product['prescription_required'],
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}
