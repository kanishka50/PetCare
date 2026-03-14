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
        Schema::create('product_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->unsignedTinyInteger('rating');
            $table->string('title', 100)->nullable();
            $table->text('comment')->nullable();
            $table->text('admin_response')->nullable();
            $table->timestamp('admin_response_at')->nullable();
            $table->boolean('is_reported')->default(false);
            $table->timestamps();

            $table->unique(['product_id', 'customer_id', 'order_id']);
            $table->index('product_id');
            $table->index('customer_id');
            $table->index('rating');
            $table->index('is_reported');
        });

        Schema::create('product_review_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_id')->constrained('product_reviews')->onDelete('cascade');
            $table->string('image_path');
            $table->timestamp('created_at')->useCurrent();

            $table->index('review_id');
        });

        Schema::create('vet_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vet_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('appointment_id')->constrained()->onDelete('cascade');
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->text('vet_response')->nullable();
            $table->timestamp('vet_response_at')->nullable();
            $table->boolean('is_reported')->default(false);
            $table->timestamps();

            $table->unique(['vet_id', 'customer_id', 'appointment_id']);
            $table->index('vet_id');
            $table->index('customer_id');
            $table->index('rating');
            $table->index('is_reported');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vet_reviews');
        Schema::dropIfExists('product_review_images');
        Schema::dropIfExists('product_reviews');
    }
};
