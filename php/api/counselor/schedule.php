
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';

// Only GET and PUT are supported.
$method = $_SERVER['REQUEST_METHOD'] ?? '';

if (!in_array($method, ['GET', 'PUT'], true)) {
    header('Allow: GET, PUT');
    api_response(false, 'Method not allowed.', null, 405);
}

// PUT requests require CSRF protection.
if ($method === 'PUT') {
    require_csrf_token();
}

$user = require_authentication($pdo);

// Only counselors can manage their schedules.
if ($user['role'] !== 'counselor') {
    api_response(false, 'Only counselors can manage schedules.', null, 403);
}

$counselorId = (int) $user['id'];

// ============================================================
// GET: RETRIEVE THE COUNSELOR'S WEEKLY SCHEDULE
// ============================================================

if ($method === 'GET') {
    $stmt = $pdo->prepare(
        'SELECT
            cs.id,
            cs.day_of_week,
            cs.start_time::text AS start_time,
            cs.end_time::text AS end_time,
            cs.is_active
         FROM counselor_schedules cs
         INNER JOIN counselor_profiles cp
            ON cp.user_id = cs.counselor_id
         INNER JOIN users u
            ON u.id = cp.user_id
         WHERE cs.counselor_id = :counselor_id
           AND u.status = \'active\'
         ORDER BY cs.day_of_week, cs.start_time'
    );

    $stmt->execute([
        'counselor_id' => $counselorId
    ]);

    $schedules = $stmt->fetchAll();

    // Normalize returned values.
    foreach ($schedules as &$schedule) {
        $schedule['id'] = (int) $schedule['id'];
        $schedule['day_of_week'] = (int) $schedule['day_of_week'];
        $schedule['start_time'] = substr($schedule['start_time'], 0, 5);
        $schedule['end_time'] = substr($schedule['end_time'], 0, 5);
        $schedule['is_active'] = in_array(
            $schedule['is_active'],
            [true, 1, '1', 't', 'true'],
            true
        );
    }

    unset($schedule);

    api_response(
        true,
        'Counselor schedule retrieved successfully.',
        [
            'counselor_id' => $counselorId,
            'schedules' => $schedules,
            'count' => count($schedules)
        ]
    );
}

// ============================================================
// PUT: REPLACE THE COUNSELOR'S WEEKLY SCHEDULE
// ============================================================

$data = get_json_input();

if (
    !isset($data['schedules']) ||
    !is_array($data['schedules'])
) {
    api_response(
        false,
        'A schedules array is required.',
        null,
        400
    );
}

$schedules = [];
$periodsByDay = [];

// Validate every submitted schedule period.
foreach ($data['schedules'] as $index => $schedule) {
    if (!is_array($schedule)) {
        api_response(
            false,
            "Invalid schedule entry at index {$index}.",
            null,
            422
        );
    }

    // Validate ISO weekday: Monday = 1, Sunday = 7.
    $dayOfWeek = filter_var(
        $schedule['day_of_week'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (
        $dayOfWeek === false ||
        $dayOfWeek === null ||
        $dayOfWeek < 1 ||
        $dayOfWeek > 7
    ) {
        api_response(
            false,
            "Invalid day_of_week at schedule index {$index}.",
            null,
            422
        );
    }

    $startTime = $schedule['start_time'] ?? null;
    $endTime = $schedule['end_time'] ?? null;

    // Accept HH:MM time format.
    if (
        !is_string($startTime) ||
        !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $startTime)
    ) {
        api_response(
            false,
            "Invalid start_time at schedule index {$index}. Use HH:MM.",
            null,
            422
        );
    }

    if (
        !is_string($endTime) ||
        !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $endTime)
    ) {
        api_response(
            false,
            "Invalid end_time at schedule index {$index}. Use HH:MM.",
            null,
            422
        );
    }

    if ($startTime >= $endTime) {
        api_response(
            false,
            "The end_time must be later than start_time at schedule index {$index}.",
            null,
            422
        );
    }

    // is_active defaults to true when omitted.
    $isActive = $schedule['is_active'] ?? true;

    if (!is_bool($isActive)) {
        api_response(
            false,
            "is_active must be true or false at schedule index {$index}.",
            null,
            422
        );
    }

    $startMinutes = (
        ((int) substr($startTime, 0, 2)) * 60
    ) + (int) substr($startTime, 3, 2);

    $endMinutes = (
        ((int) substr($endTime, 0, 2)) * 60
    ) + (int) substr($endTime, 3, 2);

    $schedules[] = [
        'day_of_week' => $dayOfWeek,
        'start_time' => $startTime . ':00',
        'end_time' => $endTime . ':00',
        'is_active' => $isActive,
        'start_minutes' => $startMinutes,
        'end_minutes' => $endMinutes
    ];

    $periodsByDay[$dayOfWeek][] = [
        'start' => $startMinutes,
        'end' => $endMinutes
    ];
}

// Reject overlapping periods on the same day.
// This also prevents duplicate periods.
foreach ($periodsByDay as $day => $periods) {
    usort(
        $periods,
        static fn(array $a, array $b): int =>
            $a['start'] <=> $b['start']
    );

    for ($i = 1; $i < count($periods); $i++) {
        if ($periods[$i]['start'] < $periods[$i - 1]['end']) {
            api_response(
                false,
                "Schedule periods overlap on day {$day}.",
                null,
                422
            );
        }
    }
}

// Remove internal validation fields before saving.
foreach ($schedules as &$schedule) {
    unset(
        $schedule['start_minutes'],
        $schedule['end_minutes']
    );
}

unset($schedule);

try {
    $pdo->beginTransaction();

    // Lock the counselor's user row.
    // This uses the same locking strategy as appointment creation.
    $stmt = $pdo->prepare(
        'SELECT u.id
         FROM users u
         INNER JOIN counselor_profiles cp
            ON cp.user_id = u.id
         WHERE u.id = :counselor_id
           AND u.role = \'counselor\'
           AND u.status = \'active\'
         FOR UPDATE OF u'
    );

    $stmt->execute([
        'counselor_id' => $counselorId
    ]);

    if (!$stmt->fetch()) {
        $pdo->rollBack();

        api_response(
            false,
            'Counselor profile not found or inactive.',
            null,
            404
        );
    }

    // Replace the existing weekly schedule.
    $stmt = $pdo->prepare(
        'DELETE FROM counselor_schedules
         WHERE counselor_id = :counselor_id'
    );

    $stmt->execute([
        'counselor_id' => $counselorId
    ]);

    // Insert the submitted schedule periods.
    $insertStmt = $pdo->prepare(
        'INSERT INTO counselor_schedules (
            counselor_id,
            day_of_week,
            start_time,
            end_time,
            is_active
         )
         VALUES (
            :counselor_id,
            :day_of_week,
            CAST(:start_time AS TIME),
            CAST(:end_time AS TIME),
            :is_active
         )
         RETURNING
            id,
            day_of_week,
            start_time::text AS start_time,
            end_time::text AS end_time,
            is_active'
    );

    $savedSchedules = [];

    foreach ($schedules as $schedule) {
        $insertStmt->execute([
            'counselor_id' => $counselorId,
            'day_of_week' => $schedule['day_of_week'],
            'start_time' => $schedule['start_time'],
            'end_time' => $schedule['end_time'],
            'is_active' => $schedule['is_active']
        ]);

        $saved = $insertStmt->fetch();

        $savedSchedules[] = [
            'id' => (int) $saved['id'],
            'day_of_week' => (int) $saved['day_of_week'],
            'start_time' => substr($saved['start_time'], 0, 5),
            'end_time' => substr($saved['end_time'], 0, 5),
            'is_active' => in_array(
                $saved['is_active'],
                [true, 1, '1', 't', 'true'],
                true
            )
        ];
    }

    $pdo->commit();

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}

api_response(
    true,
    'Counselor schedule saved successfully.',
    [
        'counselor_id' => $counselorId,
        'schedules' => $savedSchedules,
        'count' => count($savedSchedules)
    ]
);
