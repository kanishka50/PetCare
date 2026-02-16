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
        Schema::create('appointment_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_type_id')->constrained();
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->text('notes')->nullable();
            $table->foreignId('performed_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamp('created_at');
        });

        // Migrate existing appointment services
        $appointments = DB::table('appointments')
            ->whereNotNull('service_type_id')
            ->get();

        foreach ($appointments as $appt) {
            DB::table('appointment_services')->insert([
                'appointment_id' => $appt->id,
                'service_type_id' => $appt->service_type_id,
                'quantity' => 1,
                'unit_price' => $appt->consultation_fee,
                'subtotal' => $appt->consultation_fee,
                'performed_by' => $appt->vet_id,
                'created_at' => $appt->created_at,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointment_services');
    }
};
