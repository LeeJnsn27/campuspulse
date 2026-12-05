
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';

$method = $_SERVER['REQUEST_METHOD'] ?? '';

if (!in_array($method, ['GET', 'PUT'], true)) {
    header('Allow: GET, PUT');
    api_response(false, 'Method not allowed.', null, 405);
}

if ($method === 'PUT') {
    require_csrf_token();
}

$user = require_authentication($pdo);

if ($user['role'] !== 'counselor') {
    api_response(
        false,
        'Only counselors can manage notification preferences.',
        null,
        403
    );
}

$counselorId = (int) $user['id'];

// ============================================================
// GET: RETRIEVE NOTIFICATION PREFERENCES
// ============================================================

if ($method === 'GET') {
    $stmt = $pdo->prepare(
        'SELECT
            cp.email_high_risk_alerts,
            cp.email_session_reminders
         FROM counselor_profiles cp
         INNER JOIN users u
            ON u.id = cp.user_id
         WHERE cp.user_id = :counselor_id
           AND u.status = \'active\''
    );

    $stmt->bindValue(
        ':counselor_id',
        $counselorId,
        PDO::PARAM_INT
    );

    $stmt->execute();

    $preferences = $stmt->fetch();

    if (!$preferences) {
        api_response(
            false,
            'Counselor profile not found or inactive.',
            null,
            404
        );
    }

    api_response(
        true,
        'Notification preferences retrieved successfully.',
        [
            'email_high_risk_alerts' => in_array(
                $preferences['email_high_risk_alerts'],
                [true, 1, '1', 't', 'true'],
                true
            ),
            'email_session_reminders' => in_array(
                $preferences['email_session_reminders'],
                [true, 1, '1', 't', 'true'],
                true
            )
        ]
    );
}

// ============================================================
// PUT: UPDATE NOTIFICATION PREFERENCES
// ============================================================

$data = get_json_input();

if (
    !array_key_exists('email_high_risk_alerts', $data) ||
    !array_key_exists('email_session_reminders', $data)
) {
    api_response(
        false,
        'Both notification preference values are required.',
        null,
        400
    );
}

if (
    !is_bool($data['email_high_risk_alerts']) ||
    !is_bool($data['email_session_reminders'])
) {
    api_response(
        false,
        'Notification preferences must be boolean values.',
        null,
        422
    );
}

$stmt = $pdo->prepare(
    'UPDATE counselor_profiles cp
     SET
        email_high_risk_alerts = :email_high_risk_alerts,
        email_session_reminders = :email_session_reminders,
        updated_at = CURRENT_TIMESTAMP
     FROM users u
     WHERE cp.user_id = :counselor_id
       AND u.id = cp.user_id
       AND u.role = \'counselor\'
       AND u.status = \'active\'
     RETURNING
        cp.email_high_risk_alerts,
        cp.email_session_reminders'
);

$stmt->bindValue(
    ':email_high_risk_alerts',
    $data['email_high_risk_alerts'] ? 'true' : 'false',
    PDO::PARAM_STR
);

$stmt->bindValue(
    ':email_session_reminders',
    $data['email_session_reminders'] ? 'true' : 'false',
    PDO::PARAM_STR
);

$stmt->bindValue(
    ':counselor_id',
    $counselorId,
    PDO::PARAM_INT
);

$stmt->execute();

$preferences = $stmt->fetch();

if (!$preferences) {
    api_response(
        false,
        'Counselor profile not found or inactive.',
        null,
        404
    );
}

api_response(
    true,
    'Notification preferences saved successfully.',
    [
        'email_high_risk_alerts' => in_array(
            $preferences['email_high_risk_alerts'],
            [true, 1, '1', 't', 'true'],
            true
        ),
        'email_session_reminders' => in_array(
            $preferences['email_session_reminders'],
            [true, 1, '1', 't', 'true'],
            true
        )
    ]
);
