
<?php

require_once __DIR__ . '/google-calendar-service.php';
require_once dirname(__DIR__, 2) . '/app/api-response.php';

$googleCalendar = null;
$eventId = null;
$results = [
    'create' => false,
    'retrieve' => false,
    'update' => false,
    'delete' => false
];

$error = null;

try {
    $googleCalendar = new GoogleCalendarService();

    // Schedule a temporary event for tomorrow at 10 AM.
    $start = new DateTimeImmutable(
        'tomorrow 10:00',
        new DateTimeZone('Asia/Manila')
    );

    $end = $start->modify('+30 minutes');

    // 1. Create an event.
    $event = $googleCalendar->createEvent([
        'summary' => 'CampusPulse API Test Event',
        'description' => 'Temporary event created during API integration testing.',
        'start' => [
            'dateTime' => $start->format(DATE_RFC3339),
            'timeZone' => 'Asia/Manila'
        ],
        'end' => [
            'dateTime' => $end->format(DATE_RFC3339),
            'timeZone' => 'Asia/Manila'
        ]
    ]);

    $eventId = $event->getId();

    if (!$eventId) {
        throw new RuntimeException('Google did not return an event ID.');
    }

    $results['create'] = true;

    // 2. Retrieve the event.
    $retrievedEvent = $googleCalendar->getEvent($eventId);

    $results['retrieve'] =
        $retrievedEvent->getId() === $eventId;

    // 3. Update the event title.
    $googleCalendar->updateEvent($eventId, [
        'summary' => 'CampusPulse API Test Event - Updated'
    ]);

    $updatedEvent = $googleCalendar->getEvent($eventId);

    $results['update'] =
        $updatedEvent->getSummary() ===
        'CampusPulse API Test Event - Updated';

} catch (Throwable $e) {
    $error = $e->getMessage();

} finally {
    // 4. Delete the temporary event, even if an earlier test fails.
    if ($googleCalendar !== null && $eventId !== null) {
        try {
            $googleCalendar->deleteEvent($eventId);
            $results['delete'] = true;

        } catch (Throwable $e) {
            $error = ($error ? $error . ' | ' : '')
                . 'Cleanup failed: ' . $e->getMessage();
        }
    }
}

$allPassed = !in_array(false, $results, true);

if ($error !== null || !$allPassed) {
    api_response(
        false,
        $error ?? 'One or more Calendar API operations failed.',
        [
            'operations' => $results,
            'temporary_event_id' => $eventId
        ],
        500
    );
}

api_response(
    true,
    'Google Calendar API operations completed successfully!',
    [
        'operations' => $results,
        'temporary_event_id' => $eventId,
        'cleanup' => 'Temporary event deleted.'
    ]
);
