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
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_category_id')->nullable()->constrained('medicine_categories')->onDelete('set null');
            $table->string('name');
            $table->string('generic_name')->nullable();
            $table->enum('dosage_form', [
                'tablet', 'capsule', 'injection', 'syrup', 'suspension',
                'cream', 'ointment', 'gel', 'drops', 'spray',
                'powder', 'solution', 'other'
            ])->default('tablet');
            $table->string('strength')->nullable();
            $table->string('manufacturer')->nullable();
            $table->boolean('requires_prescription')->default(true);
            $table->string('storage_conditions')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('name');
            $table->index('is_active');
        });

        Schema::create('medicine_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_id')->constrained()->onDelete('cascade');
            $table->string('variant_name');
            $table->integer('pack_size')->default(1);
            $table->string('unit')->default('pieces');
            $table->decimal('unit_price', 10, 2)->nullable();
            $table->decimal('unit_cost', 10, 2)->nullable();
            $table->decimal('pack_price', 10, 2);
            $table->decimal('pack_cost', 10, 2)->nullable();
            $table->integer('stock_quantity')->default(0);
            $table->integer('reorder_level')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('medicine_id');
            $table->index('stock_quantity');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicine_variants');
        Schema::dropIfExists('medicines');
    }
};
