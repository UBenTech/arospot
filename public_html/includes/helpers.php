<?php
// Start the session
session_start();

/**
 * Escapes HTML to prevent XSS attacks.
 *
 * @param string $string The string to escape.
 * @return string The escaped string.
 */
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Generates a CSRF token.
 *
 * @return string The CSRF token.
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validates a CSRF token.
 *
 * @param string $token The CSRF token to validate.
 * @return bool True if the token is valid, false otherwise.
 */
function validateCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Verifies the signature for a device API request.
 *
 * @param array $params The request parameters (e.g., $_POST).
 * @param string $secret_token The device's secret token.
 * @return bool True if the signature is valid, false otherwise.
 */
function verifyDeviceSignature(array $params, $secret_token) {
    if (!isset($params['signature'])) {
        return false;
    }

    $signature_to_verify = $params['signature'];
    unset($params['signature']);

    // Sort the parameters by key to create a consistent query string.
    ksort($params);

    // Build the query string from the sorted parameters.
    $data_string = http_build_query($params);

    $expected_signature = hash_hmac('sha256', $data_string, $secret_token);

    return hash_equals($expected_signature, $signature_to_verify);
}
