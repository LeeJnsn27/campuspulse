
<?php

$env = parse_ini_file(__DIR__ . '/../.env');

if ($env === false) {
    throw new RuntimeException('Unable to load the .env file.');
}

$host = $env['DB_HOST'] ?? '127.0.0.1';
$port = $env['DB_PORT'] ?? '5432';
$dbname = $env['DB_NAME'] ?? 'campuspulse';
$username = $env['DB_USER'] ?? '';
$password = $env['DB_PASSWORD'] ?? '';

try {
    $pdo = new PDO(
        "pgsql:host={$host};port={$port};dbname={$dbname}",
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

