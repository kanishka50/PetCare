<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class AdditionalProductImagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Map product names to their additional images
        $productImages = [
            'Pedigree Adult Chicken & Rice' => [
                'products/pedigree-adult-chicken-2.jpg',
                'products/pedigree-adult-chicken-3.jpg',
            ],
            'Royal Canin Maxi Adult' => [
                'products/royal-canin-maxi-2.jpg',
                'products/royal-canin-maxi-3.jpg',
            ],
            'Purina Pro Plan Adult' => [
                'products/purina-pro-plan-2.jpg',
                'products/purina-pro-plan-3.jpg',
            ],
            'Whiskas Ocean Fish' => [
                'products/whiskas-ocean-fish-2.jpg',
                'products/whiskas-ocean-fish-3.jpg',
            ],
            'Royal Canin Indoor Cat' => [
                'products/royal-canin-indoor-2.jpg',
                'products/royal-canin-indoor-3.jpg',
            ],
            'Purina ONE Adult Cat' => [
                'products/purina-one-cat-2.jpg',
                'products/purina-one-cat-3.jpg',
            ],
            'KONG Classic Dog Toy' => [
                'products/kong-classic-2.jpg',
                'products/kong-classic-3.jpg',
            ],
            'KONG Cat Toy Kickeroo' => [
                'products/kong-cat-kickeroo-2.jpg',
                'products/kong-cat-kickeroo-3.jpg',
            ],
            'Furminator deShedding Tool' => [
                'products/furminator-deshedding-2.jpg',
                'products/furminator-deshedding-3.jpg',
            ],
            'Pet Shampoo Aloe Vera' => [
                'products/pet-shampoo-2.jpg',
                'products/pet-shampoo-3.jpg',
            ],
            'Premium Dog Collar' => [
                'products/dog-collar-2.jpg',
                'products/dog-collar-3.jpg',
            ],
            'Stainless Steel Pet Bowl' => [
                'products/pet-bowl-2.jpg',
                'products/pet-bowl-3.jpg',
            ],
        ];

        foreach ($productImages as $productName => $images) {
            $product = Product::where('name', $productName)->first();

            if ($product) {
                // Get the current max display order for this product
                $maxOrder = ProductImage::where('product_id', $product->id)->max('display_order') ?? 0;

                foreach ($images as $index => $imagePath) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $imagePath,
                        'is_primary' => false,
                        'display_order' => $maxOrder + $index + 1,
                    ]);
                }

                $this->command->info("Added " . count($images) . " images to: {$productName}");
            } else {
                $this->command->warn("Product not found: {$productName}");
            }
        }

        $this->command->info('');
        $this->command->info('Additional images added successfully!');
        $this->command->info('Total Product Images: ' . ProductImage::count());
    }
}
