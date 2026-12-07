
<?php

require_once dirname(__DIR__, 2) . '/app/api-bootstrap.php';
require_once dirname(__DIR__, 2) . '/app/request.php';
require_once dirname(__DIR__, 2) . '/app/auth.php';
require_once dirname(__DIR__, 2) . '/app/validation.php';
require_once dirname(__DIR__, 2) . '/services/email/email-service.php';

require_method('POST');

$admin = require_authentication($pdo);

if ($admin['role'] !== 'admin') {
    api_response(false, 'Administrator access required.', null, 403);
}

require_csrf_token();

$data = get_json_input();

$email = require_field($data, 'email');
$adminPassword = require_field($data, 'admin_password');

if (!is_string($email) || !validate_email(trim($email))) {
    api_response(false, 'Please provide a valid email address.', null, 422);
}

if (!is_string($adminPassword) || $adminPassword === '') {
    api_response(false, 'Administrator password is required.', null, 422);
}

$email = strtolower(trim($email));

if (APP_URL === '') {
    api_response(false, 'Application URL is not configured.', null, 500);
}

// Verify administrator password.
$stmt = $pdo->prepare(
    'SELECT password_hash
     FROM users
     WHERE id = :id'
);

$stmt->execute(['id' => $admin['id']]);
$adminAccount = $stmt->fetch(PDO::FETCH_ASSOC);

if (
    !$adminAccount ||
    !password_verify($adminPassword, $adminAccount['password_hash'])
) {
    api_response(false, 'The administrator password is incorrect.', null, 401);
}

// Prevent invitations for existing accounts.
$stmt = $pdo->prepare(
    'SELECT id
     FROM users
     WHERE LOWER(email) = :email
     LIMIT 1'
);

$stmt->execute(['email' => $email]);

if ($stmt->fetch()) {
    api_response(
        false,
        'An account with this email address already exists.',
        null,
        409
    );
}

// Generate a secure invitation token.
$token = bin2hex(random_bytes(32));
$tokenHash = hash('sha256', $token);

// Store the hashed token with a 24-hour expiration.
$stmt = $pdo->prepare(
    "INSERT INTO counselor_invitations (
        email,
        token_hash,
        invited_by,
        expires_at
    )
    VALUES (
        :email,
        :token_hash,
        :invited_by,
        CURRENT_TIMESTAMP + INTERVAL '24 hours'
    )
    RETURNING id"
);

$stmt->execute([
    'email' => $email,
    'token_hash' => $tokenHash,
    'invited_by' => $admin['id']
]);

$invitationId = $stmt->fetchColumn();

// Build the registration link.
$registrationUrl = APP_URL
    . '/public/pages/auth/counselor-register.php?token='
    . urlencode($token);

// Prepare email content.
$adminName = htmlspecialchars(
    $admin['display_name'],
    ENT_QUOTES,
    'UTF-8'
);

$safeEmail = htmlspecialchars(
    $email,
    ENT_QUOTES,
    'UTF-8'
);

$safeUrl = htmlspecialchars(
    $registrationUrl,
    ENT_QUOTES,
    'UTF-8'
);

$subject = 'Invitation to Join CampusPulse as a Counselor';

$html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusPulse Counselor Invitation</title>
</head>
<body style="margin:0;padding:0;background-color:#f3f5f9;font-family:Arial,Helvetica,sans-serif;color:#202938;">

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="padding:40px 15px;background-color:#f3f5f9;">
        <tr>
            <td align="center">

                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:560px;background-color:#ffffff;border-radius:14px;overflow:hidden;">

                    <tr>
                        <td style="padding:30px;background-color:#18243a;text-align:center;">
                            <h1 style="margin:0;color:#ffffff;font-size:26px;">
                                CampusPulse
                            </h1>
                            <p style="margin:8px 0 0;color:#cbd5e1;font-size:13px;">
                                STUDENT WELL-BEING PLATFORM
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:35px;">

                            <p style="margin:0 0 12px;color:#64748b;font-size:12px;font-weight:bold;letter-spacing:1px;">
                                COUNSELOR INVITATION
                            </p>

                            <h2 style="margin:0 0 18px;font-size:24px;line-height:1.35;">
                                You're invited to join CampusPulse!
                            </h2>

                            <p style="color:#475569;font-size:15px;line-height:1.7;">
                                Hello,
                            </p>

                            <p style="color:#475569;font-size:15px;line-height:1.7;">
                                <strong>{$adminName}</strong> has invited you to register as a counselor on CampusPulse.
                            </p>

                            <p style="color:#475569;font-size:15px;line-height:1.7;">
                                Your invited email address is:
                            </p>

                            <p style="padding:13px;background-color:#f1f5f9;border-radius:8px;font-size:15px;font-weight:bold;">
                                {$safeEmail}
                            </p>

                            <p style="color:#475569;font-size:15px;line-height:1.7;">
                                Click the button below to create your counselor account. You will be asked to provide your name and password.
                            </p>

                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:28px auto;">
                                <tr>
                                    <td align="center" style="background-color:#2563eb;border-radius:8px;">
                                        <a href="{$safeUrl}" style="display:inline-block;padding:15px 28px;color:#ffffff;text-decoration:none;font-size:15px;font-weight:bold;">
                                            Register as Counselor
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="color:#64748b;font-size:13px;line-height:1.7;">
                                This invitation expires in <strong>24 hours</strong> and can only be used once.
                            </p>

                            <p style="color:#64748b;font-size:13px;line-height:1.7;">
                                If the button does not work, copy and paste this link into your browser:
                            </p>

                            <p style="word-break:break-all;font-size:12px;line-height:1.6;">
                                <a href="{$safeUrl}" style="color:#2563eb;">{$safeUrl}</a>
                            </p>

                            <p style="margin-top:30px;color:#64748b;font-size:13px;line-height:1.7;">
                                If you were not expecting this invitation, you can safely ignore this email.
                            </p>

                        </td>
                    </tr>

                    <tr>
                        <td style="padding:20px;background-color:#f8fafc;text-align:center;">
                            <p style="margin:0;color:#94a3b8;font-size:12px;">
                                CampusPulse Student Well-Being Platform
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
HTML;

$text = <<<TEXT
CampusPulse Counselor Invitation

Hello,

{$admin['display_name']} has invited you to register as a counselor on CampusPulse.

Invited email: {$email}

Register using this link:
{$registrationUrl}

This invitation expires in 24 hours and can only be used once.

If you were not expecting this invitation, you can ignore this email.
TEXT;

// Send invitation using the existing Gmail service.
try {
    $emailService = new GmailEmailService();

    $result = $emailService->sendEmail(
        $email,
        $subject,
        $html,
        $text
    );

    if (empty($result['success'])) {
        throw new RuntimeException('Gmail did not confirm the email delivery.');
    }

    // Remove older unused invitations for this email.
    $stmt = $pdo->prepare(
        'DELETE FROM counselor_invitations
         WHERE LOWER(email) = :email
           AND id <> :invitation_id
           AND used_at IS NULL'
    );

    $stmt->execute([
        'email' => $email,
        'invitation_id' => $invitationId
    ]);

    api_response(
        true,
        'Counselor invitation sent successfully.',
        [
            'email' => $email,
            'expires_in_hours' => 24
        ]
    );

} catch (Throwable $e) {
    // Remove the invitation if sending fails.
    $stmt = $pdo->prepare(
        'DELETE FROM counselor_invitations
         WHERE id = :id'
    );

    $stmt->execute(['id' => $invitationId]);

    error_log('Counselor invitation email failed: ' . $e->getMessage());

    api_response(
        false,
        'Unable to send the invitation email. Please try again.',
        null,
        500
    );
}
