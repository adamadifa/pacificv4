<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'wa_gateway' => [
        'url' => rtrim(env('WA_GATEWAY_URL', 'https://wa.portalmp.com'), '/'),
        'api_key' => env('WA_GATEWAY_API_KEY', 'uxlLxWx36Q4KzaPlbFMCsuCRO7MvXn'),
        'sender' => env('WA_GATEWAY_SENDER', '6289670444321'),
        'webhook_secret' => env('WA_WEBHOOK_SECRET'),
    ],

    'sync_api' => [
        'base_url' => env('SYNC_API_BASE_URL'),
        'mp_base_url' => env('SYNC_API_MP_BASE_URL'),
    ],

    'eletter' => [
        'url' => env('ELETTER_URL', 'https://surat.portalmp.com'),
        'sso_secret' => env('ELETTER_SSO_SECRET'),
    ],

];
