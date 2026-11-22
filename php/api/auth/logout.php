
<?php

require_once dirname(__DIR__, 2) . '/app/api-bootstrap.php';
require_once dirname(__DIR__, 2) . '/app/request.php';
require_once dirname(__DIR__, 2) . '/app/auth.php';

require_method('POST');
require_authentication($pdo);
require_csrf_token();

destroy_user_session();

api_response(
    true,
    'Logout successful.',
    null
);
