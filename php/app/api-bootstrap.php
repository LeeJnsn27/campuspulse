<?php

if (ob_get_level() === 0) {
    ob_start();
}

// Prevent PHP errors from appearing in API responses.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/api-response.php';

set_exception_handler(function (Throwable $exception): void {
    error_log('API error: ' . $exception->getMessage());
    api_response(
        false,
        'An unexpected server error occurred.',
        null,
        500
    );
});

require_once dirname(__DIR__, 2) . '/config/app.php';

// Configure PHP sessions.
if (is_dir('/tmp') && is_writable('/tmp')) {
    session_save_path('/tmp');
}

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

$isSecure = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isSecure,
    'httponly' => true,
    'samesite' => 'Lax'
]);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once dirname(__DIR__, 2) . '/config/database.php';

header('Content-Type: application/json; charset=utf-8');