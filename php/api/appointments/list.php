
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';

require_method('GET');

$counselor = require_authentication($pdo);

// Only counselors can retrieve their appointment requests.
if ($counselor['role'] !== 'counselor') {
    api_response(
        false,
        'Only counselors can view counselor appointments.',
        null,
        403
    );
}

// Validate optional status filter.
$status = $_GET['status'] ?? null;

$allowedStatuses = [
    'pending',
    'approved',
    'declined',
    'cancelled'
];

if ($status !== null) {
    if (
        !is_string($status) ||
        !in_array($status, $allowedStatuses, true)
    ) {
        api_response(
            false,
            'Invalid appointment status filter.',
            null,
            400
        );
    }
}

// Retrieve only appointments assigned to this counselor.
$sql = '
    SELECT
        a.id,
        a.student_id,
        u.display_name AS student_name,
        u.email AS student_email,
        a.counselor_id,
        a.starts_at,
        a.ends_at,
        a.reason,
        a.status,
        a.counselor_notes,
        a.created_at,
        a.updated_at
    FROM appointments a
    INNER JOIN users u ON u.id = a.student_id
    WHERE a.counselor_id = :counselor_id
';

$params = [
    'counselor_id' => $counselor['id']
];

if ($status !== null) {
    $sql .= ' AND a.status = :status';
    $params['status'] = $status;
}

$sql .= '
    ORDER BY
        a.starts_at ASC,
        a.created_at DESC
';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$appointments = $stmt->fetchAll();

api_response(
    true,
    'Appointments retrieved successfully.',
    [
        'appointments' => $appointments,
        'count' => count($appointments)
    ]
);
