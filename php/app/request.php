
<?php

/**
 * Read and decode a JSON request body.
 */
function get_json_input(): array
{
    $rawInput = file_get_contents('php://input');

    // Check if the request body is empty.
    if ($rawInput === false || trim($rawInput) === '') {
        api_response(
            false,
            'Request body is required.',
            null,
            400
        );
    }

    $rawInput = trim($rawInput);

    // Ensure the JSON contains an object, not an array or scalar.
    if (!str_starts_with($rawInput, '{')) {
        api_response(
            false,
            'JSON request body must be an object.',
            null,
            400
        );
    }

    try {
        $data = json_decode(
            $rawInput,
            true,
            512,
            JSON_THROW_ON_ERROR
        );
    } catch (JsonException $e) {
        api_response(
            false,
            'Invalid JSON request body.',
            null,
            400
        );
    }

    return $data;
}

/**
 * Ensure the request uses the expected HTTP method.
 */
function require_method(string $method): void
{
    $requestMethod = $_SERVER['REQUEST_METHOD'] ?? '';

    if (strtoupper($requestMethod) !== strtoupper($method)) {

        header('Allow: ' . strtoupper($method));

        api_response(
            false,
            'Method not allowed.',
            null,
            405
        );
    }
}
