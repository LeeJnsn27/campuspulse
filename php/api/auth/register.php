
<?php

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

if (strlen($email) > 255 || !validate_email($email)) {
    api_response(false, 'Please provide a valid email address.', null, 422);
}

if (!validate_password($password, 8)) {
    api_response(
        false,
        'Password must be at least 8 characters long.',
        null,
        422
    );
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    'INSERT INTO users (email, password_hash, role)
     VALUES (:email, :password_hash, :role)
     RETURNING id, email, role, status, created_at'
);

try {
    $stmt->execute([
        'email' => $email,
        'password_hash' => $passwordHash,
        'role' => 'student'
    ]);

    $user = $stmt->fetch();

} catch (PDOException $e) {

    if ($e->getCode() === '23505') {
        api_response(
            false,
            'An account with this email already exists.',
            null,
            409
        );
    }

    throw $e;
}

api_response(
    true,
    'Account registered successfully.',
    [
        'user' => $user
    ],
    201
);
