
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';
require_once __DIR__ . '/../../services/google-calendar/google-calendar-service.php';

require_method('GET');

$user = require_authentication($pdo);

// Validate counselor ID.
$counselorId = filter_var(
    $_GET['counselor_id'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($counselorId === false || $counselorId === null) {
    api_response(false, 'A valid counselor_id is required.', null, 400);
}

// Confirm that the selected counselor exists and is active.
$stmt = $pdo->prepare(
    'SELECT cp.calendar_id
     FROM counselor_profiles cp
     INNER JOIN users u ON u.id = cp.user_id
     WHERE cp.user_id = :counselor_id
       AND u.role = \'counselor\'
       AND u.status = \'active\'
'
);

$stmt->execute(['counselor_id' => $counselorId]);

$counselor = $stmt->fetch();

if (!$counselor) {
    api_response(false, 'Counselor not found or inactive.', null, 404);
}

// Validate ISO 8601 datetimes with explicit timezones.
$parseDateTime = static function ($value): ?DateTimeImmutable {
    if (
        !is_string($value) ||
        !preg_match(
            '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/',
            $value
        )
    ) {
        return null;
    }

    try {
        $dateTime = new DateTimeImmutable($value);
        $errors = DateTimeImmutable::getLastErrors();

        if (
            $errors !== false &&
            ($errors['warning_count'] > 0 || $errors['error_count'] > 0)
        ) {
            return null;
        }

        return $dateTime;

    } catch (Exception $e) {
        return null;
    }
};

$start = $parseDateTime($_GET['start'] ?? null);
$end = $parseDateTime($_GET['end'] ?? null);

if ($start === null || $end === null) {
    api_response(
        false,
        'Valid ISO 8601 start and end datetimes with timezones are required.',
        null,
        400
    );
}

if ($end <= $start) {
    api_response(
        false,
        'The end datetime must be later than the start datetime.',
        null,
        400
    );
}

$timezone = new DateTimeZone(APP_TIMEZONE);

// ============================================================
// 1. RETRIEVE COUNSELOR WORKING SCHEDULES
// ============================================================

$stmt = $pdo->prepare(
    'SELECT
        day_of_week,
        start_time::text AS start_time,
        end_time::text AS end_time
     FROM counselor_schedules
     WHERE counselor_id = :counselor_id
       AND is_active = TRUE
     ORDER BY day_of_week, start_time'
);

$stmt->execute(['counselor_id' => $counselorId]);

$schedules = $stmt->fetchAll();

$workingPeriods = [];

$localStart = $start->setTimezone($timezone)->setTime(0, 0);
$localEnd = $end->setTimezone($timezone)->setTime(0, 0);

// Generate working periods for each day in the requested range.
for (
    $date = $localStart;
    $date <= $localEnd;
    $date = $date->modify('+1 day')
) {
    $dayOfWeek = (int) $date->format('N');

    foreach ($schedules as $schedule) {
        if ((int) $schedule['day_of_week'] !== $dayOfWeek) {
            continue;
        }

        $periodStart = new DateTimeImmutable(
            $date->format('Y-m-d') . ' ' . $schedule['start_time'],
            $timezone
        );

        $periodEnd = new DateTimeImmutable(
            $date->format('Y-m-d') . ' ' . $schedule['end_time'],
            $timezone
        );

        // Restrict returned periods to the requested range.
        $clippedStart = $periodStart > $start ? $periodStart : $start;
        $clippedEnd = $periodEnd < $end ? $periodEnd : $end;

        if ($clippedStart < $clippedEnd) {
            $workingPeriods[] = [
                'start' => $clippedStart->format(DATE_RFC3339),
                'end' => $clippedEnd->format(DATE_RFC3339)
            ];
        }
    }
}

// ============================================================
// 2. RETRIEVE THIS COUNSELOR'S APPOINTMENTS
// ============================================================

$stmt = $pdo->prepare(
    'SELECT
        a.starts_at,
        a.ends_at,
        cs.google_event_id
     FROM appointments a
     LEFT JOIN calendar_syncs cs
        ON cs.appointment_id = a.id
     WHERE a.counselor_id = :counselor_id
       AND a.status IN (\'pending\', \'approved\')
       AND a.starts_at < :end_at
       AND a.ends_at > :start_at'
);

$stmt->execute([
    'counselor_id' => $counselorId,
    'start_at' => $start->format(DATE_RFC3339),
    'end_at' => $end->format(DATE_RFC3339)
]);

$appointments = $stmt->fetchAll();

$busyPeriods = [];
$syncedEventIds = [];

foreach ($appointments as $appointment) {
    if (!empty($appointment['google_event_id'])) {
        $syncedEventIds[] = $appointment['google_event_id'];
    }

    $busyPeriods[] = [
        'start' => (new DateTimeImmutable(
            $appointment['starts_at']
        ))->format(DATE_RFC3339),

        'end' => (new DateTimeImmutable(
            $appointment['ends_at']
        ))->format(DATE_RFC3339),

        'source' => 'appointment'
    ];
}

// ============================================================
// 3. RETRIEVE THIS COUNSELOR'S GOOGLE CALENDAR EVENTS
// ============================================================

$calendarId = $counselor['calendar_id'];

if (!empty($calendarId)) {
    $calendar = new GoogleCalendarService();

    $events = $calendar->listEvents(
        $start,
        $end,
        $calendarId
    );

    foreach ($events as $event) {
        if (
            $event->getStatus() === 'cancelled' ||
            $event->getTransparency() === 'transparent'
        ) {
            continue;
        }

        if (
            $event->getId() !== null &&
            in_array($event->getId(), $syncedEventIds, true)
        ) {
            continue;
        }

        $convertEventTime = static function ($eventTime): ?DateTimeImmutable {
            if ($eventTime === null) {
                return null;
            }

            $dateTime = $eventTime->getDateTime();

            if ($dateTime !== null) {
                return new DateTimeImmutable($dateTime);
            }

            $date = $eventTime->getDate();

            if ($date !== null) {
                $timezone = $eventTime->getTimeZone() ?? APP_TIMEZONE;

                return new DateTimeImmutable(
                    $date . ' 00:00:00',
                    new DateTimeZone($timezone)
                );
            }

            return null;
        };

        $eventStart = $convertEventTime($event->getStart());
        $eventEnd = $convertEventTime($event->getEnd());

        if ($eventStart === null || $eventEnd === null) {
            continue;
        }

        $busyPeriods[] = [
            'start' => $eventStart->format(DATE_RFC3339),
            'end' => $eventEnd->format(DATE_RFC3339),
            'source' => 'google_calendar'
        ];
    }
}

// ============================================================
// 4. SORT BUSY PERIODS
// ============================================================

usort(
    $busyPeriods,
    static fn(array $a, array $b): int =>
        (new DateTimeImmutable($a['start']))
        <=>
        (new DateTimeImmutable($b['start']))
);

// ============================================================
// 5. RETURN AVAILABILITY DATA
// ============================================================

api_response(
    true,
    'Availability retrieved successfully.',
    [
        'counselor_id' => (int) $counselorId,
        'working_periods' => $workingPeriods,
        'busy_periods' => $busyPeriods
    ]
);
