<?php
if (ob_get_level() === 0) {
    ob_start();
}

require_once dirname(__DIR__, 2) . '/app/api-bootstrap.php';
require_once dirname(__DIR__, 2) . '/app/auth.php';
require_once dirname(__DIR__, 2) . '/app/request.php';

require_method('GET');

api_response(
    true,
    'CSRF token generated.',
    [
        'csrf_token' => get_csrf_token()
    ]
);
