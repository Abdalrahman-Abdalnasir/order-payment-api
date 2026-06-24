<?php

return [
    'default_currency' => env('PAYMENT_DEFAULT_CURRENCY', 'USD'),

    'method_map' => [
        'credit_card' => 'credit_card',
        'paypal' => 'paypal',
    ],

    'gateways' => [
        'credit_card' => [
            'enabled' => env('PAYMENT_CREDIT_CARD_ENABLED', true),
            'api_key' => env('PAYMENT_CREDIT_CARD_API_KEY'),
            'api_secret' => env('PAYMENT_CREDIT_CARD_API_SECRET'),
        ],
        'paypal' => [
            'enabled' => env('PAYMENT_PAYPAL_ENABLED', true),
            'client_id' => env('PAYMENT_PAYPAL_CLIENT_ID'),
            'client_secret' => env('PAYMENT_PAYPAL_CLIENT_SECRET'),
            'mode' => env('PAYMENT_PAYPAL_MODE', 'sandbox'),
        ],
    ],
];
