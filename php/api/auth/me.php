
<?php

require_once dirname(__DIR__, 2) . '/app/api-bootstrap.php';
require_once dirname(__DIR__, 2) . '/app/request.php';
require_once dirname(__DIR__, 2) . '/app/auth.php';

require_method('GET');

$user = require_authentication($pdo);

api_response(
    true,
    'Authenticated user retrieved successfully.',
    [
        'user' => [
            'id' => $user['id'],
            'display_name' => $user['display_name'],
            'email' => $user['email'],
            'role' => $user['role']
        ],
        'csrf_token' => get_csrf_token()
    ]
);
