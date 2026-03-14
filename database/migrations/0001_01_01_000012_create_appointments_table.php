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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('appointment_number', 20)->unique();
            $table->foreignId('customer_id')->constrained('users')->onDelete('restrict');
            $table->foreignId('vet_id')->constrained('users')->onDelete('restrict');
            $table->foreignId('pet_id')->constrained()->onDelete('restrict');
            $table->foreignId('service_type_id')->constrained()->onDelete('restrict');
            $table->date('appointment_date');
            $table->unsignedInteger('queue_number');
            $table->time('estimated_start_time');
            $table->decimal('consultation_fee', 10, 2);
            $table->decimal('channeling_fee', 10, 2);
            $table->decimal('services_total', 10, 2)->default(0);
            $table->decimal('medicines_total', 10, 2)->default(0);
            $table->decimal('grand_total', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->text('reason_for_visit')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['booked', 'consulted', 'completed', 'cancelled'])->default('booked');
            $table->enum('prescription_status', ['none', 'issued', 'dispensed'])->default('none');
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
            $table->enum('payment_method', ['cash', 'card_pos', 'bank_transfer'])->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('paid_by')->nullable()->constrained('users')->onDelete('set null');
            $table->string('payment_reference')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->enum('refund_status', ['not_initiated', 'eligible', 'processing', 'completed', 'rejected'])->nullable();
            $table->text('refund_notes')->nullable();
            $table->timestamps();

            $table->index('customer_id');
            $table->index('vet_id');
            $table->index('pet_id');
            $table->index('appointment_date');
            $table->index('status');
            $table->index(['vet_id', 'appointment_date']);
            $table->index('appointment_number');
        });

        Schema::create('appointment_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->onDelete('cascade');
            $table->foreignId('service_type_id')->constrained();
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->text('notes')->nullable();
            $table->foreignId('performed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointment_services');
        Schema::dropIfExists('appointments');
    }
};
