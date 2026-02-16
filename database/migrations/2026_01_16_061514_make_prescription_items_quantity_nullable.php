<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * The 'quantity' field was originally a text field for descriptions like "21 tablets".
     * We now use 'dispense_quantity' as the numeric value for actual dispensing.
     * Making 'quantity' nullable since it's now optional/redundant.
     */
    public function up(): void
    {
        Schema::table('prescription_items', function (Blueprint $table) {
            $table->string('quantity', 100)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescription_items', function (Blueprint $table) {
            $table->string('quantity', 100)->nullable(false)->change();
        });
    }
};
