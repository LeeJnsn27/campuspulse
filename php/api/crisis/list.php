
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    api_response(false, 'Method not allowed.', null, 405);
}

$user = require_authentication($pdo);

if ($user['role'] !== 'counselor') {
    api_response(
        false,
        'Only counselors can retrieve counselor appointments.',
        null,
        403
    );
}

$status = $_GET['status'] ?? null;

$allowedStatuses = [
    'pending',
    'approved',
    'declined',
    'cancelled'
];

if (
    $status !== null &&
    (!is_string($status) || !in_array($status, $allowedStatuses, true))
) {
    api_response(false, 'Invalid appointment status filter.', null, 400);
}

$sql = "
    WITH active_students AS (
        SELECT
            id,
            ROW_NUMBER() OVER (ORDER BY id ASC) AS anonymous_number
        FROM users
        WHERE role = 'student'
          AND status = 'active'
    )
    SELECT
        a.id,
        CASE
            WHEN s.id IS NOT NULL
                THEN 'STU-' || LPAD(s.anonymous_number::TEXT, 5, '0')
            ELSE 'Unavailable'
        END AS anonymous_student_id,
        a.starts_at,
        a.ends_at,
        a.status,
        a.is_special,
        a.crisis_alert_id
    FROM appointments a
    LEFT JOIN active_students s ON s.id = a.student_id
    WHERE a.counselor_id = :counselor_id
";

$params = [
    'counselor_id' => $user['id']
];

if ($status !== null) {
    $sql .= ' AND a.status = :status';
    $params['status'] = $status;
}

$sql .= ' ORDER BY a.starts_at ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($appointments as &$appointment) {
    $appointment['id'] = (int) $appointment['id'];
    $appointment['is_special'] = (bool) $appointment['is_special'];

    $appointment['crisis_alert_id'] =
        $appointment['crisis_alert_id'] !== null
            ? (int) $appointment['crisis_alert_id']
            : null;
}
unset($appointment);

api_response(
    true,
    'Appointments retrieved successfully.',
    [
        'appointments' => $appointments,
        'count' => count($appointments)
    ]
);
