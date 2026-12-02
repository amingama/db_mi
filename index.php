<?php
/**
 * DB_MI - Ministério do Interior
 * Entry point forwarding to Laravel public directory
 */
define('LARAVEL_START', microtime(true));

// Determine if the request is for an existing static file in public
$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? ''
);

// If running in root directory via XAMPP Apache
if (file_exists(__DIR__ . '/public/index.php')) {
    require __DIR__ . '/public/index.php';
}
