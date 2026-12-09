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

$displayName = require_field($data, 'display_name');
$email = require_field($data, 'email');
$password = require_field($data, 'password');

if (
    !is_string($displayName) ||
    !is_string($email) ||
    !is_string($password)
) {
    api_response(false, 'Invalid input.', null, 422);
}

$displayName = trim($displayName);
$email = strtolower(trim($email));

if (
    $displayName === '' ||
    strlen($displayName) > 150
) {
    api_response(
        false,
        'Display name must be between 1 and 150 characters.',
        null,
        422
    );
}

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
    'INSERT INTO users (display_name, email, password_hash, role)
     VALUES (:display_name, :email, :password_hash, :role)
     RETURNING id, display_name, email, role, status, created_at'
);

try {
    $stmt->execute([
        'display_name' => $displayName,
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
