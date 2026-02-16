<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Step 1: Add new payment and total columns
        Schema::table('appointments', function (Blueprint $table) {
            $table->enum('payment_method', ['cash', 'card_pos', 'bank_transfer'])
                ->nullable()->after('payment_status');
            $table->timestamp('paid_at')->nullable()->after('payment_method');
            $table->foreignId('paid_by')->nullable()->after('paid_at')
                ->constrained('users')->nullOnDelete();
            $table->decimal('services_total', 10, 2)->default(0)->after('channeling_fee');
            $table->decimal('products_total', 10, 2)->default(0)->after('services_total');
            $table->decimal('grand_total', 10, 2)->default(0)->after('products_total');
        });

        // Step 2: Update existing appointments - set services_total from consultation_fee
        DB::statement("UPDATE appointments SET services_total = consultation_fee, grand_total = consultation_fee + channeling_fee");

        // Step 3: Handle status migration - convert old statuses to new
        // Map: confirmed -> booked, no_show -> cancelled
        DB::statement("UPDATE appointments SET status = 'booked' WHERE status = 'confirmed'");
        DB::statement("UPDATE appointments SET status = 'cancelled' WHERE status = 'no_show'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['paid_by']);
            $table->dropColumn([
                'payment_method',
                'paid_at',
                'paid_by',
                'services_total',
                'products_total',
                'grand_total'
            ]);
        });
    }
};
