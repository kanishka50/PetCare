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
        Schema::table('prescription_items', function (Blueprint $table) {
            $table->boolean('is_dispensed')->default(false)->after('product_id');
            $table->unsignedInteger('dispensed_quantity')->nullable()->after('is_dispensed');
            $table->timestamp('dispensed_at')->nullable()->after('dispensed_quantity');
            $table->foreignId('dispensed_by')->nullable()->after('dispensed_at')
                ->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescription_items', function (Blueprint $table) {
            $table->dropForeign(['dispensed_by']);
            $table->dropColumn(['is_dispensed', 'dispensed_quantity', 'dispensed_at', 'dispensed_by']);
        });
    }
};
