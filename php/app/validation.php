
<?php

/**
 * Check whether a required field exists and is not empty.
 */
function require_field(array $data, string $field): mixed
{
    if (
        !array_key_exists($field, $data) ||
        $data[$field] === null ||
        (is_string($data[$field]) && trim($data[$field]) === '')
    ) {
        api_response(
            false,
            "The {$field} field is required.",
            null,
            422
        );
    }

    return $data[$field];
}

/**
 * Validate an email address.
 */
function validate_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate a password's minimum length.
 */
function validate_password(
    string $password,
    int $minimumLength = 8
): bool {
    return strlen($password) >= $minimumLength;
}

/**
 * Validate an integer within a specified range.
 */
function validate_integer_range(
    mixed $value,
    int $minimum,
    int $maximum
): bool {
    $validated = filter_var($value, FILTER_VALIDATE_INT);

    return $validated !== false
        && $validated >= $minimum
        && $validated <= $maximum;
}

/**
 * Validate that a value belongs to an allowed list.
 */
function validate_allowed_value(
    mixed $value,
    array $allowedValues
): bool {
    return in_array($value, $allowedValues, true);
}
