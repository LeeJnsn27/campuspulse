<?php

$envPath = dirname(__DIR__) . '/.env';
$env = [];

if (file_exists($envPath)) {
    $parsed = parse_ini_file($envPath);
    if ($parsed === false) {
        throw new RuntimeException('Unable to load the .env file.');
    }
    $env = $parsed;
}

$getConfig = static function (string $key, $default = null) use ($env) {
    if (array_key_exists($key, $env) && $env[$key] !== '') {
        return $env[$key];
    }
    if (array_key_exists($key, $_ENV) && $_ENV[$key] !== '') {
        return $_ENV[$key];
    }
    $serverVal = getenv($key);
    if ($serverVal !== false && $serverVal !== '') {
        return $serverVal;
    }
    return $default;
};

// Application settings
define('APP_NAME', $getConfig('APP_NAME', 'CampusPulse'));
define('APP_ENV', $getConfig('APP_ENV', 'production'));
define('APP_DEBUG', filter_var(
    $getConfig('APP_DEBUG', false),
    FILTER_VALIDATE_BOOLEAN
));
define('APP_TIMEZONE', $getConfig('APP_TIMEZONE', 'Asia/Manila'));

// Set application timezone
if (!in_array(APP_TIMEZONE, timezone_identifiers_list(), true)) {
    throw new RuntimeException('Invalid application timezone.');
}

date_default_timezone_set(APP_TIMEZONE);