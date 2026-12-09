<?php

$envPath = dirname(__DIR__) . '/.env';
$env = [];

if (file_exists($envPath)) {
    $parsedEnv = parse_ini_file($envPath);
    if ($parsedEnv === false) {
        throw new RuntimeException('Unable to load the .env file.');
    }
    $env = $parsedEnv;
}

$getConfig = static function (string $key, ?string $default = null) use ($env): ?string {
    if (array_key_exists($key, $env) && $env[$key] !== '') {
        return (string) $env[$key];
    }
    if (array_key_exists($key, $_ENV) && $_ENV[$key] !== '') {
        return (string) $_ENV[$key];
    }
    $envVal = getenv($key);
    if ($envVal !== false && $envVal !== '') {
        return (string) $envVal;
    }
    return $default;
};

// Application settings
define('APP_NAME', $getConfig('APP_NAME', 'CampusPulse'));
define('APP_ENV', $getConfig('APP_ENV', 'local'));
define('APP_DEBUG', filter_var(
    $getConfig('APP_DEBUG', 'false'),
    FILTER_VALIDATE_BOOLEAN
));
define('APP_TIMEZONE', $getConfig('APP_TIMEZONE', 'Asia/Manila'));
define('APP_URL', rtrim($getConfig('APP_URL', '') ?? '', '/'));

// Set application timezone
if (!in_array(APP_TIMEZONE, timezone_identifiers_list(), true)) {
    throw new RuntimeException('Invalid application timezone.');
}

date_default_timezone_set(APP_TIMEZONE);