<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('external_prescriptions');
        Schema::dropIfExists('pet_medical_records');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tables cannot be restored - they were unused
    }
};
