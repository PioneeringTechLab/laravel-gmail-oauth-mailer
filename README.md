# Laravel Gmail OAuth Mailer

Gmail OAuth2 SMTP XOAUTH2 mail transport for Laravel 10, 11, and 12 using Symfony Mailer.

## Installation

Run the following command on your Laravel project root directory:

```bash
composer require pioneeringtechlab/laravel-gmail-oauth-mailer:^1.0
```

## Publish config

```bash
php artisan vendor:publish --tag=gmail-oauth-mailer-config
```

## Configure Laravel mailer

In `config/mail.php`, add a mailer:

```php
'mailers' => [
    // ...

    'gmail-oauth' => [
        'transport' => 'gmail-oauth',
    ],
],
```

## Environment variables

```env
MAIL_MAILER=gmail-oauth
MAIL_FROM_ADDRESS=youraddress@gmail.com
MAIL_FROM_NAME="${APP_NAME}"

GMAIL_OAUTH_EMAIL=youraddress@gmail.com
GMAIL_OAUTH_CLIENT_ID=your-google-client-id
GMAIL_OAUTH_CLIENT_SECRET=your-google-client-secret
GMAIL_OAUTH_REFRESH_TOKEN=your-refresh-token

GMAIL_OAUTH_SCOPE=https://mail.google.com/
GMAIL_OAUTH_HOST=smtp.gmail.com
GMAIL_OAUTH_PORT=587
GMAIL_OAUTH_ENCRYPTION=tls
```

After editing env/config values:

```bash
php artisan config:clear
```

## Notes

- For Gmail SMTP OAuth2, the usual scope is `https://mail.google.com/`.
- Port `587` normally uses `GMAIL_OAUTH_ENCRYPTION=tls`.
- Port `465` normally uses `GMAIL_OAUTH_ENCRYPTION=ssl`.
- This package refreshes the access token when Laravel creates the mail transport. It does not cache the access token.
