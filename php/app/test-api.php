
<?php

// Load the API foundation.
require_once __DIR__ . '/api-bootstrap.php';
require_once __DIR__ . '/request.php';
require_once __DIR__ . '/validation.php';

// Get the current HTTP method.
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

// GET: Test API foundation.
if ($method === 'GET') {

    require_method('GET');

    api_response(
        true,
        'CampusPulse API foundation is working!',
        [
            'application' => APP_NAME,
            'status' => 'online',
            'database' => isset($pdo) && $pdo instanceof PDO
                ? 'connected'
                : 'not connected',

            'validation' => [
                'valid_email' => validate_email('test@example.com'),
                'invalid_email' => !validate_email('invalid-email'),
                'valid_password' => validate_password('password123'),
                'invalid_password' => !validate_password('123'),
                'integer_range' => validate_integer_range(3, 1, 5),
                'allowed_value' => validate_allowed_value(
                    'student',
                    ['student', 'counselor']
                )
            ]
        ]
    );
}

// POST: Test JSON request handling.
if ($method === 'POST') {

    require_method('POST');

    $input = get_json_input();

    api_response(
        true,
        'JSON request received successfully.',
        [
            'received' => $input
        ]
    );
}

// Reject unsupported HTTP methods.
header('Allow: GET, POST');

api_response(
    false,
    'Method not allowed.',
    null,
    405
);
