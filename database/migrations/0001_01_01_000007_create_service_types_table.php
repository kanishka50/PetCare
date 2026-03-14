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
        Schema::create('service_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('duration_minutes');
            $table->decimal('fee', 10, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('is_active');
        });

        Schema::create('vet_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vet_id')->constrained('users')->onDelete('cascade');
            $table->unsignedTinyInteger('day_of_week')->comment('0=Sunday, 6=Saturday');
            $table->boolean('is_working')->default(false);
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->timestamps();

            $table->unique(['vet_id', 'day_of_week']);
            $table->index('vet_id');
        });

        Schema::create('vet_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vet_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('service_type_id')->constrained()->onDelete('cascade');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['vet_id', 'service_type_id']);
            $table->index('vet_id');
            $table->index('service_type_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vet_services');
        Schema::dropIfExists('vet_schedules');
        Schema::dropIfExists('service_types');
    }
};
