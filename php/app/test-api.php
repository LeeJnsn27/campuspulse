<?php

require_once __DIR__ . '/api-response.php';

api_response(
    true,
    'CampusPulse API is working!',
    [
        'application' => 'CampusPulse',
        'status' => 'online'
    ]
);