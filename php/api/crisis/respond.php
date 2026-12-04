
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';
require_once dirname(__DIR__, 2) . '/services/email/email-service.php';

require_method('POST');

$user = require_authentication($pdo);
require_csrf_token();

if ($user['role'] !== 'student') {
    api_response(false, 'Only students can respond to crisis alerts.', null, 403);
}

$data = get_json_input();

$alertId = filter_var(
    $data['alert_id'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($alertId === false || $alertId === null) {
    api_response(false, 'A valid alert_id is required.', null, 422);
}

$decision = $data['decision'] ?? null;

if (!is_string($decision) || !in_array($decision, ['yes', 'no'], true)) {
    api_response(false, 'Decision must be either yes or no.', null, 422);
}

// Retrieve the student's alert.
$stmt = $pdo->prepare(
    "SELECT id, trigger_category, status, consent_given
     FROM crisis_alerts
     WHERE id = :alert_id
       AND user_id = :user_id"
);

$stmt->execute([
    'alert_id' => $alertId,
    'user_id' => $user['id']
]);

$alert = $stmt->fetch();

if (!$alert) {
    api_response(false, 'Crisis alert not found.', null, 404);
}

$status = $alert['status'];
$consentGiven = in_array(
    $alert['consent_given'],
    [true, 1, '1', 't', 'true'],
    true
);

// Declining is only allowed before consent has been given.
if ($decision === 'no') {

    if ($status !== 'awaiting_consent' || $consentGiven) {
        api_response(
            false,
            'This crisis alert can no longer be declined.',
            null,
            409
        );
    }

    $stmt = $pdo->prepare(
        "UPDATE crisis_alerts
         SET status = 'declined',
             updated_at = CURRENT_TIMESTAMP
         WHERE id = :alert_id
           AND user_id = :user_id
           AND status = 'awaiting_consent'
           AND consent_given = FALSE"
    );

    $stmt->execute([
        'alert_id' => $alertId,
        'user_id' => $user['id']
    ]);

    if ($stmt->rowCount() !== 1) {
        api_response(false, 'The crisis alert could not be updated.', null, 409);
    }

    api_response(
        true,
        'Your decision has been recorded. No counselor notification was sent.',
        [
            'alert_id' => (int) $alertId,
            'status' => 'declined'
        ]
    );
}

// For a new response, the alert must await consent.
// For a retry, the alert must have failed after consent was recorded.
$isNewConsent = $status === 'awaiting_consent' && !$consentGiven;
$isRetry = $status === 'failed' && $consentGiven;

if (!$isNewConsent && !$isRetry) {
    api_response(
        false,
        'This crisis alert has already been processed or cannot be retried.',
        null,
        409
    );
}

// Record consent only for a new response.
if ($isNewConsent) {

    $stmt = $pdo->prepare(
        "UPDATE crisis_alerts
         SET consent_given = TRUE,
             consented_at = CURRENT_TIMESTAMP,
             updated_at = CURRENT_TIMESTAMP
         WHERE id = :alert_id
           AND user_id = :user_id
           AND status = 'awaiting_consent'
           AND consent_given = FALSE"
    );

    $stmt->execute([
        'alert_id' => $alertId,
        'user_id' => $user['id']
    ]);

    if ($stmt->rowCount() !== 1) {
        api_response(false, 'Consent could not be recorded.', null, 409);
    }
}

// Retrieve all active counselors.
$stmt = $pdo->prepare(
    "SELECT id, display_name, email
     FROM users
     WHERE role = 'counselor'
       AND status = 'active'
     ORDER BY id ASC"
);

$stmt->execute();

$counselors = $stmt->fetchAll();

// No active counselors available.
if (empty($counselors)) {

    $stmt = $pdo->prepare(
        "UPDATE crisis_alerts
         SET status = 'failed',
             updated_at = CURRENT_TIMESTAMP
         WHERE id = :alert_id"
    );

    $stmt->execute(['alert_id' => $alertId]);

    api_response(
        false,
        'Your consent was recorded, but no active counselors are available.',
        [
            'alert_id' => (int) $alertId,
            'status' => 'failed'
        ],
        503
    );
}

// Prepare counselor notification.
$studentName = htmlspecialchars(
    $user['display_name'],
    ENT_QUOTES,
    'UTF-8'
);

$studentEmail = htmlspecialchars(
    $user['email'],
    ENT_QUOTES,
    'UTF-8'
);

$triggerCategory = htmlspecialchars(
    $alert['trigger_category'],
    ENT_QUOTES,
    'UTF-8'
);

$subject = 'CampusPulse - Student Requested Counselor Support';

$html = "
    <h2>Student Support Request</h2>

    <p>A student has consented to being contacted by a school counselor.</p>

    <p><strong>Student:</strong> {$studentName}</p>
    <p><strong>Email:</strong> {$studentEmail}</p>
    <p><strong>Alert ID:</strong> {$alertId}</p>
    <p><strong>Detected category:</strong> {$triggerCategory}</p>

    <p>Please review this request and follow up with the student.</p>

    <p>This notification was generated by CampusPulse.</p>
";

$text = "
Student Support Request

A student has consented to being contacted by a school counselor.

Student: {$user['display_name']}
Email: {$user['email']}
Alert ID: {$alertId}
Detected category: {$alert['trigger_category']}

Please review this request and follow up with the student.

This notification was generated by CampusPulse.
";

// Send individual notifications through Gmail API.
$emailService = new ResendEmailService();

$sentCount = 0;
$failedCount = 0;

foreach ($counselors as $counselor) {

    try {
        $result = $emailService->sendEmail(
            $counselor['email'],
            $subject,
            $html,
            $text
        );

        if (!empty($result['success'])) {
            $sentCount++;
        } else {
            $failedCount++;

            error_log(
                'CampusPulse email failed for counselor ID ' .
                $counselor['id']
            );
        }

    } catch (Throwable $e) {
        $failedCount++;

        error_log(
            'CampusPulse email error for counselor ID ' .
            $counselor['id'] . ': ' . $e->getMessage()
        );
    }
}

// Update notification status.
$finalStatus = $failedCount === 0 ? 'sent' : 'failed';

if ($sentCount > 0) {
    $stmt = $pdo->prepare(
        "UPDATE crisis_alerts
         SET status = :status,
             sent_at = CURRENT_TIMESTAMP,
             updated_at = CURRENT_TIMESTAMP
         WHERE id = :alert_id"
    );
} else {
    $stmt = $pdo->prepare(
        "UPDATE crisis_alerts
         SET status = :status,
             updated_at = CURRENT_TIMESTAMP
         WHERE id = :alert_id"
    );
}

$stmt->execute([
    'status' => $finalStatus,
    'alert_id' => $alertId
]);

if ($failedCount > 0) {
    api_response(
        false,
        'Your consent was recorded, but some counselor notifications could not be sent.',
        [
            'alert_id' => (int) $alertId,
            'status' => 'failed',
            'notifications_sent' => $sentCount,
            'notifications_failed' => $failedCount
        ],
        502
    );
}

api_response(
    true,
    'Your request was sent to the school counselors.',
    [
        'alert_id' => (int) $alertId,
        'status' => 'sent',
        'notifications_sent' => $sentCount,
        'notifications_failed' => 0
    ]
);
