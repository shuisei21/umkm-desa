<?php

return [
    'auth' => [
        'max_failed_attempts' => (int) env('AUTH_MAX_FAILED_ATTEMPTS', 3),
        'locked_message' => 'Akun terkunci. Hubungi admin desa untuk membuka akses.',
        'invalid_credentials_message' => 'Email atau kata sandi tidak sesuai.',
    ],

    'payment' => [
        'driver' => env('PAYMENT_GATEWAY_DRIVER', 'midtrans'),
        'expiry_minutes' => (int) env('PAYMENT_EXPIRY_MINUTES', 1440),
        'midtrans' => [
            'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
            'server_key' => env('MIDTRANS_SERVER_KEY', ''),
            'client_key' => env('MIDTRANS_CLIENT_KEY', ''),
            'merchant_id' => env('MIDTRANS_MERCHANT_ID', ''),
            'sandbox_url' => 'https://api.sandbox.midtrans.com/v2/charge',
            'production_url' => 'https://api.midtrans.com/v2/charge',
        ],
    ],

    'shipping' => [
        'rajaongkir' => [
            'api_key' => env('RAJAONGKIR_API_KEY', ''),
            'base_url' => env('RAJAONGKIR_BASE_URL', 'https://api.rajaongkir.com/starter'),
        ],
    ],

    'whatsapp' => [
        'webhook_url' => env('WHATSAPP_WEBHOOK_URL', ''),
        'api_token' => env('WHATSAPP_API_TOKEN', ''),
    ],

    'default_production_stages' => [
        'Pesanan diterima',
        'Bahan disiapkan',
        'Sedang diproduksi',
        'Pengemasan',
        'Siap diambil/dikirim',
    ],
];
