
<?php

$envPath = dirname(__DIR__) . '/.env';

if (!file_exists($envPath)) {
    throw new RuntimeException('.env file not found.');
}

$env = parse_ini_file($envPath);

if ($env === false) {
    throw new RuntimeException('Unable to load the .env file.');
}

// Application settings
define('APP_NAME', $env['APP_NAME'] ?? 'CampusPulse');
define('APP_ENV', $env['APP_ENV'] ?? 'local');
define('APP_DEBUG', filter_var(
    $env['APP_DEBUG'] ?? false,
    FILTER_VALIDATE_BOOLEAN
));
define('APP_TIMEZONE', $env['APP_TIMEZONE'] ?? 'Asia/Manila');
define('APP_URL', rtrim($env['APP_URL'] ?? '', '/'));

// Set application timezone
if (!in_array(APP_TIMEZONE, timezone_identifiers_list(), true)) {
    throw new RuntimeException('Invalid application timezone.');
}

date_default_timezone_set(APP_TIMEZONE);
