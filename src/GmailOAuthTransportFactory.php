<?php

namespace PioneeringTechLab\GmailOAuthMailer;

use Google\Client as GoogleClient;
use Symfony\Component\Mailer\Transport\Smtp\Auth\XOAuth2Authenticator;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;

class GmailOAuthTransportFactory
{
    public function make(array $config): EsmtpTransport
    {
        $email = $config['email'] ?? null;
        $clientId = $config['client_id'] ?? null;
        $clientSecret = $config['client_secret'] ?? null;
        $refreshToken = $config['refresh_token'] ?? null;
        $scope = $config['scope'] ?? null;
        $host = $config['host'] ?? null;
        $port = (int) ($config['port'] ?? 0);
        $encryption = $config['encryption'] ?? null;

        if (! $email || ! $clientId || ! $clientSecret || ! $refreshToken) {
            throw new \RuntimeException('Missing Gmail OAuth mail credentials.');
        }

        if (! $scope || ! $host || ! $port) {
            throw new \RuntimeException('Missing Gmail OAuth SMTP configuration.');
        }

        $googleClient = new GoogleClient();
        $googleClient->setClientId($clientId);
        $googleClient->setClientSecret($clientSecret);
        $googleClient->setScopes([$scope]);
        $googleClient->refreshToken($refreshToken);

        $accessToken = $googleClient->getAccessToken();

        if (! isset($accessToken['access_token'])) {
            throw new \RuntimeException('Unable to refresh Gmail OAuth access token.');
        }

        $useSsl = $encryption === 'ssl';

        $transport = new EsmtpTransport($host, $port, $useSsl);
        $transport->setUsername($email);

        // Symfony's XOAUTH2 authenticator uses the password field as the OAuth access token.
        $transport->setPassword($accessToken['access_token']);

        // Force SMTP XOAUTH2 instead of LOGIN / PLAIN auth.
        $transport->setAuthenticators([
            new XOAuth2Authenticator(),
        ]);

        return $transport;
    }
}
