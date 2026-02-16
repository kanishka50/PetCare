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
        Schema::table('prescriptions', function (Blueprint $table) {
            // Add status field for prescription workflow
            $table->enum('status', ['draft', 'issued', 'partially_dispensed', 'dispensed'])
                ->default('draft')
                ->after('instructions');

            // Add issued_by (the cashier who issued the prescription after payment)
            $table->foreignId('issued_by')->nullable()->after('status')
                ->constrained('users')->nullOnDelete();

            // Rename issued_date to issued_at for consistency (date -> timestamp)
            $table->renameColumn('issued_date', 'issued_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropForeign(['issued_by']);
            $table->dropColumn(['status', 'issued_by']);
            $table->renameColumn('issued_at', 'issued_date');
        });
    }
};
