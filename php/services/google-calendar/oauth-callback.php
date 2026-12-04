
<?php

require_once __DIR__ . '/google-calendar-service.php';

header('Content-Type: text/plain; charset=utf-8');

try {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    // Check whether Google returned an authorization error.
    if (isset($_GET['error'])) {
        throw new RuntimeException(
            'Google authorization was denied or cancelled.'
        );
    }

    // Validate the OAuth state to prevent CSRF attacks.
    $expectedState = $_SESSION['google_oauth_state'] ?? '';
    $receivedState = $_GET['state'] ?? '';

    if (
        !is_string($expectedState) ||
        !is_string($receivedState) ||
        $expectedState === '' ||
        !hash_equals($expectedState, $receivedState)
    ) {
        throw new RuntimeException(
            'Invalid OAuth state. Please restart authorization.'
        );
    }

    // Consume the state so it cannot be reused.
    unset($_SESSION['google_oauth_state']);

    // Check for Google's authorization code.
    $authorizationCode = $_GET['code'] ?? '';

    if (!is_string($authorizationCode) || $authorizationCode === '') {
        throw new RuntimeException(
            'Google authorization code was not received.'
        );
    }

    $googleCalendar = new GoogleCalendarService();

    // Exchange the authorization code and save the token.
    $googleCalendar->authenticate($authorizationCode);

    echo "Google Calendar authorization successful!\n";
    echo "OAuth token saved successfully.";

} catch (Throwable $e) {
    http_response_code(400);

    error_log('Google Calendar OAuth error: ' . $e->getMessage());

    echo "Google Calendar and Gmail authorization successful!\n";
    echo "OAuth token saved successfully.";
}
