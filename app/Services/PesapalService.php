<?php

namespace App\Services;

use App\Models\Payment;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class PesapalService
{
    private Client $client;
    private array $config;
    private string $tokenCacheFile;

    public function __construct()
    {
        $this->config = require __DIR__ . '/../../config/config.php';
        $pesapalConfig = $this->config['pesapal'];

        $baseUrl = $pesapalConfig['env'] === 'sandbox'
            ? $pesapalConfig['base_url_sandbox']
            : $pesapalConfig['base_url_live'];

        $this->client = new Client(['base_uri' => $baseUrl]);
        $this->tokenCacheFile = __DIR__ . '/../../storage/cache/pesapal_token.json';
    }

    private function getToken(): ?string
    {
        // Try to get token from cache
        if (file_exists($this->tokenCacheFile)) {
            $cache = json_decode(file_get_contents($this->tokenCacheFile), true);
            if ($cache && $cache['expires_at'] > time()) {
                return $cache['token'];
            }
        }

        // If not cached or expired, request a new one
        try {
            $response = $this->client->post('/api/Auth/RequestToken', [
                'json' => [
                    'consumer_key' => $this->config['pesapal']['consumer_key'],
                    'consumer_secret' => $this->config['pesapal']['consumer_secret'],
                ],
            ]);

            if ($response->getStatusCode() === 200) {
                $data = json_decode($response->getBody(), true);
                // Cache the token with expiry (Pesapal tokens last 5 minutes)
                file_put_contents($this->tokenCacheFile, json_encode([
                    'token' => $data['token'],
                    'expires_at' => time() + 240, // Cache for 4 minutes
                ]));
                return $data['token'];
            }
        } catch (RequestException $e) {
            // Log error in a real app
            return null;
        }
        return null;
    }

    public function createOrder(Payment $payment): ?string
    {
        $token = $this->getToken();
        if (!$token) return null;

        $billingAddress = json_decode($payment->metadata, true);

        try {
            $response = $this->client->post('/api/Transactions/SubmitOrderRequest', [
                'headers' => ['Authorization' => 'Bearer ' . $token],
                'json' => [
                    'id' => $payment->merchant_ref,
                    'currency' => $payment->currency,
                    'amount' => $payment->amount_cents / 100,
                    'description' => 'Wi-Fi Plan Purchase',
                    'callback_url' => $this->config['pesapal']['callback_url'],
                    'redirect_mode' => 'REDIRECT',
                    'billing_address' => [
                        'phone_number' => $billingAddress['phone'] ?? '',
                        'country_code' => 'UG', // Assuming Uganda for now
                    ]
                ],
            ]);

            if ($response->getStatusCode() === 200) {
                $data = json_decode($response->getBody(), true);
                return $data['redirect_url'] ?? null;
            }
        } catch (RequestException $e) {
             // Log error in a real app
            return null;
        }
        return null;
    }

    public function getStatusByRef(string $merchantRef): ?string
    {
        $token = $this->getToken();
        if (!$token) return null;

        try {
            $response = $this->client->get('/api/Transactions/GetTransactionStatus', [
                'headers' => ['Authorization' => 'Bearer ' . $token],
                'query' => ['merchant_reference' => $merchantRef],
            ]);

            if ($response->getStatusCode() === 200) {
                $data = json_decode($response->getBody(), true);
                return $data['status_code'] ?? null; // e.g., 'COMPLETED', 'FAILED'
            }
        } catch (RequestException $e) {
            // Log error in a real app
            return null;
        }
        return null;
    }
}
