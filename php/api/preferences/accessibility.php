
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';

// Only GET and PUT are supported.
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? '');

if (!in_array($method, ['GET', 'PUT'], true)) {
    header('Allow: GET, PUT');

    api_response(
        false,
        'Method not allowed.',
        null,
        405
    );
}

// Require an authenticated and active account.
$user = require_authentication($pdo);

$userId = $user['id'];

// Automatically create default preferences if none exist.
$stmt = $pdo->prepare(
    'INSERT INTO user_preferences (user_id)
     VALUES (:user_id)
     ON CONFLICT (user_id) DO NOTHING'
);

$stmt->execute([
    'user_id' => $userId
]);

// Retrieve the current user's preferences.
if ($method === 'GET') {

    $stmt = $pdo->prepare(
        'SELECT high_contrast, large_text, dark_mode
         FROM user_preferences
         WHERE user_id = :user_id'
    );

    $stmt->execute([
        'user_id' => $userId
    ]);

    $preferences = $stmt->fetch(PDO::FETCH_ASSOC);

    api_response(
        true,
        'Accessibility preferences retrieved successfully.',
        [
            'high_contrast' => filter_var(
                $preferences['high_contrast'],
                FILTER_VALIDATE_BOOLEAN
            ),
            'large_text' => filter_var(
                $preferences['large_text'],
                FILTER_VALIDATE_BOOLEAN
            ),
            'dark_mode' => filter_var(
                $preferences['dark_mode'],
                FILTER_VALIDATE_BOOLEAN
            )
        ]
    );
}

// Updating preferences requires CSRF protection.
require_csrf_token();

// Read the JSON request body.
$data = get_json_input();

// Validate all required preference values.
$fields = [
    'high_contrast',
    'large_text',
    'dark_mode'
];

foreach ($fields as $field) {

    if (
        !array_key_exists($field, $data) ||
        !is_bool($data[$field])
    ) {
        api_response(
            false,
            "Invalid or missing preference: {$field}.",
            null,
            422
        );
    }
}

// Save the updated preferences.
$stmt = $pdo->prepare(
    'UPDATE user_preferences
     SET
        high_contrast = :high_contrast,
        large_text = :large_text,
        dark_mode = :dark_mode,
        updated_at = CURRENT_TIMESTAMP
     WHERE user_id = :user_id'
);

$stmt->bindValue(':high_contrast', $data['high_contrast'], PDO::PARAM_BOOL);
$stmt->bindValue(':large_text', $data['large_text'], PDO::PARAM_BOOL);
$stmt->bindValue(':dark_mode', $data['dark_mode'], PDO::PARAM_BOOL);
$stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);

$stmt->execute();

api_response(
    true,
    'Accessibility preferences updated successfully.',
    [
        'high_contrast' => $data['high_contrast'],
        'large_text' => $data['large_text'],
        'dark_mode' => $data['dark_mode']
    ]
);
