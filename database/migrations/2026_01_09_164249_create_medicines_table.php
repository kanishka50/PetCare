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
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('generic_name')->nullable();
            $table->enum('category', [
                'antibiotics',
                'vaccines',
                'vitamins',
                'painkillers',
                'antiparasitics',
                'antifungals',
                'antihistamines',
                'supplements',
                'dewormers',
                'skin_care',
                'eye_ear_care',
                'dental_care',
                'other'
            ])->default('other');
            $table->enum('dosage_form', [
                'tablet',
                'capsule',
                'injection',
                'syrup',
                'suspension',
                'cream',
                'ointment',
                'gel',
                'drops',
                'spray',
                'powder',
                'solution',
                'other'
            ])->default('tablet');
            $table->string('strength')->nullable();
            $table->string('manufacturer')->nullable();
            $table->boolean('requires_prescription')->default(true);
            $table->string('storage_conditions')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('name');
            $table->index('category');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
