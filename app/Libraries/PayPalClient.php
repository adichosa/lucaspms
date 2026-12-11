<?php

namespace App\Libraries;

class PayPalClient
{
    private string $clientId;
    private string $clientSecret;
    private string $baseUrl;

    public function __construct()
    {
        $this->clientId = trim((string) env('PAYPAL_CLIENT_ID', ''));
        $this->clientSecret = trim((string) env('PAYPAL_CLIENT_SECRET', ''));
        $mode = strtolower(trim((string) env('PAYPAL_MODE', 'sandbox')));
        $this->baseUrl = $mode === 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';
        if ($this->clientId === '' || $this->clientSecret === '') throw new \RuntimeException('PayPal is not configured.');
    }

    public static function configured(): bool
    {
        return trim((string) env('PAYPAL_CLIENT_ID', '')) !== ''
            && trim((string) env('PAYPAL_CLIENT_SECRET', '')) !== '';
    }

    public function getSubscription(string $subscriptionId): array
    {
        return $this->request('GET', '/v1/billing/subscriptions/' . rawurlencode($subscriptionId));
    }

    public function cancelSubscription(string $subscriptionId, string $reason): void
    {
        $this->request('POST', '/v1/billing/subscriptions/' . rawurlencode($subscriptionId) . '/cancel', [
            'reason' => $reason,
        ]);
    }

    public function verifyWebhook(array $headers, array $event): bool
    {
        $webhookId = trim((string) env('PAYPAL_WEBHOOK_ID', ''));
        if ($webhookId === '') throw new \RuntimeException('PayPal webhook verification is not configured.');

        $payload = [
            'transmission_id' => $headers['paypal-transmission-id'] ?? '',
            'transmission_time' => $headers['paypal-transmission-time'] ?? '',
            'cert_url' => $headers['paypal-cert-url'] ?? '',
            'auth_algo' => $headers['paypal-auth-algo'] ?? '',
            'transmission_sig' => $headers['paypal-transmission-sig'] ?? '',
            'webhook_id' => $webhookId,
            'webhook_event' => $event,
        ];
        foreach (['transmission_id', 'transmission_time', 'cert_url', 'auth_algo', 'transmission_sig'] as $key) {
            if ($payload[$key] === '') return false;
        }

        $result = $this->request('POST', '/v1/notifications/verify-webhook-signature', $payload);
        return ($result['verification_status'] ?? '') === 'SUCCESS';
    }

    private function request(string $method, string $path, ?array $payload = null): array
    {
        if (!function_exists('curl_init')) throw new \RuntimeException('The cURL extension is required for PayPal payments.');
        $token = $this->accessToken();
        $curl = curl_init($this->baseUrl . $path);
        curl_setopt_array($curl, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $token, 'Accept: application/json', 'Content-Type: application/json'],
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 25,
        ]);
        if ($payload !== null) curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($payload, JSON_THROW_ON_ERROR));
        $raw = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);
        curl_close($curl);
        if ($raw === false || $status < 200 || $status >= 300) {
            log_message('error', 'PayPal API request failed. HTTP {status}; {error}', ['status' => $status, 'error' => $error]);
            throw new \RuntimeException('PayPal could not verify or update the subscription.');
        }
        if ($status === 204 || trim((string) $raw) === '') return [];
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) throw new \RuntimeException('PayPal returned an invalid response.');
        return $decoded;
    }

    private function accessToken(): string
    {
        $curl = curl_init($this->baseUrl . '/v1/oauth2/token');
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => $this->clientId . ':' . $this->clientSecret,
            CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
            CURLOPT_HTTPHEADER => ['Accept: application/json', 'Accept-Language: en_US', 'Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_POSTFIELDS => 'grant_type=client_credentials',
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 20,
        ]);
        $raw = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);
        curl_close($curl);
        if ($raw === false || $status < 200 || $status >= 300) {
            log_message('error', 'PayPal OAuth request failed. HTTP {status}; {error}', ['status' => $status, 'error' => $error]);
            throw new \RuntimeException('PayPal credentials could not be verified.');
        }
        $decoded = json_decode($raw, true);
        $token = $decoded['access_token'] ?? null;
        if (!is_string($token) || $token === '') throw new \RuntimeException('PayPal returned no access token.');
        return $token;
    }
}
