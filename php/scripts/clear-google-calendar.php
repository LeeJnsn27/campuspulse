
<?php

require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/services/google-calendar/google-calendar-service.php';

try {
    $calendarService = new GoogleCalendarService();

    // Retrieve only successfully synchronized CampusPulse events.
    $stmt = $pdo->query(
        "SELECT google_event_id
         FROM calendar_syncs
         WHERE sync_status = 'synced'
           AND google_event_id IS NOT NULL"
    );

    $eventIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (empty($eventIds)) {
        echo "No synchronized CampusPulse events found.\n";
        exit(0);
    }

    $deleted = 0;
    $failed = 0;

    foreach ($eventIds as $eventId) {
        try {
            $calendarService->deleteEvent($eventId);
            $deleted++;

            echo "Deleted Google Calendar event: {$eventId}\n";
        } catch (Google\Service\Exception $exception) {
            // An already-deleted event does not need further cleanup.
            if (in_array($exception->getCode(), [404, 410], true)) {
                $deleted++;
                echo "Event already deleted: {$eventId}\n";
                continue;
            }

            $failed++;

            fwrite(
                STDERR,
                "Failed to delete {$eventId}: "
                . $exception->getMessage()
                . "\n"
            );
        }
    }

    echo "\nCalendar cleanup summary:\n";
    echo "Deleted: {$deleted}\n";
    echo "Failed: {$failed}\n";

    if ($failed > 0) {
        exit(1);
    }

    exit(0);

} catch (Throwable $exception) {
    fwrite(
        STDERR,
        "Calendar cleanup failed: "
        . $exception->getMessage()
        . "\n"
    );

    exit(1);
}
