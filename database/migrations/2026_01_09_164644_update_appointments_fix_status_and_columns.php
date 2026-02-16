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
        // Step 1: Convert existing statuses to new values
        // 'confirmed' -> 'booked' (already done in previous migration)
        // 'no_show' -> 'cancelled' (already done in previous migration)

        // Step 2: Modify status enum to new values (booked, pending_payment, completed, cancelled)
        DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('booked', 'pending_payment', 'completed', 'cancelled') DEFAULT 'booked'");

        // Step 3: Rename products_total to medicines_total
        Schema::table('appointments', function (Blueprint $table) {
            $table->renameColumn('products_total', 'medicines_total');
        });

        // Step 4: Add prescription_status column
        Schema::table('appointments', function (Blueprint $table) {
            $table->enum('prescription_status', ['none', 'issued', 'dispensed'])
                ->default('none')
                ->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove prescription_status
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn('prescription_status');
        });

        // Rename medicines_total back to products_total
        Schema::table('appointments', function (Blueprint $table) {
            $table->renameColumn('medicines_total', 'products_total');
        });

        // Revert status enum to old values
        DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('booked', 'confirmed', 'completed', 'cancelled', 'no_show') DEFAULT 'booked'");
    }
};
