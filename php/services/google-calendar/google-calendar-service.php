
<?php

/*
|--------------------------------------------------------------------------
| Google Calendar Service
|--------------------------------------------------------------------------
|
| PURPOSE:
| Reusable service for communicating with the Google Calendar API.
|
| REQUIREMENTS:
| - Google API PHP Client (google/apiclient)
| - Valid OAuth client credentials in storage/google-calendar/
| - An authorized Google account with a saved OAuth token
|
| INITIAL AUTHORIZATION:
| Visit:
| http://localhost:8000/php/services/google-calendar/oauth-start.php
|
| This redirects the user to Google to authorize Calendar access.
| The OAuth callback automatically saves the token to:
| storage/google-calendar/token.json
|
| USAGE:
|
| require_once 'path/to/google-calendar-service.php';
| $calendar = new GoogleCalendarService();
|
| CREATE:
| $event = $calendar->createEvent($eventData);
|
| RETRIEVE:
| $event = $calendar->getEvent($eventId);
|
| UPDATE:
| $event = $calendar->updateEvent($eventId, $eventData);
|
| DELETE:
| $calendar->deleteEvent($eventId);
|
| IMPORTANT:
| - Calendar event times should include the correct timezone.
| - The default calendar ID is "primary".
| - OAuth credentials and tokens must never be committed to Git.
| - The current saved token belongs to the account that authorized it.
| - This development integration uses one locally saved OAuth token.
|   Production multi-user authorization requires separate token management.
|
| TESTING:
| php/services/google-calendar/test-calendar.php
|
|--------------------------------------------------------------------------
*/

require_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;

class GoogleCalendarService
{
    private Client $client;
    private string $tokenPath;

    public function __construct()
    {
        $projectRoot = dirname(__DIR__, 3);

        $credentialsPath = $projectRoot
            . '/storage/google-calendar/client-secret.json';

        $this->tokenPath = $projectRoot
            . '/storage/google-calendar/token.json';

        if (!file_exists($credentialsPath)) {
            throw new RuntimeException(
                'Google OAuth client credentials not found.'
            );
        }

        $this->client = new Client();

        $this->client->setAuthConfig($credentialsPath);

        $this->client->setRedirectUri(
            'http://localhost:8000/php/services/google-calendar/oauth-callback.php'
        );

        // Minimum permission needed to manage calendar events.
        $this->client->addScope(
            Calendar::CALENDAR_EVENTS
        );

        // Request a refresh token for continued access.
        $this->client->setAccessType('offline');
        $this->client->setPrompt('consent');
    }

    /**
     * Generate Google's OAuth authorization URL.
     */
    public function getAuthorizationUrl(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $state = bin2hex(random_bytes(32));
        $_SESSION['google_oauth_state'] = $state;
        $this->client->setState($state);
        return $this->client->createAuthUrl();
    }

    /**
     * Exchange Google's authorization code for an access token.
     */
    public function authenticate(string $authorizationCode): array
    {
        $token = $this->client->fetchAccessTokenWithAuthCode(
            $authorizationCode
        );

        if (isset($token['error'])) {
            throw new RuntimeException(
                $token['error_description'] ?? $token['error']
            );
        }

        if (empty($token['access_token'])) {
            throw new RuntimeException(
                'Google did not return an access token.'
            );
        }

        $this->saveToken($token);

        return $token;
    }

    /**
     * Save the OAuth token locally.
     */
    private function saveToken(array $token): void
    {
        $directory = dirname($this->tokenPath);

        if (!is_dir($directory)) {
            throw new RuntimeException(
                'Google Calendar storage directory does not exist.'
            );
        }

        $json = json_encode(
            $token,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
        );

        if ($json === false || file_put_contents(
            $this->tokenPath,
            $json,
            LOCK_EX
        ) === false) {
            throw new RuntimeException(
                'Unable to save Google OAuth token.'
            );
        }
    }

    /**
     * Load the saved token and refresh it if necessary.
     */
    private function loadToken(): void
    {
        if (!file_exists($this->tokenPath)) {
            throw new RuntimeException(
                'Google Calendar is not authorized yet. Complete OAuth first.'
            );
        }

        $token = json_decode(
            file_get_contents($this->tokenPath),
            true
        );

        if (!is_array($token)) {
            throw new RuntimeException(
                'Invalid Google OAuth token file.'
            );
        }

        $this->client->setAccessToken($token);

        if ($this->client->isAccessTokenExpired()) {
            $refreshToken = $this->client->getRefreshToken();

            if (!$refreshToken) {
                throw new RuntimeException(
                    'Refresh token missing. Please authorize Google Calendar again.'
                );
            }

            $newToken = $this->client->fetchAccessTokenWithRefreshToken(
                $refreshToken
            );

            if (isset($newToken['error'])) {
                throw new RuntimeException(
                    $newToken['error_description'] ?? $newToken['error']
                );
            }

            // Google may omit the refresh token during renewal.
            $newToken['refresh_token'] ??= $refreshToken;

            $this->saveToken($newToken);
        }
    }

    /**
     * Get an authenticated Google Calendar service instance.
     */
    private function getCalendar(): Calendar
    {
        $this->loadToken();

        return new Calendar($this->client);
    }

    /**
     * Create a calendar event.
     */
    public function createEvent(
        array $eventData,
        string $calendarId = 'primary'
    ): Event {
        $event = new Event($eventData);

        return $this->getCalendar()->events->insert(
            $calendarId,
            $event
        );
    }

    /**
     * Retrieve a calendar event.
     */
    public function getEvent(
        string $eventId,
        string $calendarId = 'primary'
    ): Event {
        return $this->getCalendar()->events->get(
            $calendarId,
            $eventId
        );
    }

    /**
     * Update an existing calendar event.
     */
    public function updateEvent(
        string $eventId,
        array $eventData,
        string $calendarId = 'primary'
    ): Event {
        $event = new Event($eventData);

        return $this->getCalendar()->events->patch(
            $calendarId,
            $eventId,
            $event
        );
    }

    /**
     * Retrieve calendar events within a specified date and time range.
     *
     * Recurring events are expanded into individual occurrences, and all
     * result pages are retrieved before returning.
     *
     * @return Event[]
     */
    public function listEvents(
        DateTimeInterface $start,
        DateTimeInterface $end,
        string $calendarId = 'primary'
    ): array {
        if ($end <= $start) {
            throw new InvalidArgumentException(
                'The end datetime must be later than the start datetime.'
            );
        }

        $calendar = $this->getCalendar();

        $events = [];
        $pageToken = null;

        do {
            $options = [
                'timeMin' => $start->format(DATE_RFC3339),
                'timeMax' => $end->format(DATE_RFC3339),
                'singleEvents' => true,
                'orderBy' => 'startTime',
                'maxResults' => 2500
            ];

            if ($pageToken !== null) {
                $options['pageToken'] = $pageToken;
            }

            $response = $calendar->events->listEvents(
                $calendarId,
                $options
            );

            foreach ($response->getItems() ?? [] as $event) {
                $events[] = $event;
            }

            $pageToken = $response->getNextPageToken();

        } while ($pageToken !== null);

        return $events;
    }

    /**
     * Delete a calendar event.
     */
    public function deleteEvent(
        string $eventId,
        string $calendarId = 'primary'
    ): void {
        $this->getCalendar()->events->delete(
            $calendarId,
            $eventId
        );
    }
}
