
<?php

require_once __DIR__ . '/../google-calendar/google-calendar-service.php';

use Google\Service\Gmail;
use Google\Service\Gmail\Message as GmailMessage;

class ResendEmailService
{
    private Gmail $gmail;

    public function __construct()
    {
        $googleCalendar = new GoogleCalendarService();

        $this->gmail = new Gmail(
            $googleCalendar->getAuthorizedClient()
        );
    }

    /**
     * Send an email through the Gmail API.
     *
     * @param string|array $to Recipient email address or addresses.
     * @param string $subject Email subject.
     * @param string|null $html HTML email body.
     * @param string|null $text Plain-text email body.
     * @param string|array|null $replyTo Optional reply-to address.
     */
    public function sendEmail(
        string|array $to,
        string $subject,
        ?string $html = null,
        ?string $text = null,
        string|array|null $replyTo = null
    ): array {
        $recipients = $this->normalizeAddresses($to);

        if (empty($recipients)) {
            throw new InvalidArgumentException(
                'At least one valid recipient is required.'
            );
        }

        if (trim($subject) === '' || preg_match('/[\r\n]/', $subject)) {
            throw new InvalidArgumentException(
                'A valid email subject is required.'
            );
        }

        if (
            ($html === null || $html === '') &&
            ($text === null || $text === '')
        ) {
            throw new InvalidArgumentException(
                'An email body is required.'
            );
        }

        $headers = [
            'To: ' . implode(', ', $recipients),
            'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=',
            'MIME-Version: 1.0'
        ];

        if ($replyTo !== null) {
            $replyAddresses = $this->normalizeAddresses($replyTo);

            if (empty($replyAddresses)) {
                throw new InvalidArgumentException(
                    'The reply-to address is invalid.'
                );
            }

            $headers[] = 'Reply-To: ' . implode(', ', $replyAddresses);
        }

        // Build a multipart email when both formats are supplied.
        if (
            $html !== null && $html !== '' &&
            $text !== null && $text !== ''
        ) {
            $boundary = 'campuspulse_' . bin2hex(random_bytes(12));

            $headers[] = 'Content-Type: multipart/alternative; boundary="' .
                $boundary . '"';

            $body = '';

            $body .= '--' . $boundary . "\r\n";
            $body .= "Content-Type: text/plain; charset=UTF-8\r\n";
            $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
            $body .= chunk_split(base64_encode($text), 76, "\r\n");

            $body .= '--' . $boundary . "\r\n";
            $body .= "Content-Type: text/html; charset=UTF-8\r\n";
            $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
            $body .= chunk_split(base64_encode($html), 76, "\r\n");

            $body .= '--' . $boundary . "--\r\n";

        } elseif ($html !== null && $html !== '') {
            $headers[] = 'Content-Type: text/html; charset=UTF-8';
            $headers[] = 'Content-Transfer-Encoding: base64';

            $body = chunk_split(base64_encode($html), 76, "\r\n");

        } else {
            $headers[] = 'Content-Type: text/plain; charset=UTF-8';
            $headers[] = 'Content-Transfer-Encoding: base64';

            $body = chunk_split(base64_encode($text ?? ''), 76, "\r\n");
        }

        $rawMessage = implode("\r\n", $headers)
            . "\r\n\r\n"
            . $body;

        $encodedMessage = rtrim(
            strtr(base64_encode($rawMessage), '+/', '-_'),
            '='
        );

        $message = new GmailMessage();
        $message->setRaw($encodedMessage);

        $result = $this->gmail->users_messages->send(
            'me',
            $message
        );

        return [
            'success' => true,
            'email_id' => $result->getId(),
            'thread_id' => $result->getThreadId()
        ];
    }

    /**
     * Send a plain-text email.
     */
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

    /**
     * Normalize and validate recipient addresses.
     */
    private function normalizeAddresses(string|array $addresses): array
    {
        $addresses = is_array($addresses)
            ? $addresses
            : [$addresses];

        $normalized = [];

        foreach ($addresses as $address) {
            if (!is_string($address)) {
                continue;
            }

            $address = trim($address);

            if (
                $address === '' ||
                preg_match('/[\r\n]/', $address) ||
                filter_var($address, FILTER_VALIDATE_EMAIL) === false
            ) {
                throw new InvalidArgumentException(
                    'Invalid email address provided.'
                );
            }

            $normalized[] = $address;
        }

        return array_values(array_unique($normalized));
    }
}
