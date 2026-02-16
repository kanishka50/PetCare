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
        // Create medicine_categories table
        Schema::create('medicine_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Seed default categories (from the existing enum values)
        $categories = [
            ['name' => 'Antibiotics', 'slug' => 'antibiotics', 'sort_order' => 1],
            ['name' => 'Vaccines', 'slug' => 'vaccines', 'sort_order' => 2],
            ['name' => 'Vitamins', 'slug' => 'vitamins', 'sort_order' => 3],
            ['name' => 'Painkillers', 'slug' => 'painkillers', 'sort_order' => 4],
            ['name' => 'Antiparasitics', 'slug' => 'antiparasitics', 'sort_order' => 5],
            ['name' => 'Antifungals', 'slug' => 'antifungals', 'sort_order' => 6],
            ['name' => 'Antihistamines', 'slug' => 'antihistamines', 'sort_order' => 7],
            ['name' => 'Supplements', 'slug' => 'supplements', 'sort_order' => 8],
            ['name' => 'Dewormers', 'slug' => 'dewormers', 'sort_order' => 9],
            ['name' => 'Skin Care', 'slug' => 'skin_care', 'sort_order' => 10],
            ['name' => 'Eye/Ear Care', 'slug' => 'eye_ear_care', 'sort_order' => 11],
            ['name' => 'Dental Care', 'slug' => 'dental_care', 'sort_order' => 12],
            ['name' => 'Other', 'slug' => 'other', 'sort_order' => 99],
        ];

        foreach ($categories as $category) {
            DB::table('medicine_categories')->insert(array_merge($category, [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Add medicine_category_id to medicines table and migrate existing data
        Schema::table('medicines', function (Blueprint $table) {
            $table->foreignId('medicine_category_id')->nullable()->after('id')->constrained('medicine_categories')->nullOnDelete();
        });

        // Migrate existing category enum values to the new category_id
        $categoryMapping = DB::table('medicine_categories')->pluck('id', 'slug')->toArray();

        $medicines = DB::table('medicines')->get();
        foreach ($medicines as $medicine) {
            if ($medicine->category && isset($categoryMapping[$medicine->category])) {
                DB::table('medicines')
                    ->where('id', $medicine->id)
                    ->update(['medicine_category_id' => $categoryMapping[$medicine->category]]);
            }
        }

        // Drop the old category enum column
        Schema::table('medicines', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back the category enum column
        Schema::table('medicines', function (Blueprint $table) {
            $table->string('category')->default('other')->after('id');
        });

        // Migrate category_id back to enum values
        $categories = DB::table('medicine_categories')->pluck('slug', 'id')->toArray();

        $medicines = DB::table('medicines')->get();
        foreach ($medicines as $medicine) {
            if ($medicine->medicine_category_id && isset($categories[$medicine->medicine_category_id])) {
                DB::table('medicines')
                    ->where('id', $medicine->id)
                    ->update(['category' => $categories[$medicine->medicine_category_id]]);
            }
        }

        // Drop the foreign key and column
        Schema::table('medicines', function (Blueprint $table) {
            $table->dropForeign(['medicine_category_id']);
            $table->dropColumn('medicine_category_id');
        });

        Schema::dropIfExists('medicine_categories');
    }
};
