
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';

require_method('GET');

$student = require_authentication($pdo);

if ($student['role'] !== 'student') {
    api_response(false, 'Only students can view mood history.', null, 403);
}

$stmt = $pdo->prepare(
    'SELECT id, mood_score, mood_category, recorded_at, created_at
     FROM mood_entries
     WHERE user_id = :user_id
     ORDER BY recorded_at DESC
     LIMIT 30'
);

$stmt->execute([
    'user_id' => $student['id']
]);

$entries = $stmt->fetchAll();

api_response(
    true,
    'Mood history retrieved successfully.',
    [
        'entries' => $entries,
        'count' => count($entries)
    ]
);
