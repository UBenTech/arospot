<?php

return [
    'app' => [
        'name' => 'wifi-billing-php',
        'base_url' => 'http://localhost:8000', // Change this to your actual domain
        'primary_color' => 'blue',
    ],
    'db' => [
        'host' => '127.0.0.1',
        'name' => 'wifi_billing',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'pesapal' => [
        'env' => 'sandbox', // sandbox or live
        'consumer_key' => 'YOUR_PESAPAL_CONSUMER_KEY',
        'consumer_secret' => 'YOUR_PESAPAL_CONSUMER_SECRET',
        'base_url_sandbox' => 'https://cybqa.pesapal.com/pesapalv3',
        'base_url_live' => 'https://pay.pesapal.com/v3',
        'callback_url' => 'http://localhost:8000/webhook/pesapal', // Must be publicly accessible
        'redirect_url' => 'http://localhost:8000/success',
    ],
    'sms' => [
        'api_key' => 'YOUR_AFRICAS_TALKING_API_KEY',
        'username' => 'YOUR_AFRICAS_TALKING_USERNAME',
        'sender_id' => '', // Optional
    ],
    'radius' => [
        'coa_host' => '127.0.0.1',
        'coa_port' => 3799,
        'secret' => 'YOUR_RADIUS_SECRET',
        'radclient_path' => '/usr/bin/radclient',
    ],
];
