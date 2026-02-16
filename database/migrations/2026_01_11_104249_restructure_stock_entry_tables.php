<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Restructure stock entry tables:
     * 1. Create separate product_stock_entry_items table
     * 2. Create separate medicine_stock_entry_items table
     * 3. Remove batch/expiry from medicine_variants
     * 4. Drop old stock_entry_items table
     */
    public function up(): void
    {
        // 1. Create product_stock_entry_items table
        Schema::create('product_stock_entry_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_entry_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->integer('quantity');
            $table->decimal('unit_cost', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->timestamp('created_at')->useCurrent();

            $table->index('stock_entry_id');
            $table->index('product_id');
            $table->index('variant_id');
        });

        // 2. Create medicine_stock_entry_items table
        Schema::create('medicine_stock_entry_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_entry_id')->constrained()->cascadeOnDelete();
            $table->foreignId('medicine_id')->constrained()->cascadeOnDelete();
            $table->foreignId('variant_id')->constrained('medicine_variants')->cascadeOnDelete();
            $table->integer('packs_received'); // Number of packs purchased
            $table->integer('units_added');    // Total units added to stock (packs x pack_size)
            $table->decimal('pack_cost', 10, 2); // Cost per pack from supplier
            $table->decimal('subtotal', 10, 2);
            $table->timestamp('created_at')->useCurrent();

            $table->index('stock_entry_id');
            $table->index('medicine_id');
            $table->index('variant_id');
        });

        // 3. Migrate existing data from stock_entry_items to new tables
        $existingItems = DB::table('stock_entry_items')->get();

        foreach ($existingItems as $item) {
            if ($item->product_id && $item->variant_id) {
                // Product item
                DB::table('product_stock_entry_items')->insert([
                    'stock_entry_id' => $item->stock_entry_id,
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'quantity' => $item->quantity,
                    'unit_cost' => $item->unit_cost,
                    'subtotal' => $item->subtotal ?? ($item->quantity * $item->unit_cost),
                    'created_at' => $item->created_at ?? now(),
                ]);
            } elseif ($item->medicine_id && $item->medicine_variant_id) {
                // Medicine item
                DB::table('medicine_stock_entry_items')->insert([
                    'stock_entry_id' => $item->stock_entry_id,
                    'medicine_id' => $item->medicine_id,
                    'variant_id' => $item->medicine_variant_id,
                    'packs_received' => $item->quantity, // Assuming quantity was packs
                    'units_added' => $item->quantity,    // Will need manual correction
                    'pack_cost' => $item->unit_cost,
                    'subtotal' => $item->subtotal ?? ($item->quantity * $item->unit_cost),
                    'created_at' => $item->created_at ?? now(),
                ]);
            }
        }

        // 4. Drop old stock_entry_items table
        Schema::dropIfExists('stock_entry_items');

        // 5. Remove batch_number and expiry_date from medicine_variants
        Schema::table('medicine_variants', function (Blueprint $table) {
            $table->dropColumn(['batch_number', 'expiry_date']);
        });

        // 6. Remove entry_type from stock_entries (no longer needed, determined by which items table has data)
        // Actually keep it for easier querying/filtering
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Re-add batch_number and expiry_date to medicine_variants
        Schema::table('medicine_variants', function (Blueprint $table) {
            $table->string('batch_number')->nullable();
            $table->date('expiry_date')->nullable();
        });

        // 2. Recreate old stock_entry_items table
        Schema::create('stock_entry_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_entry_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            $table->foreignId('medicine_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('medicine_variant_id')->nullable()->constrained('medicine_variants')->nullOnDelete();
            $table->integer('quantity');
            $table->decimal('unit_cost', 10, 2);
            $table->decimal('subtotal', 10, 2)->nullable();
            $table->string('batch_number')->nullable();
            $table->date('expiry_date')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        // 3. Migrate data back
        $productItems = DB::table('product_stock_entry_items')->get();
        foreach ($productItems as $item) {
            DB::table('stock_entry_items')->insert([
                'stock_entry_id' => $item->stock_entry_id,
                'product_id' => $item->product_id,
                'variant_id' => $item->variant_id,
                'quantity' => $item->quantity,
                'unit_cost' => $item->unit_cost,
                'subtotal' => $item->subtotal,
                'created_at' => $item->created_at,
            ]);
        }

        $medicineItems = DB::table('medicine_stock_entry_items')->get();
        foreach ($medicineItems as $item) {
            DB::table('stock_entry_items')->insert([
                'stock_entry_id' => $item->stock_entry_id,
                'medicine_id' => $item->medicine_id,
                'medicine_variant_id' => $item->variant_id,
                'quantity' => $item->packs_received,
                'unit_cost' => $item->pack_cost,
                'subtotal' => $item->subtotal,
                'created_at' => $item->created_at,
            ]);
        }

        // 4. Drop new tables
        Schema::dropIfExists('medicine_stock_entry_items');
        Schema::dropIfExists('product_stock_entry_items');
    }
};
