
<?php

/**
 * CampusPulse Email Service
 *
 * PURPOSE:
 * Sends transactional emails through the Resend REST API.
 *
 * REQUIREMENTS:
 * - PHP cURL extension
 * - Resend API account and API key
 * - .env configuration:
 *   RESEND_API_KEY
 *   RESEND_FROM_EMAIL
 *
 * USAGE:
 * require_once __DIR__ . '/email-service.php';
 *
 * $email = new ResendEmailService();
 *
 * $result = $email->sendEmail(
 *     'recipient@example.com',
 *     'Test Subject',
 *     '<h1>Hello!</h1>'
 * );
 *
 * SUPPORTED OPERATIONS:
 * - Send HTML emails
 * - Send plain-text emails
 * - Send to multiple recipients
 *
 * NOTES:
 * - Uses Resend's POST /emails endpoint.
 * - Returns the Resend email ID on success.
 * - An accepted API request does not guarantee delivery.
 * - The API key must never be exposed publicly.
 */

class ResendEmailService
{
    private string $apiKey;
    private string $fromEmail;
    private string $apiUrl = 'https://api.resend.com/emails';

    public function __construct()
    {
        $projectRoot = dirname(__DIR__, 3);
        $envPath = $projectRoot . '/.env';

        if (!file_exists($envPath)) {
            throw new RuntimeException('.env file not found.');
        }

        $env = parse_ini_file($envPath);

        if ($env === false) {
            throw new RuntimeException('Unable to load .env file.');
        }

        $this->apiKey = $env['RESEND_API_KEY'] ?? '';
        $this->fromEmail = $env['RESEND_FROM_EMAIL'] ?? '';

        if ($this->apiKey === '') {
            throw new RuntimeException('Resend API key is missing.');
        }

        if ($this->fromEmail === '') {
            throw new RuntimeException('Resend sender email is missing.');
        }

        if (!extension_loaded('curl')) {
            throw new RuntimeException('PHP cURL extension is not enabled.');
        }
    }

    public function sendEmail(
        string|array $to,
        string $subject,
        ?string $html = null,
        ?string $text = null,
        string|array|null $replyTo = null
    ): array {
        if (empty($to)) {
            throw new InvalidArgumentException('Recipient is required.');
        }

        if (trim($subject) === '') {
            throw new InvalidArgumentException('Email subject is required.');
        }

        if (
            ($html === null || trim($html) === '') &&
            ($text === null || trim($text) === '')
        ) {
            throw new InvalidArgumentException(
                'An HTML or plain-text email body is required.'
            );
        }

        $recipients = is_array($to) ? $to : [$to];

        foreach ($recipients as $recipient) {
            if (
                !is_string($recipient) ||
                !filter_var($recipient, FILTER_VALIDATE_EMAIL)
            ) {
                throw new InvalidArgumentException(
                    'One or more recipient email addresses are invalid.'
                );
            }
        }

        $payload = [
            'from' => $this->fromEmail,
            'to' => $recipients,
            'subject' => $subject
        ];

        if ($html !== null && trim($html) !== '') {
            $payload['html'] = $html;
        }

        if ($text !== null && trim($text) !== '') {
            $payload['text'] = $text;
        }

        if ($replyTo !== null) {
            $payload['reply_to'] = $replyTo;
        }

        $jsonPayload = json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        if ($jsonPayload === false) {
            throw new RuntimeException('Unable to encode email request.');
        }

        $ch = curl_init($this->apiUrl);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->apiKey,
                'Content-Type: application/json',
                'Accept: application/json'
            ],
            CURLOPT_POSTFIELDS => $jsonPayload,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 30
        ]);

        $response = curl_exec($ch);
        $httpStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);

        curl_close($ch);

        if ($response === false) {
            throw new RuntimeException(
                'Resend connection failed: ' . $curlError
            );
        }

        $result = json_decode($response, true);

        if (!is_array($result)) {
            throw new RuntimeException('Invalid response from Resend API.');
        }

        if ($httpStatus < 200 || $httpStatus >= 300) {
            $error = $result['message']
                ?? $result['error']
                ?? 'Unknown API error';

            throw new RuntimeException(
                "Resend API request failed ({$httpStatus}): {$error}"
            );
        }

        if (empty($result['id'])) {
            throw new RuntimeException(
                'Resend did not return an email ID.'
            );
        }

        return [
            'success' => true,
            'email_id' => $result['id']
        ];
    }

    public function sendTextEmail(
        string|array $to,
        string $subject,
        string $message
    ): array {
        return $this->sendEmail(
            $to,
            $subject,
            null,
            $message
        );
    }
}
