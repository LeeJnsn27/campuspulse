
<?php

require_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use Google\Service\Gmail;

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

        // Preserve Calendar access and add permission to send Gmail messages.
        $this->client->addScope([
            Calendar::CALENDAR_EVENTS,
            Gmail::GMAIL_SEND
        ]);

        $this->client->setAccessType('offline');
        $this->client->setPrompt('consent');
    }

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

        // Preserve an existing refresh token if Google does not return a new one.
        if (empty($token['refresh_token']) && file_exists($this->tokenPath)) {
            $existingToken = json_decode(
                file_get_contents($this->tokenPath),
                true
            );

            if (is_array($existingToken) && !empty($existingToken['refresh_token'])) {
                $token['refresh_token'] = $existingToken['refresh_token'];
            }
        }

        $this->saveToken($token);

        return $token;
    }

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

    private function loadToken(): void
    {
        if (!file_exists($this->tokenPath)) {
            throw new RuntimeException(
                'Google is not authorized yet. Complete OAuth first.'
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
                    'Refresh token missing. Please authorize Google again.'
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

            $newToken['refresh_token'] ??= $refreshToken;

            $this->saveToken($newToken);
        }
    }

    /**
     * Return the authenticated Google API client.
     * Used by both Calendar and Gmail services.
     */
    public function getAuthorizedClient(): Client
    {
        $this->loadToken();

        return $this->client;
    }

    private function getCalendar(): Calendar
    {
        return new Calendar($this->getAuthorizedClient());
    }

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

    public function getEvent(
        string $eventId,
        string $calendarId = 'primary'
    ): Event {
        return $this->getCalendar()->events->get(
            $calendarId,
            $eventId
        );
    }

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
