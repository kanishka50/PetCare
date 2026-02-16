<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('medicine_variants', function (Blueprint $table) {
            // Add unit price (price per single unit - tablet, ml, etc.)
            $table->decimal('unit_price', 10, 2)->nullable()->after('unit');

            // Add unit cost (cost per single unit)
            $table->decimal('unit_cost', 10, 2)->nullable()->after('unit_price');

            // Rename existing columns for clarity
            // price -> pack_price (selling price per pack)
            // cost_price -> pack_cost (cost per pack)
        });

        // Rename columns for clarity
        Schema::table('medicine_variants', function (Blueprint $table) {
            $table->renameColumn('price', 'pack_price');
            $table->renameColumn('cost_price', 'pack_cost');
        });

        // Calculate unit prices from existing pack prices
        // unit_price = pack_price / pack_size
        DB::statement('UPDATE medicine_variants SET unit_price = pack_price / NULLIF(pack_size, 0) WHERE pack_size > 0');
        DB::statement('UPDATE medicine_variants SET unit_cost = pack_cost / NULLIF(pack_size, 0) WHERE pack_size > 0 AND pack_cost IS NOT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medicine_variants', function (Blueprint $table) {
            $table->renameColumn('pack_price', 'price');
            $table->renameColumn('pack_cost', 'cost_price');
        });

        Schema::table('medicine_variants', function (Blueprint $table) {
            $table->dropColumn(['unit_price', 'unit_cost']);
        });
    }
};
