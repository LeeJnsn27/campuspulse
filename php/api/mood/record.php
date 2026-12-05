
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';

require_method('POST');
require_csrf_token();

$student = require_authentication($pdo);

if ($student['role'] !== 'student') {
    api_response(false, 'Only students can record moods.', null, 403);
}

$data = get_json_input();

$score = filter_var(
    $data['mood_score'] ?? null,
    FILTER_VALIDATE_INT
);

$category = $data['mood_category'] ?? '';

if (!is_string($category)) {
    api_response(false, 'A valid mood category is required.', null, 400);
}

$category = trim($category);

if ($score === false || $score === null || $score < 1 || $score > 5) {
    api_response(false, 'Mood score must be between 1 and 5.', null, 400);
}

if ($category === '' || mb_strlen($category) > 40) {
    api_response(false, 'A mood category is required and must not exceed 40 characters.', null, 400);
}

$stmt = $pdo->prepare(
    'INSERT INTO mood_entries (user_id, mood_score, mood_category)
     VALUES (:user_id, :mood_score, :mood_category)
     RETURNING id, mood_score, mood_category, recorded_at, created_at'
);

$stmt->execute([
    'user_id' => $student['id'],
    'mood_score' => $score,
    'mood_category' => $category
]);

$entry = $stmt->fetch();

api_response(
    true,
    'Mood recorded successfully.',
    ['entry' => $entry],
    201
);
