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
        Schema::table('prescription_items', function (Blueprint $table) {
            // Add medicine references (replacing product_id)
            $table->foreignId('medicine_id')->nullable()->after('prescription_id')
                ->constrained('medicines')->nullOnDelete();
            $table->foreignId('variant_id')->nullable()->after('medicine_id')
                ->constrained('medicine_variants')->nullOnDelete();

            // Add pricing fields for billing
            $table->integer('dispense_quantity')->default(0)->after('quantity')
                ->comment('Actual quantity to dispense');
            $table->decimal('unit_price', 10, 2)->default(0)->after('dispense_quantity');
            $table->decimal('subtotal', 10, 2)->default(0)->after('unit_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescription_items', function (Blueprint $table) {
            $table->dropForeign(['medicine_id']);
            $table->dropForeign(['variant_id']);
            $table->dropColumn([
                'medicine_id',
                'variant_id',
                'dispense_quantity',
                'unit_price',
                'subtotal',
            ]);
        });
    }
};
