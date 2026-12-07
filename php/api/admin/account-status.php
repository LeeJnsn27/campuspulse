
<?php

require_once dirname(__DIR__, 2) . '/app/api-bootstrap.php';
require_once dirname(__DIR__, 2) . '/app/auth.php';
require_once dirname(__DIR__, 2) . '/app/request.php';

require_method('POST');

$admin = require_authentication($pdo);

if ($admin['role'] !== 'admin') {
    api_response(false, 'Administrator access required.', null, 403);
}

require_csrf_token();

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    api_response(false, 'Invalid request data.', null, 400);
}

$accountId = filter_var(
    $input['account_id'] ?? null,
    FILTER_VALIDATE_INT
);

$status = $input['status'] ?? '';

if (!$accountId || $accountId <= 0) {
    api_response(false, 'A valid account ID is required.', null, 422);
}

$allowedStatuses = ['active', 'inactive', 'suspended'];

if (!in_array($status, $allowedStatuses, true)) {
    api_response(false, 'Invalid account status.', null, 422);
}

// Only student and counselor accounts can be modified.
$stmt = $pdo->prepare("
    SELECT id, status
    FROM users
    WHERE id = :id
      AND role IN ('student', 'counselor')
");

$stmt->execute(['id' => $accountId]);

$account = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$account) {
    api_response(false, 'Account not found.', null, 404);
}

// Update account status.
$stmt = $pdo->prepare("
    UPDATE users
    SET
        status = :status,
        updated_at = CURRENT_TIMESTAMP
    WHERE id = :id
      AND role IN ('student', 'counselor')
");

$stmt->execute([
    'status' => $status,
    'id' => $accountId
]);

api_response(true, 'Account status updated successfully.', [
    'account_id' => (int) $accountId,
    'status' => $status
]);
