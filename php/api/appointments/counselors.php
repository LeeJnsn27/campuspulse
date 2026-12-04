
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';

require_method('GET');

$student = require_authentication($pdo);

if ($student['role'] !== 'student') {
    api_response(false, 'Only students can view available counselors.', null, 403);
}

$date = $_GET['date'] ?? null;
$dayOfWeek = null;

if ($date !== null) {
    $dateObject = is_string($date)
        ? DateTimeImmutable::createFromFormat('!Y-m-d', $date)
        : false;

    if (
        !$dateObject ||
        $dateObject->format('Y-m-d') !== $date
    ) {
        api_response(false, 'A valid date in YYYY-MM-DD format is required.', null, 400);
    }

    $dayOfWeek = (int) $dateObject->format('N');
}

$sql = '
    SELECT
        u.id,
        cp.display_name,
        cp.specialization
    FROM users u
    INNER JOIN counselor_profiles cp
        ON cp.user_id = u.id
    WHERE u.role = \'counselor\'
      AND u.status = \'active\'
      AND EXISTS (
          SELECT 1
          FROM counselor_schedules cs
          WHERE cs.counselor_id = u.id
            AND cs.is_active = TRUE
';

$params = [];

if ($dayOfWeek !== null) {
    $sql .= ' AND cs.day_of_week = :day_of_week';
    $params['day_of_week'] = $dayOfWeek;
}

$sql .= '
      )
    ORDER BY cp.display_name
';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$counselors = $stmt->fetchAll();

api_response(
    true,
    'Available counselors retrieved successfully.',
    [
        'date' => $date,
        'counselors' => $counselors
    ]
);
