<?php
/**
 * PHP version compatibility polyfills.
 *
 * Nexora is written against PHP 8.0+ syntax but some hosts (especially
 * budget shared hosting) still default to PHP 7.4. Rather than requiring
 * every customer to change their hosting's PHP version, we polyfill the
 * handful of PHP 8.0-only functions this app relies on. If the host is
 * already running PHP 8.0+, these definitions are silently skipped
 * because the native functions already exist.
 *
 * This file must be required before ANY other application file.
 */

if (!function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool {
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}

if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool {
        return $needle === '' || strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}

if (!function_exists('str_ends_with')) {
    function str_ends_with(string $haystack, string $needle): bool {
        if ($needle === '') return true;
        $needleLen = strlen($needle);
        return $needleLen <= strlen($haystack)
            && substr_compare($haystack, $needle, -$needleLen) === 0;
    }
}

// Report the running PHP version so support/diagnostics can see it if needed.
if (!defined('NEXORA_PHP_VERSION')) {
    define('NEXORA_PHP_VERSION', PHP_VERSION);
}

if (version_compare(PHP_VERSION, '7.4.0', '<')) {
    // Below our documented minimum entirely — fail loudly and clearly
    // instead of letting cryptic syntax errors confuse the customer.
    http_response_code(500);
    die(
        'Nexora requires PHP 7.4 or higher. Your server is running PHP ' .
        PHP_VERSION . '. Please ask your host to upgrade your PHP version ' .
        'in your hosting control panel, then reload this page.'
    );
}
