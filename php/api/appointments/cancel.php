
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';
require_once __DIR__ . '/../../services/google-calendar/google-calendar-service.php';

require_method('POST');
require_csrf_token();

$user = require_authentication($pdo);

$role = $user['role'] ?? '';

if (!in_array($role, ['student', 'counselor'], true)) {
    api_response(
        false,
        'You are not authorized to cancel appointments.',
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
    api_response(
        false,
        'A valid appointment_id is required.',
        null,
        400
    );
}

$googleEventId = null;

try {
    $pdo->beginTransaction();

    // Students can cancel their own appointments.
    // Counselors can cancel appointments assigned to them.
    $ownershipColumn = $role === 'student'
        ? 'a.student_id'
        : 'a.counselor_id';

    $stmt = $pdo->prepare(
        'SELECT
            a.id,
            a.status,
            a.counselor_id,
            cs.google_event_id,
            cp.calendar_id
         FROM appointments a
         LEFT JOIN calendar_syncs cs
            ON cs.appointment_id = a.id
         LEFT JOIN counselor_profiles cp
            ON cp.user_id = a.counselor_id
         WHERE a.id = :appointment_id
           AND ' . $ownershipColumn . ' = :user_id
         FOR UPDATE OF a'
    );

    $stmt->execute([
        'appointment_id' => $appointmentId,
        'user_id' => $user['id']
    ]);

    $appointment = $stmt->fetch();

    if (!$appointment) {
        $pdo->rollBack();

        api_response(false, 'Appointment not found.', null, 404);
    }

    // Only pending and approved appointments can be cancelled.
    if (!in_array($appointment['status'], ['pending', 'approved'], true)) {
        $pdo->rollBack();

        api_response(
            false,
            'This appointment cannot be cancelled because it has already been processed.',
            null,
            409
        );
    }

    // Delete the associated Google Calendar event, if one exists.
    $googleEventId = $appointment['google_event_id'];

    if (!empty($googleEventId)) {
        try {
            $calendar = new GoogleCalendarService();

            $calendarId = !empty($appointment['calendar_id'])
                ? $appointment['calendar_id']
                : 'primary';

            $calendar->deleteEvent(
                $googleEventId,
                $calendarId
            );

        } catch (Throwable $e) {
            $pdo->rollBack();

            error_log(
                'Appointment Google Calendar deletion failed: ' .
                $e->getMessage()
            );

            api_response(
                false,
                'Unable to remove the appointment from Google Calendar. The appointment was not cancelled.',
                null,
                503
            );
        }

        $stmt = $pdo->prepare(
            'DELETE FROM calendar_syncs
             WHERE appointment_id = :appointment_id'
        );

        $stmt->execute([
            'appointment_id' => $appointmentId
        ]);
    }

    // Mark the appointment as cancelled.
    $stmt = $pdo->prepare(
        'UPDATE appointments
         SET status = \'cancelled\',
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
            updated_at'
    );

    $stmt->execute([
        'appointment_id' => $appointmentId
    ]);

    $cancelledAppointment = $stmt->fetch();

    $pdo->commit();

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}

api_response(
    true,
    'Appointment cancelled successfully.',
    [
        'appointment' => $cancelledAppointment,
        'google_event_deleted' => !empty($googleEventId)
    ]
);
