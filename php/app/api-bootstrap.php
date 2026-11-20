
<?php

// Prevent PHP errors from appearing in API responses.
ini_set('display_errors', '0');
ini_set('log_errors', '1');

error_reporting(E_ALL);

// Load the shared API response helper.
require_once __DIR__ . '/api-response.php';

// Handle unexpected PHP exceptions.
set_exception_handler(function (Throwable $exception): void {

    error_log('API error: ' . $exception->getMessage());

    api_response(
        false,
        'An unexpected server error occurred.',
        null,
        500
    );
});

// Load application configuration.
require_once dirname(__DIR__, 2) . '/config/app.php';

// Load PostgreSQL PDO connection.
require_once dirname(__DIR__, 2) . '/config/database.php';

// Set the default API response content type.
header('Content-Type: application/json; charset=utf-8');
