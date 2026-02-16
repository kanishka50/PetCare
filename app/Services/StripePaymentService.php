<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\ApiErrorException;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Stripe\StripeClient;

class StripePaymentService
{
    protected ?StripeClient $stripe = null;

    public function __construct()
    {
        $secretKey = config('stripe.secret_key');

        if ($secretKey) {
            $this->stripe = new StripeClient($secretKey);
            Stripe::setApiVersion(config('stripe.api_version'));
        }
    }

    /**
     * Check if Stripe is configured.
     */
    public function isConfigured(): bool
    {
        return $this->stripe !== null;
    }

    /**
     * Create a Payment Intent for the given amount.
     *
     * @param int $amount Amount in smallest currency unit (cents/paisa)
     * @param array $metadata Additional metadata to attach
     * @return PaymentIntent
     * @throws ApiErrorException|\RuntimeException
     */
    public function createPaymentIntent(int $amount, array $metadata = []): PaymentIntent
    {
        if (!$this->isConfigured()) {
            throw new \RuntimeException('Stripe is not configured. Please set STRIPE_SECRET_KEY in your .env file.');
        }

        return $this->stripe->paymentIntents->create([
            'amount' => $amount,
            'currency' => config('stripe.currency', 'lkr'),
            'automatic_payment_methods' => [
                'enabled' => true,
            ],
            'metadata' => $metadata,
        ]);
    }

    /**
     * Retrieve a Payment Intent by ID.
     *
     * @param string $paymentIntentId
     * @return PaymentIntent
     * @throws ApiErrorException
     */
    public function retrievePaymentIntent(string $paymentIntentId): PaymentIntent
    {
        return $this->stripe->paymentIntents->retrieve($paymentIntentId);
    }

    /**
     * Confirm payment was successful by checking Payment Intent status.
     *
     * @param string $paymentIntentId
     * @return bool
     */
    public function confirmPaymentSuccess(string $paymentIntentId): bool
    {
        try {
            $paymentIntent = $this->retrievePaymentIntent($paymentIntentId);
            return $paymentIntent->status === 'succeeded';
        } catch (ApiErrorException $e) {
            Log::error('Stripe payment confirmation failed', [
                'payment_intent_id' => $paymentIntentId,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Get the charge ID from a succeeded Payment Intent.
     *
     * @param string $paymentIntentId
     * @return string|null
     */
    public function getChargeId(string $paymentIntentId): ?string
    {
        try {
            $paymentIntent = $this->retrievePaymentIntent($paymentIntentId);
            if ($paymentIntent->status === 'succeeded' && !empty($paymentIntent->latest_charge)) {
                return $paymentIntent->latest_charge;
            }
        } catch (ApiErrorException $e) {
            Log::error('Failed to get charge ID', [
                'payment_intent_id' => $paymentIntentId,
                'error' => $e->getMessage(),
            ]);
        }
        return null;
    }

    /**
     * Mark order as paid after successful payment.
     *
     * @param Order $order
     * @param string $paymentIntentId
     * @return bool
     */
    public function markOrderAsPaid(Order $order, string $paymentIntentId): bool
    {
        try {
            $paymentIntent = $this->retrievePaymentIntent($paymentIntentId);

            if ($paymentIntent->status !== 'succeeded') {
                return false;
            }

            $order->update([
                'payment_status' => 'paid',
                'stripe_payment_intent_id' => $paymentIntentId,
                'stripe_charge_id' => $paymentIntent->latest_charge ?? null,
                'paid_at' => now(),
            ]);

            Log::info('Order marked as paid via Stripe', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'payment_intent_id' => $paymentIntentId,
            ]);

            return true;
        } catch (ApiErrorException $e) {
            Log::error('Failed to mark order as paid', [
                'order_id' => $order->id,
                'payment_intent_id' => $paymentIntentId,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Cancel a Payment Intent.
     *
     * @param string $paymentIntentId
     * @return bool
     */
    public function cancelPaymentIntent(string $paymentIntentId): bool
    {
        try {
            $this->stripe->paymentIntents->cancel($paymentIntentId);
            return true;
        } catch (ApiErrorException $e) {
            Log::error('Failed to cancel payment intent', [
                'payment_intent_id' => $paymentIntentId,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Create refund for a charge.
     *
     * @param string $chargeId
     * @param int|null $amount Amount in smallest currency unit, null for full refund
     * @return bool
     */
    public function refundCharge(string $chargeId, ?int $amount = null): bool
    {
        try {
            $params = ['charge' => $chargeId];
            if ($amount !== null) {
                $params['amount'] = $amount;
            }

            $this->stripe->refunds->create($params);
            return true;
        } catch (ApiErrorException $e) {
            Log::error('Failed to create refund', [
                'charge_id' => $chargeId,
                'amount' => $amount,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Convert amount to smallest currency unit (paisa for LKR).
     * Stripe requires amounts in smallest currency unit.
     *
     * @param float $amount
     * @return int
     */
    public static function toSmallestUnit(float $amount): int
    {
        // LKR uses 2 decimal places (100 cents = 1 rupee)
        return (int) round($amount * 100);
    }

    /**
     * Convert from smallest currency unit to display amount.
     *
     * @param int $amount
     * @return float
     */
    public static function fromSmallestUnit(int $amount): float
    {
        return $amount / 100;
    }
}
