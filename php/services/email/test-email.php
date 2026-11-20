
<?php

require_once __DIR__ . '/email-service.php';
require_once dirname(__DIR__, 2) . '/app/api-response.php';

try {
    $projectRoot = dirname(__DIR__, 3);
    $env = parse_ini_file($projectRoot . '/.env');

    $testRecipient = $env['RESEND_TEST_EMAIL'] ?? '';

    if (
        $testRecipient === '' ||
        !filter_var($testRecipient, FILTER_VALIDATE_EMAIL)
    ) {
        throw new RuntimeException(
            'A valid RESEND_TEST_EMAIL must be configured.'
        );
    }

    $email = new ResendEmailService();

    $result = $email->sendEmail(
        $testRecipient,
        'CampusPulse Email API Test',
        '<h2>CampusPulse Email API is working!</h2>
         <p>This is a test email sent through Resend.</p>',
        'CampusPulse Email API is working! This is a test email sent through Resend.'
    );

    api_response(
        true,
        'Resend API accepted the test email!',
        $result
    );

} catch (Throwable $e) {
    error_log('Resend Email Error: ' . $e->getMessage());

    api_response(
        false,
        $e->getMessage(),
        null,
        500
    );
}
