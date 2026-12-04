
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    api_response(false, 'Method not allowed.', null, 405);
}

$user = require_authentication($pdo);

$sessionId = filter_input(INPUT_GET, 'session_id', FILTER_VALIDATE_INT);

if ($sessionId === false || $sessionId === null || $sessionId < 1) {
    api_response(false, 'A valid session_id is required.', null, 400);
}

// Verify that the session belongs to the authenticated user.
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

// Retrieve messages chronologically.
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

// Retrieve an unanswered consent request, if one exists.
$stmt = $pdo->prepare(
    "SELECT id, status
     FROM crisis_alerts
     WHERE user_id = :user_id
       AND session_id = :session_id
       AND status = 'awaiting_consent'
       AND consent_given = FALSE
     ORDER BY created_at DESC, id DESC
     LIMIT 1"
);

$stmt->execute([
    'user_id' => $user['id'],
    'session_id' => $sessionId
]);

$pendingAlert = $stmt->fetch(PDO::FETCH_ASSOC);

if ($pendingAlert) {
    $pendingAlert = [
        'alert_id' => (int) $pendingAlert['id'],
        'status' => $pendingAlert['status']
    ];
}

api_response(
    true,
    'Chat messages retrieved successfully.',
    [
        'session_id' => (int) $sessionId,
        'messages' => $messages,
        'pending_crisis_alert' => $pendingAlert
    ]
);
