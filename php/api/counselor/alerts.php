
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';

require_method('GET');

$counselor = require_authentication($pdo);

// Only counselors can retrieve crisis alerts.
if ($counselor['role'] !== 'counselor') {
    api_response(
        false,
        'Only counselors can view crisis alerts.',
        null,
        403
    );
}

// Pagination parameters.
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$perPage = filter_input(INPUT_GET, 'per_page', FILTER_VALIDATE_INT);

$page = $page === false || $page === null ? 1 : $page;
$perPage = $perPage === false || $perPage === null ? 5 : $perPage;

if ($page < 1 || $perPage < 1 || $perPage > 50) {
    api_response(
        false,
        'Invalid pagination parameters.',
        null,
        400
    );
}

$offset = ($page - 1) * $perPage;

// Shared queue: include all active counselor-handling statuses.
$from = "
    FROM crisis_alerts ca
    LEFT JOIN users assigned
        ON assigned.id = ca.assigned_counselor_id
";

$where = "
    WHERE ca.consent_given = TRUE
      AND ca.status IN ('sent', 'failed')
      AND ca.counselor_status IN ('open', 'assigned', 'in_progress')
";

// Retrieve the total number of matching alerts.
$countStmt = $pdo->query(
    "SELECT COUNT(*) " . $from . $where
);

$total = (int) $countStmt->fetchColumn();

// Retrieve the requested page and assigned counselor information.
$stmt = $pdo->prepare(
    "SELECT
        ca.id,
        ca.trigger_category,
        ca.status AS notification_status,
        ca.counselor_status,
        ca.assigned_counselor_id,
        assigned.display_name AS assigned_counselor_name,
        ca.assigned_at,
        ca.consented_at,
        ca.sent_at,
        ca.created_at
     " . $from . $where . "
     ORDER BY ca.created_at DESC, ca.id DESC
     LIMIT :limit OFFSET :offset"
);

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$alerts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Convert database IDs to integers.
foreach ($alerts as &$alert) {
    $alert['id'] = (int) $alert['id'];

    $alert['assigned_counselor_id'] =
        $alert['assigned_counselor_id'] !== null
            ? (int) $alert['assigned_counselor_id']
            : null;
}
unset($alert);

$totalPages = (int) ceil($total / $perPage);

api_response(
    true,
    'Crisis alerts retrieved successfully.',
    [
        'alerts' => $alerts,
        'count' => $total,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages,
            'has_previous' => $page > 1,
            'has_next' => $page < $totalPages
        ]
    ]
);
