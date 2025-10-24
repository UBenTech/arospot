<?php

namespace App\Services;

class RadiusService
{
    private array $config;

    public function __construct()
    {
        $this->config = require __DIR__ . '/../../config/config.php';
    }

    public function disconnect(string $username, ?string $framedIpAddress = null, ?string $acctSessionId = null): bool
    {
        $radiusConfig = $this->config['radius'];
        $host = $radiusConfig['coa_host'];
        $port = $radiusConfig['coa_port'];
        $secret = $radiusConfig['secret'];
        $radclientPath = $radiusConfig['radclient_path'];

        if (!file_exists($radclientPath)) {
            error_log("radclient not found at {$radclientPath}");
            // As a fallback, try a simple UDP CoA client (more complex to implement here)
            // For now, we'll just log and return false.
            return false;
        }

        // Build the attributes string for the CoA request
        $attributes = "User-Name={$username}";
        if ($framedIpAddress) {
            $attributes .= ",Framed-IP-Address={$framedIpAddress}";
        }
        if ($acctSessionId) {
            $attributes .= ",Acct-Session-Id={$acctSessionId}";
        }

        // The command needs to be properly escaped
        $command = sprintf(
            'echo %s | %s -x %s:%s disconnect %s',
            escapeshellarg($attributes),
            escapeshellcmd($radclientPath),
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($secret)
        );

        // Execute the command
        exec($command, $output, $returnVar);

        // Check if the command was successful
        if ($returnVar === 0) {
            return true;
        } else {
            // Log the output for debugging
            error_log("radclient failed: " . implode("\n", $output));
            return false;
        }
    }
}
