<?php

namespace PioneeringTechLab\GmailOAuthMailer;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;

class GmailOAuthMailerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/gmail-oauth-mailer.php',
            'gmail-oauth-mailer'
        );

        $this->app->singleton(GmailOAuthTransportFactory::class);
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/gmail-oauth-mailer.php' => config_path('gmail-oauth-mailer.php'),
        ], 'gmail-oauth-mailer-config');

        $transportName = config('gmail-oauth-mailer.transport', 'gmail-oauth');

        Mail::extend($transportName, function () {
            return $this->app
                ->make(GmailOAuthTransportFactory::class)
                ->make(config('gmail-oauth-mailer'));
        });
    }
}
