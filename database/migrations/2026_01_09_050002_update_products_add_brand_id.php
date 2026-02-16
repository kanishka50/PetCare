<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, migrate existing brand strings to brands table
        $existingBrands = DB::table('products')
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->pluck('brand');

        foreach ($existingBrands as $brandName) {
            DB::table('brands')->insert([
                'name' => $brandName,
                'slug' => Str::slug($brandName),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Add brand_id column to products
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('brand_id')->nullable()->after('category_id')->constrained()->nullOnDelete();
        });

        // Update products with their brand_id
        $brands = DB::table('brands')->get();
        foreach ($brands as $brand) {
            DB::table('products')
                ->where('brand', $brand->name)
                ->update(['brand_id' => $brand->id]);
        }

        // Remove old brand column
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('brand');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add brand column back
        Schema::table('products', function (Blueprint $table) {
            $table->string('brand', 100)->nullable()->after('category_id');
        });

        // Migrate brand names back
        $products = DB::table('products')
            ->whereNotNull('brand_id')
            ->get();

        foreach ($products as $product) {
            $brand = DB::table('brands')->find($product->brand_id);
            if ($brand) {
                DB::table('products')
                    ->where('id', $product->id)
                    ->update(['brand' => $brand->name]);
            }
        }

        // Remove brand_id column
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['brand_id']);
            $table->dropColumn('brand_id');
        });
    }
};
