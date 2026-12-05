
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed.',
        'data' => null
    ]);
    exit;
}

try {
    $user = require_authentication($pdo);

    if (($user['role'] ?? '') !== 'counselor') {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Counselor access required.',
            'data' => null
        ]);
        exit;
    }

    /*
     * STUDENT HISTORY
     * GET student.php?student_id=123
     */
    if (isset($_GET['student_id'])) {
        $studentId = filter_var(
            $_GET['student_id'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($studentId === false) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Invalid student ID.',
                'data' => null
            ]);
            exit;
        }

        $stmt = $pdo->prepare(
            "SELECT id
             FROM users
             WHERE id = :student_id
               AND role = 'student'
               AND status = 'active'
             LIMIT 1"
        );

        $stmt->execute(['student_id' => $studentId]);

        if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Student not found.',
                'data' => null
            ]);
            exit;
        }

        // Mood history
        $stmt = $pdo->prepare(
            "SELECT
                mood_category,
                mood_score,
                recorded_at
             FROM mood_entries
             WHERE user_id = :student_id
             ORDER BY recorded_at DESC
             LIMIT 20"
        );

        $stmt->execute(['student_id' => $studentId]);
        $moodHistory = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Chat session history
        $stmt = $pdo->prepare(
            "SELECT
                id,
                status,
                conversation_summary,
                started_at,
                ended_at,
                updated_at
             FROM chat_sessions
             WHERE user_id = :student_id
             ORDER BY started_at DESC
             LIMIT 20"
        );

        $stmt->execute(['student_id' => $studentId]);
        $sessionHistory = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Crisis alert history
        $stmt = $pdo->prepare(
            "SELECT
                trigger_category,
                status,
                counselor_status,
                consent_given,
                created_at,
                reviewed_at
             FROM crisis_alerts
             WHERE user_id = :student_id
             ORDER BY created_at DESC
             LIMIT 20"
        );

        $stmt->execute(['student_id' => $studentId]);
        $alertHistory = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calculate current risk level
        $stmt = $pdo->prepare(
            "SELECT
                CASE
                    WHEN EXISTS (
                        SELECT 1
                        FROM crisis_alerts
                        WHERE user_id = :student_id
                          AND counselor_status = 'open'
                    ) THEN 'HIGH'

                    WHEN EXISTS (
                        SELECT 1
                        FROM crisis_alerts
                        WHERE user_id = :student_id
                          AND counselor_status = 'resolved'
                    ) THEN 'MEDIUM'

                    ELSE 'LOW'
                END AS risk_level"
        );

        $stmt->execute(['student_id' => $studentId]);
        $riskLevel = $stmt->fetchColumn();

        echo json_encode([
            'success' => true,
            'message' => 'Student history retrieved successfully.',
            'data' => [
                'student' => [
                    'anonymous_id' => 'STU-' . str_pad(
                        (string) $studentId,
                        5,
                        '0',
                        STR_PAD_LEFT
                    ),
                    'risk_level' => $riskLevel
                ],
                'mood_history' => $moodHistory,
                'session_history' => $sessionHistory,
                'alert_history' => $alertHistory
            ]
        ]);

        exit;
    }

    /*
     * STUDENT DIRECTORY
     * GET student.php
     */

    $stmt = $pdo->query(
        "SELECT
            u.id AS student_id,

            ROW_NUMBER() OVER (
                ORDER BY u.id ASC
            ) AS anonymous_number,

            CASE
                WHEN EXISTS (
                    SELECT 1
                    FROM crisis_alerts ca
                    WHERE ca.user_id = u.id
                      AND ca.counselor_status = 'open'
                ) THEN 'HIGH'

                WHEN EXISTS (
                    SELECT 1
                    FROM crisis_alerts ca
                    WHERE ca.user_id = u.id
                      AND ca.counselor_status = 'resolved'
                ) THEN 'MEDIUM'

                ELSE 'LOW'
            END AS risk_level,

            (
                SELECT me.mood_category
                FROM mood_entries me
                WHERE me.user_id = u.id
                ORDER BY me.recorded_at DESC
                LIMIT 1
            ) AS latest_mood,

            (
                SELECT me.recorded_at
                FROM mood_entries me
                WHERE me.user_id = u.id
                ORDER BY me.recorded_at DESC
                LIMIT 1
            ) AS last_checkin,

            uap.primary_goal AS primary_focus

         FROM users u

         LEFT JOIN user_ai_preferences uap
            ON uap.user_id = u.id

         WHERE u.role = 'student'
           AND u.status = 'active'

         ORDER BY u.id ASC"
    );

    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $directory = [];

    foreach ($students as $student) {
        $directory[] = [
            'student_id' => (int) $student['student_id'],

            'anonymous_id' => 'STU-' . str_pad(
                (string) $student['anonymous_number'],
                5,
                '0',
                STR_PAD_LEFT
            ),

            'risk_level' => $student['risk_level'],
            'latest_mood' => $student['latest_mood'],
            'primary_focus' => $student['primary_focus'],
            'last_checkin' => $student['last_checkin']
        ];
    }

    echo json_encode([
        'success' => true,
        'message' => 'Student directory retrieved successfully.',
        'data' => [
            'students' => $directory
        ]
    ]);

} catch (Throwable $e) {
    error_log('Counselor student API error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to retrieve student information.',
        'data' => null
    ]);
}
