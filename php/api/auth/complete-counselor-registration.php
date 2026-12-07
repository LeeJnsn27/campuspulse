
<?php

require_once dirname(__DIR__, 2) . '/app/api-bootstrap.php';
require_once dirname(__DIR__, 2) . '/app/request.php';
require_once dirname(__DIR__, 2) . '/app/validation.php';

require_method('POST');

$data = get_json_input();

$token = require_field($data, 'token');
$displayName = require_field($data, 'display_name');
$password = require_field($data, 'password');
$confirmPassword = require_field($data, 'confirm_password');

if (
    !is_string($token) ||
    !preg_match('/^[a-f0-9]{64}$/', $token)
) {
    api_response(false, 'Invalid or expired invitation.', null, 410);
}

if (!is_string($displayName)) {
    api_response(false, 'Please provide your name.', null, 422);
}

$displayName = trim($displayName);

if ($displayName === '' || mb_strlen($displayName) > 100) {
    api_response(
        false,
        'Name must be between 1 and 100 characters.',
        null,
        422
    );
}

if (!is_string($password) || !validate_password($password)) {
    api_response(
        false,
        'Password must contain at least 8 characters.',
        null,
        422
    );
}

if (!is_string($confirmPassword) || $password !== $confirmPassword) {
    api_response(false, 'Passwords do not match.', null, 422);
}

$tokenHash = hash('sha256', $token);

try {
    $pdo->beginTransaction();

    // Lock the invitation so it cannot be used simultaneously.
    $stmt = $pdo->prepare(
        "SELECT id, email
         FROM counselor_invitations
         WHERE token_hash = :token_hash
           AND used_at IS NULL
           AND expires_at > CURRENT_TIMESTAMP
         FOR UPDATE"
    );

    $stmt->execute([
        'token_hash' => $tokenHash
    ]);

    $invitation = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$invitation) {
        $pdo->rollBack();

        api_response(
            false,
            'This invitation is invalid, expired, or has already been used.',
            null,
            410
        );
    }

    $email = $invitation['email'];

    // Prevent registration if the email already has an account.
    $stmt = $pdo->prepare(
        'SELECT id
         FROM users
         WHERE LOWER(email) = LOWER(:email)
         LIMIT 1'
    );

    $stmt->execute([
        'email' => $email
    ]);

    if ($stmt->fetch()) {
        $pdo->rollBack();

        api_response(
            false,
            'An account with this email address already exists.',
            null,
            409
        );
    }

    // Create counselor account.
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        "INSERT INTO users (
            display_name,
            email,
            password_hash,
            role,
            status
        )
        VALUES (
            :display_name,
            :email,
            :password_hash,
            'counselor',
            'active'
        )
        RETURNING id"
    );

    $stmt->execute([
        'display_name' => $displayName,
        'email' => $email,
        'password_hash' => $passwordHash
    ]);

    $userId = $stmt->fetchColumn();

    // Create the counselor profile.
    $stmt = $pdo->prepare(
        'INSERT INTO counselor_profiles (
            user_id,
            display_name
        )
        VALUES (
            :user_id,
            :display_name
        )'
    );

    $stmt->execute([
        'user_id' => $userId,
        'display_name' => $displayName
    ]);

    // Mark the invitation as used.
    $stmt = $pdo->prepare(
        'UPDATE counselor_invitations
         SET used_at = CURRENT_TIMESTAMP
         WHERE id = :id'
    );

    $stmt->execute([
        'id' => $invitation['id']
    ]);

    $pdo->commit();

    api_response(
        true,
        'Counselor account created successfully. You can now log in.',
        [
            'email' => $email,
            'role' => 'counselor'
        ]
    );

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log(
        'Counselor registration database error: ' . $e->getMessage()
    );

    if ($e->getCode() === '23505') {
        api_response(
            false,
            'An account with this email address already exists.',
            null,
            409
        );
    }

    api_response(
        false,
        'Unable to complete counselor registration. Please try again.',
        null,
        500
    );

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log(
        'Counselor registration failed: ' . $e->getMessage()
    );

    api_response(
        false,
        'Unable to complete counselor registration. Please try again.',
        null,
        500
    );
}
