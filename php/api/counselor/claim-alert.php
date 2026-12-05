
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';

require_method('POST');
require_csrf_token();

$counselor = require_authentication($pdo);

// Only counselors can claim crisis alerts.
if ($counselor['role'] !== 'counselor') {
    api_response(
        false,
        'Only counselors can claim crisis alerts.',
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
    // Claim only if the alert is still unassigned and available.
    // The conditional UPDATE makes the claim atomic.
    $stmt = $pdo->prepare(
        "UPDATE crisis_alerts
         SET counselor_status = 'assigned',
             assigned_counselor_id = :counselor_id,
             assigned_at = CURRENT_TIMESTAMP,
             updated_at = CURRENT_TIMESTAMP
         WHERE id = :alert_id
           AND consent_given = TRUE
           AND status IN ('sent', 'failed')
           AND counselor_status = 'open'
         RETURNING
             id,
             counselor_status,
             assigned_counselor_id,
             assigned_at,
             updated_at"
    );

    $stmt->execute([
        'counselor_id' => $counselor['id'],
        'alert_id' => $alertId
    ]);

    $alert = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$alert) {
        // Determine why the claim could not be completed.
        $check = $pdo->prepare(
            "SELECT
                counselor_status,
                assigned_counselor_id
             FROM crisis_alerts
             WHERE id = :alert_id
               AND consent_given = TRUE
               AND status IN ('sent', 'failed')"
        );

        $check->execute([
            'alert_id' => $alertId
        ]);

        $existingAlert = $check->fetch(PDO::FETCH_ASSOC);

        if (!$existingAlert) {
            api_response(
                false,
                'Crisis alert not found or unavailable.',
                null,
                404
            );
        }

        api_response(
            false,
            'This crisis alert has already been claimed or is no longer available.',
            [
                'counselor_status' => $existingAlert['counselor_status'],
                'assigned_counselor_id' =>
                    $existingAlert['assigned_counselor_id'] !== null
                        ? (int) $existingAlert['assigned_counselor_id']
                        : null
            ],
            409
        );
    }

    $alert['id'] = (int) $alert['id'];
    $alert['assigned_counselor_id'] =
        (int) $alert['assigned_counselor_id'];

    api_response(
        true,
        'Crisis alert successfully claimed.',
        [
            'alert' => $alert
        ]
    );

} catch (Throwable $e) {
    throw $e;
}
