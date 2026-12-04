
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';

// Only GET requests are allowed.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    api_response(false, 'Method not allowed.', null, 405);
}

// Require authentication.
$user = require_authentication($pdo);

// Only counselors can view crisis alerts.
if ($user['role'] !== 'counselor') {
    api_response(false, 'Only counselors can view crisis alerts.', null, 403);
}

// Retrieve all student-approved crisis alerts.
// Include failed notifications because some counselors may
// have received the email even if delivery to others failed.
$stmt = $pdo->prepare(
    "SELECT
        ca.id,
        ca.user_id AS student_id,
        u.display_name AS student_name,
        u.email AS student_email,
        ca.trigger_category,
        ca.status,
        ca.created_at,
        ca.consented_at,
        ca.sent_at
     FROM crisis_alerts ca
     INNER JOIN users u ON u.id = ca.user_id
     WHERE ca.consent_given = TRUE
       AND ca.status IN ('sent', 'failed')
     ORDER BY ca.created_at DESC
     LIMIT 50"
);

$stmt->execute();

$alerts = $stmt->fetchAll();

api_response(
    true,
    'Crisis alerts retrieved successfully.',
    [
        'alerts' => $alerts,
        'count' => count($alerts)
    ]
);
