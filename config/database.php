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

$getDbConfig = static function (string $key, $default = null) use ($env) {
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

$host = $getDbConfig('DB_HOST', '127.0.0.1');
$port = $getDbConfig('DB_PORT', '5432');
$dbname = $getDbConfig('DB_NAME', 'campuspulse');
$username = $getDbConfig('DB_USER', '');
$password = $getDbConfig('DB_PASSWORD', '');

$dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";

if (str_contains($host, 'neon.tech')) {
    $endpointId = preg_replace('/-pooler$/', '', explode('.', $host)[0]);
    $dsn .= ";sslmode=require;options=endpoint={$endpointId}";
}

try {
    $pdo = new PDO(
        $dsn,
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    throw new RuntimeException(
        'CampusPulse database connection failed.',
        0,
        $e
    );
}