
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';

require_method('POST');

$counselor = require_authentication($pdo);
require_csrf_token();

// Only counselors can close crisis alerts.
if ($counselor['role'] !== 'counselor') {
    api_response(
        false,
        'Only counselors can close crisis alerts.',
        null,
        403
    );
}

$data = get_json_input();

// Validate alert ID.
$alertId = filter_var(
    $data['alert_id'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($alertId === false || $alertId === null) {
    api_response(
        false,
        'A valid alert_id is required.',
        null,
        400
    );
}

try {
    $pdo->beginTransaction();

    // Lock the escalation before checking its assignment.
    $stmt = $pdo->prepare(
        "SELECT
            id,
            counselor_status,
            assigned_counselor_id
         FROM crisis_alerts
         WHERE id = :alert_id
           AND consent_given = TRUE
           AND status IN ('sent', 'failed')
         FOR UPDATE"
    );

    $stmt->execute([
        'alert_id' => $alertId
    ]);

    $alert = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$alert) {
        $pdo->rollBack();

        api_response(
            false,
            'Crisis alert not found or unavailable.',
            null,
            404
        );
    }

    // Only the assigned counselor can close the escalation.
    if (
        $alert['assigned_counselor_id'] === null ||
        (int) $alert['assigned_counselor_id'] !== (int) $counselor['id']
    ) {
        $pdo->rollBack();

        api_response(
            false,
            'Only the assigned counselor can close this escalation.',
            null,
            403
        );
    }

    // Only actively handled escalations can be closed.
    if ($alert['counselor_status'] !== 'in_progress') {
        $pdo->rollBack();

        api_response(
            false,
            'Only escalations currently in progress can be closed.',
            null,
            409
        );
    }

    // Formally close the escalation and preserve assignment history.
    $stmt = $pdo->prepare(
        "UPDATE crisis_alerts
         SET counselor_status = 'closed',
             reviewed_by = :reviewed_by,
             reviewed_at = CURRENT_TIMESTAMP,
             updated_at = CURRENT_TIMESTAMP
         WHERE id = :alert_id
         RETURNING
            id,
            counselor_status,
            assigned_counselor_id,
            assigned_at,
            reviewed_by,
            reviewed_at,
            updated_at"
    );

    $stmt->execute([
        'reviewed_by' => $counselor['id'],
        'alert_id' => $alertId
    ]);

    $closedAlert = $stmt->fetch(PDO::FETCH_ASSOC);

    $pdo->commit();

    $closedAlert['id'] = (int) $closedAlert['id'];
    $closedAlert['assigned_counselor_id'] =
        (int) $closedAlert['assigned_counselor_id'];
    $closedAlert['reviewed_by'] = (int) $closedAlert['reviewed_by'];

    api_response(
        true,
        'Crisis escalation successfully closed.',
        [
            'alert' => $closedAlert
        ]
    );

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}
