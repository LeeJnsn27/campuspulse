<?php

$envPath = __DIR__ . '/../.env';
$env = [];

if (file_exists($envPath)) {
    $parsedEnv = parse_ini_file($envPath);
    if ($parsedEnv === false) {
        throw new RuntimeException('Unable to load the .env file.');
    }
    $env = $parsedEnv;
}

$getDbConfig = static function (string $key, ?string $default = null) use ($env): ?string {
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

$host = $getDbConfig('DB_HOST', '127.0.0.1');
$port = $getDbConfig('DB_PORT', '5432');
$dbname = $getDbConfig('DB_NAME', 'campuspulse');
$username = $getDbConfig('DB_USER', '');
$password = $getDbConfig('DB_PASSWORD', '');

$dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";

if (str_contains($host, 'neon.tech')) {
    $endpointId = explode('.', $host)[0];
    $endpointId = preg_replace('/-pooler$/', '', $endpointId);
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