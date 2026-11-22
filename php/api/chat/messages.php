
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';

// Allow only GET requests.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    api_response(false, 'Method not allowed.', null, 405);
}

// Require an authenticated user.
$user = require_authentication($pdo);

// Validate session_id.
$sessionId = filter_input(INPUT_GET, 'session_id', FILTER_VALIDATE_INT);

if ($sessionId === false || $sessionId === null || $sessionId < 1) {
    api_response(false, 'A valid session_id is required.', null, 400);
}

// Check whether the session belongs to the authenticated user.
$stmt = $pdo->prepare(
    'SELECT id
     FROM chat_sessions
     WHERE id = :session_id
       AND user_id = :user_id'
);

$stmt->execute([
    'session_id' => $sessionId,
    'user_id' => $user['id']
]);

$session = $stmt->fetch();

if (!$session) {
    api_response(false, 'Chat session not found.', null, 404);
}

// Retrieve messages in chronological order.
$stmt = $pdo->prepare(
    'SELECT id, sender, message, created_at
     FROM chat_messages
     WHERE session_id = :session_id
     ORDER BY created_at ASC, id ASC'
);

$stmt->execute([
    'session_id' => $sessionId
]);

$messages = $stmt->fetchAll();

api_response(
    true,
    'Chat messages retrieved successfully.',
    [
        'session_id' => (int) $sessionId,
        'messages' => $messages
    ]
);
