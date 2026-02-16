<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('variant_name', 100);
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->decimal('discount_percentage', 5, 2)->nullable();
            $table->date('discount_start_date')->nullable();
            $table->date('discount_end_date')->nullable();
            $table->unsignedInteger('reorder_level')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['product_id', 'variant_name']);
        });

        // Migrate existing product data to variants
        $products = DB::table('products')->get();
        foreach ($products as $product) {
            DB::table('product_variants')->insert([
                'product_id' => $product->id,
                'variant_name' => 'Standard',
                'price' => $product->price,
                'stock_quantity' => $product->stock_quantity,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Remove price and stock_quantity from products table
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['price', 'stock_quantity']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back price and stock_quantity to products
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('price', 10, 2)->default(0)->after('description');
            $table->unsignedInteger('stock_quantity')->default(0)->after('price');
        });

        // Migrate variant data back to products (take first variant)
        $variants = DB::table('product_variants')
            ->select('product_id', 'price', 'stock_quantity')
            ->groupBy('product_id')
            ->get();

        foreach ($variants as $variant) {
            DB::table('products')
                ->where('id', $variant->product_id)
                ->update([
                    'price' => $variant->price,
                    'stock_quantity' => $variant->stock_quantity,
                ]);
        }

        Schema::dropIfExists('product_variants');
    }
};
