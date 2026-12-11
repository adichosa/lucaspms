<?php

namespace App\Libraries;

class PayMongoClient
{
    private string $secretKey;

    public function __construct(?string $secretKey = null)
    {
        $this->secretKey = trim((string) ($secretKey ?? env('PAYMONGO_SECRET_KEY', '')));
        if ($this->secretKey === '') throw new \RuntimeException('PayMongo is not configured.');
    }

    public function createGcashCheckout(array $payment, array $plan, int $tenantId, string $successUrl, string $cancelUrl): array
    {
        $body = [
            'data' => [
                'attributes' => [
                    'line_items' => [[
                        'currency' => 'PHP',
                        'amount' => (int) $payment['amount_cents'],
                        'name' => 'LucasPMS ' . $plan['name'] . ' monthly subscription',
                        'quantity' => 1,
                    ]],
                    'payment_method_types' => ['gcash'],
                    'success_url' => $successUrl,
                    'cancel_url' => $cancelUrl,
                    'reference_number' => $payment['reference'],
                    'description' => 'LucasPMS subscription for ' . $plan['name'],
                    'metadata' => [
                        'tenant_id' => (string) $tenantId,
                        'plan_key' => $payment['plan_key'],
                        'billing_interval' => 'monthly',
                    ],
                ],
            ],
        ];

        return $this->request('POST', 'https://api.paymongo.com/v2/checkout_sessions', $body);
    }

    public function retrieveCheckout(string $checkoutId): array
    {
        return $this->request('GET', 'https://api.paymongo.com/v2/checkout_sessions/' . rawurlencode($checkoutId));
    }

    private function request(string $method, string $url, ?array $payload = null): array
    {
        if (!function_exists('curl_init')) throw new \RuntimeException('The cURL extension is required for PayMongo payments.');
        $curl = curl_init($url);
        $headers = ['Accept: application/json', 'Content-Type: application/json'];
        curl_setopt_array($curl, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
            CURLOPT_USERPWD => $this->secretKey . ':',
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 25,
        ]);
        if ($payload !== null) curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($payload, JSON_THROW_ON_ERROR));
        $raw = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);
        curl_close($curl);
        if ($raw === false || $status < 200 || $status >= 300) {
            log_message('error', 'PayMongo API request failed. HTTP {status}; {error}', ['status' => $status, 'error' => $error]);
            throw new \RuntimeException('PayMongo could not create or retrieve the checkout session.');
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) throw new \RuntimeException('PayMongo returned an invalid response.');
        return $decoded;
    }
}
