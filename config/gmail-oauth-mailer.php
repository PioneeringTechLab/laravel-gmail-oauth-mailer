<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Gmail OAuth2 Mail Transport Name
    |--------------------------------------------------------------------------
    |
    | This is the transport name used in config/mail.php:
    |
    | 'transport' => 'gmail-oauth'
    |
    */

    'transport' => env('GMAIL_OAUTH_TRANSPORT', 'gmail-oauth'),

    /*
    |--------------------------------------------------------------------------
    | OAuth2 Credentials
    |--------------------------------------------------------------------------
    */

    'email' => env('GMAIL_OAUTH_EMAIL'),

    'client_id' => env('GMAIL_OAUTH_CLIENT_ID'),

    'client_secret' => env('GMAIL_OAUTH_CLIENT_SECRET'),

    'refresh_token' => env('GMAIL_OAUTH_REFRESH_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | OAuth2 Scope
    |--------------------------------------------------------------------------
    */

    'scope' => env('GMAIL_OAUTH_SCOPE', 'https://mail.google.com/'),

    /*
    |--------------------------------------------------------------------------
    | SMTP Settings
    |--------------------------------------------------------------------------
    */

    'host' => env('GMAIL_OAUTH_HOST', 'smtp.gmail.com'),

    'port' => (int) env('GMAIL_OAUTH_PORT', 587),

    /*
    |--------------------------------------------------------------------------
    | Encryption
    |--------------------------------------------------------------------------
    |
    | Supported values:
    | - tls: STARTTLS, typically port 587
    | - ssl: implicit SSL, typically port 465
    | - null/empty: no explicit SSL
    |
    */

    'encryption' => env('GMAIL_OAUTH_ENCRYPTION', 'tls'),
];
