<?php

define('APP_NAME',    'Nexora');
define('APP_VERSION', '1.0.0');
define('APP_DEBUG',   false);

if (APP_DEBUG) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    error_reporting(0);
}

// ── Auto-detect URL — works on any domain, subdomain or subfolder ──────
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
             || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
            ? 'https' : 'http';

$host   = $_SERVER['HTTP_HOST'] ?? 'localhost';

// If public/ is the document root (subdomain), SCRIPT_NAME is /index.php
// If public/ is a subfolder (localhost), SCRIPT_NAME is /nexora/public/index.php
$script = dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php');
$base   = rtrim($script, '/\\');

// If base ends up empty or just a slash, keep it empty
if ($base === '/' || $base === '\\') $base = '';

define('APP_URL', $protocol . '://' . $host . $base);
// ─────────────────────────────────────────────────────────────────────

date_default_timezone_set('UTC');