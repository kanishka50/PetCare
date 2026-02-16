<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Removes medicine-related fields from products table.
     * Products are now only for shop items (food, toys, accessories).
     * Medicines are handled in separate 'medicines' table.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Remove product_type column (no longer needed - products are just shop items)
            $table->dropColumn('product_type');

            // Remove medicine-specific fields (medicines have their own table now)
            $table->dropColumn('dosage_form');
            $table->dropColumn('strength');
            $table->dropColumn('active_ingredient');
            $table->dropColumn('storage_conditions');
            $table->dropColumn('prescription_required');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('product_type')->default('general')->after('brand_id');
            $table->string('dosage_form')->nullable()->after('description');
            $table->string('strength')->nullable()->after('dosage_form');
            $table->string('active_ingredient')->nullable()->after('strength');
            $table->string('storage_conditions')->nullable()->after('active_ingredient');
            $table->boolean('prescription_required')->default(false)->after('storage_conditions');
        });
    }
};
