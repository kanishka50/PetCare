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
        // Add entry_type to stock_entries (product or medicine)
        Schema::table('stock_entries', function (Blueprint $table) {
            $table->enum('entry_type', ['product', 'medicine'])
                ->default('product')
                ->after('entry_number');
        });

        // Add medicine support to stock_entry_items
        Schema::table('stock_entry_items', function (Blueprint $table) {
            // Make product_id nullable (for medicine entries)
            $table->unsignedBigInteger('product_id')->nullable()->change();

            // Make variant_id nullable (for medicine entries)
            $table->unsignedBigInteger('variant_id')->nullable()->change();

            // Add medicine references
            $table->foreignId('medicine_id')->nullable()->after('variant_id')
                ->constrained('medicines')->nullOnDelete();
            $table->foreignId('medicine_variant_id')->nullable()->after('medicine_id')
                ->constrained('medicine_variants')->nullOnDelete();

            // Add batch/expiry for medicine tracking
            $table->date('expiry_date')->nullable()->after('subtotal');
            $table->string('batch_number')->nullable()->after('expiry_date');
        });

        // Add medicine support to stock_movements
        Schema::table('stock_movements', function (Blueprint $table) {
            // Make variant_id nullable (for medicine movements)
            $table->unsignedBigInteger('variant_id')->nullable()->change();

            // Add medicine variant reference
            $table->foreignId('medicine_variant_id')->nullable()->after('variant_id')
                ->constrained('medicine_variants')->nullOnDelete();

            // Add dispensing as movement type
            // Note: MySQL ENUM modification requires raw SQL
        });

        // Add 'dispensing' to movement_type enum
        \DB::statement("ALTER TABLE stock_movements MODIFY COLUMN movement_type ENUM('stock_in', 'sale', 'adjustment', 'return', 'damaged', 'expired', 'dispensing')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert movement_type enum
        \DB::statement("ALTER TABLE stock_movements MODIFY COLUMN movement_type ENUM('stock_in', 'sale', 'adjustment', 'return', 'damaged', 'expired')");

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropForeign(['medicine_variant_id']);
            $table->dropColumn('medicine_variant_id');
        });

        Schema::table('stock_entry_items', function (Blueprint $table) {
            $table->dropForeign(['medicine_id']);
            $table->dropForeign(['medicine_variant_id']);
            $table->dropColumn(['medicine_id', 'medicine_variant_id', 'expiry_date', 'batch_number']);
        });

        Schema::table('stock_entries', function (Blueprint $table) {
            $table->dropColumn('entry_type');
        });
    }
};
