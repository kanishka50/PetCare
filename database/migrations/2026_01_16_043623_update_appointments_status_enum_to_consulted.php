<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Step 1: Add 'consulted' to the enum (keeping 'pending_payment' temporarily)
        DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('booked', 'pending_payment', 'consulted', 'completed', 'cancelled') DEFAULT 'booked'");

        // Step 2: Update any existing 'pending_payment' status to 'consulted'
        DB::table('appointments')
            ->where('status', 'pending_payment')
            ->update(['status' => 'consulted']);

        // Step 3: Remove 'pending_payment' from the enum
        DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('booked', 'consulted', 'completed', 'cancelled') DEFAULT 'booked'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Step 1: Add 'pending_payment' back to the enum
        DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('booked', 'pending_payment', 'consulted', 'completed', 'cancelled') DEFAULT 'booked'");

        // Step 2: Revert 'consulted' back to 'pending_payment'
        DB::table('appointments')
            ->where('status', 'consulted')
            ->update(['status' => 'pending_payment']);

        // Step 3: Remove 'consulted' from the enum
        DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('booked', 'pending_payment', 'completed', 'cancelled') DEFAULT 'booked'");
    }
};
