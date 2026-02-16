<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Stripe API Keys
    |--------------------------------------------------------------------------
    |
    | Your Stripe API keys. The secret key is used server-side,
    | and the publishable key is used client-side in Stripe Elements.
    |
    */

    'secret_key' => env('STRIPE_SECRET_KEY'),
    'publishable_key' => env('STRIPE_PUBLISHABLE_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Stripe Webhook Secret
    |--------------------------------------------------------------------------
    |
    | Your Stripe webhook signing secret. This is used to verify
    | webhook payloads sent from Stripe.
    |
    */

    'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    |
    | The default currency for Stripe payments.
    | Note: 'lkr' for Sri Lankan Rupee
    |
    */

    'currency' => env('STRIPE_CURRENCY', 'lkr'),

    /*
    |--------------------------------------------------------------------------
    | Stripe API Version
    |--------------------------------------------------------------------------
    |
    | Optionally specify the Stripe API version to use.
    |
    */

    'api_version' => env('STRIPE_API_VERSION', '2024-12-18.acacia'),
];
