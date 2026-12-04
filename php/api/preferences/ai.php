
<?php

require_once dirname(__DIR__, 2) . '/app/api-bootstrap.php';
require_once dirname(__DIR__, 2) . '/app/auth.php';
require_once dirname(__DIR__, 2) . '/app/request.php';

// Allow only GET and PUT requests.
$method = $_SERVER['REQUEST_METHOD'] ?? '';

if (!in_array($method, ['GET', 'PUT'], true)) {
    header('Allow: GET, PUT');

    api_response(
        false,
        'Method not allowed.',
        null,
        405
    );
}

// Require an authenticated user.
$user = require_authentication($pdo);

// AI preferences are only available to students.
if ($user['role'] !== 'student') {
    api_response(
        false,
        'Only student accounts can access AI preferences.',
        null,
        403
    );
}

// Retrieve the student's preferences.
if ($method === 'GET') {

    $stmt = $pdo->prepare(
        'SELECT
            primary_goal,
            array_to_json(external_stressors)::text AS external_stressors,
            preferred_tone,
            created_at,
            updated_at
         FROM user_ai_preferences
         WHERE user_id = :user_id'
    );

    $stmt->execute([
        'user_id' => $user['id']
    ]);

    $preferences = $stmt->fetch();

    // Return default values when no preferences have been saved.
    if (!$preferences) {
        $preferences = [
            'primary_goal' => null,
            'external_stressors' => '[]',
            'preferred_tone' => null,
            'created_at' => null,
            'updated_at' => null
        ];
    }

    $externalStressors = json_decode(
        $preferences['external_stressors'],
        true
    );

    api_response(
        true,
        'AI preferences retrieved successfully.',
        [
            'preferences' => [
                'primary_goal' => $preferences['primary_goal'],
                'external_stressors' => is_array($externalStressors)
                    ? $externalStressors
                    : [],
                'preferred_tone' => $preferences['preferred_tone'],
                'created_at' => $preferences['created_at'],
                'updated_at' => $preferences['updated_at']
            ]
        ]
    );
}

// Validate and save preferences.
if ($method === 'PUT') {

    require_csrf_token();

    $data = get_json_input();

    $allowedGoals = [
        'Manage academic stress',
        'Vent safely',
        'Find a counselor',
        'Improve sleep'
    ];

    $allowedStressors = [
        'Exams',
        'Academic workload',
        'Financial concerns',
        'Family pressure',
        'Relationship issues',
        'Social pressure',
        'Time management',
        'Work responsibilities',
        'Career uncertainty',
        'Post-graduation concerns',
        'Health and well-being',
        'Personal challenges'
    ];

    $allowedTones = [
        'Gentle',
        'Direct',
        'Just listen'
    ];

    // Ensure all expected fields are present.
    $requiredFields = [
        'primary_goal',
        'external_stressors',
        'preferred_tone'
    ];

    foreach ($requiredFields as $field) {
        if (!array_key_exists($field, $data)) {
            api_response(
                false,
                "The {$field} field is required.",
                null,
                422
            );
        }
    }

    $primaryGoal = $data['primary_goal'];
    $externalStressors = $data['external_stressors'];
    $preferredTone = $data['preferred_tone'];

    // Validate primary goal.
    if (
        $primaryGoal !== null &&
        !in_array($primaryGoal, $allowedGoals, true)
    ) {
        api_response(
            false,
            'Invalid primary goal.',
            null,
            422
        );
    }

    // Validate external stressors.
    if (!is_array($externalStressors)) {
        api_response(
            false,
            'External stressors must be an array.',
            null,
            422
        );
    }

    if (
        count($externalStressors) !==
        count(array_unique($externalStressors))
    ) {
        api_response(
            false,
            'Duplicate external stressors are not allowed.',
            null,
            422
        );
    }

    foreach ($externalStressors as $stressor) {
        if (
            !is_string($stressor) ||
            !in_array($stressor, $allowedStressors, true)
        ) {
            api_response(
                false,
                'One or more external stressors are invalid.',
                null,
                422
            );
        }
    }

    // Validate preferred tone.
    if (
        $preferredTone !== null &&
        !in_array($preferredTone, $allowedTones, true)
    ) {
        api_response(
            false,
            'Invalid preferred tone.',
            null,
            422
        );
    }

    // Build a PostgreSQL TEXT[] value from allowlisted values.
    $stressorsArray = '{' . implode(',', $externalStressors) . '}';

    // Insert new preferences or update the existing record.
    $stmt = $pdo->prepare(
        'INSERT INTO user_ai_preferences (
            user_id,
            primary_goal,
            external_stressors,
            preferred_tone
         )
         VALUES (
            :user_id,
            :primary_goal,
            CAST(:external_stressors AS TEXT[]),
            :preferred_tone
         )
         ON CONFLICT (user_id)
         DO UPDATE SET
            primary_goal = EXCLUDED.primary_goal,
            external_stressors = EXCLUDED.external_stressors,
            preferred_tone = EXCLUDED.preferred_tone,
            updated_at = CURRENT_TIMESTAMP
         RETURNING
            primary_goal,
            array_to_json(external_stressors)::text AS external_stressors,
            preferred_tone,
            created_at,
            updated_at'
    );

    $stmt->execute([
        'user_id' => $user['id'],
        'primary_goal' => $primaryGoal,
        'external_stressors' => $stressorsArray,
        'preferred_tone' => $preferredTone
    ]);

    $preferences = $stmt->fetch();

    $savedStressors = json_decode(
        $preferences['external_stressors'],
        true
    );

    api_response(
        true,
        'AI preferences saved successfully.',
        [
            'preferences' => [
                'primary_goal' => $preferences['primary_goal'],
                'external_stressors' => is_array($savedStressors)
                    ? $savedStressors
                    : [],
                'preferred_tone' => $preferences['preferred_tone'],
                'created_at' => $preferences['created_at'],
                'updated_at' => $preferences['updated_at']
            ]
        ]
    );
}
