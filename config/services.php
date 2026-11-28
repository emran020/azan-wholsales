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
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'facebook' => [

        'client_id' => '1265910360666082',

        'client_secret' => '9fbfae8af893800f51957bbbfbeee53f',

        'redirect' => 'https://saverspharma.com/suadmin/auth/facebook/callback',

    ],

    'rokomari' => [
        'dev_url' => env('ROKOMARI_API_DEV_URL'),
        'production_url' => env('ROKOMARI_API_PRODUCTION_URL'),
        'api_key' => env('ROKOMARI_API_KEY'),
        'secret_Key' => env('ROKOMARI_SECRET_KEY'),
    ],

    'wp' => [
        'dev_url' => env('WP_API_DEV_URL'),
        'production_url' => env('WP_API_POD_URL'),
        'api_key' => env('WP_API_KEY'),
        'secret_Key' => env('WP_SECRET_KEY')
    ],

    'kireibd' => [
        'production_url' => env('KIREIBD_API_PRODUCTION_URL'),
        'api_key' => env('KIREIBD_API_KEY'),
        'secret_Key' => env('KIREIBD_SECRET_KEY')
    ],

    'beautyhub' => [
        'production_url' => env('BEAUTYHUB_API_PRODUCTION_URL'),
        'api_key' => env('BEAUTYHUB_API_KEY')
    ],
];
