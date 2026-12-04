
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';

require_method('GET');

$user = require_authentication($pdo);

// Validate the requested month range.
$startValue = $_GET['start'] ?? null;
$endValue = $_GET['end'] ?? null;

$parseDate = static function ($value): ?DateTimeImmutable {
    if (
        !is_string($value) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)
    ) {
        return null;
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    $errors = DateTimeImmutable::getLastErrors();

    if (
        $date === false ||
        ($errors !== false &&
            ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
    ) {
        return null;
    }

    return $date;
};

$start = $parseDate($startValue);
$end = $parseDate($endValue);

if ($start === null || $end === null) {
    api_response(
        false,
        'Valid start and end dates in YYYY-MM-DD format are required.',
        null,
        400
    );
}

if (
    $start->format('d') !== '01' ||
    $end <= $start ||
    $end > $start->modify('+1 month')->modify('+1 day')
) {
    api_response(
        false,
        'A valid calendar month range is required.',
        null,
        400
    );
}

// Use the application's configured timezone for today's date.
$timezone = new DateTimeZone(APP_TIMEZONE);
$today = new DateTimeImmutable('today', $timezone);

// Retrieve dates that have at least one active counselor schedule.
// EXISTS avoids retrieving or counting every matching counselor.
$stmt = $pdo->prepare(
    "WITH calendar_dates AS (
        SELECT
            generated_date::date AS calendar_date
        FROM generate_series(
            CAST(:start_date AS DATE),
            (CAST(:end_date AS DATE) - INTERVAL '1 day')::date,
            INTERVAL '1 day'
        ) AS generated_date
    )
    SELECT
        TO_CHAR(calendar_date, 'YYYY-MM-DD') AS date
    FROM calendar_dates
    WHERE calendar_date >= CAST(:today AS DATE)
      AND EXISTS (
          SELECT 1
          FROM counselor_schedules cs
          INNER JOIN users u
              ON u.id = cs.counselor_id
          WHERE cs.day_of_week =
                EXTRACT(ISODOW FROM calendar_dates.calendar_date)::smallint
            AND cs.is_active = TRUE
            AND u.role = 'counselor'
            AND u.status = 'active'
      )
    ORDER BY calendar_date"
);

$stmt->execute([
    'start_date' => $start->format('Y-m-d'),
    'end_date' => $end->format('Y-m-d'),
    'today' => $today->format('Y-m-d')
]);

$availableDates = $stmt->fetchAll(PDO::FETCH_COLUMN);

api_response(
    true,
    'Calendar availability dates retrieved successfully.',
    [
        'start' => $start->format('Y-m-d'),
        'end' => $end->format('Y-m-d'),
        'available_dates' => $availableDates
    ]
);
