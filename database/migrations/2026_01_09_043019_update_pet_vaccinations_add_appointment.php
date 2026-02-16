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
        Schema::table('pet_vaccinations', function (Blueprint $table) {
            $table->foreignId('appointment_id')->nullable()->after('vet_id')
                ->constrained()->nullOnDelete();
            $table->foreignId('appointment_service_id')->nullable()->after('appointment_id')
                ->constrained()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pet_vaccinations', function (Blueprint $table) {
            $table->dropForeign(['appointment_id']);
            $table->dropForeign(['appointment_service_id']);
            $table->dropColumn(['appointment_id', 'appointment_service_id']);
        });
    }
};
