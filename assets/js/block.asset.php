<?php
/**
 * Script metadata for block.js.
 */

$bacon_ipsum_version = defined('BACON_IPSUM_VERSION') ? BACON_IPSUM_VERSION : '1.0.0';

if (defined('SCRIPT_DEBUG') && SCRIPT_DEBUG) {
    $bacon_ipsum_mtime = @filemtime(__DIR__ . '/block.js');

    if ($bacon_ipsum_mtime) {
        $bacon_ipsum_version = (string) $bacon_ipsum_mtime;
    }
}

return array(
    'dependencies' => array(
        'wp-api-fetch',
        'wp-block-editor',
        'wp-blocks',
        'wp-components',
        'wp-data',
        'wp-element',
        'wp-i18n',
    ),
    'version' => $bacon_ipsum_version,
);
