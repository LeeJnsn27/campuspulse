
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';
require_once __DIR__ . '/../../services/google-calendar/google-calendar-service.php';

require_method('POST');
require_csrf_token();

$counselor = require_authentication($pdo);

// Only counselors can schedule escalation appointments.
if ($counselor['role'] !== 'counselor') {
    api_response(
        false,
        'Only counselors can schedule escalation appointments.',
        null,
        403
    );
}

$data = get_json_input();

// Validate escalation ID.
$alertId = filter_var(
    $data['alert_id'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($alertId === false || $alertId === null) {
    api_response(false, 'A valid alert_id is required.', null, 400);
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
    api_response(
        false,
        'The end datetime must be later than the start datetime.',
        null,
        400
    );
}

if ($start <= new DateTimeImmutable()) {
    api_response(
        false,
        'Appointments must be scheduled in the future.',
        null,
        400
    );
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

// Validate optional counselor notes.
$notes = $data['counselor_notes'] ?? null;

if ($notes !== null) {
    if (!is_string($notes)) {
        api_response(false, 'Invalid counselor notes.', null, 422);
    }

    $notes = trim($notes);

    if (strlen($notes) > 2000) {
        api_response(false, 'Counselor notes are too long.', null, 422);
    }
}

$googleEvent = null;
$calendar = null;
$calendarId = null;

try {
    $pdo->beginTransaction();

    // Lock the counselor row to serialize their appointment bookings.
    $stmt = $pdo->prepare(
        'SELECT cp.calendar_id
         FROM users u
         INNER JOIN counselor_profiles cp ON cp.user_id = u.id
         WHERE u.id = :counselor_id
           AND u.role = \'counselor\'
           AND u.status = \'active\'
         FOR UPDATE OF u'
    );

    $stmt->execute([
        'counselor_id' => $counselor['id']
    ]);

    $counselorProfile = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$counselorProfile) {
        $pdo->rollBack();

        api_response(
            false,
            'Counselor profile not found or inactive.',
            null,
            404
        );
    }

    // Lock the escalation to prevent simultaneous claims or bookings.
    $stmt = $pdo->prepare(
        'SELECT
            id,
            user_id,
            counselor_status,
            assigned_counselor_id
         FROM crisis_alerts
         WHERE id = :alert_id
           AND consent_given = TRUE
           AND status IN (\'sent\', \'failed\')
         FOR UPDATE'
    );

    $stmt->execute([
        'alert_id' => $alertId
    ]);

    $alert = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$alert) {
        $pdo->rollBack();

        api_response(
            false,
            'Crisis alert not found or unavailable.',
            null,
            404
        );
    }

    // Only the assigned counselor may schedule from this escalation.
    if (
        $alert['assigned_counselor_id'] !== null &&
        (int) $alert['assigned_counselor_id'] !== (int) $counselor['id']
    ) {
        $pdo->rollBack();

        api_response(
            false,
            'This escalation has already been claimed by another counselor.',
            null,
            409
        );
    }

    if (
        !in_array(
            $alert['counselor_status'],
            ['open', 'assigned', 'in_progress'],
            true
        )
    ) {
        $pdo->rollBack();

        api_response(
            false,
            'This escalation is no longer active.',
            null,
            409
        );
    }

    // Prevent multiple active appointments for the same escalation.
    $stmt = $pdo->prepare(
        'SELECT id
         FROM appointments
         WHERE crisis_alert_id = :alert_id
           AND status IN (\'pending\', \'approved\')
         LIMIT 1'
    );

    $stmt->execute([
        'alert_id' => $alertId
    ]);

    if ($stmt->fetch()) {
        $pdo->rollBack();

        api_response(
            false,
            'An active appointment already exists for this escalation.',
            null,
            409
        );
    }

    // Check the counselor's existing appointments.
    // Regular working-hour restrictions are intentionally bypassed.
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
        'counselor_id' => $counselor['id'],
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

    // Check the counselor's Google Calendar.
    $calendarId = !empty($counselorProfile['calendar_id'])
        ? $counselorProfile['calendar_id']
        : 'primary';

    try {
        $calendar = new GoogleCalendarService();

        $events = $calendar->listEvents(
            $start,
            $end,
            $calendarId
        );

    } catch (Throwable $e) {
        $pdo->rollBack();

        error_log(
            'Escalation appointment Google Calendar availability check failed: ' .
            $e->getMessage()
        );

        api_response(
            false,
            'Unable to verify Google Calendar availability.',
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

    // Create the Google Calendar event.
    try {
        $calendar = $calendar ?? new GoogleCalendarService();

        $googleEvent = $calendar->createEvent([
            'summary' => 'CampusPulse Counseling Appointment',
            'description' =>
                'Counseling appointment scheduled from CampusPulse escalation #' .
                $alertId,
            'start' => [
                'dateTime' => $start->format(DATE_RFC3339),
                'timeZone' => APP_TIMEZONE
            ],
            'end' => [
                'dateTime' => $end->format(DATE_RFC3339),
                'timeZone' => APP_TIMEZONE
            ]
        ], $calendarId);

        if (!$googleEvent || !$googleEvent->getId()) {
            throw new RuntimeException(
                'Google Calendar did not return an event ID.'
            );
        }

    } catch (Throwable $e) {
        $pdo->rollBack();

        error_log(
            'Escalation appointment Google Calendar creation failed: ' .
            $e->getMessage()
        );

        api_response(
            false,
            'Unable to create the Google Calendar event.',
            null,
            503
        );
    }

    // Automatically claim the escalation if it is still unassigned.
    // Scheduling moves the escalation into active handling.
    $stmt = $pdo->prepare(
        "UPDATE crisis_alerts
         SET counselor_status = 'in_progress',
             assigned_counselor_id = :counselor_id,
             assigned_at = COALESCE(assigned_at, CURRENT_TIMESTAMP),
             updated_at = CURRENT_TIMESTAMP
         WHERE id = :alert_id"
    );

    $stmt->execute([
        'counselor_id' => $counselor['id'],
        'alert_id' => $alertId
    ]);

    // Create an immediately approved special appointment.
    $stmt = $pdo->prepare(
        'INSERT INTO appointments (
            student_id,
            counselor_id,
            crisis_alert_id,
            starts_at,
            ends_at,
            reason,
            is_special,
            status,
            counselor_notes
         )
         VALUES (
            :student_id,
            :counselor_id,
            :alert_id,
            :starts_at,
            :ends_at,
            :reason,
            TRUE,
            \'approved\',
            :counselor_notes
         )
         RETURNING
            id,
            student_id,
            counselor_id,
            crisis_alert_id,
            starts_at,
            ends_at,
            reason,
            is_special,
            status,
            counselor_notes,
            created_at'
    );

    $stmt->execute([
        'student_id' => $alert['user_id'],
        'counselor_id' => $counselor['id'],
        'alert_id' => $alertId,
        'starts_at' => $start->format(DATE_RFC3339),
        'ends_at' => $end->format(DATE_RFC3339),
        'reason' => $reason,
        'counselor_notes' => $notes
    ]);

    $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

    // Record the Google Calendar synchronization.
    $stmt = $pdo->prepare(
        'INSERT INTO calendar_syncs (
            appointment_id,
            google_event_id,
            sync_status,
            last_synced_at
         )
         VALUES (
            :appointment_id,
            :google_event_id,
            \'synced\',
            CURRENT_TIMESTAMP
         )'
    );

    $stmt->execute([
        'appointment_id' => $appointment['id'],
        'google_event_id' => $googleEvent->getId()
    ]);

    $pdo->commit();

    $appointment['id'] = (int) $appointment['id'];
    $appointment['student_id'] = (int) $appointment['student_id'];
    $appointment['counselor_id'] = (int) $appointment['counselor_id'];
    $appointment['crisis_alert_id'] = (int) $appointment['crisis_alert_id'];
    $appointment['is_special'] = (bool) $appointment['is_special'];

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Remove the external event if the database operation failed.
    if ($googleEvent !== null && $calendar !== null) {
        try {
            $calendar->deleteEvent(
                $googleEvent->getId(),
                $calendarId
            );
        } catch (Throwable $cleanupError) {
            error_log(
                'Escalation appointment Google Calendar cleanup failed: ' .
                $cleanupError->getMessage()
            );
        }
    }

    throw $e;
}

api_response(
    true,
    'Escalation appointment scheduled successfully.',
    [
        'appointment' => $appointment,
        'google_event_id' => $googleEvent->getId()
    ],
    201
);
