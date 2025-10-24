<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class SmsService
{
    private Client $client;
    private array $config;

    public function __construct()
    {
        $this->config = require __DIR__ . '/../../config/config.php';
        $smsConfig = $this->config['sms'];

        // Africa's Talking API endpoint for sending SMS
        $this->client = new Client(['base_uri' => 'https://api.africastalking.com/version1/']);
    }

    public function send(string $phone, string $message): bool
    {
        $smsConfig = $this->config['sms'];

        try {
            $response = $this->client->post('messaging', [
                'headers' => [
                    'ApiKey' => $smsConfig['api_key'],
                    'Accept' => 'application/json',
                ],
                'form_params' => [
                    'username' => $smsConfig['username'],
                    'to' => $phone,
                    'message' => $message,
                    'from' => $smsConfig['sender_id'] ?? null, // Optional sender ID
                ],
            ]);

            return $response->getStatusCode() === 201; // 201 Created is success for AT
        } catch (RequestException $e) {
            // Log the error in a real-world application
            error_log('SMS Sending Error: ' . $e->getMessage());
            return false;
        }
    }
}
