<?php

if (ob_get_level() === 0) {
    ob_start();
}

require_once dirname(__DIR__, 2) . '/app/api-bootstrap.php';
require_once dirname(__DIR__, 2) . '/app/request.php';
require_once dirname(__DIR__, 2) . '/app/validation.php';
require_once dirname(__DIR__, 2) . '/app/auth.php';

require_method('POST');
require_csrf_token();

$data = get_json_input();

$email = require_field($data, 'email');
$password = require_field($data, 'password');

if (!is_string($email) || !is_string($password)) {
    api_response(false, 'Invalid input.', null, 422);
}

$email = strtolower(trim($email));

$stmt = $pdo->prepare(
    'SELECT id, display_name, email, password_hash, role, status
     FROM users
     WHERE email = :email'
);

$stmt->execute([
    'email' => $email
]);

$user = $stmt->fetch();

if (
    !$user ||
    !password_verify($password, $user['password_hash'])
) {
    api_response(
        false,
        'Invalid email or password.',
        null,
        401
    );
}

if ($user['status'] !== 'active') {
    api_response(
        false,
        'This account is not currently active.',
        null,
        403
    );
}

// Start the authenticated session.
regenerate_user_session((int) $user['id']);

api_response(
    true,
    'Login successful.',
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
