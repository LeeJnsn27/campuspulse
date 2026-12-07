
<?php

require_once dirname(__DIR__, 2) . '/app/api-bootstrap.php';
require_once dirname(__DIR__, 2) . '/app/auth.php';
require_once dirname(__DIR__, 2) . '/app/request.php';

require_method('GET');

$admin = require_authentication($pdo);

if ($admin['role'] !== 'admin') {
    api_response(false, 'Administrator access required.', null, 403);
}

$stmt = $pdo->query("
    SELECT
        id,
        display_name,
        email,
        role,
        status,
        created_at
    FROM users
    WHERE role IN ('student', 'counselor')
    ORDER BY role ASC, display_name ASC
");

$accounts = $stmt->fetchAll(PDO::FETCH_ASSOC);

api_response(true, 'Accounts retrieved successfully.', [
    'accounts' => $accounts
]);
