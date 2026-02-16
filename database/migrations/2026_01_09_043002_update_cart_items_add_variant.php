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
        Schema::table('cart_items', function (Blueprint $table) {
            $table->foreignId('variant_id')->nullable()->after('product_id')
                ->constrained('product_variants')->cascadeOnDelete();
        });

        // Update existing cart items to use the default variant
        $cartItems = DB::table('cart_items')->get();
        foreach ($cartItems as $item) {
            $variant = DB::table('product_variants')
                ->where('product_id', $item->product_id)
                ->first();

            if ($variant) {
                DB::table('cart_items')
                    ->where('id', $item->id)
                    ->update(['variant_id' => $variant->id]);
            }
        }

        // Make variant_id required and update unique constraint
        Schema::table('cart_items', function (Blueprint $table) {
            // Drop old unique if exists
            try {
                $table->dropUnique(['customer_id', 'product_id']);
            } catch (\Exception $e) {
                // Unique might not exist
            }

            // Add new unique constraint
            $table->unique(['customer_id', 'variant_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropUnique(['customer_id', 'variant_id']);
            $table->dropForeign(['variant_id']);
            $table->dropColumn('variant_id');
        });
    }
};
