
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';

require_method('GET');

$student = require_authentication($pdo);

if ($student['role'] !== 'student') {
    api_response(false, 'Only students can view mood summaries.', null, 403);
}

// Calculate the student's mood statistics over the last 30 days.
$stmt = $pdo->prepare(
    "SELECT
        COUNT(*) AS total_entries,
        ROUND(AVG(mood_score), 2) AS average_score,
        MIN(mood_score) AS lowest_score,
        MAX(mood_score) AS highest_score
     FROM mood_entries
     WHERE user_id = :user_id
       AND recorded_at >= CURRENT_TIMESTAMP - INTERVAL '30 days'"
);

$stmt->execute([
    'user_id' => $student['id']
]);

$summary = $stmt->fetch();

$stmt = $pdo->prepare(
    "SELECT
        mood_category,
        COUNT(*) AS count,
        ROUND(AVG(mood_score), 2) AS average_score
     FROM mood_entries
     WHERE user_id = :user_id
       AND recorded_at >= CURRENT_TIMESTAMP - INTERVAL '30 days'
     GROUP BY mood_category
     ORDER BY count DESC, mood_category ASC"
);

$stmt->execute([
    'user_id' => $student['id']
]);

$distribution = $stmt->fetchAll();

api_response(
    true,
    'Mood summary retrieved successfully.',
    [
        'period_days' => 30,
        'total_entries' => (int) $summary['total_entries'],
        'average_score' => $summary['average_score'] !== null
            ? (float) $summary['average_score']
            : null,
        'lowest_score' => $summary['lowest_score'] !== null
            ? (int) $summary['lowest_score']
            : null,
        'highest_score' => $summary['highest_score'] !== null
            ? (int) $summary['highest_score']
            : null,
        'distribution' => $distribution
    ]
);
