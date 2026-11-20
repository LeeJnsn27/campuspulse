
<?php

/**
 * Send a standardized JSON response and stop execution.
 */
function api_response(
    bool $success,
    string $message,
    mixed $data = null,
    int $statusCode = 200
): void {

    http_response_code($statusCode);

    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');

    try {
        $json = json_encode(
            [
                'success' => $success,
                'message' => $message,
                'data' => $data
            ],
            JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
            | JSON_INVALID_UTF8_SUBSTITUTE
            | JSON_THROW_ON_ERROR
        );

    } catch (JsonException $e) {

        error_log('API JSON encoding error: ' . $e->getMessage());

        http_response_code(500);

        $json = '{"success":false,"message":"Internal server error.","data":null}';
    }

    echo $json;

    exit;
}
