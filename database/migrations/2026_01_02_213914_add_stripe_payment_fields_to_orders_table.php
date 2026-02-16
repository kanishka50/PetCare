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
        Schema::table('orders', function (Blueprint $table) {
            // Payment method tracking
            $table->string('payment_method', 20)->default('cod')->after('payment_status');

            // Stripe specific fields
            $table->string('stripe_payment_intent_id')->nullable()->after('payment_method');
            $table->string('stripe_charge_id')->nullable()->after('stripe_payment_intent_id');

            // Payment timestamps
            $table->timestamp('paid_at')->nullable()->after('stripe_charge_id');

            // Index for Stripe lookups
            $table->index('stripe_payment_intent_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['stripe_payment_intent_id']);
            $table->dropColumn([
                'payment_method',
                'stripe_payment_intent_id',
                'stripe_charge_id',
                'paid_at',
            ]);
        });
    }
};
