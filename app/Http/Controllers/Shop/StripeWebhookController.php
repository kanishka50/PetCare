<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    /**
     * Handle Stripe webhook events.
     *
     * This serves as a backup verification for payments.
     * The primary verification happens in the checkout flow.
     */
    public function handle(Request $request): Response
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $webhookSecret = config('stripe.webhook_secret');

        // If no webhook secret is configured, skip signature verification
        // (useful for development without webhook setup)
        if (!$webhookSecret) {
            Log::warning('Stripe webhook secret not configured');
            return response('Webhook secret not configured', 400);
        }

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $webhookSecret);
        } catch (\UnexpectedValueException $e) {
            Log::error('Stripe webhook: Invalid payload', ['error' => $e->getMessage()]);
            return response('Invalid payload', 400);
        } catch (SignatureVerificationException $e) {
            Log::error('Stripe webhook: Invalid signature', ['error' => $e->getMessage()]);
            return response('Invalid signature', 400);
        }

        // Handle the event
        switch ($event->type) {
            case 'payment_intent.succeeded':
                $this->handlePaymentIntentSucceeded($event->data->object);
                break;

            case 'payment_intent.payment_failed':
                $this->handlePaymentIntentFailed($event->data->object);
                break;

            case 'charge.refunded':
                $this->handleChargeRefunded($event->data->object);
                break;

            default:
                Log::info('Stripe webhook: Unhandled event type', ['type' => $event->type]);
        }

        return response('Webhook handled', 200);
    }

    /**
     * Handle successful payment intent.
     * This is a backup in case the frontend confirmation fails.
     */
    protected function handlePaymentIntentSucceeded(object $paymentIntent): void
    {
        $paymentIntentId = $paymentIntent->id;

        Log::info('Stripe webhook: Payment intent succeeded', [
            'payment_intent_id' => $paymentIntentId,
        ]);

        // Find order by payment intent ID
        $order = Order::where('stripe_payment_intent_id', $paymentIntentId)->first();

        if (!$order) {
            // Order might not exist yet if webhook arrives before order creation
            Log::info('Stripe webhook: Order not found for payment intent', [
                'payment_intent_id' => $paymentIntentId,
            ]);
            return;
        }

        // If order payment is still pending, mark as paid
        if ($order->payment_status === 'pending') {
            $order->update([
                'payment_status' => 'paid',
                'stripe_charge_id' => $paymentIntent->latest_charge ?? null,
                'paid_at' => now(),
            ]);

            Log::info('Stripe webhook: Order marked as paid', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]);
        }
    }

    /**
     * Handle failed payment intent.
     */
    protected function handlePaymentIntentFailed(object $paymentIntent): void
    {
        $paymentIntentId = $paymentIntent->id;

        Log::warning('Stripe webhook: Payment intent failed', [
            'payment_intent_id' => $paymentIntentId,
            'error' => $paymentIntent->last_payment_error->message ?? 'Unknown error',
        ]);

        // Find order by payment intent ID
        $order = Order::where('stripe_payment_intent_id', $paymentIntentId)->first();

        if ($order && $order->payment_status === 'pending') {
            $order->update([
                'payment_status' => 'failed',
            ]);

            Log::info('Stripe webhook: Order marked as payment failed', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]);
        }
    }

    /**
     * Handle charge refunded event.
     */
    protected function handleChargeRefunded(object $charge): void
    {
        $chargeId = $charge->id;

        Log::info('Stripe webhook: Charge refunded', [
            'charge_id' => $chargeId,
            'amount_refunded' => $charge->amount_refunded,
        ]);

        // Find order by charge ID
        $order = Order::where('stripe_charge_id', $chargeId)->first();

        if ($order) {
            // Check if fully refunded
            if ($charge->refunded) {
                $order->update([
                    'payment_status' => 'refunded',
                ]);

                Log::info('Stripe webhook: Order marked as refunded', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                ]);
            }
        }
    }
}
