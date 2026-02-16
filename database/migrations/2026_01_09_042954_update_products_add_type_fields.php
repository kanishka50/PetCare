<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Add product type
            $table->enum('product_type', ['general', 'medicine', 'food', 'accessory'])
                ->default('general')->after('category_id');

            // Add brand
            $table->string('brand', 100)->nullable()->after('description');

            // Medicine-specific fields (nullable)
            $table->string('dosage_form', 50)->nullable()->after('brand');
            $table->string('strength', 50)->nullable()->after('dosage_form');
            $table->string('active_ingredient')->nullable()->after('strength');
            $table->string('storage_conditions')->nullable()->after('active_ingredient');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'product_type',
                'brand',
                'dosage_form',
                'strength',
                'active_ingredient',
                'storage_conditions'
            ]);
        });
    }
};
