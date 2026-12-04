
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';

require_method('GET');

$student = require_authentication($pdo);

// Only students can retrieve their student appointments.
if ($student['role'] !== 'student') {
    api_response(
        false,
        'Only students can view their appointments.',
        null,
        403
    );
}

$sql = '
    SELECT
        a.id,
        a.counselor_id,
        u.display_name AS counselor_name,
        a.starts_at,
        a.ends_at,
        a.reason,
        a.status,
        a.created_at,
        a.updated_at
    FROM appointments a
    LEFT JOIN users u ON u.id = a.counselor_id
    WHERE a.student_id = :student_id
    ORDER BY
        a.starts_at DESC,
        a.created_at DESC
';

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'student_id' => $student['id']
]);

$appointments = $stmt->fetchAll();

api_response(
    true,
    'Student appointments retrieved successfully.',
    [
        'appointments' => $appointments,
        'count' => count($appointments)
    ]
);
