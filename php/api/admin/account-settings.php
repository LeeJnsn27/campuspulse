
<?php

require_once dirname(__DIR__, 2) . '/app/api-bootstrap.php';
require_once dirname(__DIR__, 2) . '/app/auth.php';
require_once dirname(__DIR__, 2) . '/app/request.php';
require_once dirname(__DIR__, 2) . '/app/validation.php';

require_method('POST');

$admin = require_authentication($pdo);

if ($admin['role'] !== 'admin') {
    api_response(false, 'Administrator access required.', null, 403);
}

require_csrf_token();

$data = get_json_input();

$currentPassword = $data['current_password'] ?? null;
$emailUsername = $data['email_username'] ?? null;
$newPassword = $data['new_password'] ?? '';
$confirmPassword = $data['confirm_password'] ?? '';

if (
    !is_string($currentPassword) ||
    !is_string($emailUsername) ||
    !is_string($newPassword) ||
    !is_string($confirmPassword)
) {
    api_response(false, 'Invalid input.', null, 422);
}

$currentPassword = trim($currentPassword);
$emailUsername = trim($emailUsername);

if ($currentPassword === '') {
    api_response(false, 'Your current password is required.', null, 422);
}

// Retrieve the admin's current password hash.
$stmt = $pdo->prepare(
    'SELECT password_hash
     FROM users
     WHERE id = :id
       AND role = :role'
);

$stmt->execute([
    'id' => $admin['id'],
    'role' => 'admin'
]);

$account = $stmt->fetch(PDO::FETCH_ASSOC);

if (
    !$account ||
    !password_verify($currentPassword, $account['password_hash'])
) {
    api_response(false, 'Your current password is incorrect.', null, 401);
}

// Validate the email username.
if (
    $emailUsername === '' ||
    strlen($emailUsername) > 240 ||
    !preg_match('/^[A-Za-z0-9._+-]+$/D', $emailUsername)
) {
    api_response(
        false,
        'Enter a valid email username. Do not include the email domain.',
        null,
        422
    );
}

$email = strtolower($emailUsername . '@campuspulse.test');

if (!validate_email($email)) {
    api_response(false, 'Please provide a valid email address.', null, 422);
}

// Check whether the email is already used by another account.
$stmt = $pdo->prepare(
    'SELECT id
     FROM users
     WHERE email = :email
       AND id != :id'
);

$stmt->execute([
    'email' => $email,
    'id' => $admin['id']
]);

if ($stmt->fetch()) {
    api_response(
        false,
        'An account with this email address already exists.',
        null,
        409
    );
}

// Password fields are optional when only changing the email.
$passwordHash = $account['password_hash'];

if ($newPassword !== '' || $confirmPassword !== '') {

    if ($newPassword === '' || $confirmPassword === '') {
        api_response(
            false,
            'Enter and confirm your new password.',
            null,
            422
        );
    }

    if (!validate_password($newPassword, 8)) {
        api_response(
            false,
            'Your new password must be at least 8 characters long.',
            null,
            422
        );
    }

    if ($newPassword !== $confirmPassword) {
        api_response(
            false,
            'The new password and confirmation do not match.',
            null,
            422
        );
    }

    $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
}

// Update the admin account.
try {

    $stmt = $pdo->prepare(
        'UPDATE users
         SET
            email = :email,
            password_hash = :password_hash,
            updated_at = CURRENT_TIMESTAMP
         WHERE id = :id
           AND role = :role'
    );

    $stmt->execute([
        'email' => $email,
        'password_hash' => $passwordHash,
        'id' => $admin['id'],
        'role' => 'admin'
    ]);

} catch (PDOException $e) {

    if ($e->getCode() === '23505') {
        api_response(
            false,
            'An account with this email address already exists.',
            null,
            409
        );
    }

    throw $e;
}

api_response(
    true,
    'Admin account settings updated successfully.',
    [
        'email' => $email
    ]
);
