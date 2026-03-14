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
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->string('prescription_number', 20)->unique();
            $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('pet_id')->constrained()->onDelete('restrict');
            $table->foreignId('customer_id')->constrained('users')->onDelete('restrict');
            $table->foreignId('vet_id')->constrained('users')->onDelete('restrict');
            $table->text('diagnosis')->nullable();
            $table->text('instructions')->nullable();
            $table->enum('status', ['draft', 'issued', 'partially_dispensed', 'dispensed'])->default('draft');
            $table->foreignId('issued_by')->nullable()->constrained('users')->onDelete('set null');
            $table->date('issued_at')->nullable();
            $table->date('valid_until');
            $table->string('qr_code_token', 64)->unique();
            $table->timestamps();

            $table->index('customer_id');
            $table->index('vet_id');
            $table->index('pet_id');
            $table->index('valid_until');
            $table->index('qr_code_token');
            $table->index('prescription_number');
        });

        Schema::create('prescription_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained()->onDelete('cascade');
            $table->foreignId('medicine_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('variant_id')->nullable()->constrained('medicine_variants')->onDelete('set null');
            $table->string('medicine_name');
            $table->string('dosage');
            $table->string('frequency');
            $table->string('duration');
            $table->string('quantity', 100)->nullable();
            $table->integer('dispense_quantity')->default(0)->comment('Actual quantity to dispense');
            $table->decimal('unit_price', 10, 2)->default(0);
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->text('special_instructions')->nullable();
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('set null')->comment('Link to shop product if available');
            $table->boolean('is_dispensed')->default(false);
            $table->unsignedInteger('dispensed_quantity')->nullable();
            $table->timestamp('dispensed_at')->nullable();
            $table->foreignId('dispensed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('created_at')->useCurrent();

            $table->index('prescription_id');
            $table->index('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescription_items');
        Schema::dropIfExists('prescriptions');
    }
};
