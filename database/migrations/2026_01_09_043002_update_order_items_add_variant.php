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
        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('variant_id')->nullable()->after('product_id')
                ->constrained('product_variants')->nullOnDelete();
            $table->string('variant_name', 100)->after('product_name')->default('Standard');
        });

        // Update existing order items with variant info
        $orderItems = DB::table('order_items')->get();
        foreach ($orderItems as $item) {
            $variant = DB::table('product_variants')
                ->where('product_id', $item->product_id)
                ->first();

            if ($variant) {
                DB::table('order_items')
                    ->where('id', $item->id)
                    ->update([
                        'variant_id' => $variant->id,
                        'variant_name' => $variant->variant_name,
                    ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['variant_id']);
            $table->dropColumn(['variant_id', 'variant_name']);
        });
    }
};
