
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';

// Allow only GET and POST requests.
$method = $_SERVER['REQUEST_METHOD'];

if (!in_array($method, ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    api_response(false, 'Method not allowed.', null, 405);
}

// Require an authenticated user.
$user = require_authentication($pdo);

// Create a new chat session.
if ($method === 'POST') {

    require_csrf_token();

    $stmt = $pdo->prepare(
        'INSERT INTO chat_sessions (user_id)
         VALUES (:user_id)
         RETURNING id, status, started_at, created_at'
    );

    $stmt->execute([
        'user_id' => $user['id']
    ]);

    $session = $stmt->fetch();

    api_response(
        true,
        'Chat session created successfully.',
        [
            'session' => $session
        ],
        201
    );
}

// Retrieve the authenticated user's chat sessions.
if ($method === 'GET') {

    $stmt = $pdo->prepare(
        'SELECT
            id,
            session_number,
            status,
            started_at,
            ended_at,
            created_at,
            updated_at
         FROM (
            SELECT
                id,
                ROW_NUMBER() OVER (
                    ORDER BY created_at ASC, id ASC
                ) AS session_number,
                status,
                started_at,
                ended_at,
                created_at,
                updated_at
            FROM chat_sessions
            WHERE user_id = :user_id
         ) AS user_sessions
         ORDER BY updated_at DESC'
    );

    $stmt->execute([
        'user_id' => $user['id']
    ]);

    $sessions = $stmt->fetchAll();

    api_response(
        true,
        'Chat sessions retrieved successfully.',
        [
            'sessions' => $sessions
        ]
    );
}
