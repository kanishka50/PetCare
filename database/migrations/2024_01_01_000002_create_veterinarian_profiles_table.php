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
        Schema::create('veterinarian_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
            $table->string('slvc_registration_number', 50)->unique();
            $table->string('nic_number', 20);
            $table->string('specialization')->nullable();
            $table->text('qualifications')->nullable();
            $table->unsignedInteger('years_of_experience')->nullable();
            $table->string('profile_photo')->nullable();
            $table->timestamps();

            $table->index('slvc_registration_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('veterinarian_profiles');
    }
};
