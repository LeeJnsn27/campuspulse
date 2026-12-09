<?php
if (ob_get_level() === 0) {
    ob_start();
}

require_once dirname(__DIR__, 2) . '/config/app.php';

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

$isSecure = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
    (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isSecure,
    'httponly' => true,
    'samesite' => 'Lax'
]);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once dirname(__DIR__, 2) . '/config/database.php';
require_once __DIR__ . '/auth.php';

$user = get_authenticated_user($pdo);

// Portal destinations.
$studentDashboard = '/public/pages/student/chat.php';
$counselorDashboard = '/public/pages/counselor/dashboard.php';
$adminDashboard = '/public/pages/admin/dashboard.php';
$loginPage = '/public/pages/auth/login.php';

// Identify the requested page.
$currentPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');

$isLoginPage = str_ends_with($currentPath, '/index.php')
    || str_contains($currentPath, '/auth/login.php');

$isRegisterPage = str_contains($currentPath, '/auth/register.php');

// Redirect authenticated users away from login and registration.
if ($isLoginPage || $isRegisterPage) {
    if ($user !== null) {
        if ($user['role'] === 'student') {
            header("Location: {$studentDashboard}");
            exit;
        }

        if ($user['role'] === 'counselor') {
            header("Location: {$counselorDashboard}");
            exit;
        }

        if ($user['role'] === 'admin') {
            header("Location: {$adminDashboard}");
            exit;
        }
    }

    return;
}

// Require an authenticated, active account.
if ($user === null) {
    header("Location: {$loginPage}");
    exit;
}

// Restrict admin pages to admins.
if (
    str_contains($currentPath, '/admin/') &&
    $user['role'] !== 'admin'
) {
    if ($user['role'] === 'student') {
        header("Location: {$studentDashboard}");
        exit;
    }

    if ($user['role'] === 'counselor') {
        header("Location: {$counselorDashboard}");
        exit;
    }
}

// Prevent students from accessing counselor pages.
if (
    $user['role'] === 'student' &&
    str_contains($currentPath, '/counselor/')
) {
    header("Location: {$studentDashboard}");
    exit;
}

// Prevent counselors from accessing student pages.
if (
    $user['role'] === 'counselor' &&
    str_contains($currentPath, '/student/')
) {
    header("Location: {$counselorDashboard}");
    exit;
}

// Reject unsupported roles.
if (!in_array($user['role'], ['student', 'counselor', 'admin'], true)) {
    header("Location: {$loginPage}");
    exit;
}

// Prevent protected pages from being restored from browser cache.
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
