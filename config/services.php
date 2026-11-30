<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
        'guzzle' => [
            'verify' => env(
                'GOOGLE_CURL_VERIFY',
                file_exists(storage_path('certs/cacert.pem'))
                    ? storage_path('certs/cacert.pem')
                    : (file_exists('C:/xampp/php/extras/ssl/cacert.pem') ? 'C:/xampp/php/extras/ssl/cacert.pem' : true)
            ),
        ],
    ],

    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'merchant_id' => env('MIDTRANS_MERCHANT_ID'),
        'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
        'snap_url' => env('MIDTRANS_IS_PRODUCTION', false)
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js',
        'api_url' => env('MIDTRANS_IS_PRODUCTION', false)
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com',
        'snap_api_url' => env('MIDTRANS_IS_PRODUCTION', false)
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions',
        'curl_verify' => env(
            'MIDTRANS_CURL_VERIFY',
            file_exists(storage_path('certs/cacert.pem'))
                ? storage_path('certs/cacert.pem')
                : (file_exists('C:/xampp/php/extras/ssl/cacert.pem') ? 'C:/xampp/php/extras/ssl/cacert.pem' : true)
        ),
    ],

    'rajaongkir' => [
        'api_key' => env('RAJAONGKIR_API_KEY'),
        'package' => env('RAJAONGKIR_PACKAGE', 'starter'), // starter | basic | pro
        'base_url' => env('RAJAONGKIR_BASE_URL', 'https://api.rajaongkir.com/starter/'),
        'origin' => env('RAJAONGKIR_ORIGIN_CITY_ID', '256'), // 256 = Kota Malang
        'origin_type' => env('RAJAONGKIR_ORIGIN_TYPE', 'city'),
        'couriers' => array_values(array_filter(explode(',', (string) env('RAJAONGKIR_COURIERS', 'jne,pos,tiki')))),
        'default_weight' => (int) env('RAJAONGKIR_DEFAULT_WEIGHT', 1000), // gram (1 kg minimum kurir)
        'cache_ttl' => (int) env('RAJAONGKIR_CACHE_TTL', 604800), // 7 hari
        'curl_verify' => env(
            'RAJAONGKIR_CURL_VERIFY',
            file_exists(storage_path('certs/cacert.pem'))
                ? storage_path('certs/cacert.pem')
                : (file_exists('C:/xampp/php/extras/ssl/cacert.pem') ? 'C:/xampp/php/extras/ssl/cacert.pem' : true)
        ),
    ],

];
