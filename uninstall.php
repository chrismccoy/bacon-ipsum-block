<?php
/**
 * Uninstall script.
 * Runs when the plugin is deleted
 */

// Exit if accessed directly or not uninstalling.
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

require_once __DIR__ . '/includes/class-cache-manager.php';

/**
 * Clean up plugin data on uninstall, across every site on multisite.
 */
function bacon_ipsum_uninstall() {
    (new BaconIpsum\Cache_Manager())->flush_network();
}

bacon_ipsum_uninstall();
