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
        'redirect' => env('GOOGLE_REDIRECT_URI', env('APP_URL') . '/auth/google/callback'),
        'guzzle' => [
            'verify' => env('GOOGLE_SSL_VERIFY', file_exists('C:/laragon/etc/ssl/cacert.pem') ? 'C:/laragon/etc/ssl/cacert.pem' : false),
        ],
    ],

    'fonnte' => [
        'token' => env('FONNTE_TOKEN', 'sAuhwd45Gjt7nD3M8qb9'),
        'url' => env('FONNTE_URL', 'https://api.fonnte.com/send'),
        'force_live_in_testing' => env('FONNTE_FORCE_LIVE_IN_TESTING', false),
    ],

    'nvidia' => [
        'api_key' => env('NVIDIA_API_KEY', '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'),
        'base_url' => env('NVIDIA_BASE_URL', 'https://integrate.api.nvidia.com/v1'),
        'default_model' => env('NVIDIA_DEFAULT_MODEL', 'nvidia/nemotron-3.5-bolt-e4b'),
        'force_live_in_testing' => env('NVIDIA_FORCE_LIVE_IN_TESTING', false),
    ],

];
