
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';
require_once __DIR__ . '/../../services/google-calendar/google-calendar-service.php';

require_method('POST');
require_csrf_token();

$student = require_authentication($pdo);

// Only students can create appointments.
if ($student['role'] !== 'student') {
    api_response(false, 'Only students can book appointments.', null, 403);
}

$data = get_json_input();

// Validate counselor ID.
$counselorId = filter_var(
    $data['counselor_id'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($counselorId === false || $counselorId === null) {
    api_response(false, 'A valid counselor_id is required.', null, 400);
}

// Parse ISO 8601 datetimes with explicit timezones.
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

$start = $parseDateTime($data['starts_at'] ?? null);
$end = $parseDateTime($data['ends_at'] ?? null);

if ($start === null || $end === null) {
    api_response(
        false,
        'Valid ISO 8601 starts_at and ends_at datetimes with timezones are required.',
        null,
        400
    );
}

if ($end <= $start) {
    api_response(false, 'The end datetime must be later than the start datetime.', null, 400);
}

if ($start <= new DateTimeImmutable()) {
    api_response(false, 'Appointments must be scheduled in the future.', null, 400);
}

// Validate optional appointment reason.
$reason = $data['reason'] ?? null;

if ($reason !== null) {
    if (!is_string($reason)) {
        api_response(false, 'Invalid appointment reason.', null, 422);
    }

    $reason = trim($reason);

    if (strlen($reason) > 2000) {
        api_response(false, 'Appointment reason is too long.', null, 422);
    }
}

$timezone = new DateTimeZone(APP_TIMEZONE);

$localStart = $start->setTimezone($timezone);
$localEnd = $end->setTimezone($timezone);

// A booking must fit within one working period on one local calendar day.
if ($localStart->format('Y-m-d') !== $localEnd->format('Y-m-d')) {
    api_response(
        false,
        'Appointments must fit within a single working day.',
        null,
        422
    );
}

$dayOfWeek = (int) $localStart->format('N');
$startTime = $localStart->format('H:i:s');
$endTime = $localEnd->format('H:i:s');

try {
    $pdo->beginTransaction();

    // Lock this counselor's user row to serialize bookings for this counselor.
    $stmt = $pdo->prepare(
        'SELECT cp.calendar_id
         FROM users u
         INNER JOIN counselor_profiles cp ON cp.user_id = u.id
         WHERE u.id = :counselor_id
           AND u.role = \'counselor\'
           AND u.status = \'active\'
         FOR UPDATE OF u'
    );

    $stmt->execute(['counselor_id' => $counselorId]);

    $counselor = $stmt->fetch();

    if (!$counselor) {
        $pdo->rollBack();
        api_response(false, 'Counselor not found or inactive.', null, 404);
    }

    // Confirm the entire appointment fits inside one active working period.
    $stmt = $pdo->prepare(
        'SELECT id
         FROM counselor_schedules
         WHERE counselor_id = :counselor_id
           AND day_of_week = :day_of_week
           AND is_active = TRUE
           AND start_time <= CAST(:start_time AS TIME)
           AND end_time >= CAST(:end_time AS TIME)
         LIMIT 1'
    );

    $stmt->execute([
        'counselor_id' => $counselorId,
        'day_of_week' => $dayOfWeek,
        'start_time' => $startTime,
        'end_time' => $endTime
    ]);

    if (!$stmt->fetch()) {
        $pdo->rollBack();

        api_response(
            false,
            'The requested time is outside the counselor\'s working schedule.',
            null,
            409
        );
    }

    // Check this counselor's existing appointments.
    $stmt = $pdo->prepare(
        'SELECT id
         FROM appointments
         WHERE counselor_id = :counselor_id
           AND status IN (\'pending\', \'approved\')
           AND starts_at < :end_at
           AND ends_at > :start_at
         LIMIT 1'
    );

    $stmt->execute([
        'counselor_id' => $counselorId,
        'start_at' => $start->format(DATE_RFC3339),
        'end_at' => $end->format(DATE_RFC3339)
    ]);

    if ($stmt->fetch()) {
        $pdo->rollBack();

        api_response(
            false,
            'The counselor already has an appointment during that time.',
            null,
            409
        );
    }

    // Check the counselor's Google Calendar if one is configured.
    $calendarId = $counselor['calendar_id'];

    if (!empty($calendarId)) {
        try {
            $calendar = new GoogleCalendarService();
            $events = $calendar->listEvents($start, $end, $calendarId);

        } catch (Throwable $e) {
            $pdo->rollBack();

            api_response(
                false,
                'Unable to verify the counselor\'s Google Calendar availability.',
                null,
                503
            );
        }

        foreach ($events as $event) {
            if (
                $event->getStatus() === 'cancelled' ||
                $event->getTransparency() === 'transparent'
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
                    $eventTimezone = $eventTime->getTimeZone() ?? APP_TIMEZONE;

                    return new DateTimeImmutable(
                        $date . ' 00:00:00',
                        new DateTimeZone($eventTimezone)
                    );
                }

                return null;
            };

            $eventStart = $convertEventTime($event->getStart());
            $eventEnd = $convertEventTime($event->getEnd());

            if (
                $eventStart !== null &&
                $eventEnd !== null &&
                $eventStart < $end &&
                $eventEnd > $start
            ) {
                $pdo->rollBack();

                api_response(
                    false,
                    'The counselor has a conflicting Google Calendar event.',
                    null,
                    409
                );
            }
        }
    }

    // Create a pending appointment. Google Calendar is not modified here.
    $stmt = $pdo->prepare(
        'INSERT INTO appointments (
            student_id,
            counselor_id,
            starts_at,
            ends_at,
            reason,
            status
         )
         VALUES (
            :student_id,
            :counselor_id,
            :starts_at,
            :ends_at,
            :reason,
            \'pending\'
         )
         RETURNING
            id,
            student_id,
            counselor_id,
            starts_at,
            ends_at,
            reason,
            status,
            created_at'
    );

    $stmt->execute([
        'student_id' => $student['id'],
        'counselor_id' => $counselorId,
        'starts_at' => $start->format(DATE_RFC3339),
        'ends_at' => $end->format(DATE_RFC3339),
        'reason' => $reason
    ]);

    $appointment = $stmt->fetch();

    $pdo->commit();

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}

api_response(
    true,
    'Appointment request submitted successfully.',
    [
        'appointment' => $appointment
    ],
    201
);
