
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';
require_once __DIR__ . '/../../services/google-calendar/google-calendar-service.php';

require_method('POST');
require_csrf_token();

$counselor = require_authentication($pdo);

// Only counselors can respond to appointment requests.
if ($counselor['role'] !== 'counselor') {
    api_response(
        false,
        'Only counselors can respond to appointment requests.',
        null,
        403
    );
}

$data = get_json_input();

// Validate appointment ID.
$appointmentId = filter_var(
    $data['appointment_id'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($appointmentId === false || $appointmentId === null) {
    api_response(false, 'A valid appointment_id is required.', null, 400);
}

// Validate requested action.
$action = $data['action'] ?? null;

if (!is_string($action) || !in_array($action, ['approve', 'decline'], true)) {
    api_response(
        false,
        'Action must be either approve or decline.',
        null,
        400
    );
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

    // Retrieve and lock this counselor's appointment.
    $stmt = $pdo->prepare(
        'SELECT
            a.id,
            a.student_id,
            a.counselor_id,
            a.starts_at,
            a.ends_at,
            a.reason,
            a.status,
            u.display_name AS student_name,
            cp.calendar_id
         FROM appointments a
         INNER JOIN users u ON u.id = a.student_id
         LEFT JOIN counselor_profiles cp ON cp.user_id = a.counselor_id
         WHERE a.id = :appointment_id
           AND a.counselor_id = :counselor_id
         FOR UPDATE OF a'
    );

    $stmt->execute([
        'appointment_id' => $appointmentId,
        'counselor_id' => $counselor['id']
    ]);

    $appointment = $stmt->fetch();

    if (!$appointment) {
        $pdo->rollBack();

        api_response(false, 'Appointment not found.', null, 404);
    }

    // Only pending requests can be approved or declined.
    if ($appointment['status'] !== 'pending') {
        $pdo->rollBack();

        api_response(
            false,
            'This appointment has already been processed.',
            null,
            409
        );
    }

    $newStatus = $action === 'approve' ? 'approved' : 'declined';

    // Approval creates a Google Calendar event.
    if ($action === 'approve') {
        try {
            $calendar = new GoogleCalendarService();

            // Use the counselor's configured calendar, or primary by default.
            $calendarId = !empty($appointment['calendar_id'])
                ? $appointment['calendar_id']
                : 'primary';

            $start = new DateTimeImmutable($appointment['starts_at']);
            $end = new DateTimeImmutable($appointment['ends_at']);

            $googleEvent = $calendar->createEvent([
                'summary' => 'CampusPulse Counseling Appointment',
                'description' => 'Counseling appointment booked through CampusPulse.',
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
                'Appointment Google Calendar creation failed: ' .
                $e->getMessage()
            );

            api_response(
                false,
                'Unable to create the Google Calendar event. The appointment remains pending.',
                null,
                503
            );
        }
    }

    // Update the appointment status and counselor notes.
    $stmt = $pdo->prepare(
        'UPDATE appointments
         SET status = :status,
             counselor_notes = :counselor_notes,
             updated_at = CURRENT_TIMESTAMP
         WHERE id = :appointment_id
         RETURNING
            id,
            student_id,
            counselor_id,
            starts_at,
            ends_at,
            reason,
            status,
            counselor_notes,
            updated_at'
    );

    $stmt->execute([
        'status' => $newStatus,
        'counselor_notes' => $notes,
        'appointment_id' => $appointmentId
    ]);

    $updatedAppointment = $stmt->fetch();

    // Record the successfully created Google Calendar event.
    if ($action === 'approve') {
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
            'appointment_id' => $appointmentId,
            'google_event_id' => $googleEvent->getId()
        ]);
    }

    $pdo->commit();

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Remove the external event if the database operation failed afterward.
    if ($googleEvent !== null && $calendar !== null) {
        try {
            $calendar->deleteEvent(
                $googleEvent->getId(),
                $calendarId
            );
        } catch (Throwable $cleanupError) {
            error_log(
                'Google Calendar cleanup failed: ' .
                $cleanupError->getMessage()
            );
        }
    }

    throw $e;
}

api_response(
    true,
    $action === 'approve'
        ? 'Appointment approved and added to Google Calendar.'
        : 'Appointment declined successfully.',
    [
        'appointment' => $updatedAppointment,
        'google_event_id' => $googleEvent
            ? $googleEvent->getId()
            : null
    ]
);
