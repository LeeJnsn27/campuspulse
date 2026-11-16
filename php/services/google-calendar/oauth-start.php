
<?php

require_once __DIR__ . '/google-calendar-service.php';

try {
    $googleCalendar = new GoogleCalendarService();

    $authorizationUrl = $googleCalendar->getAuthorizationUrl();

    header('Location: ' . $authorizationUrl);
    exit;

} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');

    exit('Google OAuth initialization failed: ' . $e->getMessage());
}
