<?php
/**
 * Activates a device on the hotspot router.
 *
 * [STUB] This is a placeholder function. A real implementation would
 * interface with a specific router's API (e.g., MikroTik RouterOS API,
 * Cisco Meraki Dashboard API) to authorize the device.
 *
 * Common methods for activation include:
 * - Adding the MAC address to a walled garden bypass list (IP Bindings in MikroTik).
 * - Creating a temporary user account on the router.
 * - Using RADIUS Change of Authorization (CoA) messages.
 *
 * @param string $mac_address The MAC address of the device to activate.
 * @param int $duration_hours The number of hours the activation is valid for.
 * @return bool True on success, false on failure.
 */
function activateDeviceOnRouter($mac_address, $duration_hours) {
    // [STUB] For demonstration, this logs the action to a file instead of
    // making a real API call.
    $log_message = sprintf(
        "[%s] [STUB] Activating device %s for %d hours.\n",
        date('Y-m-d H:i:s'),
        $mac_address,
        $duration_hours
    );
    file_put_contents(__DIR__ . '/../router_api.log', $log_message, FILE_APPEND);

    // A real implementation should handle API connection errors,
    // authentication failures, and other potential issues.
    return true;
}

/**
 * Deactivates a device on the hotspot router.
 *
 * [STUB] This is a placeholder function. A real implementation would
 * make an API call to the router to remove the device's access.
 *
 * @param string $mac_address The MAC address of the device to deactivate.
 * @return bool True on success, false on failure.
 */
function deactivateDeviceOnRouter($mac_address) {
    // [STUB] Log the action to a file.
    $log_message = sprintf(
        "[%s] [STUB] Deactivating device %s.\n",
        date('Y-m-d H:i:s'),
        $mac_address
    );
    file_put_contents(__DIR__ . '/../router_api.log', $log_message, FILE_APPEND);

    return true;
}
