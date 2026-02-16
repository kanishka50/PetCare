<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Categories
        $categories = [
            [
                'name' => 'Dog Food',
                'slug' => 'dog-food',
                'image' => 'categories/dog-food.jpg',
                'description' => 'Premium dog food and treats for all breeds and ages',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Cat Food',
                'slug' => 'cat-food',
                'image' => 'categories/cat-food.jpg',
                'description' => 'Quality cat food and treats for healthy felines',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Pet Toys',
                'slug' => 'pet-toys',
                'image' => 'categories/pet-toys.jpg',
                'description' => 'Fun and engaging toys for dogs and cats',
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Grooming Supplies',
                'slug' => 'grooming-supplies',
                'image' => 'categories/grooming-supplies.jpg',
                'description' => 'Shampoos, brushes, and grooming tools',
                'display_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Pet Accessories',
                'slug' => 'pet-accessories',
                'image' => 'categories/pet-accessories.jpg',
                'description' => 'Collars, leashes, beds, and bowls',
                'display_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Bird Supplies',
                'slug' => 'bird-supplies',
                'image' => 'categories/bird-supplies.jpg',
                'description' => 'Bird food, cages, and accessories',
                'display_order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Fish Supplies',
                'slug' => 'fish-supplies',
                'image' => 'categories/fish-supplies.jpg',
                'description' => 'Fish food, tanks, and aquarium accessories',
                'display_order' => 7,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        $this->command->info('Categories created successfully!');

        // Create Brands
        $brands = [
            [
                'name' => 'Pedigree',
                'slug' => 'pedigree',
                'logo' => 'brands/pedigree.jpg',
                'description' => 'Premium dog nutrition trusted by pet owners worldwide',
                'is_active' => true,
            ],
            [
                'name' => 'Whiskas',
                'slug' => 'whiskas',
                'logo' => 'brands/whiskas.jpg',
                'description' => 'Quality cat food brand with irresistible flavors',
                'is_active' => true,
            ],
            [
                'name' => 'Royal Canin',
                'slug' => 'royal-canin',
                'logo' => 'brands/royal-canin.jpg',
                'description' => 'Veterinary-recommended pet food for optimal health',
                'is_active' => true,
            ],
            [
                'name' => 'Purina',
                'slug' => 'purina',
                'logo' => 'brands/purina.jpg',
                'description' => 'Trusted pet nutrition backed by science',
                'is_active' => true,
            ],
            [
                'name' => "Hill's Science Diet",
                'slug' => 'hills-science-diet',
                'logo' => 'brands/hills-science-diet.jpg',
                'description' => 'Science-based nutrition for your pet',
                'is_active' => true,
            ],
            [
                'name' => 'KONG',
                'slug' => 'kong',
                'logo' => 'brands/kong.jpg',
                'description' => 'Durable and innovative pet toys',
                'is_active' => true,
            ],
            [
                'name' => 'Furminator',
                'slug' => 'furminator',
                'logo' => 'brands/furminator.jpg',
                'description' => 'Professional grooming tools for pets',
                'is_active' => true,
            ],
        ];

        foreach ($brands as $brandData) {
            Brand::create($brandData);
        }

        $this->command->info('Brands created successfully!');

        // Get category and brand IDs
        $dogFood = Category::where('slug', 'dog-food')->first();
        $catFood = Category::where('slug', 'cat-food')->first();
        $petToys = Category::where('slug', 'pet-toys')->first();
        $grooming = Category::where('slug', 'grooming-supplies')->first();
        $accessories = Category::where('slug', 'pet-accessories')->first();

        $pedigree = Brand::where('slug', 'pedigree')->first();
        $whiskas = Brand::where('slug', 'whiskas')->first();
        $royalCanin = Brand::where('slug', 'royal-canin')->first();
        $purina = Brand::where('slug', 'purina')->first();
        $kong = Brand::where('slug', 'kong')->first();
        $furminator = Brand::where('slug', 'furminator')->first();

        // Create Products with Variants and Images
        $products = [
            // Dog Food Products
            [
                'category_id' => $dogFood->id,
                'brand_id' => $pedigree->id,
                'name' => 'Pedigree Adult Chicken & Rice',
                'description' => 'Complete and balanced nutrition for adult dogs with real chicken and rice. Promotes healthy digestion and a shiny coat.',
                'is_active' => true,
                'image' => 'products/pedigree-adult-chicken.jpg',
                'variants' => [
                    ['variant_name' => '3kg Pack', 'price' => 2500.00, 'cost_price' => 2000.00, 'stock_quantity' => 50, 'reorder_level' => 10],
                    ['variant_name' => '10kg Pack', 'price' => 7500.00, 'cost_price' => 6000.00, 'stock_quantity' => 30, 'reorder_level' => 5],
                ],
            ],
            [
                'category_id' => $dogFood->id,
                'brand_id' => $royalCanin->id,
                'name' => 'Royal Canin Maxi Adult',
                'description' => 'Tailored nutrition for large breed adult dogs. Supports joint health and optimal weight management.',
                'is_active' => true,
                'image' => 'products/royal-canin-maxi.jpg',
                'variants' => [
                    ['variant_name' => '4kg Pack', 'price' => 5200.00, 'cost_price' => 4200.00, 'stock_quantity' => 40, 'reorder_level' => 8],
                    ['variant_name' => '15kg Pack', 'price' => 16500.00, 'cost_price' => 13500.00, 'stock_quantity' => 20, 'reorder_level' => 4],
                ],
            ],
            [
                'category_id' => $dogFood->id,
                'brand_id' => $purina->id,
                'name' => 'Purina Pro Plan Adult',
                'description' => 'High-protein formula with real chicken as the first ingredient. Supports strong muscles and immune system.',
                'is_active' => true,
                'image' => 'products/purina-pro-plan.jpg',
                'variants' => [
                    ['variant_name' => '2.5kg Pack', 'price' => 3800.00, 'cost_price' => 3000.00, 'stock_quantity' => 45, 'reorder_level' => 10],
                    ['variant_name' => '12kg Pack', 'price' => 14000.00, 'cost_price' => 11200.00, 'stock_quantity' => 25, 'reorder_level' => 5],
                ],
            ],
            // Cat Food Products
            [
                'category_id' => $catFood->id,
                'brand_id' => $whiskas->id,
                'name' => 'Whiskas Ocean Fish',
                'description' => 'Delicious ocean fish flavor that cats love. Complete nutrition for adult cats with essential vitamins.',
                'is_active' => true,
                'image' => 'products/whiskas-ocean-fish.jpg',
                'variants' => [
                    ['variant_name' => '1.2kg Pack', 'price' => 1800.00, 'cost_price' => 1400.00, 'stock_quantity' => 60, 'reorder_level' => 15],
                    ['variant_name' => '3kg Pack', 'price' => 4200.00, 'cost_price' => 3400.00, 'stock_quantity' => 35, 'reorder_level' => 8],
                ],
            ],
            [
                'category_id' => $catFood->id,
                'brand_id' => $royalCanin->id,
                'name' => 'Royal Canin Indoor Cat',
                'description' => 'Specially formulated for indoor cats. Helps manage weight and reduce stool odor.',
                'is_active' => true,
                'image' => 'products/royal-canin-indoor.jpg',
                'variants' => [
                    ['variant_name' => '2kg Pack', 'price' => 4500.00, 'cost_price' => 3600.00, 'stock_quantity' => 40, 'reorder_level' => 10],
                    ['variant_name' => '4kg Pack', 'price' => 8200.00, 'cost_price' => 6600.00, 'stock_quantity' => 25, 'reorder_level' => 5],
                ],
            ],
            [
                'category_id' => $catFood->id,
                'brand_id' => $purina->id,
                'name' => 'Purina ONE Adult Cat',
                'description' => 'Real salmon is the #1 ingredient. Provides visible health benefits in just 28 days.',
                'is_active' => true,
                'image' => 'products/purina-one-cat.jpg',
                'variants' => [
                    ['variant_name' => '1.5kg Pack', 'price' => 2200.00, 'cost_price' => 1700.00, 'stock_quantity' => 55, 'reorder_level' => 12],
                    ['variant_name' => '3kg Pack', 'price' => 4000.00, 'cost_price' => 3200.00, 'stock_quantity' => 30, 'reorder_level' => 7],
                ],
            ],
            // Pet Toys
            [
                'category_id' => $petToys->id,
                'brand_id' => $kong->id,
                'name' => 'KONG Classic Dog Toy',
                'description' => 'The gold standard of dog toys. Made from durable natural rubber. Perfect for stuffing with treats.',
                'is_active' => true,
                'image' => 'products/kong-classic.jpg',
                'variants' => [
                    ['variant_name' => 'Medium', 'price' => 1500.00, 'cost_price' => 1100.00, 'stock_quantity' => 80, 'reorder_level' => 20],
                    ['variant_name' => 'Large', 'price' => 2200.00, 'cost_price' => 1700.00, 'stock_quantity' => 60, 'reorder_level' => 15],
                ],
            ],
            [
                'category_id' => $petToys->id,
                'brand_id' => $kong->id,
                'name' => 'KONG Cat Toy Kickeroo',
                'description' => 'Perfect size for cats to kick and bunny kick. Contains premium catnip for irresistible fun.',
                'is_active' => true,
                'image' => 'products/kong-cat-kickeroo.jpg',
                'variants' => [
                    ['variant_name' => 'Standard', 'price' => 950.00, 'cost_price' => 700.00, 'stock_quantity' => 70, 'reorder_level' => 18],
                ],
            ],
            // Grooming
            [
                'category_id' => $grooming->id,
                'brand_id' => $furminator->id,
                'name' => 'Furminator deShedding Tool',
                'description' => 'Reduces shedding up to 90%. Stainless steel edge reaches through topcoat to safely remove loose hair.',
                'is_active' => true,
                'image' => 'products/furminator-deshedding.jpg',
                'variants' => [
                    ['variant_name' => 'Small (Dogs up to 20 lbs)', 'price' => 3500.00, 'cost_price' => 2800.00, 'stock_quantity' => 35, 'reorder_level' => 8],
                    ['variant_name' => 'Large (Dogs 51-90 lbs)', 'price' => 4500.00, 'cost_price' => 3600.00, 'stock_quantity' => 25, 'reorder_level' => 6],
                ],
            ],
            [
                'category_id' => $grooming->id,
                'brand_id' => null,
                'name' => 'Pet Shampoo Aloe Vera',
                'description' => 'Gentle, moisturizing formula with natural aloe vera. Suitable for dogs and cats. Leaves coat soft and shiny.',
                'is_active' => true,
                'image' => 'products/pet-shampoo.jpg',
                'variants' => [
                    ['variant_name' => '250ml Bottle', 'price' => 650.00, 'cost_price' => 450.00, 'stock_quantity' => 100, 'reorder_level' => 25],
                    ['variant_name' => '500ml Bottle', 'price' => 1100.00, 'cost_price' => 800.00, 'stock_quantity' => 70, 'reorder_level' => 18],
                ],
            ],
            // Accessories
            [
                'category_id' => $accessories->id,
                'brand_id' => null,
                'name' => 'Premium Dog Collar',
                'description' => 'Durable nylon collar with adjustable fit. Features quick-release buckle and D-ring for leash attachment.',
                'is_active' => true,
                'image' => 'products/dog-collar.jpg',
                'variants' => [
                    ['variant_name' => 'Small (10-14 inch)', 'price' => 800.00, 'cost_price' => 550.00, 'stock_quantity' => 90, 'reorder_level' => 20],
                    ['variant_name' => 'Medium (14-20 inch)', 'price' => 950.00, 'cost_price' => 650.00, 'stock_quantity' => 80, 'reorder_level' => 18],
                    ['variant_name' => 'Large (18-26 inch)', 'price' => 1100.00, 'cost_price' => 750.00, 'stock_quantity' => 60, 'reorder_level' => 15],
                ],
            ],
            [
                'category_id' => $accessories->id,
                'brand_id' => null,
                'name' => 'Stainless Steel Pet Bowl',
                'description' => 'High-quality stainless steel bowl with non-slip rubber base. Rust-resistant and dishwasher safe.',
                'is_active' => true,
                'image' => 'products/pet-bowl.jpg',
                'variants' => [
                    ['variant_name' => 'Small (1 Cup)', 'price' => 450.00, 'cost_price' => 300.00, 'stock_quantity' => 120, 'reorder_level' => 30],
                    ['variant_name' => 'Medium (2 Cup)', 'price' => 650.00, 'cost_price' => 450.00, 'stock_quantity' => 100, 'reorder_level' => 25],
                ],
            ],
        ];

        foreach ($products as $productData) {
            $variants = $productData['variants'];
            $imagePath = $productData['image'];
            unset($productData['variants'], $productData['image']);

            $product = Product::create($productData);

            // Create product image
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $imagePath,
                'is_primary' => true,
                'display_order' => 1,
            ]);

            // Create variants
            foreach ($variants as $variantData) {
                $variantData['product_id'] = $product->id;
                $variantData['is_active'] = true;
                ProductVariant::create($variantData);
            }
        }

        $this->command->info('Products with variants and images created successfully!');
        $this->command->info('');
        $this->command->info('Sample Data Summary:');
        $this->command->info('- Categories: ' . Category::count());
        $this->command->info('- Brands: ' . Brand::count());
        $this->command->info('- Products: ' . Product::count());
        $this->command->info('- Product Variants: ' . ProductVariant::count());
    }
}
