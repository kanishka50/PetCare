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
            $table->date('issued_date');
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
            $table->string('medicine_name');
            $table->string('dosage');
            $table->string('frequency');
            $table->string('duration');
            $table->string('quantity', 100);
            $table->text('special_instructions')->nullable();
            $table->foreignId('product_id')->nullable()->comment('Link to shop product if available')
                ->constrained()->onDelete('set null');
            $table->timestamp('created_at')->useCurrent();

            $table->index('prescription_id');
            $table->index('product_id');
        });

        Schema::create('external_prescriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->string('image_path');
            $table->json('requested_products')->nullable()->comment('Array of product IDs');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable();
            $table->text('reviewer_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->date('approved_until')->nullable()->comment('Valid for 30 days from approval');
            $table->timestamps();

            $table->index('customer_id');
            $table->index('status');
            $table->index('approved_until');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('external_prescriptions');
        Schema::dropIfExists('prescription_items');
        Schema::dropIfExists('prescriptions');
    }
};
