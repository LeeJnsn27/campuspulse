
<?php

require_once dirname(__DIR__, 2) . '/app/api-bootstrap.php';
require_once dirname(__DIR__, 2) . '/app/auth.php';
require_once dirname(__DIR__, 2) . '/app/request.php';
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

$decision = $data['decision'] ?? null;

if (!$alertId) {
    api_response(false, 'A valid alert ID is required.', null, 422);
}

if (!is_string($decision) || !in_array($decision, ['yes', 'no'], true)) {
    api_response(false, 'Invalid consent decision.', null, 422);
}

$studentResponse = $decision === 'yes'
    ? 'Yes, I would like to get an assistance'
    : "No, I don't think I would like an assistance";

$alert = null;

// Lock the alert and save the student's decision.
try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT id, session_id, trigger_category, status, consent_given
         FROM crisis_alerts
         WHERE id = :alert_id
           AND user_id = :user_id
         FOR UPDATE"
    );

    $stmt->execute([
        'alert_id' => $alertId,
        'user_id' => $user['id']
    ]);

    $alert = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$alert) {
        $pdo->rollBack();
        api_response(false, 'Crisis alert not found.', null, 404);
    }

    if (
        $alert['status'] !== 'awaiting_consent' ||
        $alert['consent_given'] ||
        empty($alert['session_id'])
    ) {
        $pdo->rollBack();
        api_response(false, 'This crisis alert has already been processed.', null, 409);
    }

    // Save the student's exact quick-reply selection.
    $stmt = $pdo->prepare(
        "INSERT INTO chat_messages (session_id, sender, message)
         VALUES (:session_id, 'student', :message)"
    );

    $stmt->execute([
        'session_id' => $alert['session_id'],
        'message' => $studentResponse
    ]);

    if ($decision === 'no') {
        $acknowledgment =
            "That's okay. We respect your decision. You can still talk with me, and you can reach out to your school's guidance office whenever you're ready.";

        $stmt = $pdo->prepare(
            "UPDATE crisis_alerts
             SET status = 'declined',
                 consent_given = FALSE,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :alert_id"
        );

        $stmt->execute(['alert_id' => $alertId]);

        $stmt = $pdo->prepare(
            "INSERT INTO chat_messages (session_id, sender, message)
             VALUES (:session_id, 'assistant', :message)"
        );

        $stmt->execute([
            'session_id' => $alert['session_id'],
            'message' => $acknowledgment
        ]);

        $pdo->commit();

        api_response(true, 'Your decision has been recorded.', [
            'alert_id' => (int) $alertId,
            'status' => 'declined',
            'student_response' => $studentResponse,
            'assistant_response' => $acknowledgment,
            'notifications_sent' => 0,
            'notifications_failed' => 0
        ]);
    }

    // Record consent and immediately move the alert out of
    // awaiting_consent so duplicate requests cannot process it.
    // "failed" is a temporary processing status until email results
    // determine the final status.
    $stmt = $pdo->prepare(
        "UPDATE crisis_alerts
         SET consent_given = TRUE,
             consented_at = CURRENT_TIMESTAMP,
             status = 'failed',
             sent_at = NULL,
             updated_at = CURRENT_TIMESTAMP
         WHERE id = :alert_id"
    );

    $stmt->execute(['alert_id' => $alertId]);

    $pdo->commit();

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('CampusPulse consent error: ' . $e->getMessage());

    api_response(false, 'Unable to record your decision. Please try again.', null, 500);
}

// Consent is now recorded. Repeated requests cannot trigger
// another notification attempt for this alert.

// Retrieve all active counselors.
try {
    $stmt = $pdo->prepare(
        "SELECT id, display_name, email
         FROM users
         WHERE role = 'counselor'
           AND status = 'active'
         ORDER BY id ASC"
    );

    $stmt->execute();

    $counselors = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Throwable $e) {
    error_log('CampusPulse counselor lookup failed: ' . $e->getMessage());

    $counselors = [];
}

$sentCount = 0;
$failedCount = 0;
$counselorCount = count($counselors);

if ($counselorCount > 0) {
    try {
        $emailService = new GmailEmailService();

        $studentName = htmlspecialchars(
            $user['display_name'] ?? 'Student',
            ENT_QUOTES,
            'UTF-8'
        );

        $studentEmail = htmlspecialchars(
            $user['email'] ?? '',
            ENT_QUOTES,
            'UTF-8'
        );

        $category = htmlspecialchars(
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
            <p><strong>Detected category:</strong> {$category}</p>
            <p>Please review this request and follow up with the student.</p>
            <p>This notification was generated by CampusPulse.</p>
        ";

        $plainText = "
Student Support Request

A student has consented to being contacted by a school counselor.

Student: {$user['display_name']}
Email: {$user['email']}
Alert ID: {$alertId}
Detected category: {$alert['trigger_category']}

Please review this request and follow up with the student.

This notification was generated by CampusPulse.
        ";

        foreach ($counselors as $counselor) {
            try {
                $result = $emailService->sendEmail(
                    $counselor['email'],
                    $subject,
                    $html,
                    $plainText
                );

                if (!empty($result['success'])) {
                    $sentCount++;
                } else {
                    $failedCount++;
                }

            } catch (Throwable $e) {
                $failedCount++;

                error_log(
                    'CampusPulse counselor email failed for counselor ID ' .
                    $counselor['id'] . ': ' . $e->getMessage()
                );
            }
        }

    } catch (Throwable $e) {
        $failedCount = $counselorCount;

        error_log(
            'CampusPulse Gmail initialization failed: ' . $e->getMessage()
        );
    }
}

// Only report success if every active counselor was notified.
$allSent = (
    $counselorCount > 0 &&
    $sentCount === $counselorCount &&
    $failedCount === 0
);

$finalStatus = $allSent ? 'sent' : 'failed';

if ($allSent) {
    $acknowledgment =
        'Thank you for letting us know. Your request for assistance has been recorded, and the school guidance counselors have been notified. You do not have to handle everything alone.';

} elseif ($sentCount > 0) {
    $acknowledgment =
        'Your request for assistance has been recorded. However, we could not notify all school counselors. Please contact your school guidance office directly if you need support.';

} elseif ($counselorCount === 0) {
    $acknowledgment =
        'Your request for assistance has been recorded, but there are currently no active school counselors available to notify. Please contact your school guidance office directly if you need support.';

} else {
    $acknowledgment =
        'Your request for assistance has been recorded, but we could not notify the school counselors. Please contact your school guidance office directly if you need support.';
}

// Save the final notification status and assistant acknowledgment.
try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "UPDATE crisis_alerts
         SET status = :status,
             sent_at = CASE
                 WHEN :all_sent = TRUE THEN CURRENT_TIMESTAMP
                 ELSE NULL
             END,
             updated_at = CURRENT_TIMESTAMP
         WHERE id = :alert_id
           AND consent_given = TRUE"
    );

    $stmt->execute([
        'status' => $finalStatus,
        'all_sent' => $allSent,
        'alert_id' => $alertId
    ]);

    $stmt = $pdo->prepare(
        "INSERT INTO chat_messages (session_id, sender, message)
         VALUES (:session_id, 'assistant', :message)"
    );

    $stmt->execute([
        'session_id' => $alert['session_id'],
        'message' => $acknowledgment
    ]);

    $pdo->commit();

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log(
        'CampusPulse notification result save failed: ' . $e->getMessage()
    );

    api_response(
        false,
        'Your consent was recorded, but we could not save the notification result.',
        null,
        500
    );
}

api_response(
    true,
    $allSent
        ? 'Your request was sent to all active counselors.'
        : 'Your consent was recorded, but counselor notification was unsuccessful or incomplete.',
    [
        'alert_id' => (int) $alertId,
        'status' => $finalStatus,
        'student_response' => $studentResponse,
        'assistant_response' => $acknowledgment,
        'notifications_sent' => $sentCount,
        'notifications_failed' => $failedCount
    ]
);
